@extends('layouts.app')

@section('title', 'Clergy Directory - Catholic Diocese of Mzuzu')

@section('content')

<!-- Clergy Directory Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Hero Image Section -->
      
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Vicar General & Clergy Directory
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Meet the priests and clergy serving the Catholic Diocese of Mzuzu
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-lg">
                The clergy of the Diocese of Mzuzu are dedicated shepherds who serve the faithful 
                through pastoral care, sacramental ministry, and community leadership. This directory 
                provides information about the Vicar General and priests serving in our parishes and institutions.
            </p>
        </div>
        
        <!-- Vicar General Section -->
        <div class="mb-16">
            <h2 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6">Vicar General</h2>
            <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
            
            <div class="bg-gray-50 rounded-2xl p-6 md:p-8 border-l-4 border-[#0EA5E9]">
                <div class="flex flex-col md:flex-row gap-6 items-start">
                    <div class="w-24 h-24 rounded-full bg-[#0EA5E9]/10 flex items-center justify-center flex-shrink-0 mx-auto md:mx-0">
                        <i class="fas fa-user text-4xl text-[#0EA5E9]"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-[#1E3A5F]">Isaac John Katumbi</h3>
                        <p class="text-[#0EA5E9] font-semibold">Vicar General</p>
                        <p class="text-gray-500 text-sm mt-2">
                            <i class="fas fa-map-marker-alt mr-2"></i> [Location/Parish]
                        </p>
                        <p class="text-gray-500 text-sm">
                            <i class="fas fa-phone mr-2"></i> [Phone Number]
                        </p>
                        <p class="text-gray-500 text-sm">
                            <i class="fas fa-envelope mr-2"></i> [Email Address]
                        </p>
                        <p class="text-gray-600 mt-3 text-sm leading-relaxed">
                            [Brief description of the Vicar General's role and responsibilities]
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Clergy Directory -->
        <div>
            <h2 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6">Clergy Directory</h2>
            <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
            <p class="text-gray-600 mb-8">
                Our dedicated priests serve in parishes, schools, and institutions across the Diocese.
            </p>
            
            <!-- Search/Filter (Placeholder) -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" 
                               placeholder="Search by name or parish..." 
                               class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-200 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                    </div>
                    <select class="px-4 py-2 rounded-lg border border-gray-200 text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9]">
                        <option>All Deaneries</option>
                        <option>Northern Deanery</option>
                        <option>Central Deanery</option>
                        <option>Southern Deanery</option>
                    </select>
                </div>
            </div>
            
            <!-- Clergy Cards Grid -->
            <div class="grid md:grid-cols-2 gap-6">
                
                <!-- Clergy Card 1 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-14 h-14 rounded-full bg-[#0EA5E9]/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-2xl text-[#0EA5E9]"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1E3A5F]">[Priest's Name]</h4>
                            <p class="text-sm text-[#0EA5E9] font-medium">[Title/Role]</p>
                        </div>
                    </div>
                    <div class="space-y-1 text-sm text-gray-500">
                        <p><i class="fas fa-church w-5 text-[#0EA5E9]"></i> [Parish Name]</p>
                        <p><i class="fas fa-map-marker-alt w-5 text-[#0EA5E9]"></i> [Location]</p>
                        <p><i class="fas fa-phone w-5 text-[#0EA5E9]"></i> [Phone Number]</p>
                        <p><i class="fas fa-envelope w-5 text-[#0EA5E9]"></i> [Email Address]</p>
                    </div>
                </div>
                
                <!-- Clergy Card 2 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-14 h-14 rounded-full bg-[#0EA5E9]/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-2xl text-[#0EA5E9]"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1E3A5F]">[Priest's Name]</h4>
                            <p class="text-sm text-[#0EA5E9] font-medium">[Title/Role]</p>
                        </div>
                    </div>
                    <div class="space-y-1 text-sm text-gray-500">
                        <p><i class="fas fa-church w-5 text-[#0EA5E9]"></i> [Parish Name]</p>
                        <p><i class="fas fa-map-marker-alt w-5 text-[#0EA5E9]"></i> [Location]</p>
                        <p><i class="fas fa-phone w-5 text-[#0EA5E9]"></i> [Phone Number]</p>
                        <p><i class="fas fa-envelope w-5 text-[#0EA5E9]"></i> [Email Address]</p>
                    </div>
                </div>
                
                <!-- Clergy Card 3 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-14 h-14 rounded-full bg-[#0EA5E9]/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-2xl text-[#0EA5E9]"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1E3A5F]">[Priest's Name]</h4>
                            <p class="text-sm text-[#0EA5E9] font-medium">[Title/Role]</p>
                        </div>
                    </div>
                    <div class="space-y-1 text-sm text-gray-500">
                        <p><i class="fas fa-church w-5 text-[#0EA5E9]"></i> [Parish Name]</p>
                        <p><i class="fas fa-map-marker-alt w-5 text-[#0EA5E9]"></i> [Location]</p>
                        <p><i class="fas fa-phone w-5 text-[#0EA5E9]"></i> [Phone Number]</p>
                        <p><i class="fas fa-envelope w-5 text-[#0EA5E9]"></i> [Email Address]</p>
                    </div>
                </div>
                
                <!-- Clergy Card 4 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-14 h-14 rounded-full bg-[#0EA5E9]/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-2xl text-[#0EA5E9]"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1E3A5F]">[Priest's Name]</h4>
                            <p class="text-sm text-[#0EA5E9] font-medium">[Title/Role]</p>
                        </div>
                    </div>
                    <div class="space-y-1 text-sm text-gray-500">
                        <p><i class="fas fa-church w-5 text-[#0EA5E9]"></i> [Parish Name]</p>
                        <p><i class="fas fa-map-marker-alt w-5 text-[#0EA5E9]"></i> [Location]</p>
                        <p><i class="fas fa-phone w-5 text-[#0EA5E9]"></i> [Phone Number]</p>
                        <p><i class="fas fa-envelope w-5 text-[#0EA5E9]"></i> [Email Address]</p>
                    </div>
                </div>
                
                <!-- Clergy Card 5 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-14 h-14 rounded-full bg-[#0EA5E9]/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-2xl text-[#0EA5E9]"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1E3A5F]">[Priest's Name]</h4>
                            <p class="text-sm text-[#0EA5E9] font-medium">[Title/Role]</p>
                        </div>
                    </div>
                    <div class="space-y-1 text-sm text-gray-500">
                        <p><i class="fas fa-church w-5 text-[#0EA5E9]"></i> [Parish Name]</p>
                        <p><i class="fas fa-map-marker-alt w-5 text-[#0EA5E9]"></i> [Location]</p>
                        <p><i class="fas fa-phone w-5 text-[#0EA5E9]"></i> [Phone Number]</p>
                        <p><i class="fas fa-envelope w-5 text-[#0EA5E9]"></i> [Email Address]</p>
                    </div>
                </div>
                
                <!-- Clergy Card 6 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-14 h-14 rounded-full bg-[#0EA5E9]/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-2xl text-[#0EA5E9]"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1E3A5F]">[Priest's Name]</h4>
                            <p class="text-sm text-[#0EA5E9] font-medium">[Title/Role]</p>
                        </div>
                    </div>
                    <div class="space-y-1 text-sm text-gray-500">
                        <p><i class="fas fa-church w-5 text-[#0EA5E9]"></i> [Parish Name]</p>
                        <p><i class="fas fa-map-marker-alt w-5 text-[#0EA5E9]"></i> [Location]</p>
                        <p><i class="fas fa-phone w-5 text-[#0EA5E9]"></i> [Phone Number]</p>
                        <p><i class="fas fa-envelope w-5 text-[#0EA5E9]"></i> [Email Address]</p>
                    </div>
                </div>
                
            </div>
            
            <!-- View All Clergy Button -->
            <div class="text-center mt-10">
                <a href="#" class="inline-flex items-center bg-[#0EA5E9] text-white px-8 py-3 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md gap-2">
                    <i class="fas fa-users mr-2"></i> View All Clergy
                </a>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-10 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-[#0EA5E9] font-semibold hover:text-[#0284C7] transition">
                <i class="fas fa-arrow-left mr-2"></i> Back to Home
            </a>
        </div>
        
    </div>
</section>

@endsection