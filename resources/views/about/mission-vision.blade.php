@extends('layouts.app')

@section('title', 'Mission & Vision - Catholic Diocese of Mzuzu')

@section('content')

<!-- Mission & Vision Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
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
        
        <!-- Vision Section -->
        <div class="mb-16 bg-[#1E3A5F]/5 rounded-2xl p-8 md:p-10 border-l-4 border-[#1E3A5F]">
            <h2 class="text-3xl font-bold font-serif text-[#1E3A5F] mb-4">Our Vision</h2>
            <p class="text-gray-600 leading-relaxed text-lg italic">
                "A thriving Catholic community witnessing Christ and transforming lives."
            </p>
        </div>
        
        <!-- Mission Section -->
        <div class="mb-16 bg-[#0EA5E9]/5 rounded-2xl p-8 md:p-10 border-l-4 border-[#0EA5E9]">
            <h2 class="text-3xl font-bold font-serif text-[#1E3A5F] mb-4">Our Mission</h2>
            <p class="text-gray-600 leading-relaxed text-lg">
                To evangelize, boldly proclaim the Gospel, empower, and serve communities through pastoral ministry and social development initiatives rooted in Christian values and local realities for good discipleship of Jesus Christ and stewardship of God's creation.
            </p>
            <p class="text-gray-600 leading-relaxed text-lg mt-4">
                The Diocese of Mzuzu is a united family of Christians.
            </p>
        </div>
        
        <!-- Diocesan Goal -->
        <div class="mb-16 bg-[#0EA5E9]/10 rounded-2xl p-8 md:p-10 border-l-4 border-[#0EA5E9]">
            <h2 class="text-3xl font-bold font-serif text-[#1E3A5F] mb-4">Diocesan Goal</h2>
            <p class="text-gray-600 leading-relaxed text-lg">
                To build a vibrant, self-sustaining, and mission-driven Diocese that promotes holistic evangelization, social transformation, and integral development of individuals, families and communities by <strong>December 2030</strong>.
            </p>
        </div>
        
        <!-- Core Values -->
        <div class="mt-16 bg-gray-50 rounded-2xl p-8 md:p-10">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6 text-center">Our Core Values</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-bible text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Pastoral & Evangelization</h4>
                    <p class="text-gray-500 text-sm mt-1">Commitment to Gospel teaching, Sacraments, and Church mission</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-user text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Respect for Human Dignity</h4>
                    <p class="text-gray-500 text-sm mt-1">Recognizing the inherent worth of every person, regardless of background or status</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-hand-holding-heart text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Stewardship & Accountability</h4>
                    <p class="text-gray-500 text-sm mt-1">Managing Church resources responsibly and stewardship of decisions and commitments for long-term mission growth</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-handshake text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Partnership & Collaboration</h4>
                    <p class="text-gray-500 text-sm mt-1">Working with parishes, communities, government, and stakeholders for lasting impact</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-users text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Inclusiveness & Equity</h4>
                    <p class="text-gray-500 text-sm mt-1">Empowering communities to take part in decisions and lead local solutions, promoting fairness, gender equality, and protection of vulnerable groups</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-heart text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Service & Compassion</h4>
                    <p class="text-gray-500 text-sm mt-1">Serving communities inspired by Christ's example with empathy, kindness, and a preferential option for the poor</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-briefcase text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Professionalism</h4>
                    <p class="text-gray-500 text-sm mt-1">Maintaining competence, discipline, and ethical practice</p>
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