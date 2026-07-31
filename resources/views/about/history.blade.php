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
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-lg">
                The Catholic Diocese of Mzuzu has a rich history rooted in faith, service, and community development. 
                From its humble beginnings to its present role as a beacon of hope in northern Malawi, 
                the Diocese continues to grow and serve the people of God.
            </p>
        </div>
        
        <!-- Timeline / Key Events -->
        <div class="space-y-8">
            
            <!-- Event 1 -->
            <div class="flex flex-col md:flex-row gap-6 pb-8 border-b border-gray-100">
                <div class="md:w-1/4">
                    <div class="bg-[#0EA5E9]/10 text-[#0EA5E9] font-bold text-2xl px-4 py-2 rounded-lg inline-block">
                        1978
                    </div>
                </div>
                <div class="md:w-3/4">
                    <h3 class="text-xl font-bold text-[#1E3A5F] mb-2">Establishment of the Diocese</h3>
                    <p class="text-gray-600 leading-relaxed">
                        The Diocese of Mzuzu was established on [insert date], separating from the Archdiocese of Lilongwe. 
                        It was created to better serve the Catholic faithful in the northern region of Malawi.
                    </p>
                </div>
            </div>
            
            <!-- Event 2 -->
            <div class="flex flex-col md:flex-row gap-6 pb-8 border-b border-gray-100">
                <div class="md:w-1/4">
                    <div class="bg-[#0EA5E9]/10 text-[#0EA5E9] font-bold text-2xl px-4 py-2 rounded-lg inline-block">
                        1980s
                    </div>
                </div>
                <div class="md:w-3/4">
                    <h3 class="text-xl font-bold text-[#1E3A5F] mb-2">Growth and Development</h3>
                    <p class="text-gray-600 leading-relaxed">
                        During this decade, the Diocese experienced significant growth with the establishment of 
                        new parishes, schools, and healthcare facilities. The Church became a cornerstone of 
                        community development in northern Malawi.
                    </p>
                </div>
            </div>
            
            <!-- Event 3 -->
            <div class="flex flex-col md:flex-row gap-6 pb-8 border-b border-gray-100">
                <div class="md:w-1/4">
                    <div class="bg-[#0EA5E9]/10 text-[#0EA5E9] font-bold text-2xl px-4 py-2 rounded-lg inline-block">
                        1990s
                    </div>
                </div>
                <div class="md:w-3/4">
                    <h3 class="text-xl font-bold text-[#1E3A5F] mb-2">Strengthening Pastoral Services</h3>
                    <p class="text-gray-600 leading-relaxed">
                        The Diocese focused on strengthening pastoral services, youth programs, and social outreach. 
                        New ministries were established to address the changing needs of the community.
                    </p>
                </div>
            </div>
            
            <!-- Event 4 -->
            <div class="flex flex-col md:flex-row gap-6 pb-8 border-b border-gray-100">
                <div class="md:w-1/4">
                    <div class="bg-[#0EA5E9]/10 text-[#0EA5E9] font-bold text-2xl px-4 py-2 rounded-lg inline-block">
                        2000s
                    </div>
                </div>
                <div class="md:w-3/4">
                    <h3 class="text-xl font-bold text-[#1E3A5F] mb-2">Expansion and Modernization</h3>
                    <p class="text-gray-600 leading-relaxed">
                        The Diocese embraced new technologies and expanded its outreach programs. 
                        Catholic education and healthcare services were strengthened, and new partnerships 
                        were formed to support community development.
                    </p>
                </div>
            </div>
            
            <!-- Event 5 -->
            <div class="flex flex-col md:flex-row gap-6">
                <div class="md:w-1/4">
                    <div class="bg-[#0EA5E9]/10 text-[#0EA5E9] font-bold text-2xl px-4 py-2 rounded-lg inline-block">
                        Present
                    </div>
                </div>
                <div class="md:w-3/4">
                    <h3 class="text-xl font-bold text-[#1E3A5F] mb-2">A Vibrant Faith Community</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Today, the Diocese of Mzuzu continues to serve as a vibrant faith community, 
                        with numerous parishes, schools, health centers, and social programs. 
                        Under the leadership of Bishop Yohane Suzgo Nyirenda, the Diocese remains 
                        committed to evangelization, education, and social transformation.
                    </p>
                </div>
            </div>
            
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