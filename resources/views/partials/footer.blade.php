<!-- Footer Section -->
<footer class="bg-[#1E3A5F] text-white pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-5">
        
        <!-- Main Footer Content -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 pb-12 border-b border-white/20">
            
            <!-- Column 1: About & Logo -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="bg-white rounded-full p-2 shadow-lg">
                        <img src="{{ asset('images/logo.png') }}" 
                             onerror="this.src='https://placehold.co/60x60/0EA5E9/white?text=✝'"
                             class="w-16 h-16 object-contain"
                             alt="Diocese of Mzuzu Logo">
                    </div>
                    <div>
                        <h3 class="font-serif font-bold text-xl">
                            Mzuzu <span class="text-[#0EA5E9]">Archdiocese</span>
                        </h3>
                        <p class="text-xs text-gray-300 italic">
                            Go and Work Quietly
                        </p>
                    </div>
                </div>
                <p class="text-gray-300 text-sm leading-relaxed mb-4">
                    Serving the Catholic community in northern Malawi through faith, education, healthcare, and social development since 1978.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-[#0EA5E9] transition">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-[#0EA5E9] transition">
                        <i class="fab fa-youtube text-sm"></i>
                    </a>
                    <a href="#" class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-[#0EA5E9] transition">
                        <i class="fab fa-whatsapp text-sm"></i>
                    </a>
                    <a href="#" class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-[#0EA5E9] transition">
                        <i class="fab fa-twitter text-sm"></i>
                    </a>
                </div>
            </div>
            
            <!-- Column 2: Quick Links -->
            <div>
                <h4 class="font-bold text-lg mb-4 border-l-3 border-[#0EA5E9] pl-3">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> Home</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> About the Diocese</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> Parishes</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> News & Events</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> Vacancies</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> Contact Us</a></li>
                </ul>
            </div>
            
            <!-- Column 3: Directorates -->
            <div>
                <h4 class="font-bold text-lg mb-4 border-l-3 border-[#0EA5E9] pl-3">Directorates</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> Social Development</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> Justice & Peace</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> Catholic Health</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> Catholic Education</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> Laudato Si</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#0EA5E9] transition text-sm flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-[#0EA5E9]"></i> Pastoral Directorate</a></li>
                </ul>
            </div>
            
            <!-- Column 4: Contact & Newsletter -->
            <div>
                <h4 class="font-bold text-lg mb-4 border-l-3 border-[#0EA5E9] pl-3">Contact Us</h4>
                <ul class="space-y-3 mb-6">
                    <li class="flex items-start gap-3 text-sm text-gray-300">
                        <i class="fas fa-map-marker-alt text-[#0EA5E9] mt-0.5"></i>
                        <span>Catholic Diocese of Mzuzu, P.O. Box 150, Mzuzu, Malawi</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm text-gray-300">
                        <i class="fas fa-phone-alt text-[#0EA5E9]"></i>
                        <span>+265 (0) 123 456 789</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm text-gray-300">
                        <i class="fas fa-envelope text-[#0EA5E9]"></i>
                        <span>info@mzuzudiocese.org</span>
                    </li>
                </ul>
                
                <!-- Newsletter Signup -->
                <h4 class="font-bold text-md mb-3">Subscribe to Newsletter</h4>
                <div class="flex">
                    <input type="email" 
                           placeholder="Your email address" 
                           class="flex-1 px-3 py-2 rounded-l-lg text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9]">
                    <button class="bg-[#0EA5E9] px-4 py-2 rounded-r-lg hover:bg-[#0284C7] transition">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
            
        </div>
        
        <!-- Bottom Bar -->
        <div class="pt-6 text-center">
            <!--<div class="flex flex-wrap justify-center gap-4 text-sm text-gray-300 mb-4">
                <a href="#" class="hover:text-[#0EA5E9] transition">Privacy Policy</a>
                <span class="text-gray-600">|</span>
                <a href="#" class="hover:text-[#0EA5E9] transition">Terms of Use</a>
                <span class="text-gray-600">|</span>
                <a href="#" class="hover:text-[#0EA5E9] transition">Cookie Policy</a>
                
                
            </div>-->
            <p class="text-gray-400 text-xs">
                &copy; {{ date('Y') }} Roman Catholic Diocese of Mzuzu. All Rights Reserved.
            </p>
            
        </div>
        
    </div>
</footer>