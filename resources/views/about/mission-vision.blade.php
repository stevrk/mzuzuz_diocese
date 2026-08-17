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
                "To be a family of God's Kingdom transformed by the Gospel of Christ."
            </p>
        </div>
        
        <!-- Mission Section -->
        <div class="mb-16 bg-[#0EA5E9]/5 rounded-2xl p-8 md:p-10 border-l-4 border-[#0EA5E9]">
            <h2 class="text-3xl font-bold font-serif text-[#1E3A5F] mb-4">Our Mission</h2>
            <p class="text-gray-600 leading-relaxed text-lg">
                "The Diocese of Mzuzu is a united family of Christians whose mission is to proclaim the Gospel through pastoral care and socio-economic development so that people's lives are transformed to be good disciples of Jesus Christ and stewards of God's creation."
            </p>
        </div>
        
        <!-- Core Values -->
        <div class="mt-16 bg-gray-50 rounded-2xl p-8 md:p-10">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6 text-center">Our Core Values</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-user text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Dignity of the Human Person</h4>
                    <p class="text-gray-500 text-sm mt-1">Every person is created in the image and likeness of God and must be treated with respect, fairness, and dignity.</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-users text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Equity and Inclusiveness</h4>
                    <p class="text-gray-500 text-sm mt-1">Everyone should have the opportunity to participate in the life and mission of the Church without discrimination or exclusion.</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-clipboard-check text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Transparency and Accountability</h4>
                    <p class="text-gray-500 text-sm mt-1">The Diocese is committed to honesty, openness, integrity, and responsible stewardship in all its actions and use of resources.</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-heart text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Love and Compassion</h4>
                    <p class="text-gray-500 text-sm mt-1">The Diocese is called to show Christ's love by caring especially for the poor, vulnerable, and marginalized.</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-leaf text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Stewardship of God's Creation</h4>
                    <p class="text-gray-500 text-sm mt-1">The Diocese promotes responsible care for the environment and recognizes that all creation is God's gift entrusted to humanity.</p>
                </div>
                
                <div class="text-center p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-briefcase text-[#0EA5E9] text-xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F]">Dignity of Work and Rights of Workers</h4>
                    <p class="text-gray-500 text-sm mt-1">Work is sacred, and all workers deserve respect, fair treatment, safe working conditions, and recognition of their rights.</p>
                </div>
                
            </div>
        </div>
        
        
    </div>
</section>

@endsection