@extends('layouts.app')

@section('title', 'History - Catholic Diocese of Mzuzu')

@section('content')

<!-- History Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Hero Image Section -->
        <div class="mb-12 rounded-2xl overflow-hidden shadow-2xl">
            <img src="{{ asset('images/about/history.jpg') }}" 
                 alt="History of Mzuzu Diocese" 
                 class="w-full h-64 md:h-[400px] object-cover">
        </div>
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                History of the Diocese
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Tracing the rich heritage and journey of faith in the Catholic Diocese of Mzuzu
            </p>
        </div>
        
        <!-- History Content -->
        <div class="prose prose-lg max-w-none">
            <p class="text-gray-600 leading-relaxed">
                The Catholic Diocese of Mzuzu was erected first as a <strong>Prefecture Apostolic of Northern Nyassa (Nyassae Septentrionalis)</strong> on <strong>8th May 1947</strong> with Fr. Marcel Saint-Denis' election on 13th June 1947 as the first administrator. Later, it was created as a Diocese on <strong>17th January 1961</strong> and on the 3rd March of the same year, Fr Jean Louis Jobidon was appointed the first Bishop of the Diocese. He was consecrated on 22nd May 1961 and on the same day, he took canonical possession of the Episcopal See of the Diocese. He later on abdicated office due to ill health.
            </p>
            
            <p class="text-gray-600 leading-relaxed mt-4">
                Monsignor John Vincent Roche of the St Patrick's Missionary Society was then appointed the Apostolic Administrator of the Diocese by the Holy See. He became the head of the Diocese on <strong>10th November 1987</strong>.
            </p>
            
            <p class="text-gray-600 leading-relaxed mt-4">
                On <strong>3rd March 1995</strong>, Fr. Joseph Mukasa Zuza was appointed Bishop of Mzuzu and took canonical possession of the Episcopal See of the Diocese on 6th May 1995 until his untimely death on <strong>15th January 2015</strong>. Following the death of Bishop Joseph Mukasa Zuza, Monsignor Albert Michael Muwowo was appointed the Diocesan Administrator following the sede vacante.
            </p>
            
            <p class="text-gray-600 leading-relaxed mt-4">
                On <strong>26th April 2016</strong>, Pope Francis appointed Fr. John Alphonsus Ryan, a member of the St Patrick's Society, as the Bishop of the Diocese of Mzuzu. On <strong>27th August 2017</strong>, he was consecrated the third Bishop of the Diocese. On the same day, he took the canonical possession of the Vacant Episcopal See of the Diocese until his resignation on <strong>1st April 2025</strong>.
            </p>
            
            <p class="text-gray-600 leading-relaxed mt-4">
                On <strong>3rd May 2023</strong>, Pope Francis elected Fr Yohane Suzgo Nyirenda as Auxiliary Bishop of the Diocese of Mzuzu and he was consecrated as Bishop on <strong>25th August 2023</strong>. Auxiliary Bishop Yohane S. Nyirenda was appointed the fourth Bishop of the Diocese of Mzuzu and was installed on <strong>3rd May 2025</strong> upon which he took canonical possession of the Vacant Episcopal See of the Diocese as Bishop.
            </p>
            
            <!-- Strategic Direction -->
            <!--<div class="mt-8 p-6 bg-[#0EA5E9]/5 rounded-xl border-l-4 border-[#0EA5E9]">
                <h3 class="text-xl font-bold font-serif text-[#1E3A5F] mb-3">Strategic Direction</h3>
                <p class="text-gray-600 leading-relaxed">
                    The Catholic Diocese of Mzuzu continues to respond to the commands of the Lord, <em>"Go out to the whole world and proclaim the Good News"</em> (Mt 28:18-20) and <em>"as you go, preach, saying, the kingdom of heaven is at hand."</em> (Matthew 10:7). These commands are put to all of the elements of the Diocese, namely: clergy, religious, laity and institutions.
                </p>
                <p class="text-gray-600 leading-relaxed mt-3">
                    This is very much aligned to the strategic theme of <strong>"Renewing Minds, Strengthening Faith, Transforming Communities."</strong> This works well because it covers: spiritual renewal; behaviour change; and community impact.
                </p>
                <p class="text-gray-600 leading-relaxed mt-3">
                    The Diocese is guided by the <strong>2026-2030 Strategic Plan</strong> which gives vision, mission, focus, direction, guidelines and a strategy that will help the Diocese forge forward in synergy with its aspirations.
                </p>
            </div>-->
        </div>
        
        <!-- Quick Facts -->
        <div class="mt-16 bg-gray-50 rounded-2xl p-8 md:p-10">
            <h3 class="text-2xl font-bold font-serif text-[#1E3A5F] mb-6 text-center">Quick Facts</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#0EA5E9]">1947</div>
                    <p class="text-gray-500 text-sm mt-1">Prefecture Apostolic Established</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#0EA5E9]">1961</div>
                    <p class="text-gray-500 text-sm mt-1">Elevated to a Diocese</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#0EA5E9]">22</div>
                    <p class="text-gray-500 text-sm mt-1">Parishes</p>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-[#0EA5E9]">3</div>
                    <p class="text-gray-500 text-sm mt-1">Directorates</p>
                </div>
            </div>
        </div>
        
       
    </div>
</section>

@endsection