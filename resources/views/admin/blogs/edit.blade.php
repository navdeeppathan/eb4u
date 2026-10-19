@extends('layouts.admin')

@section('title', 'Edit Blog Article: ' . $blog->title)

@section('content')
<!-- Quill Rich Text Editor Styles -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">

<div class="max-w-5xl mx-auto space-y-6" x-data="blogEditApp()">

    <!-- Header & Navigation -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-2">
        <div>
            <h1 class="text-xl font-black text-slate-900 flex items-center">
                <i class="fa-solid fa-pen-to-square text-brandOrange-500 mr-2.5"></i> Edit Article
            </h1>
            <p class="text-xs text-slate-500 mt-1">Update content, fine-tune SEO metadata, and optimize AI key takeaways.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($blog->status === 'active')
                <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors whitespace-nowrap">
                    <i class="fa-solid fa-eye text-brandOrange-500 mr-1"></i> View Live
                </a>
            @endif
            <a href="{{ route('admin.blogs.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors whitespace-nowrap">
                &larr; Back to Articles
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-xs space-y-1">
            <div class="font-bold flex items-center"><i class="fa-solid fa-circle-exclamation mr-1.5"></i> Please correct the following errors:</div>
            <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" @submit="handleSubmit($event)" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Main Content Card -->
        <div class="bg-white p-4 sm:p-6 md:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
            <h2 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                1. Core Article Information
            </h2>

            <!-- Title & Slug -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Article Title <span class="text-brandOrange-500">*</span></label>
                    <input type="text" name="title" x-model="title" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-900 focus:outline-none focus:border-brandOrange-500 font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">URL Slug (Permalinks) <span class="text-brandOrange-500">*</span></label>
                    <div class="flex rounded-xl shadow-xs">
                        <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-slate-200 bg-slate-50 text-slate-400 text-xs font-mono">
                            /blogs/
                        </span>
                        <input type="text" name="slug" x-model="slug" required
                               class="flex-1 min-w-0 block w-full px-3 py-2.5 rounded-none rounded-r-xl border border-slate-200 text-xs text-slate-800 font-mono focus:outline-none focus:border-brandOrange-500">
                    </div>
                </div>
            </div>

            <!-- Featured Image Upload & Alt text -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Replace Featured Image (JPG, PNG, WebP &bull; Max 5MB)</label>
                    <input type="file" name="featured_image_file" accept="image/*" @change="previewImage($event)"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-brandOrange-50 file:text-brandOrange-600 hover:file:bg-brandOrange-100 cursor-pointer">
                    
                    <!-- Live Image Preview -->
                    <div class="mt-3 relative inline-block">
                        <img :src="imagePreview || '{{ $blog->image_url }}'" class="h-32 w-auto object-cover rounded-2xl border border-slate-200 shadow-xs">
                        <span class="text-[10px] text-slate-400 block mt-1">Current / Preview Image</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Featured Image Alt Text (Image SEO)</label>
                    <input type="text" name="featured_image_alt" value="{{ old('featured_image_alt', $blog->featured_image_alt) }}" placeholder="e.g. EB4U London commuter electric bicycle"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500">
                    <p class="text-[10px] text-slate-400 mt-1">Describe the image accurately with your target keyword for Google Images ranking.</p>
                </div>
            </div>

            <!-- Excerpt -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Article Excerpt / Quick Summary</label>
                <textarea name="excerpt" rows="2" x-model="excerpt"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500"></textarea>
            </div>

            <!-- Rich Text Editor (Quill CDN) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Article Body Content <span class="text-brandOrange-500">*</span></label>
                <div id="editor-container" class="bg-white rounded-b-2xl border border-slate-200 min-h-[350px] text-slate-800 text-sm"></div>
                <input type="hidden" name="content" id="content-input">
            </div>

            <!-- Publishing Meta (Status, Author, Date) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Publish Status</label>
                    <select name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 font-bold focus:outline-none focus:border-brandOrange-500">
                        <option value="active" {{ $blog->status === 'active' ? 'selected' : '' }}>Active (Visible on Website)</option>
                        <option value="inactive" {{ $blog->status === 'inactive' ? 'selected' : '' }}>Inactive (Draft / Hidden)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Author</label>
                    <select name="author_id" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500">
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ $blog->author_id == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Publication Date</label>
                    <input type="datetime-local" name="published_at" value="{{ $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i') }}"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500">
                </div>
            </div>
        </div>

        <!-- GEO & ARO Panel (Generative Engine & Answer Engine Optimization) -->
        <div class="bg-white p-6 md:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center">
                        <i class="fa-solid fa-robot text-purple-600 mr-2"></i> 2. GEO & ARO Optimization (AI Response Engine)
                    </h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Equip AI engines (ChatGPT, Perplexity, Claude, Gemini) with clear structured answers to cite your article.</p>
                </div>
            </div>

            <!-- Key Takeaways Builder -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-slate-800">
                        Key Takeaways (High-Impact Bullet Points for AI Overviews)
                    </label>
                    <button type="button" @click="addTakeaway()" class="text-xs font-bold text-brandOrange-500 hover:text-brandOrange-600">
                        <i class="fa-solid fa-plus-circle mr-1"></i> Add Bullet
                    </button>
                </div>

                <div class="space-y-2">
                    <template x-for="(takeaway, index) in takeaways" :key="index">
                        <div class="flex items-center space-x-2">
                            <span class="w-6 h-6 rounded-lg bg-brandOrange-100 text-brandOrange-600 flex items-center justify-center text-[10px] font-black flex-shrink-0" x-text="index + 1"></span>
                            <input type="text" name="key_takeaways[]" x-model="takeaways[index]" placeholder="Key takeaway summary..."
                                   class="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500">
                            <button type="button" @click="removeTakeaway(index)" class="text-slate-400 hover:text-rose-500 p-2" title="Remove">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- FAQ Builder for FAQPage Schema -->
            <div class="space-y-3 pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <label class="block text-xs font-bold text-slate-800">
                            FAQ Builder (Question & Answer Pairs for Rich FAQ Schema)
                        </label>
                        <p class="text-[10px] text-slate-400">Generates FAQPage JSON-LD schema automatically for Google search accordion snippets.</p>
                    </div>
                    <button type="button" @click="addFaq()" class="text-xs font-bold text-purple-600 hover:text-purple-700">
                        <i class="fa-solid fa-plus-circle mr-1"></i> Add FAQ
                    </button>
                </div>

                <div class="space-y-4">
                    <template x-for="(faq, index) in faqs" :key="index">
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2 relative">
                            <div class="flex justify-between items-center">
                                <span class="text-[11px] font-bold text-slate-500" x-text="'Question #' + (index + 1)"></span>
                                <button type="button" @click="removeFaq(index)" class="text-slate-400 hover:text-rose-500 text-xs">
                                    <i class="fa-solid fa-xmark mr-1"></i> Remove
                                </button>
                            </div>
                            <input type="text" name="faq_questions[]" x-model="faq.question" placeholder="Question"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-900 bg-white focus:outline-none focus:border-brandOrange-500">
                            <textarea name="faq_answers[]" x-model="faq.answer" rows="2" placeholder="Answer"
                                      class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-800 bg-white focus:outline-none focus:border-brandOrange-500"></textarea>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- SEO Metadata Panel -->
        <div class="bg-white p-6 md:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
            <h2 class="text-xs font-black uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100 flex items-center">
                <i class="fa-solid fa-magnifying-glass-chart text-blue-500 mr-2"></i> 3. Search Engine Optimization (SEO Panel)
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Meta Title with Counter -->
                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-xs font-bold text-slate-700">SEO Meta Title</label>
                        <span class="text-[10px] font-mono" :class="metaTitle.length > 60 ? 'text-amber-600 font-bold' : 'text-slate-400'" x-text="metaTitle.length + ' / 60 chars'"></span>
                    </div>
                    <input type="text" name="meta_title" x-model="metaTitle"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500">
                </div>

                <!-- Focus Keyword -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Primary Focus Keyword</label>
                    <input type="text" name="focus_keyword" value="{{ old('focus_keyword', $blog->focus_keyword) }}" placeholder="e.g. electric bikes london"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500">
                </div>
            </div>

            <!-- Meta Description with Counter -->
            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label class="block text-xs font-bold text-slate-700">SEO Meta Description</label>
                    <span class="text-[10px] font-mono" :class="metaDesc.length > 160 ? 'text-amber-600 font-bold' : 'text-slate-400'" x-text="metaDesc.length + ' / 160 chars'"></span>
                </div>
                <textarea name="meta_description" rows="2" x-model="metaDesc"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500"></textarea>
            </div>

            <!-- Canonical URL -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Custom Canonical URL</label>
                <input type="url" name="canonical_url" value="{{ old('canonical_url', $blog->canonical_url) }}" placeholder="https://..."
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500">
            </div>

            <!-- Google Search Snippet Preview Box -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-1">
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Live Google Search Preview</span>
                <div class="pt-1">
                    <div class="text-[11px] text-slate-500 font-mono truncate" x-text="'{{ url('/') }}/blogs/' + (slug || 'article-slug')"></div>
                    <div class="text-sm font-semibold text-blue-700 hover:underline cursor-pointer truncate" x-text="metaTitle || title || 'Article Title Preview'"></div>
                    <div class="text-xs text-slate-600 line-clamp-2" x-text="metaDesc || excerpt || 'Meta description preview snippet.'"></div>
                </div>
            </div>
        </div>

        <!-- Form Submission Button -->
        <div class="flex items-center justify-end space-x-3 pt-2">
            <a href="{{ route('admin.blogs.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-brandOrange-500 hover:bg-brandOrange-600 text-white text-xs font-black shadow-md transition-all">
                <i class="fa-solid fa-save mr-2"></i> Update Article
            </button>
        </div>

    </form>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    let quillInstance = null;

    document.addEventListener('DOMContentLoaded', () => {
        quillInstance = new Quill('#editor-container', {
            theme: 'snow',
            placeholder: 'Write your comprehensive article here...',
            modules: {
                toolbar: [
                    [{ 'header': [2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });

        // Set initial HTML content into Quill
        const initialHtml = {!! json_encode($blog->content) !!};
        if (initialHtml) {
            quillInstance.root.innerHTML = initialHtml;
        }
    });

    function blogEditApp() {
        return {
            title: @json($blog->title),
            slug: @json($blog->slug),
            excerpt: @json($blog->excerpt ?? ''),
            metaTitle: @json($blog->meta_title ?? $blog->title),
            metaDesc: @json($blog->meta_description ?? $blog->excerpt ?? ''),
            imagePreview: null,
            takeaways: @json(!empty($blog->key_takeaways) ? $blog->key_takeaways : ['']),
            faqs: @json(!empty($blog->faq_json) ? $blog->faq_json : [['question' => '', 'answer' => '']]),

            previewImage(event) {
                const file = event.target.files[0];
                if (file) {
                    this.imagePreview = URL.createObjectURL(file);
                }
            },

            addTakeaway() {
                this.takeaways.push('');
            },

            removeTakeaway(index) {
                if (this.takeaways.length > 1) {
                    this.takeaways.splice(index, 1);
                }
            },

            addFaq() {
                this.faqs.push({ question: '', answer: '' });
            },

            removeFaq(index) {
                if (this.faqs.length > 1) {
                    this.faqs.splice(index, 1);
                }
            },

            handleSubmit(e) {
                const editorContent = quillInstance.root.innerHTML;
                if (!editorContent || editorContent.trim() === '<p><br></p>') {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Content Required',
                        text: 'Please write article content before saving.'
                    });
                    return false;
                }
                document.getElementById('content-input').value = editorContent;
            }
        }
    }
</script>
@endpush
@endsection
