@extends('layouts.app')

@section('title', 'History - Catholic Diocese of Mzuzu')

@section('content')

<!-- History Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Hero Image Section -->
        <div class="mb-12 rounded-2xl overflow-hidden shadow-2xl">
            <img src="{{ asset('images/about/history.jpg') }}" 
                 alt="History of Mzuzu Diocese" 
                 class="w-full h-64 md:h-[400px] object-cover">
        </div>
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                History of the Diocese
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Tracing the rich heritage and journey of faith in the Catholic Diocese of Mzuzu
            </p>
        </div>
        
        <!-- History Content -->
        <div class="prose prose-lg max-w-none">
            <p class="text-gray-600 leading-relaxed">
                The Catholic Diocese of Mzuzu was established in <strong>1978</strong>, separating from the Archdiocese of Lilongwe. 
                It was created to better serve the Catholic faithful in the northern region of Malawi, 
                bringing the Church closer to the people in this area.
            </p>
            
            <p class="text-gray-600 leading-relaxed mt-4">
                During the <strong>1980s</strong>, the Diocese experienced significant growth with the establishment of 
                new parishes, schools, and healthcare facilities. The Church became a cornerstone of 
                community development in northern Malawi, providing essential services and spiritual guidance 
                to the growing Catholic population.
            </p>
            
            <p class="text-gray-600 leading-relaxed mt-4">
                In the <strong>1990s</strong>, the Diocese focused on strengthening pastoral services, youth programs, and social outreach. 
                New ministries were established to address the changing needs of the community, and the Church 
                continued to grow in its mission of evangelization and service.
            </p>
            
            <p class="text-gray-600 leading-relaxed mt-4">
                The <strong>2000s</strong> brought expansion and modernization as the Diocese embraced new technologies 
                and expanded its outreach programs. Catholic education and healthcare services were strengthened, 
                and new partnerships were formed to support community development and social transformation.
            </p>
            
            <p class="text-gray-600 leading-relaxed mt-4">
                <strong>Today</strong>, the Diocese of Mzuzu continues to serve as a vibrant faith community, 
                with numerous parishes, schools, health centers, and social programs. 
                Under the leadership of Bishop Yohane Suzgo Nyirenda, the Diocese remains 
                committed to evangelization, education, and social transformation, walking together 
                in faith and service.
            </p>
        </div>
        
        <!-- Quick Facts -->
        <div class="mt-16 bg-gray-50 rounded-2xl p-8 md:p-10">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6 text-center">Quick Facts</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#0EA5E9]">1978</div>
                    <p class="text-gray-500 text-sm mt-1">Year Established</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#0EA5E9]">20+</div>
                    <p class="text-gray-500 text-sm mt-1">Parishes</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#0EA5E9]">3</div>
                    <p class="text-gray-500 text-sm mt-1">Deaneries</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#0EA5E9]">50+</div>
                    <p class="text-gray-500 text-sm mt-1">Schools & Health Centers</p>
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