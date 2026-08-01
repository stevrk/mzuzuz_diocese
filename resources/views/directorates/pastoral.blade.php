@extends('layouts.app')

@section('title', 'Pastoral Directorate - Catholic Diocese of Mzuzu')

@section('content')

<!-- Pastoral Directorate Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Hero Image Section -->
        <div class="mb-12 rounded-2xl overflow-hidden shadow-2xl flex justify-center">
            <img src="{{ asset('images/carousel/carousel1.jpg') }}" 
                 alt="Pastoral Directorate - Diocese of Mzuzu" 
                 class="w-full max-w-md md:max-w-lg h-64 md:h-[400px] object-cover">
        </div>
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Pastoral Directorate
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Nurturing faith, forming disciples, and building vibrant faith communities
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-lg">
                The Pastoral Directorate coordinates the spiritual and pastoral ministries of the Diocese. 
                It focuses on forming disciples, nurturing vocations, and building vibrant faith communities 
                through various programs and services for children, youth, families, and religious.
            </p>
        </div>
        
        <!-- Pastoral Areas Grid -->
        <div class="space-y-10">
            
            <!-- 1. Children & Youth -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-child text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Children & Youth</h2>
                        <p class="text-sm text-gray-500">Forming the next generation of faithful disciples</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Children and Youth ministry nurtures the faith of young people through various programs 
                    and activities that foster spiritual growth, leadership development, and community engagement.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Holy Childhood Association</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Youth Services Department</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Leadership Formation</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Youth Retreats</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Youth Conferences</span>
                </div>
                <div class="mt-4 p-4 bg-white rounded-lg">
                    <p class="text-sm text-gray-600">
                        <span class="font-semibold text-[#1E3A5F]">Holy Childhood Association:</span> A global Catholic movement for children that promotes missionary spirit, prayer, and solidarity with children around the world.
                    </p>
                </div>
            </div>
            
            <!-- 2. Religious & Vocations Support -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-graduate text-[#1E3A5F] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Religious & Vocations Support</h2>
                        <p class="text-sm text-gray-500">Discerning and nurturing calls to religious life</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Vocations office supports individuals discerning their call to religious life and priesthood. 
                    It also serves as a liaison between the Diocese and various religious congregations, promoting 
                    vocations and fostering a culture of vocation awareness.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Vocations Office</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Religious Congregations Liaison</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Social Apostolate Emphasis</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Vocation Promotion</span>
                </div>
                <div class="mt-4 p-4 bg-white rounded-lg">
                    <p class="text-sm text-gray-600">
                        <span class="font-semibold text-[#1E3A5F]">Social Apostolate Emphasis:</span> Encouraging vocations to serve communities through education, healthcare, and social development.
                    </p>
                </div>
            </div>
            
            <!-- 3. Sunday School Programme -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-book-open text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Sunday School Programme</h2>
                        <p class="text-sm text-gray-500">Catechesis for children and young people</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Sunday School Programme provides catechetical instruction for children and young people, 
                    helping them grow in their faith through learning about Scripture, Catholic teachings, 
                    sacraments, and prayer. The program trains catechists and provides materials for parish-level 
                    Sunday school programs.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Catechesis</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Catechist Formation</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Sacramental Preparation</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Teaching Resources</span>
                </div>
            </div>
            
            <!-- 4. Seminary and Formation Programs -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-church text-[#1E3A5F] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Seminary & Formation Programs</h2>
                        <p class="text-sm text-gray-500">Preparing future priests and religious leaders</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Seminary and Formation programs provide theological, spiritual, and pastoral formation 
                    for men discerning the priesthood. The formation includes academic studies, spiritual direction, 
                    pastoral experience, and community life.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Priestly Formation</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Spiritual Direction</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Theological Studies</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Pastoral Training</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Diocesan Seminarians</span>
                </div>
                <div class="mt-4 p-4 bg-white rounded-lg">
                    <p class="text-sm text-gray-600">
                        <span class="font-semibold text-[#1E3A5F]">Formation Timeline:</span> Seminarians undergo a comprehensive formation program including philosophy, theology, and pastoral training before ordination to the priesthood.
                    </p>
                </div>
            </div>
            
            <!-- 5. Catholic Scouts Association -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-star text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Catholic Scouts Association</h2>
                        <p class="text-sm text-gray-500">Faith formation through scouting</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Catholic Scouts Association promotes the holistic development of young people through 
                    scouting principles integrated with Catholic values. It fosters leadership, community service, 
                    and faith formation through camping, outdoor activities, and community projects.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Scouting</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Leadership Training</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Community Service</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Faith Integration</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Outdoor Activities</span>
                </div>
            </div>
            
        </div>
        
        <!-- Contact Section -->
        <div class="mt-16 bg-[#0EA5E9]/5 rounded-2xl p-8 md:p-10">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-4 text-center">Contact the Pastoral Directorate</h3>
            <p class="text-gray-600 text-center mb-6">
                For inquiries about pastoral programs and services, please contact the Director of Pastoral Services.
            </p>
            <div class="flex flex-wrap justify-center gap-6 text-sm">
                <div class="flex items-center gap-2 text-gray-600">
                    <i class="fas fa-phone text-[#0EA5E9]"></i>
                    <span>+265 (0) 123 456 789</span>
                </div>
                <div class="flex items-center gap-2 text-gray-600">
                    <i class="fas fa-envelope text-[#0EA5E9]"></i>
                    <span>pastoral@mzuzudiocese.org</span>
                </div>
                <div class="flex items-center gap-2 text-gray-600">
                    <i class="fas fa-map-marker-alt text-[#0EA5E9]"></i>
                    <span>Diocese of Mzuzu, P.O. Box 150, Mzuzu, Malawi</span>
                </div>
            </div>
        </div>
        
        
        
    </div>
</section>

@endsection