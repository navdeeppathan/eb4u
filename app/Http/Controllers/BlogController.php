<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display public blog listing (Active articles only)
     */
    public function index(Request $request)
    {
        $query = Blog::active()->with('author')->latest('published_at');

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('excerpt', 'like', "%{$term}%")
                  ->orWhere('focus_keyword', 'like', "%{$term}%");
            });
        }

        $blogs = $query->paginate(9)->withQueryString();

        // Recent posts for sidebar / featured highlight
        $featuredPost = $blogs->first();
        $recentPosts = Blog::active()->latest('published_at')->take(5)->get();

        return view('blogs.index', compact('blogs', 'featuredPost', 'recentPosts'));
    }

    /**
     * Display single blog post (Strict 404 if inactive or unpublished)
     */
    public function show(string $slug)
    {
        $blog = Blog::active()->with('author')->where('slug', $slug)->first();

        if (!$blog) {
            abort(404, 'Blog article not found or is currently unavailable.');
        }

        // Generate Table of Contents (TOC) and inject heading IDs into HTML
        [$processedContent, $toc] = $this->extractHeadingsAndInjectIds($blog->content);

        // Related active posts (excluding current)
        $relatedPosts = Blog::active()
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('blogs.show', compact('blog', 'processedContent', 'toc', 'relatedPosts'));
    }

    /**
     * Generate RSS 2.0 Feed for Active Blog Articles
     */
    public function feed()
    {
        $blogs = Blog::active()->with('author')->latest('published_at')->take(30)->get();

        $siteUrl = url('/');
        $blogIndexUrl = route('blogs.index');
        $siteTitle = 'EB4U | UK Electric Bike Insights, Guides & Industry News';
        $siteDescription = 'Expert advice on electric bike sales, UK legal regulations, battery safety, and long-term e-bike rentals.';

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
        $xml .= '  <channel>' . "\n";
        $xml .= '    <title>' . htmlspecialchars($siteTitle) . '</title>' . "\n";
        $xml .= '    <link>' . htmlspecialchars($blogIndexUrl) . '</link>' . "\n";
        $xml .= '    <description>' . htmlspecialchars($siteDescription) . '</description>' . "\n";
        $xml .= '    <language>en-gb</language>' . "\n";
        $xml .= '    <atom:link href="' . htmlspecialchars(route('blogs.feed')) . '" rel="self" type="application/rss+xml" />' . "\n";
        $xml .= '    <lastBuildDate>' . now()->toRfc2822String() . '</lastBuildDate>' . "\n";

        foreach ($blogs as $post) {
            $postUrl = route('blogs.show', $post->slug);
            $xml .= '    <item>' . "\n";
            $xml .= '      <title>' . htmlspecialchars($post->title) . '</title>' . "\n";
            $xml .= '      <link>' . htmlspecialchars($postUrl) . '</link>' . "\n";
            $xml .= '      <guid isPermaLink="true">' . htmlspecialchars($postUrl) . '</guid>' . "\n";
            $xml .= '      <description>' . htmlspecialchars($post->excerpt ?: Str::limit(strip_tags($post->content), 200)) . '</description>' . "\n";
            $xml .= '      <pubDate>' . ($post->published_at ? $post->published_at->toRfc2822String() : now()->toRfc2822String()) . '</pubDate>' . "\n";
            if ($post->author) {
                $xml .= '      <author>' . htmlspecialchars($post->author->email ?? 'support@eb4u.co.uk') . ' (' . htmlspecialchars($post->author->name) . ')</author>' . "\n";
            }
            $xml .= '    </item>' . "\n";
        }

        $xml .= '  </channel>' . "\n";
        $xml .= '</rss>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * Parse HTML, add unique ID anchors to H2/H3 headings, and return TOC list
     */
    protected function extractHeadingsAndInjectIds(string $html): array
    {
        $toc = [];
        $counter = 0;

        $pattern = '/<(h[23])(.*?)>(.*?)<\/\1>/i';
        $modifiedHtml = preg_replace_callback($pattern, function ($matches) use (&$toc, &$counter) {
            $tag = strtolower($matches[1]);
            $attrs = $matches[2];
            $titleText = strip_tags($matches[3]);
            $slugId = Str::slug($titleText);

            if (empty($slugId)) {
                $counter++;
                $slugId = 'section-' . $counter;
            }

            $toc[] = [
                'tag' => $tag,
                'level' => ($tag === 'h2') ? 2 : 3,
                'title' => $titleText,
                'id' => $slugId,
            ];

            return "<{$tag}{$attrs} id=\"{$slugId}\">{$matches[3]}</{$tag}>";
        }, $html);

        return [$modifiedHtml ?: $html, $toc];
    }
}
