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
        
        <!-- No Content Message -->
        <div class="bg-gray-50 rounded-2xl shadow-md p-12 text-center max-w-3xl mx-auto">
            <div class="text-6xl text-[#0EA5E9]/30 mb-4">
                <i class="fas fa-inbox"></i>
            </div>
            <h3 class="text-2xl font-bold text-[#1E3A5F] mb-3">No News or Announcements</h3>
            <p class="text-gray-500 text-lg mb-2">There are currently no news, announcements, or events at the moment.</p>
            <p class="text-gray-400 text-sm">Please check back later for updates from the Diocese of Mzuzu.</p>
            
            <!-- Optional: Add a subtle icon or decorative element -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex justify-center gap-4 text-gray-300">
                    <i class="fas fa-newspaper text-xl"></i>
                    <i class="fas fa-bullhorn text-xl"></i>
                    <i class="fas fa-calendar-alt text-xl"></i>
                </div>
            </div>
        </div>
        
    </div>
</section>

@endsection