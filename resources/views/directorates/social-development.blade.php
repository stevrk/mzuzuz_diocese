@extends('layouts.app')

@section('title', 'Social Development - Catholic Diocese of Mzuzu')

@section('content')

<!-- Social Development Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Hero Image Section -->
        <div class="mb-12 rounded-2xl overflow-hidden shadow-2xl flex justify-center">
            <img src="{{ asset('images/carousel/carousel3.jpg') }}" 
                 alt="Social Development - Diocese of Mzuzu" 
                 class="w-full max-w-md md:max-w-lg h-64 md:h-[400px] object-cover">
        </div>
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Directorate of Social Development
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Serving communities through holistic development and social transformation
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-lg">
                The Directorate of Social Development coordinates the Church's social services and development 
                programs across the Diocese. Through its departments, the Directorate addresses the needs of 
                the most vulnerable, promotes human dignity, and builds self-reliant communities.
            </p>
        </div>
        
        <!-- Departments Grid -->
        <div class="space-y-10">
            
            <!-- Department A: Catholic Development Department -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-hands-helping text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Catholic Development Department</h2>
                        <p class="text-sm text-gray-500">CDD</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Catholic Development Department focuses on poverty alleviation, women and youth empowerment, 
                    community development, and disaster response. The department works with communities to build 
                    sustainable livelihoods and strengthen local capacities.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Poverty Alleviation</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Women Empowerment</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Youth Empowerment</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Community Development</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Disaster Response</span>
                </div>
            </div>
            
            <!-- Department B: Catholic Department of Justice and Peace -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-balance-scale text-[#1E3A5F] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Catholic Department of Justice and Peace</h2>
                        <p class="text-sm text-gray-500">CCJP - Catholic Commission for Justice and Peace</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Justice and Peace Department promotes human rights, good governance, and gender justice. 
                    Through the Catholic Commission for Justice and Peace (CCJP), the department works on civic 
                    education, advocacy, and protecting the rights of the vulnerable.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">CCJP</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Human Rights</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Civic Education</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Gender Justice</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Governance</span>
                </div>
            </div>
            
            <!-- Department C: Catholic Health Department -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-hospital-user text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Catholic Health Department</h2>
                        <p class="text-sm text-gray-500">Health & Social Care</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Catholic Health Department oversees Catholic hospitals, clinics, and health programs. 
                    It focuses on mental health initiatives, WASH (Water, Sanitation, and Hygiene), HIV/AIDS 
                    programs, nursing institutions, and community health outreach.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Hospitals</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Mental Health</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">HIV/AIDS</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">WASH</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Nursing Institutions</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Community Outreach</span>
                </div>
            </div>
            
            <!-- Department D: Catholic Education Department -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-graduation-cap text-[#1E3A5F] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Catholic Education Department</h2>
                        <p class="text-sm text-gray-500">Catholic Schools & Institutions</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Catholic Education Department oversees Catholic schools, the Education Secretariat, 
                    scholarships, and skills development programs. It also manages Early Childhood Development 
                    (ECD) programmes and provides announcements and downloads for schools and institutions.
                </p>
                <div class="mt-4">
                    <h4 class="font-semibold text-[#1E3A5F] text-sm mb-2">Key Areas:</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Catholic Schools</span>
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Education Secretariat</span>
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Scholarships</span>
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Skills Development</span>
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">ECD Programmes</span>
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Downloads</span>
                    </div>
                </div>
            </div>
            
            <!-- Department E: Safeguarding Office (STANDALONE) -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-red-500 hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-shield-alt text-red-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Safeguarding Office</h2>
                        <p class="text-sm text-gray-500">Protecting Children & Vulnerable Adults</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Safeguarding Office is dedicated to creating safe environments within the Diocese. 
                    It promotes child protection policies, ensures the safety of vulnerable adults, and provides 
                    training and awareness programs across all diocesan institutions and parishes.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full">Child Protection</span>
                    <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full">Vulnerable Adults</span>
                    <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full">Safe Environment</span>
                    <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full">Training & Awareness</span>
                    <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full">Policy Implementation</span>
                </div>
            </div>
            
            <!-- Department F: Laudato Si -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-green-500 hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-leaf text-green-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Laudato Si</h2>
                        <p class="text-sm text-gray-500">Ecology & Environment</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Laudato Si department promotes care for our common home through environmental awareness, 
                    climate action, and sustainable development. It coordinates tree planting initiatives and 
                    manages the Mzuzu Diocese Model Training Centre for environmental education and sustainable 
                    farming practices.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">Laudato Si Initiatives</span>
                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">Climate Awareness</span>
                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">Tree Planting</span>
                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">Model Training Centre</span>
                    <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">Environmental Education</span>
                </div>
            </div>
            
        </div>
        
        <!-- Contact Section -->
        <div class="mt-16 bg-[#0EA5E9]/5 rounded-2xl p-8 md:p-10">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-4 text-center">Contact the Directorate</h3>
            <p class="text-gray-600 text-center mb-6">
                For inquiries about Social Development programs and services, please contact the Director of Social Services.
            </p>
            <div class="flex flex-wrap justify-center gap-6 text-sm">
                <div class="flex items-center gap-2 text-gray-600">
                    <i class="fas fa-phone text-[#0EA5E9]"></i>
                    <span>+265 (0) 123 456 789</span>
                </div>
                <div class="flex items-center gap-2 text-gray-600">
                    <i class="fas fa-envelope text-[#0EA5E9]"></i>
                    <span>socialdevelopment@mzuzudiocese.org</span>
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