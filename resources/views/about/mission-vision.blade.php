@extends('layouts.app')

@section('title', 'Mission & Vision - Catholic Diocese of Mzuzu')

@section('content')

<!-- Mission & Vision Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Hero Image Section -->
        <div class="mb-12 rounded-2xl overflow-hidden shadow-2xl">
            <img src="{{ asset('images/carousel/carousel2.jpg') }}" 
                 alt="Mission & Vision of Mzuzu Diocese" 
                 class="w-full h-64 md:h-[400px] object-cover">
        </div>
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Our Mission & Vision
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Guided by faith, we strive to build a community rooted in Christ and committed to service
            </p>
        </div>
        
        <!-- Mission Section -->
        <div class="mb-16 bg-[#0EA5E9]/5 rounded-2xl p-8 md:p-10 border-l-4 border-[#0EA5E9]">
            <h2 class="text-3xl font-bold font-serif text-[#1E3A5F] mb-4">Our Mission</h2>
            <p class="text-gray-600 leading-relaxed text-lg">
                The Catholic Diocese of Mzuzu is committed to proclaiming the Gospel of Jesus Christ, 
                nurturing the faith of the people, and promoting integral human development through 
                evangelization, education, healthcare, and social services. We strive to be a vibrant 
                community of faith that reaches out to all people, especially the poor and marginalized, 
                with love, compassion, and justice.
            </p>
        </div>
        
        <!-- Vision Section -->
        <div class="mb-16 bg-[#1E3A5F]/5 rounded-2xl p-8 md:p-10 border-l-4 border-[#1E3A5F]">
            <h2 class="text-3xl font-bold font-serif text-[#1E3A5F] mb-4">Our Vision</h2>
            <p class="text-gray-600 leading-relaxed text-lg">
                We envision a Diocese where every Catholic is empowered to live out their faith actively, 
                where parishes are vibrant centers of worship and community life, and where the Church 
                is a beacon of hope and transformation in northern Malawi. We aspire to build a society 
                grounded in the values of justice, peace, and love, where every person is treated with 
                dignity and respect.
            </p>
        </div>
        
        <!-- Core Values -->
        <div class="mt-16 bg-gray-50 rounded-2xl p-8 md:p-10">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6 text-center">Our Core Values</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-cross text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Faith</h4>
                    <p class="text-gray-500 text-sm mt-1">Rooted in the Gospel and the teachings of the Catholic Church</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-hand-holding-heart text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Service</h4>
                    <p class="text-gray-500 text-sm mt-1">Committed to serving God's people with love and compassion</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-balance-scale text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Justice</h4>
                    <p class="text-gray-500 text-sm mt-1">Promoting fairness, equality, and dignity for all people</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-graduation-cap text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Excellence</h4>
                    <p class="text-gray-500 text-sm mt-1">Striving for quality in education, healthcare, and all services</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-hands-helping text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Community</h4>
                    <p class="text-gray-500 text-sm mt-1">Building strong, inclusive, and supportive faith communities</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-leaf text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Stewardship</h4>
                    <p class="text-gray-500 text-sm mt-1">Caring for God's creation and using resources responsibly</p>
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