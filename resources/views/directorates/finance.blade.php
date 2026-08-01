@extends('layouts.app')

@section('title', 'Finance & Administration - Catholic Diocese of Mzuzu')

@section('content')

<!-- Finance & Administration Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- 
        <div class="mb-12 rounded-2xl overflow-hidden shadow-2xl flex justify-center">
            <img src="{{ asset('images/carousel/carousel2.jpg') }}" 
                 alt="Finance & Administration - Diocese of Mzuzu" 
                 class="w-full max-w-md md:max-w-lg h-56 md:h-[400px] object-cover">
        </div>-->
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Directorate of Finance, Investment & Administration
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Ensuring transparency, accountability, and efficient management of diocesan resources
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-base sm:text-lg">
                The Directorate of Finance, Investment and Administration manages the financial and administrative 
                affairs of the Diocese. It ensures transparency, accountability, and prudent management of resources 
                to support the mission and ministries of the Church.
            </p>
        </div>
        
        <!-- Department Areas Grid -->
        <div class="space-y-10">
            
            <!-- 1. Official Diocesan Documents -->
            <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                <div class="flex items-center gap-3 sm:gap-4 mb-4">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-file-alt text-[#0EA5E9] text-lg sm:text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F]">Official Diocesan Documents</h2>
                        <p class="text-xs sm:text-sm text-gray-500">Policy documents, guidelines, and official communications</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed text-sm sm:text-base mb-4">
                    The Directorate maintains and manages all official diocesan documents including pastoral letters, 
                    policy documents, guidelines, and official communications from the Bishop's office.
                </p>
                
                <!-- Downloadable Files -->
                <div class="space-y-2">
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Pastoral Letter - Easter 2026</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Diocesan Policy Guidelines 2026</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-word text-blue-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Bishop's Communication - June 2026</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                </div>
            </div>
            
            <!-- 2. Strategic Plans and Reports -->
            <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                <div class="flex items-center gap-3 sm:gap-4 mb-4">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-chart-pie text-[#1E3A5F] text-lg sm:text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F]">Strategic Plans and Reports</h2>
                        <p class="text-xs sm:text-sm text-gray-500">Planning for the future and reporting on progress</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed text-sm sm:text-base mb-4">
                    The Directorate develops strategic plans to guide the Diocese's mission and vision. Annual 
                    reports, financial reports, and progress reports ensure accountability and transparency.
                </p>
                
                <!-- Downloadable Files -->
                <div class="space-y-2">
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Diocesan Strategic Plan 2024-2029</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Annual Report 2025</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Financial Audit Report 2025</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                </div>
            </div>
            
            <!-- 3. Procurement Notices -->
            <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                <div class="flex items-center gap-3 sm:gap-4 mb-4">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-shopping-cart text-[#0EA5E9] text-lg sm:text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F]">Procurement Notices</h2>
                        <p class="text-xs sm:text-sm text-gray-500">Transparent procurement and tender opportunities</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed text-sm sm:text-base mb-4">
                    The Directorate publishes procurement notices and tender opportunities to ensure transparent 
                    and competitive procurement processes.
                </p>
                
                <!-- Downloadable Files -->
                <div class="space-y-2">
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Tender: Supply of Office Equipment</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Bid Notice: Construction of Pastoral Centre</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Request for Proposals - IT Services</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                </div>
            </div>
            
            <!-- 4. Administrative Announcements -->
            <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                <div class="flex items-center gap-3 sm:gap-4 mb-4">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-bullhorn text-[#1E3A5F] text-lg sm:text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F]">Administrative Announcements</h2>
                        <p class="text-xs sm:text-sm text-gray-500">Official updates and administrative notices</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed text-sm sm:text-base mb-4">
                    The Directorate communicates official administrative announcements, updates on operations, 
                    changes in policies, staff notices, and other important information.
                </p>
                
                <!-- Downloadable Files -->
                <div class="space-y-2">
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Staff Notice: New Office Hours</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Policy Update: Leave Policy 2026</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-word text-blue-500 text-lg sm:text-xl"></i>
                            <span class="text-xs sm:text-sm text-gray-700">Diocesan Memorandum - July 2026</span>
                        </div>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 sm:ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                </div>
            </div>
            
        </div>
        
        <!-- Contact Section -->
        <div class="mt-16 bg-[#0EA5E9]/5 rounded-2xl p-6 sm:p-8 md:p-10">
            <h3 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F] mb-4 text-center">Contact the Directorate</h3>
            <p class="text-gray-600 text-center text-sm sm:text-base mb-6">
                For inquiries about finance, procurement, or administrative matters, please contact the Director of Finance & Administration.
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
        
        
        
    </div>
</section>

@endsection