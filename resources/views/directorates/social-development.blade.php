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
                Social Development Commission
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Serving communities through holistic development and social transformation
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-lg">
                The Social Development Commission coordinates the Church's social services and development 
                programs across the Diocese. Through its departments, the Commission addresses the needs of 
                the most vulnerable, promotes human dignity, and builds self-reliant communities.
            </p>
        </div>
        
        <!-- Departments Grid -->
        <div class="space-y-10">
            
            <!-- Catholic Development Commission (CADECOM) -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-hands-helping text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Catholic Development Commission</h2>
                        <p class="text-sm text-gray-500">CADECOM</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Catholic Development Commission (CADECOM) is the social and development arm of the Catholic Church in Malawi. 
                    Within the Diocese of Mzuzu, CADECOM works to improve the quality of life of communities by promoting sustainable 
                    livelihoods, food security, disaster risk reduction, health, education, environmental conservation, and good governance.
                </p>
                <p class="text-gray-600 leading-relaxed mt-3">
                    Guided by Catholic Social Teaching, CADECOM partners with government, donors, and local communities to empower 
                    vulnerable people, build resilience, and promote integral human development through participatory and sustainable 
                    development programmes.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Sustainable Livelihoods</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Food Security</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Disaster Risk Reduction</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Environmental Conservation</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Good Governance</span>
                </div>
            </div>
            
            <!-- Catholic Commission for Justice and Peace (CCJP) -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-balance-scale text-[#1E3A5F] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Catholic Commission for Justice and Peace</h2>
                        <p class="text-sm text-gray-500">CCJP</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Catholic Commission for Justice and Peace (CCJP) promotes justice, peace, human rights, 
                    democratic governance, and social accountability in accordance with Catholic Social Teaching. 
                    The Commission empowers communities through civic education, conflict resolution, advocacy, and 
                    peacebuilding initiatives that uphold human dignity and the common good.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Justice</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Peace</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Human Rights</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Civic Education</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Conflict Resolution</span>
                    <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Peacebuilding</span>
                </div>
            </div>
            
            <!-- Catholic Health Commission -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-hospital-user text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Catholic Health Commission</h2>
                        <p class="text-sm text-gray-500">Health & Social Care</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Catholic Health Commission coordinates the Diocese's health ministry by promoting quality, 
                    accessible, and compassionate healthcare services. It supports Catholic health facilities, 
                    disease prevention, health education, maternal and child health, and community health programmes 
                    while witnessing to Christ's healing ministry.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Healthcare Services</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Disease Prevention</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Health Education</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Maternal & Child Health</span>
                    <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-3 py-1 rounded-full">Community Health</span>
                </div>
            </div>
            
            <!-- Catholic Education Commission -->
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-graduation-cap text-[#1E3A5F] text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold font-serif text-[#1E3A5F]">Catholic Education Commission</h2>
                        <p class="text-sm text-gray-500">Catholic Schools & Institutions</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    The Catholic Education Commission oversees the Diocese's education apostolate by promoting quality, 
                    holistic, and values-based education. It supports Catholic schools, teacher development, religious 
                    education, education policy implementation, and the formation of learners in academic excellence, 
                    moral integrity, and Christian values.
                </p>
                <div class="mt-4">
                    <h4 class="font-semibold text-[#1E3A5F] text-sm mb-2">Key Areas:</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Catholic Schools</span>
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Teacher Development</span>
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Religious Education</span>
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Education Policy</span>
                        <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-3 py-1 rounded-full">Moral Integrity</span>
                    </div>
                </div>
                
                <!-- School Application Forms Download -->
                <div class="mt-6 p-4 bg-white rounded-lg border border-gray-200">
                    <h5 class="font-semibold text-[#1E3A5F] text-sm mb-3">Download School Application Forms</h5>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="#" class="flex items-center gap-3 bg-gray-50 p-3 rounded-lg hover:shadow-md transition border border-gray-200">
                            <i class="fas fa-file-pdf text-red-500 text-lg"></i>
                            <span class="text-sm text-gray-700">Primary School Application Form</span>
                            <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 ml-auto">
                                <i class="fas fa-download"></i> Download
                            </span>
                        </a>
                        <a href="#" class="flex items-center gap-3 bg-gray-50 p-3 rounded-lg hover:shadow-md transition border border-gray-200">
                            <i class="fas fa-file-pdf text-red-500 text-lg"></i>
                            <span class="text-sm text-gray-700">Secondary School Application Form</span>
                            <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 ml-auto">
                                <i class="fas fa-download"></i> Download
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Safeguarding Office (STANDALONE) -->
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
            
        </div>
        
        <!-- Contact Section -->
        <div class="mt-16 bg-[#0EA5E9]/5 rounded-2xl p-8 md:p-10">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-4 text-center">Contact the Social Development Commission</h3>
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