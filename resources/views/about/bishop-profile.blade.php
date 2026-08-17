@extends('layouts.app')

@section('title', "Bishop's Profile - Catholic Diocese of Mzuzu")

@section('content')

<!-- Bishop's Profile Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Bishop's Profile
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Meet the shepherds of the Catholic Diocese of Mzuzu
            </p>
        </div>
        
        <!-- Current Bishop -->
        <div class="mb-16">
            <div class="flex justify-center mb-6">
                <div class="w-48 h-48 rounded-lg overflow-hidden shadow-lg">
                    <img src="{{ asset('images/archbishop.png') }}" 
                         alt="Bishop Yohane Suzgo Nyirenda" 
                         class="w-full h-full object-cover"
                         onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'w-full h-full bg-[#0EA5E9] flex items-center justify-center text-4xl font-bold text-white\'>BN</div>'">
                </div>
            </div>
            <div class="text-center mb-6">
                <h2 class="text-3xl md:text-4xl font-bold font-serif text-[#1E3A5F]">
                    Rt Rev. Yohane Suzgo Nyirenda
                </h2>
                <p class="text-lg text-[#0EA5E9] font-semibold mt-2">Bishop of Mzuzu</p>
                <p class="text-sm text-gray-500 mt-1">Appointed: 1st April 2025 | Installed: 3rd May 2025</p>
            </div>
            
            <div class="bg-[#0EA5E9]/5 rounded-2xl p-8 border-l-4 border-[#0EA5E9]">
                <h3 class="text-xl font-bold font-serif text-[#1E3A5F] mb-3">Biography</h3>
                <p class="text-gray-600 leading-relaxed">
                    The Local Ordinary of the Diocese is His Lordship <strong>Yohane Suzgo Nyirenda</strong>, born on 
                    <strong>20th June 1976</strong> at Wozi in Mzimba District. He was ordained a priest on 
                    <strong>19th July 2008</strong> for the Catholic Diocese of Mzuzu by Rt. Rev. Joseph Mukasa Zuza.
                </p>
                <p class="text-gray-600 leading-relaxed mt-4">
                    As a priest he served in different roles and capacities such as parochial vicar, parish priest, 
                    member of the College of Consultors, member of the Diocesan Tribunal, Vocations Director and 
                    Rector of Christ the King Formation Centre (Rumphi) and later on of Katsina Formation Centre (Dedza).
                </p>
                <p class="text-gray-600 leading-relaxed mt-4">
                    On <strong>5th May 2023</strong>, Pope Francis appointed Monsignor Yohane S. Nyirenda as 
                    Auxiliary Bishop of Mzuzu Diocese (Titular Bishop of Catrum) and was ordained bishop on 
                    <strong>5th August 2023</strong>.
                </p>
                <p class="text-gray-600 leading-relaxed mt-4">
                    On <strong>1st April 2025</strong>, the Holy Father, Pope Francis appointed him Bishop of Mzuzu 
                    and was installed on <strong>3rd May 2025</strong> at Mzuzu Stadium (St. Peter's Cathedral Parish). 
                    He succeeded His Lordship John A. Ryan who retired on 1st April 2025.
                </p>
            </div>
        </div>
        
        <!-- Emeritus Bishop -->
        <div class="mb-16">
            <div class="flex justify-center mb-6">
                <div class="w-48 h-48 rounded-lg overflow-hidden shadow-lg bg-gray-200 flex items-center justify-center">
                    <span class="text-4xl font-bold text-gray-500">JR</span>
                </div>
            </div>
            <div class="text-center mb-6">
                <h2 class="text-3xl md:text-4xl font-bold font-serif text-[#1E3A5F]">
                    Rt Rev. John Alphonsus Ryan
                </h2>
                <p class="text-lg text-gray-500 font-semibold mt-2">Bishop Emeritus</p>
                <p class="text-sm text-gray-500 mt-1">Born: 27th February 1952 | Resigned: 1st April 2025</p>
            </div>
            
            <div class="bg-gray-50 rounded-2xl p-8 border-l-4 border-gray-400">
                <h3 class="text-xl font-bold font-serif text-[#1E3A5F] mb-3">Biography</h3>
                <p class="text-gray-600 leading-relaxed">
                    Bishop John Alphonsus Ryan, born <strong>27th February 1952</strong> at Tipperary, 
                    Archdiocese of Cashel-Emily in Ireland, is the Bishop Emeritus of Mzuzu Diocese.
                </p>
                <p class="text-gray-600 leading-relaxed mt-4">
                    He was ordained a priest of St. Patrick's Missionary Society on <strong>18th June 1978</strong> 
                    at Holy Cross Abbey, Tipperary, Archdiocese of Cashel-Emily in Ireland.
                </p>
                <p class="text-gray-600 leading-relaxed mt-4">
                    On <strong>26th April 2016</strong> he was appointed Bishop of Mzuzu and was consequently 
                    ordained bishop on <strong>27th August 2016</strong> at Mzuzu Stadium (St. Peter's Cathedral Parish).
                </p>
                <p class="text-gray-600 leading-relaxed mt-4">
                    He resigned as Bishop of Mzuzu on <strong>1st April 2025</strong>. He was appointed as 
                    Apostolic Administrator of Mzuzu Diocese until <strong>3rd May 2025</strong>.
                </p>
                <p class="text-gray-600 leading-relaxed mt-4">
                    He is the principal consecrator of Bishop Yohane Suzgo Nyirenda (2023) and 
                    Bishop Vincent Fredrick Mwakhwawa (2024).
                </p>
            </div>
        </div>
        
        <!-- Clergy Directorate -->
        <div class="mb-12">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6 text-center">Clergy Directorate</h3>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full mb-8"></div>
            
            <div class="grid md:grid-cols-2 gap-6">
                
                <!-- Vicar General -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center border-t-4 border-[#1E3A5F]">
                    <div class="w-20 h-20 rounded-full bg-[#1E3A5F]/10 flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-user text-[#1E3A5F] text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F] text-lg">Vicar General</h4>
                    <p class="text-gray-600">Very Rev Fr John Isaac Katumbi</p>
                </div>
                
                <!-- Judicial Vicar -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center border-t-4 border-[#0EA5E9]">
                    <div class="w-20 h-20 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-gavel text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F] text-lg">Judicial Vicar</h4>
                    <p class="text-gray-600">Rev Fr Daniel Chasowa Kamanga JCD</p>
                </div>
                
                <!-- Chancellor -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center border-t-4 border-[#1E3A5F]">
                    <div class="w-20 h-20 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-file-alt text-[#1E3A5F] text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F] text-lg">Chancellor</h4>
                    <p class="text-gray-600">Fr Philip Nkunika</p>
                </div>
                
                <!-- Pastoral Secretary -->
                <div class="bg-gray-50 rounded-2xl p-6 text-center border-t-4 border-[#0EA5E9]">
                    <div class="w-20 h-20 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-praying-hands text-[#0EA5E9] text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-[#1E3A5F] text-lg">Pastoral Secretary</h4>
                    <p class="text-gray-600">Rev Fr Raymond Mwale</p>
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