@extends('layouts.app')

@section('title', 'Deaneries & Parishes - Catholic Diocese of Mzuzu')

@section('content')

<!-- Deaneries Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Deaneries & Parishes
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Exploring the parishes and institutions across the Diocese of Mzuzu
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12 text-center">
            <p class="text-gray-600 leading-relaxed text-lg max-w-3xl mx-auto">
                The Diocese of Mzuzu is made up of <strong>22 parishes and pro-parishes</strong> serving the faithful 
                across the Northern Region of Malawi and parts of the Central Region. The Diocese is organized 
                into three deaneries, each overseeing a group of parishes and institutions.
            </p>
            <p class="text-gray-500 text-sm mt-2 italic">
                "Go therefore and make disciples of all nations." — Matthew 28:19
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
                        <p class="text-sm text-[#0EA5E9]"><i class="fas fa-envelope mr-1"></i> northern.deanery@mzuzudiocese.org</p>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Parishes</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li>• St. Denis Parish, Rumphi</li>
                            <li>• St. John's Parish, Mzambazi</li>
                            <li>• St. Cecilia Parish, Mpherembe</li>
                            <li>• St. Joseph Mukasa Parish, Hewe</li>
                        </ul>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Contact</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li><i class="fas fa-envelope text-[#0EA5E9] w-5"></i> northern.deanery@mzuzudiocese.org</li>
                            <li><i class="fas fa-phone text-[#0EA5E9] w-5"></i> +265 (0) 123 456 789</li>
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
                        <p class="text-sm text-[#0EA5E9]"><i class="fas fa-envelope mr-1"></i> central.deanery@mzuzudiocese.org</p>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Parishes</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li>• St. Peter's Cathedral Parish, Mzuzu</li>
                            <li>• St. Mary's Parish, Kasitu</li>
                            <li>• St. Augustine Parish, Bwengu</li>
                            <li>• St. Joseph Parish, Nkhata Bay</li>
                            <li>• St. Thomas the Apostle Parish, Zolozolo</li>
                            <li>• St. Bernadette Parish, Chibavi</li>
                            <li>• St. Albert the Great Parish, Katoto–Mchengautuba</li>
                            <li>• St. Padre Pio Parish, Mzimba District</li>
                            <li>• St. Michael's Pro-Parish, Ekwendeni</li>
                            <li>• St. Alphonsus Rodriguez Pro-Parish, Masasa</li>
                        </ul>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Contact</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li><i class="fas fa-envelope text-[#0EA5E9] w-5"></i> central.deanery@mzuzudiocese.org</li>
                            <li><i class="fas fa-phone text-[#0EA5E9] w-5"></i> +265 (0) 123 456 789</li>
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
                        <p class="text-sm text-[#0EA5E9]"><i class="fas fa-envelope mr-1"></i> southern.deanery@mzuzudiocese.org</p>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Parishes</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li>• St. Francis de Sales Parish, Edingeni</li>
                            <li>• St. Mark Pro-Parish, Kanyika</li>
                            <li>• Holy Cross Parish, Nkhamenya</li>
                            <li>• Holy Family Parish, Bowe</li>
                            <li>• St. Theresa Parish, Katete</li>
                            <li>• St. Paul's Parish, Mzimba</li>
                            <li>• St. Monica Parish, Embangweni</li>
                            <li>• Utatu Utuba Parish, Mzimba</li>
                        </ul>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <h4 class="font-bold text-[#1E3A5F] text-sm">Contact</h4>
                        <ul class="space-y-1 text-sm text-gray-500 mt-2">
                            <li><i class="fas fa-envelope text-[#0EA5E9] w-5"></i> southern.deanery@mzuzudiocese.org</li>
                            <li><i class="fas fa-phone text-[#0EA5E9] w-5"></i> +265 (0) 123 456 789</li>
                        </ul>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Complete Parishes List -->
        <div class="mt-16">
            <h2 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6 text-center">All Parishes of the Diocese of Mzuzu</h2>
            <div class="w-20 h-1 bg-[#0EA5E9] mx-auto rounded-full mb-8"></div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-[#1E3A5F] text-white">
                            <th class="px-4 py-3 text-left rounded-tl-lg">No.</th>
                            <th class="px-4 py-3 text-left">Parish / Pro-Parish</th>
                            <th class="px-4 py-3 text-left rounded-tr-lg">Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">1</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Peter's Cathedral Parish</td>
                            <td class="px-4 py-2 text-gray-500">Mzuzu</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">2</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Denis Parish</td>
                            <td class="px-4 py-2 text-gray-500">Rumphi</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">3</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. John's Parish</td>
                            <td class="px-4 py-2 text-gray-500">Mzambazi</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">4</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">Holy Cross Parish</td>
                            <td class="px-4 py-2 text-gray-500">Nkhamenya</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">5</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">Holy Family Parish</td>
                            <td class="px-4 py-2 text-gray-500">Bowe</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">6</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Theresa Parish</td>
                            <td class="px-4 py-2 text-gray-500">Katete</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">7</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Paul's Parish</td>
                            <td class="px-4 py-2 text-gray-500">Mzimba</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">8</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Augustine Parish</td>
                            <td class="px-4 py-2 text-gray-500">Mzimba District</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">9</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Joseph Parish</td>
                            <td class="px-4 py-2 text-gray-500">Nkhata Bay</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">10</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Thomas the Apostle Parish</td>
                            <td class="px-4 py-2 text-gray-500">Zolozolo, Mzuzu</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">11</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Bernadette Parish</td>
                            <td class="px-4 py-2 text-gray-500">Chibavi, Mzuzu</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">12</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Albert the Great Parish</td>
                            <td class="px-4 py-2 text-gray-500">Katoto–Mchengautuba, Mzuzu</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">13</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Cecilia Parish</td>
                            <td class="px-4 py-2 text-gray-500">Mpherembe</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">14</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Joseph Mukasa Parish</td>
                            <td class="px-4 py-2 text-gray-500">Hewe</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">15</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Mary's Parish</td>
                            <td class="px-4 py-2 text-gray-500">Kasitu</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">16</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">Utatu Utuba Parish</td>
                            <td class="px-4 py-2 text-gray-500">Mzimba</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">17</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Michael's Pro-Parish</td>
                            <td class="px-4 py-2 text-gray-500">Ekwendeni</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">18</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Padre Pio Parish</td>
                            <td class="px-4 py-2 text-gray-500">Mzimba District</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">19</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Alphonsus Rodriguez Pro-Parish</td>
                            <td class="px-4 py-2 text-gray-500">Masasa</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">20</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Francis de Sales Parish</td>
                            <td class="px-4 py-2 text-gray-500">Edingeni</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">21</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Monica Parish</td>
                            <td class="px-4 py-2 text-gray-500">Embangweni</td>
                        </tr>
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-500">22</td>
                            <td class="px-4 py-2 font-medium text-[#1E3A5F]">St. Mark Pro-Parish</td>
                            <td class="px-4 py-2 text-gray-500">Kanyika</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="text-center mt-6">
                <p class="text-sm text-gray-400 italic">"Go therefore and make disciples of all nations." — Matthew 28:19</p>
            </div>
            
            <!-- View All Parishes Button -->
            <div class="text-center mt-8">
                <a href="#" class="inline-flex items-center bg-[#0EA5E9] text-white px-8 py-3 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md gap-2">
                    <i class="fas fa-church mr-2"></i> View Parish Details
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