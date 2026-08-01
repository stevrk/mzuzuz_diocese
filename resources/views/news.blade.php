@extends('layouts.app')

@section('title', 'News & Announcements - Catholic Diocese of Mzuzu')

@section('content')

<!-- News & Announcements Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-6xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                News & Announcements
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Stay updated with the latest news and announcements from the Diocese of Mzuzu
            </p>
        </div>
        
        
        
        <!-- Two Column Layout: Announcements List (Left) + News Cards (Right) -->
        <div class="grid lg:grid-cols-3 gap-8">
            
            <!-- Left Column: Announcements List -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-2xl p-6 sticky top-24">
                    <div class="flex items-center gap-2 border-b border-gray-200 pb-4 mb-4">
                        <i class="fas fa-bullhorn text-[#0EA5E9] text-xl"></i>
                        <h3 class="font-bold text-xl text-[#1E3A5F]">Announcements</h3>
                        <span class="bg-[#0EA5E9] text-white text-xs px-2 py-1 rounded-full ml-auto">New</span>
                    </div>
                    
                    <div class="space-y-4">
                        <!-- Announcement 1 -->
                        <div class="announcement-item pb-4 border-b border-gray-100 hover:bg-white p-2 rounded-lg transition cursor-pointer">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">Joyful Baptism Ceremony at St. Peter's</p>
                                <p class="text-xs text-gray-400 mt-1">March 5, 2026</p>
                                <p class="text-xs text-gray-500 mt-1">Over 50 children received the Sacrament of Baptism at St. Peter's Cathedral.</p>
                            </div>
                        </div>
                        
                        <!-- Announcement 2 -->
                        <div class="announcement-item pb-4 border-b border-gray-100 hover:bg-white p-2 rounded-lg transition cursor-pointer">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">New Parish Priest Appointment</p>
                                <p class="text-xs text-gray-400 mt-1">February 20, 2026</p>
                                <p class="text-xs text-gray-500 mt-1">Father Michael Gondwe appointed as new Parish Priest at St. Peter's Cathedral.</p>
                            </div>
                        </div>
                        
                        <!-- Announcement 3 -->
                        <div class="announcement-item pb-4 border-b border-gray-100 hover:bg-white p-2 rounded-lg transition cursor-pointer">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">Lenten Charity Drive Launched</p>
                                <p class="text-xs text-gray-400 mt-1">February 10, 2026</p>
                                <p class="text-xs text-gray-500 mt-1">Annual Lenten charity drive launched to support the needy and vulnerable.</p>
                            </div>
                        </div>
                        
                        <!-- Announcement 4 -->
                        <div class="announcement-item pb-4 border-b border-gray-100 hover:bg-white p-2 rounded-lg transition cursor-pointer">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">Sunday Mass Schedule Updated</p>
                                <p class="text-xs text-gray-400 mt-1">January 25, 2026</p>
                                <p class="text-xs text-gray-500 mt-1">New Mass times effective February 1st across all parishes.</p>
                            </div>
                        </div>
                        
                        <!-- Announcement 5 -->
                        <div class="announcement-item pb-4 border-b border-gray-100 hover:bg-white p-2 rounded-lg transition cursor-pointer">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">Diocesan Synod Announcement</p>
                                <p class="text-xs text-gray-400 mt-1">January 15, 2026</p>
                                <p class="text-xs text-gray-500 mt-1">The Diocesan Synod will convene in June 2026. All parishes invited to participate.</p>
                            </div>
                        </div>
                        
                        <!-- Announcement 6 -->
                        <div class="announcement-item hover:bg-white p-2 rounded-lg transition cursor-pointer">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">New Health Centre Opening</p>
                                <p class="text-xs text-gray-400 mt-1">January 10, 2026</p>
                                <p class="text-xs text-gray-500 mt-1">St. Joseph's Health Centre to officially open in March 2026.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- View All Announcements Button -->
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <a href="#" class="block text-center text-[#0EA5E9] font-semibold text-sm hover:underline">
                            View All Announcements <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: News Cards (Takes 2/3 of space) -->
            <div class="lg:col-span-2">
                <div class="grid md:grid-cols-2 gap-6">
                    
                    <!-- News Card 1 -->
                    <div class="news-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                        <div class="relative overflow-hidden h-48">
                            <img src="{{ asset('images/news/news2.jpg') }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                 alt="News">
                            <div class="absolute top-4 left-4 bg-[#0EA5E9] text-white text-xs font-bold px-3 py-1 rounded-full">
                                News
                            </div>
                        </div>
                        <div class="p-5">
                            <span class="text-[#0EA5E9] text-xs font-semibold">March 10, 2026</span>
                            <h3 class="font-bold text-lg text-[#1E3A5F] mt-2 group-hover:text-[#0EA5E9] transition">
                                New Pastoral Centre Officially Opens
                            </h3>
                            <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                                The Archbishop officially inaugurated the new Pastoral Centre, a modern facility dedicated to retreats and formation programs.
                            </p>
                            <a href="#" class="inline-flex items-center mt-3 text-[#0EA5E9] font-semibold text-sm hover:gap-2 transition-all gap-1">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    
                    <!-- News Card 2 -->
                    <div class="news-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                        <div class="relative overflow-hidden h-48">
                            <img src="{{ asset('images/carousel/carousel2.jpg') }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                 alt="News">
                            <div class="absolute top-4 left-4 bg-[#0EA5E9] text-white text-xs font-bold px-3 py-1 rounded-full">
                                News
                            </div>
                        </div>
                        <div class="p-5">
                            <span class="text-[#0EA5E9] text-xs font-semibold">February 28, 2026</span>
                            <h3 class="font-bold text-lg text-[#1E3A5F] mt-2 group-hover:text-[#0EA5E9] transition">
                                Laudato Si' Week Celebrations
                            </h3>
                            <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                                Over 10,000 trees were planted across the diocese to care for our common home during Laudato Si' Week.
                            </p>
                            <a href="#" class="inline-flex items-center mt-3 text-[#0EA5E9] font-semibold text-sm hover:gap-2 transition-all gap-1">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    
                    <!-- News Card 3 -->
                    <div class="news-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                        <div class="relative overflow-hidden h-48">
                            <img src="{{ asset('images/carousel/carousel3.jpg') }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                 alt="News">
                            <div class="absolute top-4 left-4 bg-[#0EA5E9] text-white text-xs font-bold px-3 py-1 rounded-full">
                                News
                            </div>
                        </div>
                        <div class="p-5">
                            <span class="text-[#0EA5E9] text-xs font-semibold">February 15, 2026</span>
                            <h3 class="font-bold text-lg text-[#1E3A5F] mt-2 group-hover:text-[#0EA5E9] transition">
                                Catholic Education Week Celebrations
                            </h3>
                            <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                                Catholic schools across the diocese celebrated Education Week with various activities and events.
                            </p>
                            <a href="#" class="inline-flex items-center mt-3 text-[#0EA5E9] font-semibold text-sm hover:gap-2 transition-all gap-1">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    
                    <!-- News Card 4 -->
                    <div class="news-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                        <div class="relative overflow-hidden h-48">
                            <img src="{{ asset('images/news/news3.jpg') }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                 alt="News">
                            <div class="absolute top-4 left-4 bg-[#0EA5E9] text-white text-xs font-bold px-3 py-1 rounded-full">
                                News
                            </div>
                        </div>
                        <div class="p-5">
                            <span class="text-[#0EA5E9] text-xs font-semibold">February 8, 2026</span>
                            <h3 class="font-bold text-lg text-[#1E3A5F] mt-2 group-hover:text-[#0EA5E9] transition">
                                Youth Leadership Camp 2026
                            </h3>
                            <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                                The annual Youth Leadership Camp brought together young leaders from all parishes for a week of formation and fellowship.
                            </p>
                            <a href="#" class="inline-flex items-center mt-3 text-[#0EA5E9] font-semibold text-sm hover:gap-2 transition-all gap-1">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    
                </div>
                
                <!-- View All News Button -->
                <div class="text-center mt-8">
                    <a href="#" class="inline-flex items-center bg-[#0EA5E9] text-white px-8 py-3 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md gap-2 text-sm">
                        View All News <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
        </div>
        
       
    </div>
</section>

@endsection