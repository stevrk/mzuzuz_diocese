<!-- Top Bar - Utility Bar -->
<div class="bg-[#0EA5E9] text-white text-sm py-2 hidden lg:block">
    <div class="max-w-7xl mx-auto px-5 flex justify-between items-center">
        <div class="flex items-center gap-4">
            <span><i class="fas fa-church mr-2"></i> Roman Catholic Diocese of Mzuzu - Established 1978</span>
        </div>
        <div class="flex items-center gap-4">
            <a href="#" class="hover:text-sky-200 transition font-bold"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="hover:text-sky-200 transition font-bold"><i class="fab fa-youtube"></i></a>
            <a href="#" class="hover:text-sky-200 transition font-bold"><i class="fab fa-whatsapp"></i></a>
            <a href="#" class="hover:text-sky-200 transition font-bold"><i class="far fa-envelope"></i> Newsletter</a>
        </div>
    </div>
</div>

<!-- Main Navigation Bar -->
<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-5">
        
        <!-- DESKTOP LAYOUT (lg and above - 1024px+) -->
        <div class="hidden lg:block">
            <!-- Top Row: Logo Left | Donate & Search Right -->
            <div class="flex justify-between items-center py-4">
                <!-- Logo Section - Left -->
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}"
                         class="w-16 h-16 md:w-20 md:h-20 object-contain"
                         alt="Diocese of Mzuzu Logo">
                    <div>
                        <h1 class="font-serif font-bold text-xl sm:text-2xl md:text-3xl text-[#1E3A5F]">
                            Catholic <span class="text-[#0EA5E9]">Diocese of Mzuzu</span>
                        </h1>
                        <p class="text-xs text-gray-500 italic font-serif tracking-wide">
                            Go and Work Quietly
                        </p>
                    </div>
                </div>
                
                <!-- Donate Button & Search - Right -->
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <input type="text" 
                               placeholder="Search..." 
                               class="px-3 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm w-56 focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                        <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                    </div>
                    <a href="#" class="bg-[#0EA5E9] text-white px-5 py-2 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md flex items-center gap-2">
                        <i class="fas fa-heart"></i> Donate
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Desktop Menu - Blue Background (lg and above) -->
        <div class="hidden lg:block bg-[#0EA5E9] rounded-lg mt-2 mb-2">
            <div class="flex justify-center py-3">
                <ul class="flex gap-6 xl:gap-8 font-bold text-white">
                    <li><a href="{{ route('home') }}" class="hover:text-[#1E3A5F] transition {{ request()->routeIs('home') ? 'text-[#1E3A5F]' : '' }}">Home</a></li>

                    <!-- About Dropdown -->
                    <li class="relative">
                        <button id="aboutBtn" class="flex items-center gap-1 hover:text-[#1E3A5F] transition focus:outline-none font-bold">
                            About <i id="aboutArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                        </button>
                        <div id="aboutDropdown" class="absolute top-full left-0 bg-white shadow-lg rounded-lg w-48 py-2 hidden z-50 mt-1">
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">History</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Mission & Vision</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Bishop's Profile</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Clergy Directory</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Deaneries</a>
                        </div>
                    </li>

                    <!-- Directorates Dropdown -->
                    <li class="relative">
                        <button id="directoratesBtn" class="flex items-center gap-1 hover:text-[#1E3A5F] transition focus:outline-none font-bold">
                            Directorates <i id="directoratesArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                        </button>
                        <div id="directoratesDropdown" class="absolute top-full left-0 bg-white shadow-lg rounded-lg w-56 py-2 hidden z-50 mt-1">
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Social Development</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Pastoral Directorate</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Finance & Administration</a>
                        </div>
                    </li>

                    <li><a href="#" class="hover:text-[#1E3A5F] transition font-bold">Parishes</a></li>
                    <li><a href="#" class="hover:text-[#1E3A5F] transition font-bold">News & Events</a></li>
                    <li><a href="#" class="hover:text-[#1E3A5F] transition font-bold">Vacancies</a></li>

                    <!-- Services Dropdown -->
                    <li class="relative">
                        <button id="servicesBtn" class="flex items-center gap-1 hover:text-[#1E3A5F] transition focus:outline-none font-bold">
                            Services <i id="servicesArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                        </button>
                        <div id="servicesDropdown" class="absolute top-full left-0 bg-white shadow-lg rounded-lg w-48 py-2 hidden z-50 mt-1">
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Online Donations</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Mass Intentions</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Event Registration</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Download Centre</a>
                        </div>
                    </li>

                    <li><a href="#" class="hover:text-[#1E3A5F] transition font-bold">Contact</a></li>
                </ul>
            </div>
        </div>
        
        <!-- MOBILE/TABLET LAYOUT (below lg - less than 1024px) -->
        <div class="lg:hidden flex justify-between items-center h-20">
            <!-- Logo Section -->
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}"
                     class="w-12 h-12 object-contain"
                     alt="Diocese of Mzuzu Logo">
                <div>
                    <h1 class="font-serif font-bold text-base xs:text-lg sm:text-xl text-[#1E3A5F] leading-tight">
                        Catholic <span class="text-[#0EA5E9]">Diocese of Mzuzu</span>
                    </h1>
                    <p class="text-xs text-gray-500 italic font-serif tracking-wide">
                        Go and Work Quietly
                    </p>
                </div>
            </div>

            <!-- Mobile Menu Button - Hamburger -->
            <div>
                <button id="hamburgerBtn" class="text-[#1E3A5F] text-2xl focus:outline-none w-8 h-8 flex items-center justify-center">
                    <i id="mobileMenuIcon" class="fas fa-bars transition-all duration-200"></i>
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Menu Panel (Slide-in from right) -->
<div id="mobileMenu" class="mobile-menu">
    <div class="flex flex-col h-full">
        <!-- Fixed Header -->
        <div class="p-6 pb-4 border-b">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full overflow-hidden bg-[#0EA5E9] flex items-center justify-center">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-cover">
                    </div>
                    <h2 class="text-xl font-bold text-[#1E3A5F]">Menu</h2>
                </div>
                <button id="closeMenu" class="text-gray-600 hover:text-[#0EA5E9] transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Scrollable Content Area -->
        <div class="flex-1 overflow-y-auto">
            <div class="p-6">
                <!-- Mobile Search Bar in Menu -->
                <div class="mb-6 pb-6 border-b">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" 
                               placeholder="Search..." 
                               class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-200 text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent bg-gray-50">
                    </div>
                </div>
                
                <!-- Navigation Links -->
                <ul class="space-y-3 mb-6">
                    <li><a href="{{ route('home') }}" class="mobile-nav-link flex items-center gap-3 py-2 px-3 rounded-lg transition {{ request()->routeIs('home') ? 'bg-sky-50 text-[#0EA5E9]' : 'text-gray-800 hover:bg-sky-50 hover:text-[#0EA5E9]' }}"><i class="fas fa-home w-5 text-[#0EA5E9]"></i><span>Home</span></a></li>
                    
                    <!-- Mobile About Accordion -->
                    <li>
                        <div class="mobile-dropdown-header flex items-center justify-between py-2 px-3 rounded-lg cursor-pointer transition text-gray-800 hover:bg-sky-50 hover:text-[#0EA5E9]" onclick="toggleMobileDropdown(this)">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-info-circle w-5 text-[#0EA5E9]"></i>
                                <span>About</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform"></i>
                        </div>
                        <ul class="mobile-dropdown-content ml-4 mt-2 space-y-2 hidden">
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">History</a></li>
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Mission & Vision</a></li>
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Bishop's Profile</a></li>
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Clergy Directory</a></li>
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Deaneries</a></li>
                        </ul>
                    </li>
                    
                    <!-- Mobile Directorates Accordion -->
                    <li>
                        <div class="mobile-dropdown-header flex items-center justify-between py-2 px-3 rounded-lg cursor-pointer transition text-gray-800 hover:bg-sky-50 hover:text-[#0EA5E9]" onclick="toggleMobileDropdown(this)">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-building w-5 text-[#0EA5E9]"></i>
                                <span>Directorates</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform"></i>
                        </div>
                        <ul class="mobile-dropdown-content ml-4 mt-2 space-y-2 hidden">
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Social Development</a></li>
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Pastoral Directorate</a></li>
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Finance & Administration</a></li>
                        </ul>
                    </li>
                    
                    <li><a href="#" class="mobile-nav-link flex items-center gap-3 py-2 px-3 rounded-lg transition text-gray-800 hover:bg-sky-50 hover:text-[#0EA5E9]"><i class="fas fa-church w-5 text-[#0EA5E9]"></i><span>Parishes</span></a></li>
                    <li><a href="#" class="mobile-nav-link flex items-center gap-3 py-2 px-3 rounded-lg transition text-gray-800 hover:bg-sky-50 hover:text-[#0EA5E9]"><i class="fas fa-newspaper w-5 text-[#0EA5E9]"></i><span>News & Events</span></a></li>
                    <li><a href="#" class="mobile-nav-link flex items-center gap-3 py-2 px-3 rounded-lg transition text-gray-800 hover:bg-sky-50 hover:text-[#0EA5E9]"><i class="fas fa-briefcase w-5 text-[#0EA5E9]"></i><span>Vacancies</span></a></li>
                    
                    <!-- Mobile Services Accordion -->
                    <li>
                        <div class="mobile-dropdown-header flex items-center justify-between py-2 px-3 rounded-lg cursor-pointer transition text-gray-800 hover:bg-sky-50 hover:text-[#0EA5E9]" onclick="toggleMobileDropdown(this)">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-cogs w-5 text-[#0EA5E9]"></i>
                                <span>Services</span>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform"></i>
                        </div>
                        <ul class="mobile-dropdown-content ml-4 mt-2 space-y-2 hidden">
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Online Donations</a></li>
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Mass Intentions</a></li>
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Event Registration</a></li>
                            <li><a href="#" class="mobile-nav-link block py-2 px-3 rounded-lg transition text-gray-600 hover:bg-sky-50 hover:text-[#0EA5E9]">Download Centre</a></li>
                        </ul>
                    </li>
                    
                    <li><a href="#" class="mobile-nav-link flex items-center gap-3 py-2 px-3 rounded-lg transition text-gray-800 hover:bg-sky-50 hover:text-[#0EA5E9]"><i class="fas fa-envelope w-5 text-[#0EA5E9]"></i><span>Contact</span></a></li>
                </ul>
                
                <!-- Donate Button for Mobile -->
                <div class="border-t border-gray-100 pt-3 mt-2">
                    <a href="#" class="block bg-[#0EA5E9] text-white px-5 py-2 rounded-full font-bold text-center hover:bg-[#0284C7] transition">
                        <i class="fas fa-heart mr-2"></i> Donate
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ─── Desktop Dropdowns ───────────────────────────────────────────────────────

    function closeAllDropdowns() {
        ['about', 'directorates', 'services'].forEach(function(name) {
            var dropdown = document.getElementById(name + 'Dropdown');
            var arrow    = document.getElementById(name + 'Arrow');
            if (dropdown) dropdown.classList.add('hidden');
            if (arrow)    arrow.classList.remove('rotate-180');
        });
    }

    function toggleDropdown(name) {
        var dropdown = document.getElementById(name + 'Dropdown');
        var arrow    = document.getElementById(name + 'Arrow');
        if (!dropdown || !arrow) return;

        var isHidden = dropdown.classList.contains('hidden');
        closeAllDropdowns();

        if (isHidden) {
            dropdown.classList.remove('hidden');
            arrow.classList.add('rotate-180');
        }
    }

    ['about', 'directorates', 'services'].forEach(function(name) {
        var btn = document.getElementById(name + 'Btn');
        if (btn) {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                toggleDropdown(name);
            });
        }
    });

    // Close desktop dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#aboutBtn')        && !e.target.closest('#aboutDropdown') &&
            !e.target.closest('#directoratesBtn') && !e.target.closest('#directoratesDropdown') &&
            !e.target.closest('#servicesBtn')     && !e.target.closest('#servicesDropdown')) {
            closeAllDropdowns();
        }
    });

    // ─── Mobile Accordions ───────────────────────────────────────────────────────
    function toggleMobileDropdown(element) {
        const content = element.nextElementSibling;
        const icon = element.querySelector('.fa-chevron-down');
        
        content.classList.toggle('hidden');
        if (content.classList.contains('hidden')) {
            icon.style.transform = 'rotate(0deg)';
        } else {
            icon.style.transform = 'rotate(180deg)';
        }
    }
</script>