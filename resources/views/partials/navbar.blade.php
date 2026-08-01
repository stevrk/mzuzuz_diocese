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
                    <a href="{{ route('services.donations') }}" class="bg-[#0EA5E9] text-white px-5 py-2 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md flex items-center gap-2">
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
                        <div id="aboutDropdown" class="absolute top-full left-0 bg-white shadow-lg rounded-lg w-56 py-2 hidden z-50 mt-1">
                            <a href="{{ route('about.history') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">History</a>
                            <a href="{{ route('about.mission-vision') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Mission & Vision</a>
                            <a href="{{ route('about.organizational-structure') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Organizational Structure</a>
                            <a href="{{ route('about.bishop') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Bishop's Profile</a>
                            <a href="{{ route('about.clergy') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Clergy Directory</a>
                            <a href="{{ route('about.deaneries') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Deaneries</a>
                        </div>
                    </li>

                    <!-- Directorates Dropdown -->
                    <li class="relative">
                        <button id="directoratesBtn" class="flex items-center gap-1 hover:text-[#1E3A5F] transition focus:outline-none font-bold">
                            Directorates <i id="directoratesArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                        </button>
                        <div id="directoratesDropdown" class="absolute top-full left-0 bg-white shadow-lg rounded-lg w-56 py-2 hidden z-50 mt-1">
                            <a href="{{ route('directorates.social-development') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Social Development</a>
                            <a href="{{ route('directorates.pastoral') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Pastoral Directorate</a>
                            <a href="{{ route('directorates.finance') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Finance & Administration</a>
                        </div>
                    </li>

                   
                    <li><a href="{{ route('news') }}" class="hover:text-[#1E3A5F] transition font-bold">News & Announcements</a></li>
                    <li><a href="{{ route('events') }}" class="hover:text-[#1E3A5F] transition font-bold">Events</a></li>
                    <li><a href="{{ route('vacancies') }}" class="hover:text-[#1E3A5F] transition font-bold">Vacancies</a></li>

                    <!-- Services Dropdown -->
                    <li class="relative">
                        <button id="servicesBtn" class="flex items-center gap-1 hover:text-[#1E3A5F] transition focus:outline-none font-bold">
                            Services <i id="servicesArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                        </button>
                        <div id="servicesDropdown" class="absolute top-full left-0 bg-white shadow-lg rounded-lg w-48 py-2 hidden z-50 mt-1">
                            <a href="{{ route('services.donations') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Online Donations</a>
                            <a href="{{ route('services.mass-intentions') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Mass Intentions</a>
                            <a href="{{ route('services.event-registration') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Event Registration</a>
                            <a href="{{ route('services.downloads') }}" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium text-gray-700">Download Centre</a>
                        </div>
                    </li>

                    <li><a href="{{ route('contact') }}" class="hover:text-[#1E3A5F] transition font-bold">Contact</a></li>
                </ul>
            </div>
        </div>
        
        <!-- MOBILE/TABLET LAYOUT (below lg - less than 1024px) - Logo and Hamburger in same row -->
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

            <!-- Mobile Menu Button -->
            <div>
                <button id="mobileMenuBtn" class="text-[#1E3A5F] text-2xl focus:outline-none w-8 h-8 flex items-center justify-center">
                    <i id="mobileMenuIcon" class="fas fa-bars transition-all duration-200"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Dropdown Menu (Vertical, not slide-in) -->
    <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-gray-100 py-4 px-5 shadow-lg">
    <div class="flex flex-col space-y-3">
        
        <!-- Mobile Search -->
        <div class="relative mb-2">
            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
            <input type="text" 
                   placeholder="Search..." 
                   class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-200 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
        </div>
        
        <a href="{{ route('home') }}" class="py-2 text-gray-700 hover:text-[#0EA5E9] font-bold">Home</a>

        <!-- Mobile About Accordion -->
        <div>
            <button id="mobileAboutBtn" class="w-full text-left py-2 text-gray-700 hover:text-[#0EA5E9] font-bold flex justify-between items-center">
                About <i id="mobileAboutArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
            </button>
            <div id="mobileAboutDropdown" class="hidden pl-4 flex flex-col space-y-2 mt-1">
                <a href="{{ route('about.history') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">History</a>
                <a href="{{ route('about.mission-vision') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Mission & Vision</a>
                <a href="{{ route('about.organizational-structure') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Organizational Structure</a>
                <a href="{{ route('about.bishop') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Bishop's Profile</a>
                <a href="{{ route('about.clergy') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Clergy Directory</a>
                <a href="{{ route('about.deaneries') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Deaneries</a>
            </div>
        </div>

        <!-- Mobile Directorates Accordion -->
        <div>
            <button id="mobileDirectoratesBtn" class="w-full text-left py-2 text-gray-700 hover:text-[#0EA5E9] font-bold flex justify-between items-center">
                Directorates <i id="mobileDirectoratesArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
            </button>
            <div id="mobileDirectoratesDropdown" class="hidden pl-4 flex flex-col space-y-2 mt-1">
                <a href="{{ route('directorates.social-development') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Social Development</a>
                <a href="{{ route('directorates.pastoral') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Pastoral Directorate</a>
                <a href="{{ route('directorates.finance') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Finance & Administration</a>
            </div>
        </div>

        <a href="{{ route('news') }}" class="py-2 text-gray-700 hover:text-[#0EA5E9] font-bold">News & Announcements</a>
        <a href="{{ route('events') }}" class="py-2 text-gray-700 hover:text-[#0EA5E9] font-bold">Events</a>
        <a href="{{ route('vacancies') }}" class="py-2 text-gray-700 hover:text-[#0EA5E9] font-bold">Vacancies</a>

        <!-- Mobile Services Accordion -->
        <div>
            <button id="mobileServicesBtn" class="w-full text-left py-2 text-gray-700 hover:text-[#0EA5E9] font-bold flex justify-between items-center">
                Services <i id="mobileServicesArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
            </button>
            <div id="mobileServicesDropdown" class="hidden pl-4 flex flex-col space-y-2 mt-1">
                <a href="{{ route('services.donations') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Online Donations</a>
                <a href="{{ route('services.mass-intentions') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Mass Intentions</a>
                <a href="{{ route('services.event-registration') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Event Registration</a>
                <a href="{{ route('services.downloads') }}" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Download Centre</a>
            </div>
        </div>

        <a href="{{ route('contact') }}" class="py-2 text-gray-700 hover:text-[#0EA5E9] font-bold">Contact</a>

        <!-- Donate Button for Mobile -->
        <div class="border-t border-gray-100 pt-3 mt-2">
            <a href="{{ route('services.donations') }}" class="block bg-[#0EA5E9] text-white px-5 py-2 rounded-full font-bold text-center">
                <i class="fas fa-heart mr-2"></i> Donate
            </a>
        </div>
    </div>
</div>
</nav>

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

    // ─── Mobile Menu Toggle (hamburger ↔ X) ─────────────────────────────────────

    var mobileMenuBtn  = document.getElementById('mobileMenuBtn');
    var mobileMenu     = document.getElementById('mobileMenu');
    var mobileMenuIcon = document.getElementById('mobileMenuIcon');

    if (mobileMenuBtn && mobileMenu && mobileMenuIcon) {
        mobileMenuBtn.addEventListener('click', function(e) {
            e.stopPropagation();

            var isOpen = !mobileMenu.classList.contains('hidden');

            if (isOpen) {
                mobileMenu.classList.add('hidden');
                mobileMenuIcon.className = 'fas fa-bars transition-all duration-200';
            } else {
                mobileMenu.classList.remove('hidden');
                mobileMenuIcon.className = 'fas fa-times transition-all duration-200';
            }
        });

        document.addEventListener('click', function(e) {
            if (!mobileMenu.classList.contains('hidden') &&
                !mobileMenu.contains(e.target) &&
                !mobileMenuBtn.contains(e.target)) {
                mobileMenu.classList.add('hidden');
                mobileMenuIcon.className = 'fas fa-bars transition-all duration-200';
            }
        });

        mobileMenu.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                mobileMenu.classList.add('hidden');
                mobileMenuIcon.className = 'fas fa-bars transition-all duration-200';
            });
        });
    }

    // ─── Mobile Accordions ───────────────────────────────────────────────────────

    function toggleMobileAccordion(name) {
        var dropdown = document.getElementById('mobile' + name + 'Dropdown');
        var arrow    = document.getElementById('mobile' + name + 'Arrow');
        if (!dropdown || !arrow) return;

        var isHidden = dropdown.classList.contains('hidden');
        if (isHidden) {
            dropdown.classList.remove('hidden');
            arrow.classList.add('rotate-180');
        } else {
            dropdown.classList.add('hidden');
            arrow.classList.remove('rotate-180');
        }
    }

    ['About', 'Directorates', 'Services'].forEach(function(name) {
        var btn = document.getElementById('mobile' + name + 'Btn');
        if (btn) {
            btn.addEventListener('click', function() {
                toggleMobileAccordion(name);
            });
        }
    });
</script>