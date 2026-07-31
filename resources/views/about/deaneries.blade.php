@extends('layouts.app')

@section('title', 'Deaneries & Institutions - Catholic Diocese of Mzuzu')

@section('content')

<!-- Deaneries Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Deaneries & Institutions
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Exploring the parishes, schools, and institutions across the Diocese
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-lg">
                The Diocese of Mzuzu is organized into three deaneries, each overseeing a group of parishes 
                and institutions. This structure helps coordinate pastoral activities, social services, 
                and community development across the region.
            </p>
        </div>
        
        <!-- Deaneries Overview -->
        <div class="space-y-10 mb-16">
            
            <!-- Northern Deanery -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#0EA5E9]">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-church text-[#0EA5E9] text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Northern Deanery</h2>
                        <p class="text-sm text-gray-500">[Deanery Location/Description]</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm mb-4">
                    The Northern Deanery serves the Catholic faithful in the northern part of the Diocese.
                </p>
                <div class="grid md:grid-cols-2 gap-3">
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Parishes</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li>• St. Denis Parish, Rumphi</li>
                            <li>• St. John's Parish, Mzambazi</li>
                            <li>• Mpherembe Parish</li>
                        </ul>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Institutions</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li>• [Institution Name]</li>
                            <li>• [Institution Name]</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Central Deanery -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#1E3A5F]">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-church text-[#1E3A5F] text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Central Deanery</h2>
                        <p class="text-sm text-gray-500">[Deanery Location/Description]</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm mb-4">
                    The Central Deanery is the heart of the Diocese, home to the Cathedral and numerous parishes.
                </p>
                <div class="grid md:grid-cols-2 gap-3">
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Parishes</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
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
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Institutions</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li>• [Institution Name]</li>
                            <li>• [Institution Name]</li>
                            <li>• [Institution Name]</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Southern Deanery -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#0EA5E9]">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-church text-[#0EA5E9] text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Southern Deanery</h2>
                        <p class="text-sm text-gray-500">[Deanery Location/Description]</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm mb-4">
                    The Southern Deanery serves the Catholic community in the southern region of the Diocese.
                </p>
                <div class="grid md:grid-cols-2 gap-3">
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Parishes</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li>• St. Thérèse of the Child Jesus Parish, Katete</li>
                            <li>• St. Paul's Parish</li>
                            <li>• Utatu Woyera Parish</li>
                            <li>• St. Monica Parish, Embangweni</li>
                            <li>• St. Francis de Sales Parish, Edingeni</li>
                            <li>• Holy Cross Parish, Nkhamenya</li>
                            <li>• Holy Family Parish, Bowe</li>
                        </ul>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Institutions</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li>• [Institution Name]</li>
                            <li>• [Institution Name]</li>
                        </ul>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Diocesan Institutions -->
        <div class="mt-16">
            <h2 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6 text-center">Diocesan Institutions</h2>
            <div class="w-20 h-1 bg-[#0EA5E9] mx-auto rounded-full mb-8"></div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Institution 1 -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-school text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">[Institution Name]</h4>
                    <p class="text-gray-500 text-sm">[Location]</p>
                    <p class="text-xs text-gray-400 mt-2">[Brief description]</p>
                </div>
                
                <!-- Institution 2 -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-hospital text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">[Institution Name]</h4>
                    <p class="text-gray-500 text-sm">[Location]</p>
                    <p class="text-xs text-gray-400 mt-2">[Brief description]</p>
                </div>
                
                <!-- Institution 3 -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-hand-holding-heart text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">[Institution Name]</h4>
                    <p class="text-gray-500 text-sm">[Location]</p>
                    <p class="text-xs text-gray-400 mt-2">[Brief description]</p>
                </div>
                
                <!-- Institution 4 -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-graduation-cap text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">[Institution Name]</h4>
                    <p class="text-gray-500 text-sm">[Location]</p>
                    <p class="text-xs text-gray-400 mt-2">[Brief description]</p>
                </div>
                
                <!-- Institution 5 -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-leaf text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">[Institution Name]</h4>
                    <p class="text-gray-500 text-sm">[Location]</p>
                    <p class="text-xs text-gray-400 mt-2">[Brief description]</p>
                </div>
                
                <!-- Institution 6 -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-church text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">[Institution Name]</h4>
                    <p class="text-gray-500 text-sm">[Location]</p>
                    <p class="text-xs text-gray-400 mt-2">[Brief description]</p>
                </div>
                
            </div>
            
            <!-- View All Institutions Button -->
            <div class="text-center mt-10">
                <a href="#" class="inline-flex items-center bg-[#0EA5E9] text-white px-8 py-3 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md gap-2">
                    <i class="fas fa-building mr-2"></i> View All Institutions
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