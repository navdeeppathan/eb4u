@extends('layouts.app')

@php
    $pageTitle = ($blog->meta_title ?: $blog->title) . ' | eb4u UK';
    $pageDesc = $blog->meta_description ?: ($blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 155));
    $canonical = $blog->canonical_url ?: route('blogs.show', $blog->slug);
    $shareUrl = urlencode(route('blogs.show', $blog->slug));
    $shareTitle = urlencode($blog->title);
    $authorName = $blog->author->name ?? 'eb4u Editorial Team';
@endphp

@section('title', $pageTitle)

@section('meta')
    <!-- SEO Meta, Open Graph, Twitter Cards -->
    <meta name="description" content="{{ $pageDesc }}">
    @if($blog->focus_keyword)
        <meta name="keywords" content="{{ $blog->focus_keyword }}">
    @endif
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

    <!-- Open Graph -->
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $blog->meta_title ?: $blog->title }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ route('blogs.show', $blog->slug) }}">
    <meta property="og:image" content="{{ $blog->image_url }}">
    <meta property="og:site_name" content="eb4u">
    <meta property="article:published_time" content="{{ $blog->published_at ? $blog->published_at->toIso8601String() : '' }}">
    <meta property="article:modified_time" content="{{ $blog->updated_at ? $blog->updated_at->toIso8601String() : '' }}">
    <meta property="article:author" content="{{ $authorName }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $blog->meta_title ?: $blog->title }}">
    <meta name="twitter:description" content="{{ $pageDesc }}">
    <meta name="twitter:image" content="{{ $blog->image_url }}">

    <!-- JSON-LD Structured Data: BlogPosting + BreadcrumbList + FAQPage -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "BlogPosting",
          "@id": "{{ route('blogs.show', $blog->slug) }}#article",
          "isPartOf": {
            "@type": "Blog",
            "@id": "{{ route('blogs.index') }}#blog"
          },
          "headline": {{ json_encode($blog->title) }},
          "description": {{ json_encode($pageDesc) }},
          "image": [
            "{{ $blog->image_url }}"
          ],
          "datePublished": "{{ $blog->published_at ? $blog->published_at->toIso8601String() : now()->toIso8601String() }}",
          "dateModified": "{{ $blog->updated_at ? $blog->updated_at->toIso8601String() : now()->toIso8601String() }}",
          "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "{{ route('blogs.show', $blog->slug) }}"
          },
          "author": {
            "@type": "Person",
            "name": {{ json_encode($authorName) }}
          },
          "publisher": {
            "@type": "Organization",
            "name": "eb4u",
            "url": "{{ url('/') }}",
            "logo": {
              "@type": "ImageObject",
              "url": "{{ asset('images/logo.webp') }}"
            },
            "sameAs": [
              "https://www.facebook.com/eb4u",
              "https://www.instagram.com/eb4u",
              "https://www.linkedin.com/company/eb4u",
              "https://x.com/eb4u"
            ]
          }
        },
        {
          "@type": "BreadcrumbList",
          "itemListElement": [
            {
              "@type": "ListItem",
              "position": 1,
              "name": "Home",
              "item": "{{ route('home') }}"
            },
            {
              "@type": "ListItem",
              "position": 2,
              "name": "Blog",
              "item": "{{ route('blogs.index') }}"
            },
            {
              "@type": "ListItem",
              "position": 3,
              "name": {{ json_encode($blog->title) }},
              "item": "{{ route('blogs.show', $blog->slug) }}"
            }
          ]
        }
        @if(!empty($blog->faq_json) && count($blog->faq_json) > 0)
        ,{
          "@type": "FAQPage",
          "mainEntity": [
            @foreach($blog->faq_json as $idx => $faq)
              {
                "@type": "Question",
                "name": {{ json_encode($faq['question']) }},
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": {{ json_encode($faq['answer']) }}
                }
              }{{ $loop->last ? '' : ',' }}
            @endforeach
          ]
        }
        @endif
      ]
    }
    </script>
@endsection

@section('content')

<div class="bg-slate-50 min-h-screen py-6 sm:py-8 md:py-14">
    <div class="container mx-auto px-4 sm:px-6 md:px-12 max-w-5xl space-y-6 sm:space-y-8">

        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium overflow-x-auto whitespace-nowrap">
            <a href="{{ route('home') }}" class="hover:text-brandOrange-500 transition-colors">Home</a>
            <span><i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i></span>
            <a href="{{ route('blogs.index') }}" class="hover:text-brandOrange-500 transition-colors">Blog</a>
            <span><i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i></span>
            <span class="text-slate-900 font-bold truncate max-w-xs md:max-w-md">{{ $blog->title }}</span>
        </nav>

        <!-- Article Card Wrapper -->
        <article class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-4 sm:p-8 md:p-12 space-y-6 sm:space-y-8">
            
            <!-- Article Header & Semantic H1 -->
            <header class="space-y-4 border-b border-slate-100 pb-8">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-brandOrange-50 text-brandOrange-600 border border-brandOrange-200">
                        <i class="fa-solid fa-bicycle mr-1.5"></i> UK E-Bike Guide
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                        <i class="fa-regular fa-clock mr-1.5 text-slate-400"></i> {{ $blog->reading_time }} min read
                    </span>
                </div>

                <!-- Single H1 Title for Article -->
                <h1 class="text-2xl sm:text-4xl md:text-5xl font-black text-slate-900 leading-tight">
                    {{ $blog->title }}
                </h1>

                <!-- Author & Publishing Meta (E-E-A-T) -->
                <div class="flex flex-wrap items-center justify-between gap-4 pt-2 text-xs text-slate-500 font-medium">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $blog->author->avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80' }}" 
                             alt="{{ $authorName }}" 
                             class="w-10 h-10 rounded-full object-cover border border-brandOrange-500/40">
                        <div>
                            <span class="block font-bold text-slate-900">{{ $authorName }}</span>
                            <span class="text-[11px] text-slate-400">Verified EB4U Technical Specialist</span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4 text-slate-400 text-xs">
                        <span>
                            <i class="fa-regular fa-calendar-check mr-1 text-brandOrange-500"></i>
                            Published: <time datetime="{{ $blog->published_at ? $blog->published_at->toIso8601String() : '' }}">{{ $blog->published_at ? $blog->published_at->format('M d, Y') : '' }}</time>
                        </span>
                        <span>
                            <i class="fa-solid fa-arrows-rotate mr-1 text-slate-400"></i>
                            Updated: <time datetime="{{ $blog->updated_at ? $blog->updated_at->toIso8601String() : '' }}">{{ $blog->updated_at ? $blog->updated_at->format('M d, Y') : '' }}</time>
                        </span>
                    </div>
                </div>
            </header>

            <!-- Hero Image with semantic markup -->
            <div class="relative rounded-3xl overflow-hidden shadow-sm aspect-[16/9] bg-slate-100">
                <img src="{{ $blog->image_url }}" 
                     alt="{{ $blog->featured_image_alt ?: $blog->title }}" 
                     width="1200" height="675"
                     class="w-full h-full object-cover">
            </div>

            <!-- GEO / ARO Direct Answer: Key Takeaways Callout Box -->
            @if(!empty($blog->key_takeaways) && count($blog->key_takeaways) > 0)
                <section class="bg-brandOrange-50/60 rounded-3xl p-6 md:p-8 border border-brandOrange-200/80 space-y-4">
                    <div class="flex items-center space-x-2 text-brandOrange-600">
                        <i class="fa-solid fa-lightbulb text-lg"></i>
                        <h2 class="text-sm md:text-base font-black uppercase tracking-wider text-slate-900 m-0">
                            Key Takeaways & Quick Summary
                        </h2>
                    </div>
                    <ul class="space-y-2.5 text-xs md:text-sm text-slate-700 font-medium">
                        @foreach($blog->key_takeaways as $takeaway)
                            <li class="flex items-start space-x-2.5">
                                <i class="fa-solid fa-circle-check text-brandOrange-500 text-sm mt-0.5 flex-shrink-0"></i>
                                <span>{{ $takeaway }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <!-- Table of Contents (TOC) -->
            @if(!empty($toc) && count($toc) > 0)
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 space-y-3" x-data="{ tocOpen: true }">
                    <div class="flex items-center justify-between cursor-pointer" @click="tocOpen = !tocOpen">
                        <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center">
                            <i class="fa-solid fa-bars-staggered text-brandOrange-500 mr-2"></i> Table of Contents
                        </h3>
                        <button type="button" class="text-xs text-slate-500 hover:text-slate-800">
                            <i class="fa-solid" :class="tocOpen ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </button>
                    </div>

                    <nav x-show="tocOpen" x-transition class="pt-2 border-t border-slate-200 space-y-1.5 text-xs font-semibold">
                        @foreach($toc as $item)
                            <div class="{{ $item['level'] === 3 ? 'pl-4' : '' }}">
                                <a href="#{{ $item['id'] }}" class="text-slate-600 hover:text-brandOrange-500 transition-colors flex items-center py-0.5">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $item['level'] === 3 ? 'bg-slate-300' : 'bg-brandOrange-500' }} mr-2 flex-shrink-0"></span>
                                    <span>{{ $item['title'] }}</span>
                                </a>
                            </div>
                        @endforeach
                    </nav>
                </div>
            @endif

            <!-- Main Rich Text Body Content -->
            <div class="article-content text-slate-800 text-sm md:text-base leading-relaxed space-y-5">
                {!! $processedContent !!}
            </div>

            <!-- FAQ Section & Accordion (Generative Engine / FAQPage Schema) -->
            @if(!empty($blog->faq_json) && count($blog->faq_json) > 0)
                <section class="pt-8 border-t border-slate-100 space-y-4">
                    <div class="space-y-1">
                        <span class="text-[10px] font-black uppercase tracking-wider text-brandOrange-500">Expert Answers</span>
                        <h2 class="text-xl md:text-2xl font-black text-slate-900">
                            Frequently Asked Questions
                        </h2>
                    </div>

                    <div class="space-y-3 pt-2" x-data="{ activeFaq: null }">
                        @foreach($blog->faq_json as $idx => $faq)
                            <div class="border border-slate-200 rounded-2xl overflow-hidden bg-slate-50/50">
                                <button type="button" 
                                        @click="activeFaq = (activeFaq === {{ $idx }}) ? null : {{ $idx }}"
                                        class="w-full text-left p-4 md:p-5 flex items-center justify-between text-xs md:text-sm font-black text-slate-900 hover:bg-slate-100/60 transition-colors">
                                    <span class="pr-4">{{ $faq['question'] }}</span>
                                    <i class="fa-solid fa-chevron-down text-xs text-brandOrange-500 transition-transform duration-200 flex-shrink-0"
                                       :class="activeFaq === {{ $idx }} ? 'rotate-180' : ''"></i>
                                </button>
                                <div x-show="activeFaq === {{ $idx }}" x-collapse class="px-5 pb-5 pt-1 text-xs md:text-sm text-slate-600 leading-relaxed font-normal border-t border-slate-100 bg-white">
                                    {{ $faq['answer'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Social Share Buttons -->
            <div class="pt-8 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <span class="text-xs font-black uppercase text-slate-900 tracking-wider">
                    Share This Guide:
                </span>
                <div class="flex items-center space-x-2">
                    <!-- WhatsApp -->
                    <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" 
                       class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center hover:scale-105 transition-transform" title="Share on WhatsApp">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </a>
                    <!-- Facebook -->
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank"
                       class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center hover:scale-105 transition-transform" title="Share on Facebook">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    <!-- X / Twitter -->
                    <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}" target="_blank"
                       class="w-9 h-9 rounded-xl bg-black text-white flex items-center justify-center hover:scale-105 transition-transform" title="Share on X">
                        <i class="fa-brands fa-x-twitter text-sm"></i>
                    </a>
                    <!-- LinkedIn -->
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank"
                       class="w-9 h-9 rounded-xl bg-[#0077b5] text-white flex items-center justify-center hover:scale-105 transition-transform" title="Share on LinkedIn">
                        <i class="fa-brands fa-linkedin-in text-sm"></i>
                    </a>
                    <!-- Copy Link -->
                    <button type="button" onclick="copyArticleLink()" 
                            class="px-3.5 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center space-x-1.5 transition-colors" title="Copy Link">
                        <i class="fa-regular fa-copy"></i>
                        <span>Copy</span>
                    </button>
                </div>
            </div>

            <!-- Author Bio / E-E-A-T Credentials Card -->
            <div class="bg-darkBlack-950 text-white p-6 md:p-8 rounded-3xl border border-darkBlack-800 flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6">
                <img src="{{ $blog->author->avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&auto=format&fit=crop&q=80' }}" 
                     alt="{{ $authorName }}" 
                     class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border-2 border-brandOrange-500 flex-shrink-0">
                <div class="space-y-1.5 text-center sm:text-left">
                    <span class="text-[10px] uppercase font-black tracking-wider text-brandOrange-500">Written by Industry Authority</span>
                    <h3 class="text-base font-black text-white">{{ $authorName }}</h3>
                    <p class="text-xs text-slate-400 font-normal leading-relaxed">
                        Dedicated e-mobility specialist at eb4u Ltd, bringing real-world testing insight, UK EAPC regulatory compliance guidance, and battery care expertise to cyclists throughout the United Kingdom.
                    </p>
                </div>
            </div>

        </article>

        <!-- Related Active Articles -->
        @if($relatedPosts->isNotEmpty())
            <div class="space-y-6 pt-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg md:text-xl font-black text-slate-900">
                        Related Articles & UK Guides
                    </h2>
                    <a href="{{ route('blogs.index') }}" class="text-xs font-bold text-brandOrange-500 hover:underline">
                        View All Articles &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($relatedPosts as $rel)
                        <article class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-lg transition-all group flex flex-col justify-between">
                            <div>
                                <a href="{{ route('blogs.show', $rel->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100">
                                    <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </a>
                                <div class="p-5 space-y-2">
                                    <span class="text-[10px] text-slate-400 font-semibold">{{ $rel->published_at ? $rel->published_at->format('M d, Y') : '' }}</span>
                                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-brandOrange-500 transition-colors line-clamp-2">
                                        <a href="{{ route('blogs.show', $rel->slug) }}">{{ $rel->title }}</a>
                                    </h3>
                                </div>
                            </div>
                            <div class="px-5 pb-5 pt-0">
                                <a href="{{ route('blogs.show', $rel->slug) }}" class="text-[11px] font-bold text-brandOrange-500 hover:underline">
                                    Read Guide &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

<style>
    /* Article typography */
    .article-content h2 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #0f172a;
        margin-top: 2rem;
        margin-bottom: 0.75rem;
        scroll-margin-top: 5rem;
    }
    .article-content h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-top: 1.5rem;
        margin-bottom: 0.5rem;
        scroll-margin-top: 5rem;
    }
    .article-content p {
        margin-bottom: 1.25rem;
        line-height: 1.75;
    }
    .article-content ul, .article-content ol {
        margin-left: 1.5rem;
        margin-bottom: 1.25rem;
    }
    .article-content ul {
        list-style-type: disc;
    }
    .article-content ol {
        list-style-type: decimal;
    }
    .article-content li {
        margin-bottom: 0.5rem;
        line-height: 1.6;
    }
    .article-content blockquote {
        border-left: 4px solid #f24e00;
        padding-left: 1rem;
        margin-left: 0;
        font-style: italic;
        color: #475569;
        margin-bottom: 1.25rem;
    }
    .article-content img {
        border-radius: 1rem;
        margin-top: 1.5rem;
        margin-bottom: 1.5rem;
        width: 100%;
        height: auto;
    }
    .article-content table {
        width: 100%;
        margin-bottom: 1.5rem;
        border-collapse: collapse;
        font-size: 0.875rem;
        display: block;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .article-content table th, .article-content table td {
        border: 1px solid #e2e8f0;
        padding: 0.75rem 1rem;
    }
    .article-content table th {
        background-color: #f8fafc;
        font-weight: 700;
    }
</style>

@push('scripts')
<script>
    function copyArticleLink() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Article link copied to clipboard!',
                showConfirmButton: false,
                timer: 2000
            });
        });
    }
</script>
@endpush
@endsection
