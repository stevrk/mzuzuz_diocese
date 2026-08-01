@extends('layouts.app')

@section('title', 'Download Centre - Catholic Diocese of Mzuzu')

@section('content')

<!-- Download Centre Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Download Centre
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Access diocesan documents, forms, guidelines, and resources
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-base sm:text-lg">
                The Download Centre provides easy access to official diocesan documents, application forms,
                pastoral letters, guidelines, and other resources. All documents are available in PDF format
                for your convenience.
            </p>
        </div>
        
        <!-- Search Bar -->
        <div class="mb-10">
            <div class="relative max-w-2xl mx-auto">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text" 
                       placeholder="Search for documents..." 
                       class="w-full pl-12 pr-4 py-3 rounded-full border border-gray-200 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
            </div>
        </div>
        
        <!-- Document Categories -->
        <div class="space-y-10">
            
            <!-- Category 1: Pastoral Letters -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-envelope-open-text text-[#0EA5E9]"></i>
                    </div>
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F]">Pastoral Letters</h2>
                </div>
                <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-4"></div>
                
                <div class="space-y-2">
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Easter Pastoral Letter 2026</span>
                                <p class="text-xs text-gray-400">March 2026 • 1.2 MB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Christmas Pastoral Letter 2025</span>
                                <p class="text-xs text-gray-400">December 2025 • 1.5 MB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Lenten Message 2026</span>
                                <p class="text-xs text-gray-400">February 2026 • 950 KB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                </div>
            </div>
            
            <!-- Category 2: Official Documents -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-file-alt text-[#1E3A5F]"></i>
                    </div>
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F]">Official Documents</h2>
                </div>
                <div class="w-16 h-1 bg-[#1E3A5F] rounded-full mb-4"></div>
                
                <div class="space-y-2">
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Diocesan Constitution</span>
                                <p class="text-xs text-gray-400">Updated 2025 • 2.3 MB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Diocesan Policy Guidelines</span>
                                <p class="text-xs text-gray-400">2026 Edition • 3.1 MB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Strategic Plan 2024-2029</span>
                                <p class="text-xs text-gray-400">2024 • 4.5 MB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                </div>
            </div>
            
            <!-- Category 3: Application Forms -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-file-signature text-green-600"></i>
                    </div>
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F]">Application Forms</h2>
                </div>
                <div class="w-16 h-1 bg-green-600 rounded-full mb-4"></div>
                
                <div class="space-y-2">
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Job Application Form</span>
                                <p class="text-xs text-gray-400">PDF • 850 KB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-word text-blue-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Scholarship Application Form</span>
                                <p class="text-xs text-gray-400">Word • 620 KB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Event Registration Form</span>
                                <p class="text-xs text-gray-400">PDF • 450 KB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                </div>
            </div>
            
            <!-- Category 4: Reports -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-chart-bar text-purple-600"></i>
                    </div>
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F]">Reports</h2>
                </div>
                <div class="w-16 h-1 bg-purple-600 rounded-full mb-4"></div>
                
                <div class="space-y-2">
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Annual Report 2025</span>
                                <p class="text-xs text-gray-400">January 2026 • 5.2 MB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Financial Audit Report 2025</span>
                                <p class="text-xs text-gray-400">February 2026 • 3.8 MB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    
                    <a href="#" class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg hover:shadow-md transition border border-gray-200 gap-2 sm:gap-0">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                            <div>
                                <span class="text-sm font-medium text-gray-700">Social Development Report 2025</span>
                                <p class="text-xs text-gray-400">December 2025 • 4.1 MB</p>
                            </div>
                        </div>
                        <span class="text-sm text-[#0EA5E9] font-semibold flex items-center gap-1">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                </div>
            </div>
            
        </div>
        
       
    </div>
</section>

@endsection