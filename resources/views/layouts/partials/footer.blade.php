<footer class="bg-darkBlack-950 text-white/80 pt-12 sm:pt-16 pb-8 border-t border-darkBlack-800">
    <div class="container mx-auto px-4 sm:px-6 md:px-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 mb-12">
        
        <!-- Column 1: Brand & UK Store Info -->
        <div class="sm:col-span-2 lg:col-span-2 space-y-4">
            <a href="{{ route('home') }}" class="inline-block">
                <img src="{{ asset('images/logo.webp') }}" alt="eb4u Logo" class="h-10 sm:h-12 w-auto object-contain bg-white px-3.5 py-1.5 rounded-2xl shadow-md">
            </a>
            <p class="text-xs text-slate-400 leading-relaxed pr-2 sm:pr-6 font-normal">
                Britain's premier destination for electric bike sales, flexible short-term and monthly e-bike rentals, and certified cycling accessories. Engineered for UK city commuting and countryside adventures.
            </p>
            <div class="space-y-2 text-xs text-slate-300 pt-2 font-medium">
                <p class="break-words"><i class="fa-solid fa-location-dot text-brandOrange-500 w-5"></i> {{ \App\Models\SystemSetting::get('store_address', 'Near, 103 Inwood Rd, Hounslow TW3 1XA') }}</p>
                <p><i class="fa-solid fa-phone text-brandOrange-500 w-5"></i> +44 (0) 20 7946 0912</p>
                <p><i class="fa-solid fa-envelope text-brandOrange-500 w-5"></i> support@eb4u.co.uk</p>
            </div>
        </div>

        <!-- Column 2: Categories (Includes Buy E-Bike & E-Bike Rental Links) -->
        <div>
            <h4 class="text-xs font-black text-white uppercase tracking-wider mb-4 border-b border-darkBlack-800 pb-2">Categories</h4>
            <ul class="space-y-2 text-xs font-semibold text-slate-400">
                <li><a href="{{ route('catalog.index', ['tag' => 'sell']) }}" class="text-white font-bold hover:text-brandOrange-500 transition-colors flex items-center"><i class="fa-solid fa-tag text-brandOrange-500 mr-1.5"></i> Buy E-Bike (Sell)</a></li>
                <li><a href="{{ route('catalog.index', ['tag' => 'rent']) }}" class="text-brandOrange-500 font-extrabold hover:underline flex items-center"><i class="fa-solid fa-calendar-check mr-1.5"></i> ⚡ E-Bike Rental</a></li>
                
                <li><a href="{{ route('catalog.index', ['type' => 'accessory']) }}" class="hover:text-brandOrange-500 transition-colors">Accessories & Gear</a></li>
            </ul>
        </div>

        <!-- Column 3: Customer Care (FAQs & Contact Us) -->
        <div>
            <h4 class="text-xs font-black text-white uppercase tracking-wider mb-4 border-b border-darkBlack-800 pb-2">Customer Care</h4>
            <ul class="space-y-2 text-xs font-semibold text-slate-400">
                <li><a href="{{ route('blogs.index') }}" class="hover:text-brandOrange-500 transition-colors text-white font-bold"><i class="fa-solid fa-newspaper text-brandOrange-500 mr-1.5"></i> Blogs & Guides</a></li>
                <li><a href="{{ route('cms.faqs') }}" class="hover:text-brandOrange-500 transition-colors text-white font-bold"><i class="fa-solid fa-circle-question text-brandOrange-500 mr-1.5"></i> FAQs</a></li>
                <li><a href="{{ route('cms.contact') }}" class="hover:text-brandOrange-500 transition-colors text-white font-bold"><i class="fa-solid fa-headset text-brandOrange-500 mr-1.5"></i> Contact Us</a></li>
                <li><a href="{{ route('customer.dashboard') }}" class="hover:text-brandOrange-500 transition-colors">Account Dashboard</a></li>
                <li><a href="{{ route('customer.orders') }}" class="hover:text-brandOrange-500 transition-colors">Order Tracking</a></li>
                <li><a href="{{ route('customer.rentals') }}" class="hover:text-brandOrange-500 transition-colors">Manage Active Rental</a></li>
            </ul>
        </div>

        <!-- Column 4: UK Store Policies -->
        <div>
            <h4 class="text-xs font-black text-white uppercase tracking-wider mb-4 border-b border-darkBlack-800 pb-2">UK Legal & Policies</h4>
            <ul class="space-y-2 text-xs font-semibold text-slate-400">
                <li><a href="{{ route('cms.page', 'privacy-policy') }}" class="hover:text-brandOrange-500 transition-colors">Privacy Policy</a></li>
                <li><a href="{{ route('cms.page', 'terms-and-conditions') }}" class="hover:text-brandOrange-500 transition-colors">Terms & Conditions</a></li>
                <li><a href="{{ route('seo.sitemap') }}" target="_blank" class="hover:text-brandOrange-500 transition-colors">XML Sitemap</a></li>
                <li><a href="{{ route('seo.llms_txt') }}" target="_blank" class="hover:text-brandOrange-500 transition-colors">LLMs Summary</a></li>
            </ul>
        </div>

    </div>

    <!-- Copyright & Social -->
    <div class="container mx-auto px-4 sm:px-6 md:px-12 border-t border-darkBlack-800 pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 font-medium gap-4">
        <p class="text-center sm:text-left">&copy; {{ date('Y') }} eb4u Ltd. Registered in England & Wales. All rights reserved.</p>
        <div class="flex space-x-4">
            <a href="https://www.facebook.com/eb4u" target="_blank" rel="noopener noreferrer" class="hover:text-brandOrange-500 text-lg transition-colors" title="Facebook"><i class="fa-brands fa-facebook"></i></a>
            <a href="https://www.instagram.com/eb4u" target="_blank" rel="noopener noreferrer" class="hover:text-brandOrange-500 text-lg transition-colors" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://x.com/eb4u" target="_blank" rel="noopener noreferrer" class="hover:text-brandOrange-500 text-lg transition-colors" title="X (Twitter)"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.linkedin.com/company/eb4u" target="_blank" rel="noopener noreferrer" class="hover:text-brandOrange-500 text-lg transition-colors" title="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
        </div>
    </div>
</footer>
