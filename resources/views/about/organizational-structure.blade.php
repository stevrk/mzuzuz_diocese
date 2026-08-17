@extends('layouts.app')

@section('title', 'Diocesan Curia - Catholic Diocese of Mzuzu')

@section('content')

<!-- Diocesan Curia Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Diocesan Curia
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                The leadership and administrative framework of the Diocese of Mzuzu
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12 text-center">
            <p class="text-gray-600 leading-relaxed text-lg max-w-3xl mx-auto">
                The Diocese of Mzuzu is organized to effectively serve the faithful and carry out its mission 
                of evangelization, education, healthcare, and social development. The Diocesan Curia ensures 
                efficient administration, pastoral care, and community outreach across all parishes and institutions.
            </p>
        </div>
        
        <!-- Bishop -->
        <div class="mb-8">
            <div class="bg-[#0EA5E9] text-white rounded-2xl p-6 shadow-lg max-w-2xl mx-auto text-center">
                <div class="w-48 h-48 rounded-lg mx-auto flex-shrink-0 overflow-hidden bg-white/30 flex items-center justify-center mb-4">
                    <img src="{{ asset('images/curia/bishop-nyirenda.jpg') }}" 
                         alt="Bishop Yohane Suzgo Nyirenda"
                         class="w-full h-full object-cover"
                         onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-5xl font-bold text-white\'>BN</span>'">
                </div>
                <h3 class="text-sm font-semibold text-white/80">Bishop</h3>
                <p class="text-xl font-bold">Most Rev. Yohane Suzgo Nyirenda</p>
                <p class="text-sm text-white/80">Head of the Diocese</p>
            </div>
        </div>
        
        <!-- Vicar General -->
        <div class="mb-8">
            <div class="bg-[#1E3A5F] text-white rounded-2xl p-6 shadow-lg max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="w-48 h-48 rounded-lg mx-auto flex-shrink-0 overflow-hidden bg-white/20 flex items-center justify-center mb-4">
                        <img src="{{ asset('images/curia/vicar general.jpeg') }}" 
                             alt="Fr John Isaac Katumbi"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-5xl font-bold text-white\'>JK</span>'">
                    </div>
                    <h3 class="text-sm font-semibold text-white/80">Vicar General</h3>
                    <p class="text-xl font-bold">Very. Rev. Fr John Isaac Katumbi DP.</p>
                </div>
                <ul class="mt-4 text-sm text-white/80 space-y-1 list-disc list-inside text-left max-w-xl mx-auto">
                    <li>Assisting the Bishop in the governance of the diocese</li>
                    <li>Coordinating the administration of the diocesan curia</li>
                    <li>Overseeing the implementation of diocesan policies and pastoral programs</li>
                    <li>Supervising diocesan offices, departments, and institutions</li>
                    <li>Supporting and coordinating the ministry of clergy</li>
                    <li>Ensuring compliance with canon law and diocesan regulations</li>
                    <li>Representing the Bishop in delegated administrative matters</li>
                    <li>Promoting effective pastoral and administrative leadership</li>
                </ul>
            </div>
        </div>
        
        <!-- Judicial Vicar -->
        <div class="mb-8">
            <div class="bg-gray-800 text-white rounded-2xl p-6 shadow-lg max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="w-48 h-48 rounded-lg mx-auto flex-shrink-0 overflow-hidden bg-white/20 flex items-center justify-center mb-4">
                        <img src="{{ asset('images/curia/judicial vicar.jpeg') }}" 
                             alt="Fr Daniel Chasowa Kamanga"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-5xl font-bold text-white\'>DK</span>'">
                    </div>
                    <h3 class="text-sm font-semibold text-white/80">Judicial Vicar</h3>
                    <p class="text-xl font-bold">Rev. Fr Daniel Chasowa Kamanga, JCD</p>
                </div>
                <ul class="mt-4 text-sm text-white/80 space-y-1 list-disc list-inside text-left max-w-xl mx-auto">
                    <li>Heads the Diocesan Ecclesiastical Tribunal</li>
                    <li>Administers justice in accordance with canon law</li>
                    <li>Oversees the hearing and judgment of canonical cases, especially marriage nullity cases</li>
                    <li>Supervises and coordinates the work of tribunal personnel</li>
                    <li>Ensures the fair and timely administration of justice</li>
                    <li>Advises the Bishop on canonical and judicial matters</li>
                    <li>Safeguards the rights of the faithful in judicial processes</li>
                    <li>Promotes the correct application of canon law within the Diocese</li>
                </ul>
            </div>
        </div>
        
        <!-- Chancellor -->
        <div class="mb-8">
            <div class="bg-[#0EA5E9]/10 border border-[#0EA5E9]/30 rounded-2xl p-6 shadow-lg max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="w-48 h-48 rounded-lg mx-auto flex-shrink-0 overflow-hidden bg-[#0EA5E9]/20 flex items-center justify-center mb-4">
                        <img src="{{ asset('images/curia/chancellor.jpg') }}" 
                             alt="Fr Philip Nkunika"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-5xl font-bold text-[#1E3A5F]\'>PN</span>'">
                    </div>
                    <h3 class="text-sm font-semibold text-[#0EA5E9]">Chancellor</h3>
                    <p class="text-xl font-bold text-[#1E3A5F]">Rev. Fr. Philip Nkunika DP</p>
                </div>
                <ul class="mt-4 text-sm text-gray-600 space-y-1 list-disc list-inside text-left max-w-xl mx-auto">
                    <li>Oversees the administration of the diocesan chancery</li>
                    <li>Maintains and safeguards official diocesan records and archives</li>
                    <li>Prepares, authenticates, and preserves official Church documents</li>
                    <li>Ensures the proper documentation of diocesan acts and decrees</li>
                    <li>Coordinates official diocesan correspondence</li>
                    <li>Certifies and issues official ecclesiastical documents</li>
                    <li>Ensures compliance with canon law regarding diocesan records</li>
                    <li>Supports the Bishop in the administration of the Diocese</li>
                </ul>
            </div>
        </div>
        
        <!-- Director of Social Services -->
        <div class="mb-8">
            <div class="bg-[#1E3A5F]/5 border-l-4 border-[#1E3A5F] rounded-2xl p-6 shadow-lg max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="w-48 h-48 rounded-lg mx-auto flex-shrink-0 overflow-hidden bg-[#1E3A5F]/10 flex items-center justify-center mb-4">
                        <img src="{{ asset('images/curia/director-social-services.jpg') }}" 
                             alt="Director of Social Services"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-5xl font-bold text-[#1E3A5F]\'>DS</span>'">
                    </div>
                    <h3 class="text-sm font-semibold text-[#1E3A5F]">Director of Social Services</h3>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed text-center max-w-xl mx-auto mt-2">
                    The directorate of social services is the aid and development agency of the Catholic Diocese of Mzuzu. 
                    It is an ordered service to the community and is inspired by Gospel values and the Catholic Social 
                    Teachings, to respond to disasters, promote integral human development and advocate on the causes 
                    of poverty and conflict.
                </p>
                <p class="text-sm text-gray-500 mt-2 font-semibold text-center">Departments: Education, Health, Development, Justice and Peace</p>
            </div>
        </div>
        
        <!-- Director of Finance and Administration -->
        <div class="mb-8">
            <div class="bg-[#0EA5E9]/5 border-l-4 border-[#0EA5E9] rounded-2xl p-6 shadow-lg max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="w-48 h-48 rounded-lg mx-auto flex-shrink-0 overflow-hidden bg-[#0EA5E9]/10 flex items-center justify-center mb-4">
                        <img src="{{ asset('images/curia/director-finance.jpg') }}" 
                             alt="Director of Finance"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-5xl font-bold text-[#0EA5E9]\'>FA</span>'">
                    </div>
                    <h3 class="text-sm font-semibold text-[#0EA5E9]">Director of Finance and Administration</h3>
                </div>
                <ul class="mt-4 text-sm text-gray-600 space-y-1 list-disc list-inside text-left max-w-xl mx-auto">
                    <li>Provides strategic leadership for the Diocese's financial and administrative operations</li>
                    <li>Oversees budgeting, accounting, and financial reporting</li>
                    <li>Ensures prudent stewardship of diocesan resources and assets</li>
                    <li>Supervises procurement, contracts, and asset management</li>
                    <li>Develops and implements financial and administrative policies</li>
                    <li>Ensures compliance with Church regulations and financial standards</li>
                    <li>Supports the Finance Council and advises the Bishop on financial matters</li>
                    <li>Oversees human resources, administration, and operational services</li>
                    <li>Promotes transparency, accountability, and efficiency in diocesan administration</li>
                    <li>Coordinates the work of finance, procurement, and administrative departments</li>
                </ul>
            </div>
        </div>
        
        <!-- Pastoral Coordinator -->
        <div class="mb-8">
            <div class="bg-[#1E3A5F]/5 border-l-4 border-[#1E3A5F] rounded-2xl p-6 shadow-lg max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="w-48 h-48 rounded-lg mx-auto flex-shrink-0 overflow-hidden bg-[#1E3A5F]/10 flex items-center justify-center mb-4">
                        <img src="{{ asset('images/curia/patoral director.jpeg') }}" 
                             alt="Fr Raymond Mwale"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-5xl font-bold text-[#1E3A5F]\'>RM</span>'">
                    </div>
                    <h3 class="text-sm font-semibold text-[#1E3A5F]">Pastoral Coordinator</h3>
                    <p class="text-xl font-bold text-[#1E3A5F]">Rev Fr Raymond Mwale</p>
                </div>
                <ul class="mt-4 text-sm text-gray-600 space-y-1 list-disc list-inside text-left max-w-xl mx-auto">
                    <li>Coordinates the pastoral activities and programmes of the Diocese</li>
                    <li>Assists the Bishop in planning and implementing the diocesan pastoral vision</li>
                    <li>Promotes evangelization, faith formation, and pastoral outreach</li>
                    <li>Coordinates the work of diocesan pastoral departments, commissions, and ministries</li>
                    <li>Supports parishes and pastoral agents in carrying out their mission</li>
                    <li>Organizes diocesan pastoral meetings, workshops, and events</li>
                    <li>Encourages collaboration among clergy, religious, and lay faithful</li>
                    <li>Monitors and evaluates the implementation of pastoral programmes</li>
                    <li>Promotes unity and effective communication across the Diocese</li>
                    <li>Advises the Bishop on pastoral priorities and initiatives</li>
                </ul>
            </div>
        </div>
        
        <!-- Legal Department -->
        <div class="mb-8">
            <div class="bg-gray-50 border-l-4 border-gray-600 rounded-2xl p-6 shadow-lg max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="w-48 h-48 rounded-lg mx-auto flex-shrink-0 overflow-hidden bg-gray-200 flex items-center justify-center mb-4">
                        <img src="{{ asset('images/curia/legal councel.jpeg') }}" 
                             alt="Counsel Wapona Kita"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'text-5xl font-bold text-gray-600\'>WK</span>'">
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600">Legal Department</h3>
                    <p class="text-xl font-bold text-[#1E3A5F]">Counsel Wapona Kita</p>
                </div>
                <ul class="mt-4 text-sm text-gray-600 space-y-1 list-disc list-inside text-left max-w-xl mx-auto">
                    <li>Provides legal advice to the Diocese, parishes, institutions, religious congregations, and the faithful</li>
                    <li>Drafts and reviews commercial, employment, and other legal contracts</li>
                    <li>Ensures legal compliance in diocesan operations and agreements</li>
                    <li>Offers legal guidance on matters arising from the day-to-day activities of the Diocese</li>
                    <li>Liaises with the Diocese's panel of advocates on legal matters</li>
                    <li>Coordinates legal representation and supports the resolution of legal issues involving the Diocese</li>
                </ul>
            </div>
        </div>
        
       
        
    </div>
</section>

@endsection