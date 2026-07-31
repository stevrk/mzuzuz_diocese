@extends('layouts.app')

@section('title', "Bishop's Profile - Catholic Diocese of Mzuzu")

@section('content')

<!-- Bishop's Profile Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Bishop's Image -->
        <div class="mb-12 rounded-2xl overflow-hidden shadow-2xl flex justify-center">
            <img src="{{ asset('images/archbishop.png') }}" 
                alt="Bishop Yohane Suzgo Nyirenda" 
                class="w-full max-w-md md:max-w-lg h-64 md:h-[400px] object-cover object-top">
        </div>
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Bishop's Profile
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Meet the shepherd of the Catholic Diocese of Mzuzu
            </p>
        </div>
        
        <!-- Bishop's Name & Title -->
        <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-bold font-serif text-[#1E3A5F]">
                Most Rev. Yohane Suzgo Nyirenda
            </h2>
            <p class="text-lg text-[#0EA5E9] font-semibold mt-2">Bishop of Mzuzu</p>
        </div>
        
        <!-- Biography -->
        <div class="mb-12">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-4">Biography</h3>
            <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
            
            <div class="space-y-4 text-gray-600 leading-relaxed">
                <p>
                    Most Rev. Yohane Suzgo Nyirenda is the Bishop of the Catholic Diocese of Mzuzu. 
                    He was appointed [insert date of appointment] and was ordained as Bishop on [insert date].
                </p>
                <p>
                    [Insert detailed biography here: Early life, education, priestly ordination, previous assignments, 
                    and journey to becoming Bishop of Mzuzu]
                </p>
                <p>
                    Bishop Nyirenda is known for his commitment to [insert key characteristics: pastoral care, 
                    social justice, youth empowerment, education, etc.]. He is a dedicated shepherd who leads 
                    with humility, wisdom, and a deep love for God's people.
                </p>
            </div>
        </div>
        
        <!-- Pastoral Priorities -->
        <div class="mb-12">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-4">Pastoral Priorities</h3>
            <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
            <p class="text-gray-600 leading-relaxed mb-8">
                Under the leadership of Bishop Nyirenda, the Diocese of Mzuzu has identified several pastoral 
                priorities that guide its mission and ministry:
            </p>
            
            <div class="grid md:grid-cols-2 gap-6">
                
                <!-- Priority 1 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition border-l-4 border-[#0EA5E9]">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-praying-hands text-[#0EA5E9]"></i>
                        </div>
                        <h4 class="font-bold text-[#1E3A5F]">Evangelization</h4>
                    </div>
                    <p class="text-gray-500 text-sm">
                        Strengthening the proclamation of the Gospel through preaching, catechesis, 
                        and the witness of Christian life. Renewing the Church's commitment to spreading 
                        the Good News to all people.
                    </p>
                </div>
                
                <!-- Priority 2 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition border-l-4 border-[#1E3A5F]">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-[#1E3A5F]"></i>
                        </div>
                        <h4 class="font-bold text-[#1E3A5F]">Youth Empowerment</h4>
                    </div>
                    <p class="text-gray-500 text-sm">
                        Investing in the youth of the Diocese through education, leadership formation, 
                        and faith development. Creating opportunities for young people to grow as disciples 
                        and leaders in the Church.
                    </p>
                </div>
                
                <!-- Priority 3 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition border-l-4 border-[#0EA5E9]">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-hand-holding-heart text-[#0EA5E9]"></i>
                        </div>
                        <h4 class="font-bold text-[#1E3A5F]">Social Outreach</h4>
                    </div>
                    <p class="text-gray-500 text-sm">
                        Serving the poor, marginalized, and vulnerable through healthcare, education, 
                        and community development programs. Living the Gospel through acts of charity and justice.
                    </p>
                </div>
                
                <!-- Priority 4 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition border-l-4 border-[#1E3A5F]">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-church text-[#1E3A5F]"></i>
                        </div>
                        <h4 class="font-bold text-[#1E3A5F]">Parish Renewal</h4>
                    </div>
                    <p class="text-gray-500 text-sm">
                        Strengthening parish communities as centers of worship, fellowship, and service. 
                        Supporting parish priests and lay leaders in their pastoral ministry.
                    </p>
                </div>
                
                <!-- Priority 5 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition border-l-4 border-[#0EA5E9]">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-[#0EA5E9]"></i>
                        </div>
                        <h4 class="font-bold text-[#1E3A5F]">Catholic Education</h4>
                    </div>
                    <p class="text-gray-500 text-sm">
                        Promoting quality Catholic education that integrates faith and learning. 
                        Supporting schools, colleges, and formation programs that nurture the whole person.
                    </p>
                </div>
                
                <!-- Priority 6 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-lg transition border-l-4 border-[#1E3A5F]">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-leaf text-[#1E3A5F]"></i>
                        </div>
                        <h4 class="font-bold text-[#1E3A5F]">Care for Creation</h4>
                    </div>
                    <p class="text-gray-500 text-sm">
                        Responding to the call of Pope Francis in Laudato Si' to care for our common home. 
                        Promoting environmental stewardship and sustainable development.
                    </p>
                </div>
                
            </div>
        </div>
        
        <!-- Quote Section -->
        <div class="mt-16 bg-[#0EA5E9]/5 rounded-2xl p-8 md:p-10 border-l-4 border-[#0EA5E9]">
            <div class="flex items-start gap-4">
                <div class="text-5xl text-[#0EA5E9] font-serif leading-none">"</div>
                <div>
                    <p class="text-lg md:text-xl text-[#1E3A5F] italic leading-relaxed">
                        We are called to walk together in faith, serving one another with love and humility. 
                        May the Lord guide our steps as we journey as one family in the Diocese of Mzuzu.
                    </p>
                    <p class="mt-4 font-bold text-[#1E3A5F]">— Bishop Yohane Suzgo Nyirenda</p>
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