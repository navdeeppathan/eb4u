<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AdminBlogController extends Controller
{
    /**
     * Display a listing of blogs with search, filters & pagination
     */
    public function index(Request $request)
    {
        $query = Blog::with('author')->latest();

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('excerpt', 'like', "%{$term}%")
                  ->orWhere('focus_keyword', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'])) {
            $query->where('status', $request->status);
        }

        $blogs = $query->paginate(15)->withQueryString();

        return view('admin.blogs.index', compact('blogs'));
    }

    /**
     * Show form to create a new blog
     */
    public function create()
    {
        $authors = User::where('role', 'admin')->get();
        if ($authors->isEmpty()) {
            $authors = User::limit(10)->get();
        }

        return view('admin.blogs.create', compact('authors'));
    }

    /**
     * Store newly created blog
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug',
            'featured_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'featured_image_alt' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string|max:1000',
            'content' => 'required|string',
            'status' => 'required|in:active,inactive',
            'author_id' => 'nullable|exists:users,id',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url|max:500',
            'key_takeaways' => 'nullable|array',
            'key_takeaways.*' => 'nullable|string|max:500',
            'faq_questions' => 'nullable|array',
            'faq_questions.*' => 'nullable|string|max:500',
            'faq_answers' => 'nullable|array',
            'faq_answers.*' => 'nullable|string|max:2000',
        ]);

        // Generate or clean unique slug
        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $slug = $this->ensureUniqueSlug($slug);

        // Handle Image upload
        $imagePath = null;
        if ($request->hasFile('featured_image_file')) {
            $imagePath = $this->uploadImage($request->file('featured_image_file'), $slug);
        }

        // Process Key Takeaways (filter empty items)
        $takeaways = [];
        if (!empty($request->key_takeaways)) {
            $takeaways = array_values(array_filter(array_map('trim', $request->key_takeaways)));
        }

        // Process FAQs
        $faqs = [];
        if (!empty($request->faq_questions) && !empty($request->faq_answers)) {
            foreach ($request->faq_questions as $index => $question) {
                $ans = $request->faq_answers[$index] ?? '';
                if (!empty(trim($question)) && !empty(trim($ans))) {
                    $faqs[] = [
                        'question' => trim($question),
                        'answer' => trim($ans),
                    ];
                }
            }
        }

        // Calculate reading time
        $readingTime = Blog::estimateReadingTime($request->content);

        // Sanitize content against XSS
        $sanitizedContent = $this->sanitizeHtml($request->content);

        $blog = Blog::create([
            'title' => $request->title,
            'slug' => $slug,
            'featured_image' => $imagePath,
            'featured_image_alt' => $request->featured_image_alt ?: $request->title,
            'excerpt' => $request->excerpt,
            'content' => $sanitizedContent,
            'status' => $request->status,
            'author_id' => $request->author_id ?: (auth()->id() ?: null),
            'published_at' => $request->published_at ? date('Y-m-d H:i:s', strtotime($request->published_at)) : now(),
            'meta_title' => $request->meta_title ?: $request->title,
            'meta_description' => $request->meta_description ?: Str::limit($request->excerpt, 155),
            'focus_keyword' => $request->focus_keyword,
            'canonical_url' => $request->canonical_url,
            'key_takeaways' => $takeaways,
            'faq_json' => $faqs,
            'reading_time' => $readingTime,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog article published successfully!');
    }

    /**
     * Show form to edit existing blog
     */
    public function edit(Blog $blog)
    {
        $authors = User::where('role', 'admin')->get();
        if ($authors->isEmpty()) {
            $authors = User::limit(10)->get();
        }

        return view('admin.blogs.edit', compact('blog', 'authors'));
    }

    /**
     * Update existing blog
     */
    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug,' . $blog->id,
            'featured_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'featured_image_alt' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string|max:1000',
            'content' => 'required|string',
            'status' => 'required|in:active,inactive',
            'author_id' => 'nullable|exists:users,id',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url|max:500',
            'key_takeaways' => 'nullable|array',
            'key_takeaways.*' => 'nullable|string|max:500',
            'faq_questions' => 'nullable|array',
            'faq_questions.*' => 'nullable|string|max:500',
            'faq_answers' => 'nullable|array',
            'faq_answers.*' => 'nullable|string|max:2000',
        ]);

        // Slug management
        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        if ($slug !== $blog->slug) {
            $slug = $this->ensureUniqueSlug($slug, $blog->id);
        }

        // Image upload replacement
        $imagePath = $blog->featured_image;
        if ($request->hasFile('featured_image_file')) {
            // Delete old file if local
            if ($blog->featured_image && File::exists(public_path($blog->featured_image))) {
                File::delete(public_path($blog->featured_image));
            }
            $imagePath = $this->uploadImage($request->file('featured_image_file'), $slug);
        }

        // Process Key Takeaways
        $takeaways = [];
        if (!empty($request->key_takeaways)) {
            $takeaways = array_values(array_filter(array_map('trim', $request->key_takeaways)));
        }

        // Process FAQs
        $faqs = [];
        if (!empty($request->faq_questions) && !empty($request->faq_answers)) {
            foreach ($request->faq_questions as $index => $question) {
                $ans = $request->faq_answers[$index] ?? '';
                if (!empty(trim($question)) && !empty(trim($ans))) {
                    $faqs[] = [
                        'question' => trim($question),
                        'answer' => trim($ans),
                    ];
                }
            }
        }

        // Reading time & sanitized content
        $readingTime = Blog::estimateReadingTime($request->content);
        $sanitizedContent = $this->sanitizeHtml($request->content);

        $blog->update([
            'title' => $request->title,
            'slug' => $slug,
            'featured_image' => $imagePath,
            'featured_image_alt' => $request->featured_image_alt ?: $request->title,
            'excerpt' => $request->excerpt,
            'content' => $sanitizedContent,
            'status' => $request->status,
            'author_id' => $request->author_id ?: $blog->author_id,
            'published_at' => $request->published_at ? date('Y-m-d H:i:s', strtotime($request->published_at)) : $blog->published_at,
            'meta_title' => $request->meta_title ?: $request->title,
            'meta_description' => $request->meta_description ?: Str::limit($request->excerpt, 155),
            'focus_keyword' => $request->focus_keyword,
            'canonical_url' => $request->canonical_url,
            'key_takeaways' => $takeaways,
            'faq_json' => $faqs,
            'reading_time' => $readingTime,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog article updated successfully!');
    }

    /**
     * Delete blog article and its uploaded image
     */
    public function destroy(Blog $blog)
    {
        if ($blog->featured_image && File::exists(public_path($blog->featured_image))) {
            File::delete(public_path($blog->featured_image));
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog article permanently removed.');
    }

    /**
     * One-click AJAX status toggle (Active <-> Inactive)
     */
    public function toggleStatus(Blog $blog)
    {
        $newStatus = ($blog->status === 'active') ? 'inactive' : 'active';
        $blog->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'status' => $newStatus,
            'badge_text' => ucfirst($newStatus),
            'message' => 'Status updated to ' . ucfirst($newStatus)
        ]);
    }

    /**
     * Ensure slug is unique across blogs
     */
    protected function ensureUniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $original = $slug;
        $counter = 1;

        while (true) {
            $query = Blog::where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
            if (!$query->exists()) {
                break;
            }
            $slug = $original . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Safely upload image to public/uploads/blogs
     */
    protected function uploadImage($file, string $slug): string
    {
        $uploadDir = public_path('uploads/blogs');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $extension = $file->getClientOriginalExtension() ?: 'webp';
        $filename = time() . '_' . Str::slug($slug) . '.' . $extension;
        $file->move($uploadDir, $filename);

        return 'uploads/blogs/' . $filename;
    }

    /**
     * Basic XSS sanitizer stripping dangerous execution tags
     */
    protected function sanitizeHtml(string $html): string
    {
        // Strip dangerous tags and inline js handlers
        $cleaned = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $html);
        $cleaned = preg_replace('#<iframe(.*?)>(.*?)</iframe>#is', '', $cleaned);
        $cleaned = preg_replace('#\s+on\w+="[^"]*"#i', '', $cleaned);
        $cleaned = preg_replace('#\s+on\w+=\'[^\']*\'#i', '', $cleaned);
        $cleaned = preg_replace('#javascript:#i', '', $cleaned);

        return $cleaned;
    }
}
