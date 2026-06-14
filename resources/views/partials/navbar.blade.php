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
        
        <!-- DESKTOP LAYOUT (xl and above - 1200px+) - Logo Centered Top, Menu Below -->
        <div class="hidden xl:block">
            <!-- Logo Section - Centered Top -->
            <div class="flex flex-col items-center justify-center py-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}"
                         class="w-16 h-16 md:w-20 md:h-20 object-contain"
                         alt="Diocese of Mzuzu Logo">
                    <div class="text-center">
                        <h1 class="font-serif font-bold text-xl sm:text-2xl md:text-3xl text-[#1E3A5F]">
                            Catholic <span class="text-[#0EA5E9]">Diocese of Mzuzu</span>
                        </h1>
                        <p class="text-xs text-gray-500 italic font-serif tracking-wide">
                            Go and Work Quietly
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Desktop Menu - Below Logo -->
            <div class="flex justify-between items-center py-3">
                <ul class="flex gap-6 xl:gap-8 font-bold text-gray-700 mx-auto">
                    <li><a href="{{ route('home') }}" class="hover:text-[#0EA5E9] transition {{ request()->routeIs('home') ? 'text-[#0EA5E9]' : '' }}">Home</a></li>

                    <!-- About Dropdown -->
                    <li class="relative">
                        <button id="aboutBtn" class="flex items-center gap-1 hover:text-[#0EA5E9] transition focus:outline-none font-bold">
                            About <i id="aboutArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                        </button>
                        <div id="aboutDropdown" class="absolute top-full left-0 bg-white shadow-lg rounded-lg w-48 py-2 hidden z-50 mt-1">
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">History</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Mission & Vision</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Bishop's Profile</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Clergy Directory</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Deaneries</a>
                        </div>
                    </li>

                    <!-- Directorates Dropdown -->
                    <li class="relative">
                        <button id="directoratesBtn" class="flex items-center gap-1 hover:text-[#0EA5E9] transition focus:outline-none font-bold">
                            Directorates <i id="directoratesArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                        </button>
                        <div id="directoratesDropdown" class="absolute top-full left-0 bg-white shadow-lg rounded-lg w-56 py-2 hidden z-50 mt-1">
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Social Development</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Pastoral Directorate</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Finance & Administration</a>
                        </div>
                    </li>

                    <li><a href="#" class="hover:text-[#0EA5E9] transition font-bold">Parishes</a></li>
                    <li><a href="#" class="hover:text-[#0EA5E9] transition font-bold">News & Events</a></li>
                    <li><a href="#" class="hover:text-[#0EA5E9] transition font-bold">Vacancies</a></li>

                    <!-- Services Dropdown -->
                    <li class="relative">
                        <button id="servicesBtn" class="flex items-center gap-1 hover:text-[#0EA5E9] transition focus:outline-none font-bold">
                            Services <i id="servicesArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                        </button>
                        <div id="servicesDropdown" class="absolute top-full left-0 bg-white shadow-lg rounded-lg w-48 py-2 hidden z-50 mt-1">
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Online Donations</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Mass Intentions</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Event Registration</a>
                            <a href="#" class="block px-4 py-2 hover:bg-sky-50 hover:text-[#0EA5E9] font-medium">Download Centre</a>
                        </div>
                    </li>

                    <li><a href="#" class="hover:text-[#0EA5E9] transition font-bold">Contact</a></li>
                </ul>

                <!-- Donate Button & Search -->
                <div class="flex items-center gap-4">
                    <i class="fas fa-search text-gray-500 cursor-pointer hover:text-[#0EA5E9] transition"></i>
                    <a href="#" class="bg-[#0EA5E9] text-white px-5 py-2 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md flex items-center gap-2">
                        <i class="fas fa-heart"></i> Donate
                    </a>
                </div>
            </div>
        </div>
        
        <!-- MOBILE/TABLET LAYOUT (below xl - less than 1200px) - Logo and Hamburger in same row -->
        <div class="xl:hidden flex justify-between items-center h-20">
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

    <!-- Mobile/Tab Dropdown Menu -->
    <div id="mobileMenu" class="hidden xl:hidden bg-white border-t border-gray-100 py-4 px-5 shadow-lg">
        <div class="flex flex-col space-y-3">
            <a href="{{ route('home') }}" class="py-2 text-gray-700 hover:text-[#0EA5E9] font-bold">Home</a>

            <!-- Mobile About Accordion -->
            <div>
                <button id="mobileAboutBtn" class="w-full text-left py-2 text-gray-700 hover:text-[#0EA5E9] font-bold flex justify-between items-center">
                    About <i id="mobileAboutArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                </button>
                <div id="mobileAboutDropdown" class="hidden pl-4 flex flex-col space-y-2 mt-1">
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">History</a>
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Mission & Vision</a>
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Bishop's Profile</a>
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Clergy Directory</a>
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Deaneries</a>
                </div>
            </div>

            <!-- Mobile Directorates Accordion -->
            <div>
                <button id="mobileDirectoratesBtn" class="w-full text-left py-2 text-gray-700 hover:text-[#0EA5E9] font-bold flex justify-between items-center">
                    Directorates <i id="mobileDirectoratesArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                </button>
                <div id="mobileDirectoratesDropdown" class="hidden pl-4 flex flex-col space-y-2 mt-1">
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Social Development</a>
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Pastoral Directorate</a>
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Finance & Administration</a>
                </div>
            </div>

            <a href="#" class="py-2 text-gray-700 hover:text-[#0EA5E9] font-bold">Parishes</a>
            <a href="#" class="py-2 text-gray-700 hover:text-[#0EA5E9] font-bold">News & Events</a>
            <a href="#" class="py-2 text-gray-700 hover:text-[#0EA5E9] font-bold">Vacancies</a>

            <!-- Mobile Services Accordion -->
            <div>
                <button id="mobileServicesBtn" class="w-full text-left py-2 text-gray-700 hover:text-[#0EA5E9] font-bold flex justify-between items-center">
                    Services <i id="mobileServicesArrow" class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                </button>
                <div id="mobileServicesDropdown" class="hidden pl-4 flex flex-col space-y-2 mt-1">
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Online Donations</a>
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Mass Intentions</a>
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Event Registration</a>
                    <a href="#" class="py-1 text-gray-500 hover:text-[#0EA5E9] text-sm font-medium">Download Centre</a>
                </div>
            </div>

            <a href="#" class="py-2 text-gray-700 hover:text-[#0EA5E9] font-bold">Contact</a>

            <!-- Donate Button for Mobile -->
            <div class="border-t border-gray-100 pt-3 mt-2">
                <a href="#" class="block bg-[#0EA5E9] text-white px-5 py-2 rounded-full font-bold text-center">
                    <i class="fas fa-heart mr-2"></i> Donate
                </a>
            </div>
            
            <!-- Search for Mobile -->
            <div class="pt-2">
                <div class="flex items-center gap-2 text-gray-500">
                    <i class="fas fa-search"></i>
                    <span class="text-sm">Search</span>
                </div>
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