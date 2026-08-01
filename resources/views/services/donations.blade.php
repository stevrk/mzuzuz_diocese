@extends('layouts.app')

@section('title', 'Online Donations - Catholic Diocese of Mzuzu')

@section('content')

<!-- Donations Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Online Donations
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Support the mission and ministries of the Catholic Diocese of Mzuzu
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-base sm:text-lg">
                Your generous donations help us continue our mission of evangelization, education, healthcare, 
                and social development. Below are the ways you can support the Diocese and its various projects.
            </p>
        </div>
        
        <!-- Donation Methods -->
        <div class="grid md:grid-cols-2 gap-8 mb-12">
            
            <!-- Bank Details -->
            <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 border-l-4 border-[#0EA5E9]">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-university text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F]">Bank Transfer</h2>
                </div>
                <div class="space-y-3 text-sm text-gray-600">
                    <p><span class="font-semibold text-[#1E3A5F]">Bank:</span> [Bank Name]</p>
                    <p><span class="font-semibold text-[#1E3A5F]">Account Name:</span> Catholic Diocese of Mzuzu</p>
                    <p><span class="font-semibold text-[#1E3A5F]">Account Number:</span> [Account Number]</p>
                    <p><span class="font-semibold text-[#1E3A5F]">Branch:</span> Mzuzu</p>
                    <p><span class="font-semibold text-[#1E3A5F]">Reference:</span> Please indicate the project or purpose</p>
                </div>
            </div>
            
            <!-- Mobile Money Details -->
            <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 border-l-4 border-[#1E3A5F]">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-mobile-alt text-[#1E3A5F] text-xl"></i>
                    </div>
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F]">Mobile Money</h2>
                </div>
                <div class="space-y-3 text-sm text-gray-600">
                    <p><span class="font-semibold text-[#1E3A5F]">Airtel Money:</span> [Phone Number]</p>
                    <p><span class="font-semibold text-[#1E3A5F]">TNM Mpamba:</span> [Phone Number]</p>
                    <p><span class="font-semibold text-[#1E3A5F]">Account Name:</span> Catholic Diocese of Mzuzu</p>
                    <p class="mt-2 text-xs text-gray-400">* Please include your name and purpose in the reference</p>
                </div>
            </div>
            
        </div>
        
        <!-- Projects Needing Donations -->
        <div class="mb-12">
            <h2 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F] mb-6">Projects Needing Support</h2>
            <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
            
            <div class="grid md:grid-cols-2 gap-6">
                
                <!-- Project 1 -->
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-church text-[#0EA5E9]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Church Building Fund</h3>
                    </div>
                    <p class="text-sm text-gray-500">Support the construction of St. Peter's Cathedral</p>
                    <div class="mt-3">
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-[#0EA5E9] h-2.5 rounded-full" style="width: 65%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-500 mt-1">
                            <span>65% funded</span>
                            <span>Target: MK 50,000,000</span>
                        </div>
                    </div>
                    <a href="#" class="inline-flex items-center mt-4 text-[#0EA5E9] font-semibold text-sm hover:text-[#0284C7] transition">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <!-- Project 2 -->
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-school text-green-600"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Scholarship Fund</h3>
                    </div>
                    <p class="text-sm text-gray-500">Support education for underprivileged students</p>
                    <div class="mt-3">
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-green-600 h-2.5 rounded-full" style="width: 40%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-500 mt-1">
                            <span>40% funded</span>
                            <span>Target: MK 20,000,000</span>
                        </div>
                    </div>
                    <a href="#" class="inline-flex items-center mt-4 text-[#0EA5E9] font-semibold text-sm hover:text-[#0284C7] transition">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <!-- Project 3 -->
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-hospital text-red-600"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Health Centre Expansion</h3>
                    </div>
                    <p class="text-sm text-gray-500">Expand St. John's Hospital to serve more patients</p>
                    <div class="mt-3">
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-red-600 h-2.5 rounded-full" style="width: 30%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-500 mt-1">
                            <span>30% funded</span>
                            <span>Target: MK 75,000,000</span>
                        </div>
                    </div>
                    <a href="#" class="inline-flex items-center mt-4 text-[#0EA5E9] font-semibold text-sm hover:text-[#0284C7] transition">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <!-- Project 4 -->
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-leaf text-purple-600"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Laudato Si Environmental Fund</h3>
                    </div>
                    <p class="text-sm text-gray-500">Tree planting and climate action initiatives</p>
                    <div class="mt-3">
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-purple-600 h-2.5 rounded-full" style="width: 55%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-500 mt-1">
                            <span>55% funded</span>
                            <span>Target: MK 15,000,000</span>
                        </div>
                    </div>
                    <a href="#" class="inline-flex items-center mt-4 text-[#0EA5E9] font-semibold text-sm hover:text-[#0284C7] transition">
                        Learn More <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
            </div>
            
            <div class="text-center mt-6">
                <a href="#" class="inline-flex items-center text-[#0EA5E9] font-semibold hover:text-[#0284C7] transition text-sm">
                    View All Projects <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
        
        <!-- Contact Section -->
        <div class="mt-12 bg-[#0EA5E9]/5 rounded-2xl p-6 sm:p-8">
            <h3 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F] mb-4 text-center">Need Help?</h3>
            <p class="text-gray-600 text-center text-sm sm:text-base mb-6">
                For questions about donations or to confirm your contribution, please contact our Finance Office.
            </p>
            <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-4 sm:gap-6 text-xs sm:text-sm">
                <div class="flex items-center justify-center gap-2 text-gray-600">
                    <i class="fas fa-phone text-[#0EA5E9]"></i>
                    <span>+265 (0) 123 456 789</span>
                </div>
                <div class="flex items-center justify-center gap-2 text-gray-600">
                    <i class="fas fa-envelope text-[#0EA5E9]"></i>
                    <span>finance@mzuzudiocese.org</span>
                </div>
                <div class="flex items-center justify-center gap-2 text-gray-600">
                    <i class="fas fa-map-marker-alt text-[#0EA5E9]"></i>
                    <span>Diocese of Mzuzu, P.O. Box 150, Mzuzu, Malawi</span>
                </div>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-10 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-[#0EA5E9] font-semibold hover:text-[#0284C7] transition text-sm sm:text-base">
                <i class="fas fa-arrow-left mr-2"></i> Back to Home
            </a>
        </div>
        
    </div>
</section>

@endsection