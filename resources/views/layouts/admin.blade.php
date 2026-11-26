<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Suite | eb4u')</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        brandOrange: {
                            50: '#fff5f0',
                            100: '#ffe4d6',
                            500: '#f24e00',
                            600: '#d94100',
                            700: '#b33300',
                        },
                        darkBlack: {
                            800: '#1f1f1f',
                            900: '#121212',
                            950: '#0a0a0a',
                        },
                        darkSlate: {
                            900: '#0f172a',
                        },
                        forest: {
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#020617',
                        },
                        cream: {
                            100: '#f8fafc',
                            200: '#e2e8f0',
                        },
                        amberAcc: {
                            400: '#fbbf24',
                            500: '#f24e00',
                            600: '#d94100',
                            700: '#b33300',
                        },
                        emeraldAcc: {
                            600: '#059669',
                            700: '#047857',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js & FontAwesome -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        [x-cloak] { display: none !important; }
        html, body {
            overflow-x: hidden;
            width: 100%;
            min-width: 0;
        }
        body { font-family: 'Poppins', sans-serif; }
        .swal2-popup { font-family: 'Poppins', sans-serif !important; border-radius: 1.5rem !important; }
        
        /* Responsive Table Custom Horizontal Scrollbar */
        .custom-scrollbar,
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
        }
        .custom-scrollbar::-webkit-scrollbar,
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track,
        .overflow-x-auto::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb,
        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #f24e00;
            border-radius: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover,
        .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: #d94100;
        }
        .custom-scrollbar,
        .overflow-x-auto {
            scrollbar-width: thin;
            scrollbar-color: #f24e00 #e2e8f0;
        }
    </style>
</head>
<body class="h-full bg-slate-100 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Mobile Backdrop Overlay -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false" 
             class="fixed inset-0 bg-black/60 backdrop-blur-xs z-40 lg:hidden"
             x-cloak></div>

        <!-- Admin Sidebar (Black & Orange) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
               @keydown.escape.window="sidebarOpen = false"
               class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] bg-darkBlack-950 text-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 flex flex-col justify-between border-r border-darkBlack-800 shadow-2xl lg:shadow-none flex-shrink-0">
            
            <!-- Brand Header -->
            <div class="h-16 flex items-center justify-between px-5 sm:px-6 bg-black border-b border-darkBlack-800 flex-shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2.5">
                    <img src="{{ asset('images/logo.webp') }}" alt="Eb4u Logo" class="h-8 w-auto object-contain bg-white px-2 py-1 rounded-xl">
                    <span class="text-xs uppercase tracking-widest text-brandOrange-500 font-extrabold">Admin Suite</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden w-8 h-8 rounded-xl bg-darkBlack-800 hover:bg-darkBlack-700 text-slate-400 hover:text-white flex items-center justify-center transition-colors" aria-label="Close Sidebar">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Scrollable Navigation Links -->
            <div class="flex-1 overflow-y-auto custom-scrollbar px-3 sm:px-4 py-4 space-y-4">
                
                <!-- Overview -->
                <div>
                    <div class="px-3 pb-1.5 text-[10px] font-black uppercase tracking-wider text-slate-500">Overview</div>
                    <div class="space-y-1 font-semibold text-xs text-slate-300">
                        <a href="{{ route('admin.dashboard') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-chart-line text-sm w-5 text-center"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.analytics.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.analytics.*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-chart-pie text-sm w-5 text-center"></i>
                            <span>Analytics & Visitors</span>
                        </a>
                    </div>
                </div>

                <!-- Fleet & Inventory -->
                <div>
                    <div class="px-3 pb-1.5 text-[10px] font-black uppercase tracking-wider text-slate-500">Fleet & Rentals</div>
                    <div class="space-y-1 font-semibold text-xs text-slate-300">
                        <a href="{{ route('admin.products.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-bicycle text-sm w-5 text-center"></i>
                            <span>Products & Catalog</span>
                        </a>
                        <a href="{{ route('admin.fleet.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.fleet.*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-barcode text-sm w-5 text-center"></i>
                            <span>Fleet Serial IDs</span>
                        </a>
                        <a href="{{ route('admin.rental_logs.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.rental_logs.*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-clipboard-list text-sm w-5 text-center"></i>
                            <span>Rental Products Logs</span>
                        </a>
                        <a href="{{ route('admin.maintenance.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.maintenance.*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-screwdriver-wrench text-sm w-5 text-center"></i>
                            <span>Service & Maintenance</span>
                        </a>
                    </div>
                </div>

                <!-- Orders & Commerce -->
                <div>
                    <div class="px-3 pb-1.5 text-[10px] font-black uppercase tracking-wider text-slate-500">Orders & Sales</div>
                    <div class="space-y-1 font-semibold text-xs text-slate-300">
                        <a href="{{ route('admin.orders.index', ['type' => 'rental']) }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.orders.*') && (request('type') == 'rental' || request('type') == '') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-clock-rotate-left text-sm w-5 text-center"></i>
                            <span>Rental Orders</span>
                        </a>
                        <a href="{{ route('admin.orders.index', ['type' => 'purchase']) }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.orders.*') && request('type') == 'purchase' ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-cart-shopping text-sm w-5 text-center"></i>
                            <span>Selling Orders</span>
                        </a>
                        <a href="{{ route('admin.promotions.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.promotions.*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-ticket text-sm w-5 text-center"></i>
                            <span>Promotions & Coupons</span>
                        </a>
                        <a href="{{ route('admin.reviews.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.reviews.*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-star text-sm w-5 text-center"></i>
                            <span>Review Moderation</span>
                        </a>
                    </div>
                </div>

                <!-- Content & Site Config -->
                <div>
                    <div class="px-3 pb-1.5 text-[10px] font-black uppercase tracking-wider text-slate-500">Content & Settings</div>
                    <div class="space-y-1 font-semibold text-xs text-slate-300">
                        <a href="{{ route('admin.blogs.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.blogs.*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-newspaper text-sm w-5 text-center"></i>
                            <span>Blogs & SEO Articles</span>
                        </a>
                        <a href="{{ route('admin.cms.banners') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.cms.banners*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-sliders text-sm w-5 text-center"></i>
                            <span>CMS Hero Banners</span>
                        </a>
                        <a href="{{ route('admin.cms.faqs') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.cms.faqs*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-circle-question text-sm w-5 text-center"></i>
                            <span>Customer FAQs</span>
                        </a>
                        <a href="{{ route('admin.cms.pages') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.cms.pages*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-scale-balanced text-sm w-5 text-center"></i>
                            <span>Terms & Store Policies</span>
                        </a>
                        <a href="{{ route('admin.settings.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-2xl hover:bg-darkBlack-800 hover:text-white transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-brandOrange-500 text-white font-black shadow-md shadow-brandOrange-500/20' : '' }}">
                            <i class="fa-solid fa-gear text-sm w-5 text-center"></i>
                            <span>Store & Rental Settings</span>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Footer User Action -->
            <div class="p-4 border-t border-darkBlack-800 bg-black flex-shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 min-w-0">
                        <img src="{{ auth()->user()->avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80' }}" class="w-8 h-8 rounded-full border border-brandOrange-500 object-cover flex-shrink-0">
                        <div class="min-w-0">
                            <span class="block text-xs font-bold text-white truncate max-w-[110px]">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] text-brandOrange-500 font-extrabold uppercase">Super Admin</span>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-rose-500 text-xs p-1.5 rounded-lg hover:bg-darkBlack-800 transition-colors" title="Sign Out">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Admin Header Bar -->
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30 shadow-xs flex-shrink-0">
                <div class="flex items-center space-x-3 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 rounded-xl text-slate-700 hover:text-brandOrange-500 hover:bg-slate-100 transition-colors" aria-label="Open Navigation">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <h2 class="text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wider truncate max-w-[200px] xs:max-w-xs sm:max-w-none">
                        @yield('title', 'Admin Dashboard')
                    </h2>
                </div>
                <div class="flex items-center space-x-2 sm:space-x-3 text-xs font-semibold flex-shrink-0">
                    <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 transition-colors">
                        <i class="fa-solid fa-arrow-up-right-from-square text-brandOrange-500 mr-1.5 text-xs"></i>
                        <span class="hidden sm:inline">Visit Live Storefront</span>
                        <span class="sm:hidden">Store</span>
                    </a>
                </div>
            </header>

            <main class="p-3.5 sm:p-6 lg:p-8 flex-grow overflow-y-auto overflow-x-hidden min-w-0">
                @if(session('success'))
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Admin Success',
                                text: @json(session('success')),
                                confirmButtonColor: '#f24e00',
                                timer: 3500
                            });
                        });
                    </script>
                @endif
                @yield('content')
            </main>
        </div>

    </div>

    @stack('scripts')
</body>
</html>
