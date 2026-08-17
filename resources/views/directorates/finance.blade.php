@extends('layouts.app')

@section('title', 'Finance & Administration - Catholic Diocese of Mzuzu')

@section('content')

<!-- Finance & Administration Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Directorate of Finance, Investment & Administration
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Ensuring transparency, accountability, and efficient management of diocesan resources
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-base sm:text-lg">
                The Directorate of Finance, Investment & Administration provides financial stewardship, 
                administrative support, and resource management to ensure the effective and sustainable 
                operation of the Diocese.
            </p>
        </div>
        
        <!-- Offices Under the Directorate -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6">Offices Under the Directorate</h2>
            <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
            
            <div class="grid md:grid-cols-2 gap-4">
                
                <!-- Finance Office -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-coins text-[#0EA5E9]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Finance Office</h3>
                    </div>
                    <p class="text-sm text-gray-500">Responsible for budgeting, accounting, financial reporting, internal controls, and auditing.</p>
                    <p class="text-sm text-[#0EA5E9] mt-2"><i class="fas fa-envelope mr-2"></i>finance@mzuzudiocese.org</p>
                </div>
                
                <!-- Investment Office -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-chart-line text-[#1E3A5F]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Investment Office</h3>
                    </div>
                    <p class="text-sm text-gray-500">Oversees diocesan investments, income-generating projects, and resource mobilization to promote financial sustainability.</p>
                    <p class="text-sm text-[#0EA5E9] mt-2"><i class="fas fa-envelope mr-2"></i>investment@mzuzudiocese.org</p>
                </div>
                
                <!-- Administration Office -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-building text-[#0EA5E9]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Administration Office</h3>
                    </div>
                    <p class="text-sm text-gray-500">Coordinates the day-to-day administration of the diocesan secretariat, records management, and institutional support services.</p>
                    <p class="text-sm text-[#0EA5E9] mt-2"><i class="fas fa-envelope mr-2"></i>admin@mzuzudiocese.org</p>
                </div>
                
                <!-- Human Resource Office -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-[#1E3A5F]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Human Resource Office</h3>
                    </div>
                    <p class="text-sm text-gray-500">Manages recruitment, staff development, performance management, employee welfare, and personnel records.</p>
                    <p class="text-sm text-[#0EA5E9] mt-2"><i class="fas fa-envelope mr-2"></i>hr@mzuzudiocese.org</p>
                </div>
                
                <!-- Procurement and Stores Office -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-[#0EA5E9]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Procurement and Stores Office</h3>
                    </div>
                    <p class="text-sm text-gray-500">Coordinates procurement, inventory management, stores, and compliance with diocesan procurement policies.</p>
                </div>
                
                <!-- Estates and Property Management Office -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-home text-[#1E3A5F]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Estates and Property Management Office</h3>
                    </div>
                    <p class="text-sm text-gray-500">Oversees diocesan land, buildings, construction projects, maintenance, and asset management.</p>
                </div>
                
                <!-- ICT Office -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-laptop text-[#0EA5E9]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Information and Communication Technology Office</h3>
                    </div>
                    <p class="text-sm text-gray-500">Provides ICT infrastructure, systems administration, technical support, cybersecurity, and digital transformation services.</p>
                    <p class="text-sm text-[#0EA5E9] mt-2"><i class="fas fa-envelope mr-2"></i>ict@mzuzudiocese.org</p>
                </div>
                
                <!-- Internal Audit and Compliance Office -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-clipboard-check text-[#1E3A5F]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Internal Audit and Compliance Office</h3>
                    </div>
                    <p class="text-sm text-gray-500">Promotes accountability by reviewing financial systems, internal controls, risk management, and compliance with diocesan policies.</p>
                    <p class="text-sm text-[#0EA5E9] mt-2"><i class="fas fa-envelope mr-2"></i>audit.int@mzuzudiocese.org</p>
                </div>
                
                <!-- Projects and Resource Mobilisation Office -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-hand-holding-heart text-[#0EA5E9]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Projects and Resource Mobilisation Office</h3>
                    </div>
                    <p class="text-sm text-gray-500">Coordinates donor-funded projects, proposal development, grants management, partnerships, and monitoring of development programmes.</p>
                    <p class="text-sm text-[#0EA5E9] mt-2"><i class="fas fa-envelope mr-2"></i>resource.mob@mzuzudiocese.org</p>
                </div>
                
            </div>
        </div>
        
        <!-- Services Section -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6">Services</h2>
            <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
            
            <div class="grid md:grid-cols-2 gap-6">
                
                <!-- Safeguarding Office -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-red-500 hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-shield-alt text-red-600"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Safeguarding Office</h3>
                    </div>
                    <p class="text-sm text-gray-500">Protecting children and vulnerable adults within the Diocese.</p>
                    <p class="text-sm text-red-600 mt-2"><i class="fas fa-envelope mr-2"></i>safeguarding@mzuzudiocese.org</p>
                </div>
                
                <!-- Integrated Ecology Centre -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-green-500 hover:shadow-lg transition">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-leaf text-green-600"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Integrated Ecology Centre</h3>
                    </div>
                    <p class="text-sm text-gray-500 font-semibold">Caring for Our Common Home</p>
                    <p class="text-sm text-gray-500 mt-1">Promotes environmental stewardship and sustainable development in the spirit of Pope Francis' Laudato Si'. Working with parishes, schools, and local communities, the Centre encourages ecological conservation, climate resilience, and sustainable livelihoods while fostering care for God's creation.</p>
                    
                    <div class="mt-3">
                        <p class="text-sm font-semibold text-[#1E3A5F]">Focus Areas:</p>
                        <div class="flex flex-wrap gap-1 mt-1">
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Climate Change</span>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Tree Planting</span>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Sustainable Agriculture</span>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">WASH</span>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Renewable Energy</span>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Biodiversity</span>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Community Resilience</span>
                        </div>
                    </div>
                    
                    <div class="mt-3 p-3 bg-white rounded-lg border border-gray-200">
                        <p class="text-xs text-gray-500 italic">"The Lord God took the man and put him in the Garden of Eden to till it and keep it." — Genesis 2:15</p>
                    </div>
                    
                    <p class="text-sm text-green-600 mt-2"><i class="fas fa-envelope mr-2"></i>ecology@mzuzudiocese.org</p>
                </div>
                
            </div>
        </div>
        
        <!-- Directorate Contact -->
        <div class="mt-16 bg-[#0EA5E9]/5 rounded-2xl p-6 sm:p-8 md:p-10">
            <h3 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F] mb-4 text-center">Contact the Directorate</h3>
            <p class="text-gray-600 text-center text-sm sm:text-base mb-6">
                For inquiries about finance, procurement, or administrative matters, please contact the Directorate.
            </p>
            <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-4 sm:gap-6 text-xs sm:text-sm">
                <div class="flex items-center justify-center gap-2 text-gray-600">
                    <i class="fas fa-phone text-[#0EA5E9]"></i>
                    <span>+265 (0) 123 456 789</span>
                </div>
                <div class="flex items-center justify-center gap-2 text-gray-600">
                    <i class="fas fa-envelope text-[#0EA5E9]"></i>
                    <span>dfia@mzuzudiocese.org</span>
                </div>
                <div class="flex items-center justify-center gap-2 text-gray-600">
                    <i class="fas fa-map-marker-alt text-[#0EA5E9]"></i>
                    <span>Diocese of Mzuzu, P.O. Box 150, Mzuzu, Malawi</span>
                </div>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-10 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-[#0EA5E9] font-semibold hover:text-[#0284C7] transition text-sm sm:text-base">
                <i class="fas fa-arrow-left mr-2"></i> Back to Home
            </a>
        </div>
        
    </div>
</section>

@endsection