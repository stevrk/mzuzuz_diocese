@extends('layouts.app')

@section('title', 'Organizational Structure - Catholic Diocese of Mzuzu')

@section('content')

<!-- Organizational Structure Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Organizational Structure
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Understanding the leadership and administrative framework of the Diocese
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-lg">
                The Diocese of Mzuzu is organized to effectively serve the faithful and carry out its mission 
                of evangelization, education, healthcare, and social development. The structure ensures efficient 
                administration, pastoral care, and community outreach across all parishes and institutions.
            </p>
        </div>
        
        <!-- Organizational Chart -->
        <div class="mb-16">
            <h2 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6 text-center">Leadership Structure</h2>
            
            <!-- Bishop -->
            <div class="flex justify-center mb-8">
                <div class="bg-[#0EA5E9] text-white rounded-2xl px-8 py-5 text-center shadow-lg max-w-xs">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-cross text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold">Bishop</h3>
                    <p class="text-sm text-white/80">Most Rev. Yohane Suzgo Nyirenda</p>
                    <p class="text-xs text-white/60 mt-1">Head of the Diocese</p>
                </div>
            </div>
            
            <!-- Connecting Line -->
            <div class="flex justify-center mb-8">
                <div class="w-0.5 h-8 bg-gray-300"></div>
            </div>
            
            <!-- Vicar General -->
            <div class="flex justify-center mb-8">
                <div class="bg-[#1E3A5F] text-white rounded-2xl px-8 py-5 text-center shadow-lg max-w-xs">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-user text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold">Vicar General</h3>
                    <p class="text-sm text-white/80">Isaac John Katumbi</p>
                    <p class="text-xs text-white/60 mt-1">Second-in-Command</p>
                </div>
            </div>
            
            <!-- Connecting Line -->
            <div class="flex justify-center mb-8">
                <div class="w-0.5 h-8 bg-gray-300"></div>
            </div>
            
            <!-- Three Directorates -->
            <div class="grid md:grid-cols-3 gap-6">
                
                <!-- Directorate 1 -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition border-t-4 border-[#0EA5E9]">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-hands-helping text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-[#1E3A5F] text-lg">Social Development</h3>
                    <p class="text-gray-500 text-sm mt-2">Director of Social Services</p>
                    <div class="mt-3 text-xs text-gray-400 space-y-1">
                        <p>• Catholic Development Department</p>
                        <p>• Catholic Department of Justice and Peace</p>
                        <p>• Catholic Health Department</p>
                        <p>• Catholic Education Department</p>
                        <p>• Laudato Si</p>
                    </div>
                </div>
                
                <!-- Directorate 2 -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition border-t-4 border-[#1E3A5F]">
                    <div class="w-14 h-14 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-praying-hands text-[#1E3A5F] text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-[#1E3A5F] text-lg">Pastoral Directorate</h3>
                    <p class="text-gray-500 text-sm mt-2">Director of Pastoral Services</p>
                    <div class="mt-3 text-xs text-gray-400 space-y-1">
                        <p>• Children & Youth Ministry</p>
                        <p>• Religious & Vocations Support</p>
                        <p>• Sunday School Programme</p>
                        <p>• Seminary Formation</p>
                        <p>• Catholic Scouts Association</p>
                    </div>
                </div>
                
                <!-- Directorate 3 -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition border-t-4 border-[#0EA5E9]">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-chart-line text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-[#1E3A5F] text-lg">Finance & Administration</h3>
                    <p class="text-gray-500 text-sm mt-2">Director of Finance & Admin</p>
                    <div class="mt-3 text-xs text-gray-400 space-y-1">
                        <p>• Financial Management</p>
                        <p>• Procurement</p>
                        <p>• Administrative Services</p>
                        <p>• Strategic Planning</p>
                        <p>• Official Documents</p>
                    </div>
                </div>
                
            </div>
        </div>
        
        <!-- Deaneries Section -->
        <div class="mt-16 bg-gray-50 rounded-2xl p-8 md:p-10">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6 text-center">Deaneries & Parishes</h3>
            <p class="text-gray-600 text-center mb-8">
                The Diocese is organized into three deaneries, each overseeing multiple parishes:
            </p>
            
            <div class="grid md:grid-cols-3 gap-6">
                
                <!-- Northern Deanery -->
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-church text-[#0EA5E9]"></i>
                        </div>
                        <h4 class="font-bold text-[#1E3A5F]">Northern Deanery</h4>
                    </div>
                    <ul class="space-y-1 text-sm text-gray-500">
                        <li>• St. Denis Parish, Rumphi</li>
                        <li>• St. John's Parish, Mzambazi</li>
                        <li>• Mpherembe Parish</li>
                    </ul>
                </div>
                
                <!-- Central Deanery -->
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-church text-[#1E3A5F]"></i>
                        </div>
                        <h4 class="font-bold text-[#1E3A5F]">Central Deanery</h4>
                    </div>
                    <ul class="space-y-1 text-sm text-gray-500">
                        <li>• St. Peter's Cathedral Parish</li>
                        <li>• St. Alphonsus Rodriguez Parish, Masasa</li>
                        <li>• St. Albert the Great Parish</li>
                        <li>• St. Martin de Porres Parish, Chizani</li>
                        <li>• St. Thomas the Apostle Parish</li>
                        <li>• St. Padre Pio Parish</li>
                        <li>• St. Joseph's Parish, Nkhata Bay</li>
                        <li>• St. Mary's Parish, Kasitu</li>
                        <li>• St. Augustine Parish, Bwengu</li>
                        <li>• St. Michael's Parish, Ekwendeni</li>
                    </ul>
                </div>
                
                <!-- Southern Deanery -->
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-church text-[#0EA5E9]"></i>
                        </div>
                        <h4 class="font-bold text-[#1E3A5F]">Southern Deanery</h4>
                    </div>
                    <ul class="space-y-1 text-sm text-gray-500">
                        <li>• St. Thérèse of the Child Jesus Parish, Katete</li>
                        <li>• St. Paul's Parish</li>
                        <li>• Utatu Woyera Parish</li>
                        <li>• St. Monica Parish, Embangweni</li>
                        <li>• St. Francis de Sales Parish, Edingeni</li>
                        <li>• Holy Cross Parish, Nkhamenya</li>
                        <li>• Holy Family Parish, Bowe</li>
                    </ul>
                </div>
                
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