@extends('layouts.app')

@section('title', 'Electric Bike Articles, Guides & UK News | eb4u Blog')

@section('meta')
    <!-- SEO Meta & Open Graph -->
    <meta name="description" content="Discover UK electric bike buying guides, legal requirements, battery maintenance advice, and commuter insights from the EB4U team.">
    <link rel="canonical" href="{{ route('blogs.index') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="EB4U Electric Bike Insights & Guides">
    <meta property="og:description" content="Expert insights on e-bike sales, rentals, battery safety, and UK commuting advice.">
    <meta property="og:url" content="{{ route('blogs.index') }}">
    <meta property="og:site_name" content="eb4u">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="EB4U Electric Bike Insights & Guides">
    <meta name="twitter:description" content="Expert insights on e-bike sales, rentals, battery safety, and UK commuting advice.">

    <!-- JSON-LD Structured Data: Blog + BreadcrumbList -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Blog",
          "@id": "{{ route('blogs.index') }}#blog",
          "name": "EB4U Electric Bike Insights & UK Guides",
          "description": "Expert advice on e-bike sales, rentals, battery safety, and UK commuting tips.",
          "url": "{{ route('blogs.index') }}",
          "publisher": {
            "@type": "Organization",
            "name": "eb4u",
            "url": "{{ url('/') }}",
            "logo": {
              "@type": "ImageObject",
              "url": "{{ asset('images/logo.webp') }}"
            }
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
              "name": "Blogs & Articles",
              "item": "{{ route('blogs.index') }}"
            }
          ]
        }
      ]
    }
    </script>
@endsection

@section('content')

<div class="bg-slate-50 min-h-screen py-8 sm:py-10 md:py-16">
    <div class="container mx-auto px-4 sm:px-6 md:px-12 space-y-8 sm:space-y-12">

        <!-- Breadcrumb Bar -->
        <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium overflow-x-auto whitespace-nowrap">
            <a href="{{ route('home') }}" class="hover:text-brandOrange-500 transition-colors">Home</a>
            <span><i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i></span>
            <span class="text-slate-900 font-bold">Blog</span>
        </nav>

        <!-- Page Hero Banner (Black & Brand Orange) -->
        <div class="bg-darkBlack-950 text-white rounded-3xl p-6 sm:p-8 md:p-12 border border-darkBlack-800 shadow-xl relative overflow-hidden">
            <div class="absolute -right-16 -top-16 w-80 h-80 bg-brandOrange-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 max-w-2xl space-y-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-brandOrange-500/20 text-brandOrange-400 border border-brandOrange-500/30">
                    <i class="fa-solid fa-bolt mr-1.5"></i> EB4U Editorial Hub
                </span>
                <h1 class="text-2xl sm:text-4xl md:text-5xl font-black text-white leading-tight">
                    Electric Bike Insights, <br class="hidden sm:inline">Guides & UK News
                </h1>
                <p class="text-sm md:text-base text-slate-400 font-normal leading-relaxed">
                    Everything you need to know about buying, renting, maintaining, and legally riding electric bicycles in London and across Great Britain.
                </p>

                <!-- Search Input Bar -->
                <form action="{{ route('blogs.index') }}" method="GET" class="pt-2 flex items-center max-w-md">
                    <div class="relative w-full">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-slate-400 text-sm"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search guides, laws, maintenance..." 
                               class="w-full pl-11 pr-24 py-3 rounded-full bg-darkBlack-900 border border-darkBlack-800 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-brandOrange-500">
                        <button type="submit" class="absolute right-1.5 top-1.5 bottom-1.5 px-4 bg-brandOrange-500 hover:bg-brandOrange-600 text-white text-xs font-bold rounded-full transition-all">
                            Search
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if(request('search'))
            <div class="flex items-center justify-between bg-white px-6 py-4 rounded-2xl border border-slate-200 text-xs">
                <span class="text-slate-600 font-semibold">Showing results for: <strong class="text-slate-900 font-bold">"{{ request('search') }}"</strong></span>
                <a href="{{ route('blogs.index') }}" class="text-brandOrange-500 font-bold hover:underline">Clear Search &times;</a>
            </div>
        @endif

        <!-- Blog Cards Grid -->
        @if($blogs->isEmpty())
            <div class="bg-white rounded-3xl p-16 text-center border border-slate-200">
                <div class="w-16 h-16 rounded-full bg-brandOrange-50 text-brandOrange-500 flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fa-solid fa-newspaper"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800">No blog articles found</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto mt-2">
                    @if(request('search'))
                        We couldn't find any articles matching your search query. Try different keywords.
                    @else
                        We are currently writing fresh educational guides for UK riders. Check back shortly!
                    @endif
                </p>
                <div class="mt-6">
                    <a href="{{ route('catalog.index') }}" class="inline-block px-5 py-2.5 rounded-full bg-brandOrange-500 text-white text-xs font-bold hover:bg-brandOrange-600 transition-all">
                        Browse E-Bikes Catalog &rarr;
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach($blogs as $blog)
                    <article class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col group">
                        
                        <!-- Thumbnail Image -->
                        <a href="{{ route('blogs.show', $blog->slug) }}" class="block relative aspect-[16/10] overflow-hidden bg-slate-100">
                            <img src="{{ $blog->image_url }}" alt="{{ $blog->featured_image_alt ?: $blog->title }}" loading="lazy" width="600" height="375"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <span class="absolute top-3 right-3 bg-darkBlack-900/80 backdrop-blur-md text-white text-[10px] font-black uppercase px-2.5 py-1 rounded-full border border-white/20">
                                <i class="fa-regular fa-clock mr-1 text-brandOrange-500"></i> {{ $blog->reading_time }} min read
                            </span>
                        </a>

                        <!-- Body Content -->
                        <div class="p-6 md:p-7 flex flex-col flex-grow justify-between space-y-4">
                            <div class="space-y-2.5">
                                <!-- Meta: Date & Author -->
                                <div class="flex items-center space-x-2 text-[11px] text-slate-400 font-medium">
                                    <time datetime="{{ $blog->published_at ? $blog->published_at->toIso8601String() : '' }}">
                                        {{ $blog->published_at ? $blog->published_at->format('M d, Y') : '' }}
                                    </time>
                                    <span>&bull;</span>
                                    <span class="text-slate-600 font-bold">{{ $blog->author->name ?? 'eb4u Team' }}</span>
                                </div>

                                <!-- Post Title -->
                                <h2 class="text-base font-black text-slate-900 leading-snug group-hover:text-brandOrange-500 transition-colors line-clamp-2">
                                    <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                                </h2>

                                <!-- Excerpt -->
                                <p class="text-xs text-slate-500 font-normal leading-relaxed line-clamp-3">
                                    {{ $blog->excerpt ?: Str::limit(strip_tags($blog->content), 130) }}
                                </p>
                            </div>

                            <!-- Read Article CTA Link -->
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                                <a href="{{ route('blogs.show', $blog->slug) }}" class="text-xs font-black text-brandOrange-500 hover:text-brandOrange-600 flex items-center group-hover:translate-x-1 transition-all">
                                    Read Full Guide <i class="fa-solid fa-arrow-right ml-1.5 text-[11px]"></i>
                                </a>
                                <span class="text-[10px] text-slate-400 font-medium">UK Guide</span>
                            </div>
                        </div>

                    </article>
                @endforeach
            </div>

            <!-- Pagination Bar -->
            @if($blogs->hasPages())
                <div class="pt-8 flex justify-center">
                    {{ $blogs->links() }}
                </div>
            @endif
        @endif

    </div>
</div>
@endsection
