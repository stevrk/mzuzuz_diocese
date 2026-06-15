@extends('layouts.app')

@section('title', 'Home - Mzuzu Archdiocese')

@section('content')

<section class="relative w-full overflow-hidden bg-black">
    <div class="relative h-[400px] md:h-[500px] w-full">
        
        <!-- Carousel Images with opacity -->
        <div id="carouselTrack" class="relative w-full h-full transition-transform duration-500 ease-out flex">
            <!-- Slide 1 -->
            <div class="min-w-full h-full bg-cover bg-center bg-no-repeat relative" 
                 style="background-image: url('{{ asset('images/carousel/carousel1.jpg') }}');">
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-transparent"></div>
            </div>
            
            <!-- Slide 2 -->
            <div class="min-w-full h-full bg-cover bg-center bg-no-repeat relative" 
                 style="background-image: url('{{ asset('images/carousel/carousel2.jpg') }}');">
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-transparent"></div>
            </div>
            
            <!-- Slide 3 -->
            <div class="min-w-full h-full bg-cover bg-center bg-no-repeat relative" 
                 style="background-image: url('{{ asset('images/carousel/carousel3.jpg') }}');">
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-transparent"></div>
            </div>
        </div>
        
        <!-- Dynamic Left-Aligned Captions -->
        <div class="absolute inset-0 flex items-center z-10 pointer-events-none">
            <div class="px-5 md:px-12 lg:px-20 transition-opacity duration-500 max-w-3xl" id="captionContainer">
                <!-- Slide 1 Caption -->
                <div id="caption1" class="caption-content">
                    <div class="inline-block bg-[#0EA5E9]/20 backdrop-blur-sm px-4 md:px-6 py-1.5 md:py-2 rounded-full mb-3 md:mb-4">
                        <span class="text-[#0EA5E9] font-semibold tracking-wide text-xs md:text-sm uppercase">
                            <i class="fas fa-church mr-2"></i> Diocese of Mzuzu
                        </span>
                    </div>
                    <h2 class="text-2xl md:text-5xl lg:text-6xl font-bold font-serif mb-3 md:mb-4 text-white drop-shadow-lg">
                        Walking Together in <span class="text-[#0EA5E9]">Faith</span>
                    </h2>
                    <p class="text-sm md:text-xl text-gray-200 max-w-2xl leading-relaxed">
                        Join us as we journey in faith, spreading the love of Christ across northern Malawi
                    </p>
                </div>
                
                <!-- Slide 2 Caption -->
                <div id="caption2" class="caption-content hidden">
                    <div class="inline-block bg-[#0EA5E9]/20 backdrop-blur-sm px-4 md:px-6 py-1.5 md:py-2 rounded-full mb-3 md:mb-4">
                        <span class="text-[#0EA5E9] font-semibold tracking-wide text-xs md:text-sm uppercase">
                            <i class="fas fa-hands-helping mr-2"></i> Our Mission
                        </span>
                    </div>
                    <h2 class="text-2xl md:text-5xl lg:text-6xl font-bold font-serif mb-3 md:mb-4 text-white drop-shadow-lg">
                        Serving <span class="text-[#0EA5E9]">Communities</span> with Love
                    </h2>
                    <p class="text-sm md:text-xl text-gray-200 max-w-2xl leading-relaxed">
                        Through education, healthcare, and social development, we build hope and transform lives
                    </p>
                </div>
                
                <!-- Slide 3 Caption -->
                <div id="caption3" class="caption-content hidden">
                    <div class="inline-block bg-[#0EA5E9]/20 backdrop-blur-sm px-4 md:px-6 py-1.5 md:py-2 rounded-full mb-3 md:mb-4">
                        <span class="text-[#0EA5E9] font-semibold tracking-wide text-xs md:text-sm uppercase">
                            <i class="fas fa-users mr-2"></i> Join Us
                        </span>
                    </div>
                    <h2 class="text-2xl md:text-5xl lg:text-6xl font-bold font-serif mb-3 md:mb-4 text-white drop-shadow-lg">
                        <span class="text-[#0EA5E9]">Go and Work</span> Quietly
                    </h2>
                    <p class="text-sm md:text-xl text-gray-200 max-w-2xl leading-relaxed">
                        Become part of our vibrant Catholic family. Find a parish near you and grow in faith
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Navigation Arrows - Hidden on mobile, visible on desktop -->
        <button id="prevBtn" class="hidden md:flex absolute left-4 top-1/2 -translate-y-1/2 bg-[#0EA5E9]/80 hover:bg-[#0EA5E9] text-white rounded-full w-10 h-10 md:w-12 md:h-12 items-center justify-center transition duration-300 z-20 shadow-lg">
            <i class="fas fa-chevron-left text-lg md:text-xl"></i>
        </button>
        <button id="nextBtn" class="hidden md:flex absolute right-4 top-1/2 -translate-y-1/2 bg-[#0EA5E9]/80 hover:bg-[#0EA5E9] text-white rounded-full w-10 h-10 md:w-12 md:h-12 items-center justify-center transition duration-300 z-20 shadow-lg">
            <i class="fas fa-chevron-right text-lg md:text-xl"></i>
        </button>
        
        <!-- Dots Indicator -->
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 md:gap-3 z-20">
            <button class="dot w-2 h-2 md:w-3 md:h-3 rounded-full bg-white/50 transition-all duration-300 hover:bg-[#0EA5E9] data-[active=true]:bg-[#0EA5E9] data-[active=true]:w-4 md:data-[active=true]:w-6" data-index="0"></button>
            <button class="dot w-2 h-2 md:w-3 md:h-3 rounded-full bg-white/50 transition-all duration-300 hover:bg-[#0EA5E9] data-[active=true]:bg-[#0EA5E9] data-[active=true]:w-4 md:data-[active=true]:w-6" data-index="1"></button>
            <button class="dot w-2 h-2 md:w-3 md:h-3 rounded-full bg-white/50 transition-all duration-300 hover:bg-[#0EA5E9] data-[active=true]:bg-[#0EA5E9] data-[active=true]:w-4 md:data-[active=true]:w-6" data-index="2"></button>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const track = document.getElementById('carouselTrack');
        const slides = track.children;
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const dots = document.querySelectorAll('.dot');
        
        // Caption elements
        const caption1 = document.getElementById('caption1');
        const caption2 = document.getElementById('caption2');
        const caption3 = document.getElementById('caption3');
        const captions = [caption1, caption2, caption3];
        
        let currentIndex = 0;
        let autoPlayInterval;
        const totalSlides = slides.length;
        
        // Update carousel position and captions
        function updateCarousel(index) {
            track.style.transform = `translateX(-${index * 100}%)`;
            
            // Update captions - fade effect
            captions.forEach((caption, i) => {
                if (caption) {
                    if (i === index) {
                        caption.classList.remove('hidden');
                        caption.style.opacity = '0';
                        setTimeout(() => {
                            caption.style.opacity = '1';
                        }, 50);
                    } else {
                        caption.classList.add('hidden');
                        caption.style.opacity = '0';
                    }
                }
            });
            
            // Update active dot
            dots.forEach((dot, i) => {
                if (i === index) {
                    dot.setAttribute('data-active', 'true');
                    dot.classList.add('bg-[#0EA5E9]');
                    dot.classList.remove('bg-white/50');
                } else {
                    dot.setAttribute('data-active', 'false');
                    dot.classList.remove('bg-[#0EA5E9]');
                    dot.classList.add('bg-white/50');
                }
            });
        }
        
        // Next slide
        function nextSlide() {
            currentIndex = (currentIndex + 1) % totalSlides;
            updateCarousel(currentIndex);
            resetAutoPlay();
        }
        
        // Previous slide
        function prevSlide() {
            currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
            updateCarousel(currentIndex);
            resetAutoPlay();
        }
        
        // Reset autoplay timer
        function resetAutoPlay() {
            clearInterval(autoPlayInterval);
            autoPlayInterval = setInterval(nextSlide, 6000);
        }
        
        // Event listeners - only if buttons exist
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);
        if (prevBtn) prevBtn.addEventListener('click', prevSlide);
        
        // Dot click navigation
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentIndex = index;
                updateCarousel(currentIndex);
                resetAutoPlay();
            });
        });
        
        // Start autoplay
        autoPlayInterval = setInterval(nextSlide, 6000);
        
        // Pause autoplay on hover
        const carouselContainer = document.querySelector('.relative.w-full.overflow-hidden');
        if (carouselContainer) {
            carouselContainer.addEventListener('mouseenter', () => {
                clearInterval(autoPlayInterval);
            });
            
            carouselContainer.addEventListener('mouseleave', () => {
                autoPlayInterval = setInterval(nextSlide, 6000);
            });
        }
        
        // Set initial caption
        if (caption1) caption1.classList.remove('hidden');
        if (caption2) caption2.classList.add('hidden');
        if (caption3) caption3.classList.add('hidden');
        
        // Set initial dot
        if (dots[0]) {
            dots[0].setAttribute('data-active', 'true');
            dots[0].classList.add('bg-[#0EA5E9]');
            dots[0].classList.remove('bg-white/50');
        }
        
        // Add transition styles
        captions.forEach(caption => {
            if (caption) {
                caption.style.transition = 'opacity 0.4s ease';
            }
        });
    });
</script>

<style>
    .caption-content {
        transition: opacity 0.4s ease;
    }
    
    .dot {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .dot[data-active="true"] {
        width: 16px;
        background-color: #0EA5E9;
    }
    
    @media (min-width: 768px) {
        .dot[data-active="true"] {
            width: 24px;
        }
    }
</style>
<!-- Bishop's Welcome Section -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5">
        
        <!-- Section Header / Title on Top (Centered) -->
        <div class="text-center mb-12">
            <span class="text-[#0EA5E9] font-semibold tracking-wide text-sm uppercase">
                <i class="fas fa-cross mr-2"></i> Message from the Bishop
            </span>
            
            <h2 class="text-3xl md:text-4xl font-bold mt-3 font-serif text-[#1E3A5F]">
                Welcome to <span class="text-[#0EA5E9]">Mzuzu diocese</span>
            </h2>
            
            <div class="w-20 h-1 bg-[#0EA5E9] mt-4 rounded-full mx-auto"></div>
        </div>
        
        <!-- Image and Message Side by Side on Large Screens -->
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            
            <!-- Bishop's Image - Left Column (Much Larger on Desktop) -->
            <div class="fade-up flex justify-center lg:justify-end">
                <div class="relative inline-block">
                    <div class="absolute -top-8 -left-8 w-48 h-48 bg-[#0EA5E9]/10 rounded-full"></div>
                    <div class="absolute -bottom-8 -right-8 w-40 h-40 bg-[#0EA5E9]/10 rounded-full"></div>
                    
                    <img src="{{ asset('images/archbishop.png') }}"
                         class="rounded-2xl shadow-2xl w-80 md:w-[450px] lg:w-[500px] h-auto object-cover relative z-10 border-4 border-white"
                         alt="Archbishop of Mzuzu">
                </div>
            </div>
            
            <!-- Welcome Message - Right Column -->
            <div class="fade-up text-left">
    
    <p class="text-gray-600 leading-relaxed text-center">
        Dear brothers and sisters in Christ,
    </p>
    
    <p class="mt-3 text-gray-600 leading-relaxed text-center">
        It is with great joy and humble gratitude that I warmly welcome you to the <span class="font-semibold">Roman Catholic Diocese of Mzuzu</span>. 
        We are a living and vibrant family of faith, united in Christ and committed to proclaiming the Gospel,
        serving God's people, and fostering spiritual and social transformation in our communities.
    </p>
    
    <p class="mt-3 text-gray-600 leading-relaxed text-center">
        In our <span class="font-semibold">Diocese</span>, the Church is present through our parishes, institutions, clergy, religious men and women, 
        and the lay faithful who together continue the mission of Christ in Northern Malawi. We strive to live out the
        values of faith, hope, and love in all that we do.
    </p>
    
    <p class="mt-3 text-gray-600 leading-relaxed text-center">
        Whether you are a member of our local Church, a visitor, or someone seeking to deepen your understanding of the Catholic faith, 
        I invite you to journey with us. May you find spiritual nourishment, encouragement, and a sense of belonging within our diocesan family.
    </p>
    
    <p class="mt-3 text-gray-600 leading-relaxed text-center">
        May Almighty God bless you abundantly, and may Our Lady, Mother of the Church, continue to intercede for and guide our <span class="font-semibold">Diocese of Mzuzu</span>.
    </p>

    <div class="mt-6">
        <p class="font-bold text-[#1E3A5F] text-lg text-center">
            Rt. Rev. Yohane Suzgo Nyirenda
        </p>
        <p class="text-gray-500 text-sm text-center">
            Bishop of Mzuzu
        </p>
    </div>

    <!-- Optional Button -->
    <!--
    <a href="#"
       class="inline-flex items-center mt-6 bg-[#0EA5E9] text-white px-6 py-3 rounded-lg font-bold hover:bg-[#0284C7] transition shadow-md">
        Read Full Message
        <i class="fas fa-arrow-right ml-2"></i>
    </a>
    -->
    
</div>
            
            
        </div>
        
    </div>
</section>
<!-- Latest News & Announcements Section -->
<section class="py-16 md:py-20 bg-gradient-to-b from-gray-100 to-gray-200">
    <div class="max-w-7xl mx-auto px-5">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
            <span class="text-[#0EA5E9] font-semibold tracking-wide text-sm uppercase">
                <i class="fas fa-newspaper mr-2"></i> Stay Informed
            </span>
            <h2 class="text-3xl md:text-4xl font-bold mt-2 font-serif text-[#1E3A5F]">
                News & Announcements
            </h2>
            <div class="w-20 h-1 bg-[#0EA5E9] mx-auto mt-4 rounded-full"></div>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">
                Stay updated with the latest happenings, events, and announcements from the Diocese of Mzuzu
            </p>
        </div>
        
        <!-- Two Column Layout: Announcements List (Left) + News Cards (Right) -->
        <div class="grid lg:grid-cols-3 gap-8">
            
            <!-- Left Column: Announcements List -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24">
                    <div class="border-b border-gray-200 pb-4 mb-4">
                        <h3 class="font-bold text-xl text-[#1E3A5F]">Announcements</h3>
                    </div>
                    
                    <div class="space-y-4">
                        <!-- Announcement 1 -->
                        <div class="pb-4 border-b border-gray-100 hover:bg-gray-50 p-3 rounded-lg transition cursor-pointer">
                            <div>
                                <p class="font-semibold text-gray-800">Sunday Mass Schedule Updated</p>
                                <p class="text-xs text-gray-400 mt-1">March 12, 2026</p>
                                <p class="text-xs text-gray-500 mt-1">New Mass times effective April 1st across all parishes.</p>
                            </div>
                        </div>
                        
                        <!-- Announcement 2 -->
                        <div class="pb-4 border-b border-gray-100 hover:bg-gray-50 p-3 rounded-lg transition cursor-pointer">
                            <div>
                                <p class="font-semibold text-gray-800">Lenten Charity Drive</p>
                                <p class="text-xs text-gray-400 mt-1">March 10, 2026</p>
                                <p class="text-xs text-gray-500 mt-1">Join our annual Lenten charity drive supporting the needy.</p>
                            </div>
                        </div>
                        
                        <!-- Announcement 3 -->
                        <div class="pb-4 border-b border-gray-100 hover:bg-gray-50 p-3 rounded-lg transition cursor-pointer">
                            <div>
                                <p class="font-semibold text-gray-800">Catholic Youth Conference</p>
                                <p class="text-xs text-gray-400 mt-1">March 8, 2026</p>
                                <p class="text-xs text-gray-500 mt-1">Registration now open for the annual youth conference.</p>
                            </div>
                        </div>
                        
                        <!-- Announcement 4 -->
                        
                        <!-- Announcement 5 -->
                        <div class="hover:bg-gray-50 p-3 rounded-lg transition cursor-pointer">
                            <div>
                                <p class="font-semibold text-gray-800">Free Medical Camp</p>
                                <p class="text-xs text-gray-400 mt-1">March 1, 2026</p>
                                <p class="text-xs text-gray-500 mt-1">Free health checkup camp at St. John's Hospital on April 10th.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- View All Announcements Button -->
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <a href="#" class="block text-center text-[#0EA5E9] font-semibold text-sm hover:underline">
                            View All Announcements <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: News Cards (All 3 in one row) -->
            <div class="lg:col-span-2">
                <div class="grid md:grid-cols-3 gap-6">
                    
                    <!-- News Card 1 - Mass -->
                    <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                        <div class="relative overflow-hidden h-48">
                            <img src="{{ asset('images/news/news1.jpg') }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                 alt="Mass Celebration">
                            
                        </div>
                        <div class="p-4">
                            <div class="flex items-center gap-3 text-xs text-gray-400 mb-2">
                                <span><i class="far fa-calendar-alt mr-1"></i> March 15, 2026</span>
                            </div>
                            <h3 class="font-bold text-md text-[#1E3A5F] mb-2 group-hover:text-[#0EA5E9] transition">
                                Annual Diocesan Mass Celebration
                            </h3>
                            <p class="text-gray-500 text-xs leading-relaxed">
                                Join us for the annual diocesan mass celebration at St. Peter's Cathedral.
                            </p>
                            <a href="#" class="inline-flex items-center mt-3 text-[#0EA5E9] font-semibold text-xs hover:gap-2 transition-all">
                                Read More <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                    
                    <!-- News Card 2 - Official Opening -->
                    <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                        <div class="relative overflow-hidden h-48">
                            <img src="{{ asset('images/news/news2.jpg') }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                 alt="Official Opening Ceremony">
                            
                        </div>
                        <div class="p-4">
                            <div class="flex items-center gap-3 text-xs text-gray-400 mb-2">
                                <span><i class="far fa-calendar-alt mr-1"></i> March 10, 2026</span>
                            </div>
                            <h3 class="font-bold text-md text-[#1E3A5F] mb-2 group-hover:text-[#0EA5E9] transition">
                                New Pastoral Centre Opens
                            </h3>
                            <p class="text-gray-500 text-xs leading-relaxed">
                                The Archbishop officially inaugurated the new Pastoral Centre.
                            </p>
                            <a href="#" class="inline-flex items-center mt-3 text-[#0EA5E9] font-semibold text-xs hover:gap-2 transition-all">
                                Read More <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                    
                    <!-- News Card 3 - Baptism -->
                    <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                        <div class="relative overflow-hidden h-48">
                            <img src="{{ asset('images/news/news3.jpg') }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                 alt="Baptism Ceremony">
                          
                        </div>
                        <div class="p-4">
                            <div class="flex items-center gap-3 text-xs text-gray-400 mb-2">
                                <span><i class="far fa-calendar-alt mr-1"></i> March 5, 2026</span>
                            </div>
                            <h3 class="font-bold text-md text-[#1E3A5F] mb-2 group-hover:text-[#0EA5E9] transition">
                                Joyful Baptism Ceremony
                            </h3>
                            <p class="text-gray-500 text-xs leading-relaxed">
                                Over 50 children received the Sacrament of Baptism at St. Peter's Cathedral.
                            </p>
                            <a href="#" class="inline-flex items-center mt-3 text-[#0EA5E9] font-semibold text-xs hover:gap-2 transition-all">
                                Read More <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                    
                </div>
                
                <!-- View All News Button -->
                <div class="text-center mt-8">
                    <a href="#" class="inline-flex items-center bg-[#0EA5E9] text-white px-8 py-3 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md gap-2">
                        View All News <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
        </div>
        
    </div>
</section>
<!-- Upcoming Events & Celebrations Section -->
<section class="py-16 md:py-20 bg-gradient-to-br from-[#0EA5E9] to-[#0284C7]">
    <div class="max-w-7xl mx-auto px-5">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
            <span class="text-white/80 font-semibold tracking-wide text-sm uppercase">
                <i class="fas fa-calendar-alt mr-2"></i> Join Us
            </span>
            <h2 class="text-3xl md:text-4xl font-bold mt-2 font-serif text-white">
                Upcoming Events & Celebrations
            </h2>
            <div class="w-20 h-1 bg-white/50 mx-auto mt-4 rounded-full"></div>
            <p class="text-white/80 mt-4 max-w-2xl mx-auto">
                Participate in our upcoming liturgical celebrations, gatherings, and community events
            </p>
        </div>
        
        <!-- Events Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- EVENT CARD 1 - WITH PHOTO (using carousel1.jpg) -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 group">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset('images/carousel/carousel1.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                         alt="Mass Celebration">
                    <div class="absolute top-4 left-4 bg-[#1E3A5F] text-white text-center rounded-xl px-3 py-2 min-w-[70px] shadow-lg">
                        <div class="text-2xl font-bold leading-none">15</div>
                        <div class="text-xs uppercase tracking-wide">Mar</div>
                    </div>
                    <div class="absolute top-4 right-4 bg-black/60 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full">
                        <i class="far fa-clock mr-1"></i> 9:00 AM
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-xl text-[#1E3A5F] mb-2 group-hover:text-[#0EA5E9] transition">
                        Priestly Ordination Mass
                    </h3>
                    <div class="flex items-center gap-3 text-sm text-gray-500 mb-3">
                        <span><i class="fas fa-map-marker-alt text-[#0EA5E9]"></i> St. Peter's Cathedral</span>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed mb-4">
                        Join us for the ordination of new priests to serve in the Diocese of Mzuzu. All parishioners are warmly invited.
                    </p>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <span class="text-xs text-gray-400">
                            <i class="fas fa-users mr-1"></i> All parishioners welcome
                        </span>
                        <a href="#" class="bg-[#0EA5E9] text-white px-4 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition">
                            Details
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- EVENT CARD 2 - WITH PHOTO (using carousel2.jpg) -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 group">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset('images/carousel/carousel2.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                         alt="Youth Gathering">
                    <div class="absolute top-4 left-4 bg-[#1E3A5F] text-white text-center rounded-xl px-3 py-2 min-w-[70px] shadow-lg">
                        <div class="text-2xl font-bold leading-none">22</div>
                        <div class="text-xs uppercase tracking-wide">Mar</div>
                    </div>
                    <div class="absolute top-4 right-4 bg-black/60 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full">
                        <i class="far fa-clock mr-1"></i> 10:00 AM
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-xl text-[#1E3A5F] mb-2 group-hover:text-[#0EA5E9] transition">
                        Diocesan Youth Gathering
                    </h3>
                    <div class="flex items-center gap-3 text-sm text-gray-500 mb-3">
                        <span><i class="fas fa-map-marker-alt text-[#0EA5E9]"></i> Pastoral Centre, Mzuzu</span>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed mb-4">
                        Annual youth gathering featuring talks, worship, fellowship, and leadership training for ages 15-35.
                    </p>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <span class="text-xs text-gray-400">
                            <i class="fas fa-users mr-1"></i> Ages 15-35
                        </span>
                        <a href="#" class="bg-[#0EA5E9] text-white px-4 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition">
                            Details
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- EVENT CARD 3 - WITHOUT PHOTO (Icon placeholder) -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border-t-4 border-[#0EA5E9]">
                <div class="p-6">
                    <!-- Icon Placeholder instead of image -->
                    <div class="w-full h-40 bg-gradient-to-br from-[#0EA5E9]/10 to-[#0EA5E9]/20 rounded-2xl flex items-center justify-center mb-4">
                        <i class="fas fa-chalkboard-user text-6xl text-[#0EA5E9]"></i>
                    </div>
                    
                    <!-- Date and Time Row -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-[#1E3A5F] text-white text-center rounded-xl px-4 py-2 min-w-[80px]">
                            <div class="text-2xl font-bold leading-none">5</div>
                            <div class="text-xs uppercase tracking-wide">Apr</div>
                        </div>
                        <div class="bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1.5 rounded-full">
                            <i class="far fa-clock mr-1"></i> 8:00 AM
                        </div>
                    </div>
                    
                    <h3 class="font-bold text-xl text-[#1E3A5F] mb-2">
                        Education Conference
                    </h3>
                    <div class="flex items-center gap-3 text-sm text-gray-500 mb-3">
                        <span><i class="fas fa-map-marker-alt text-[#0EA5E9]"></i> Catholic University, Mzuzu</span>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed mb-4">
                        Conference for educators, administrators, and stakeholders in Catholic education. Join us for a day of learning and collaboration.
                    </p>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <span class="text-xs text-gray-400">
                            <i class="fas fa-chalkboard-user mr-1"></i> Educators & Leaders
                        </span>
                        <a href="#" class="bg-[#0EA5E9] text-white px-4 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition">
                            Details
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- View All Events Button -->
        <div class="text-center mt-12">
            <a href="#" class="inline-flex items-center bg-white text-[#0EA5E9] px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition shadow-md gap-2">
                View All Events <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
    </div>
</section>

<!-- Featured Ministries & Departments Section -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
            <span class="text-[#0EA5E9] font-semibold tracking-wide text-sm uppercase">
                <i class="fas fa-hands-helping mr-2"></i> Our Work
            </span>
            <h2 class="text-3xl md:text-4xl font-bold mt-2 font-serif text-[#1E3A5F]">
                Featured Ministries & Departments
            </h2>
            <div class="w-20 h-1 bg-[#0EA5E9] mx-auto mt-4 rounded-full"></div>
            <p class="text-gray-500 mt-4 max-w-2xl mx-auto">
                Serving the people of God through faith, education, healthcare, and community development
            </p>
        </div>
        
        <!-- Ministries Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Ministry 1 - Social Development -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-b-4 border-[#0EA5E9]">
                <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-xl flex items-center justify-center mb-4 group-hover:bg-[#0EA5E9] transition">
                    <i class="fas fa-hands-helping text-2xl text-[#0EA5E9] group-hover:text-white transition"></i>
                </div>
                <h3 class="font-bold text-xl text-[#1E3A5F] mb-2">Social Development</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-3">
                    Poverty alleviation, women & youth empowerment, community development, and disaster response.
                </p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">CDD</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Empowerment</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Disaster Relief</span>
                </div>
                <a href="#" class="inline-flex items-center mt-4 text-[#0EA5E9] font-semibold text-sm group-hover:gap-2 transition-all gap-1">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Ministry 2 - Justice & Peace (Safeguarding removed) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-b-4 border-[#0EA5E9]">
                <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-xl flex items-center justify-center mb-4 group-hover:bg-[#0EA5E9] transition">
                    <i class="fas fa-balance-scale text-2xl text-[#0EA5E9] group-hover:text-white transition"></i>
                </div>
                <h3 class="font-bold text-xl text-[#1E3A5F] mb-2">Justice & Peace</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-3">
                    CCJP, civic education, governance, and gender justice.
                </p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">CCJP</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Human Rights</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Governance</span>
                </div>
                <a href="#" class="inline-flex items-center mt-4 text-[#0EA5E9] font-semibold text-sm group-hover:gap-2 transition-all gap-1">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Ministry 3 - Catholic Health -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-b-4 border-[#0EA5E9]">
                <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-xl flex items-center justify-center mb-4 group-hover:bg-[#0EA5E9] transition">
                    <i class="fas fa-hospital-user text-2xl text-[#0EA5E9] group-hover:text-white transition"></i>
                </div>
                <h3 class="font-bold text-xl text-[#1E3A5F] mb-2">Catholic Health</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-3">
                    Catholic hospitals, clinics, HIV/AIDS programs, nursing institutions, WASH initiatives.
                </p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Hospitals</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">HIV/AIDS</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">WASH</span>
                </div>
                <a href="#" class="inline-flex items-center mt-4 text-[#0EA5E9] font-semibold text-sm group-hover:gap-2 transition-all gap-1">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Ministry 4 - Catholic Education -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-b-4 border-[#0EA5E9]">
                <div class="w-14 h-14 bg-[#0EA5E9]/10 rounded-xl flex items-center justify-center mb-4 group-hover:bg-[#0EA5E9] transition">
                    <i class="fas fa-graduation-cap text-2xl text-[#0EA5E9] group-hover:text-white transition"></i>
                </div>
                <h3 class="font-bold text-xl text-[#1E3A5F] mb-2">Catholic Education</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-3">
                    Catholic schools, education secretariat, scholarships, ECD programmes, skills development.
                </p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Schools</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Scholarships</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">ECD</span>
                </div>
                <a href="#" class="inline-flex items-center mt-4 text-[#0EA5E9] font-semibold text-sm group-hover:gap-2 transition-all gap-1">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
        </div>
        
        <!-- Second Row -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
            
            <!-- Ministry 5 - Laudato Si -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-b-4 border-green-500">
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-green-500 transition">
                    <i class="fas fa-leaf text-2xl text-green-600 group-hover:text-white transition"></i>
                </div>
                <h3 class="font-bold text-xl text-[#1E3A5F] mb-2">Laudato Si</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-3">
                    Ecology & environment, climate awareness, tree planting, Mzuzu Diocese Model Training Centre.
                </p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Environment</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Climate</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Tree Planting</span>
                </div>
                <a href="#" class="inline-flex items-center mt-4 text-green-600 font-semibold text-sm group-hover:gap-2 transition-all gap-1">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Ministry 6 - Pastoral Directorate -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-b-4 border-purple-500">
                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-purple-500 transition">
                    <i class="fas fa-praying-hands text-2xl text-purple-600 group-hover:text-white transition"></i>
                </div>
                <h3 class="font-bold text-xl text-[#1E3A5F] mb-2">Pastoral Directorate</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-3">
                    Youth, Holy Childhood, vocations, Sunday School, Catholic Scouts, seminary formation.
                </p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Youth</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Vocations</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Scouts</span>
                </div>
                <a href="#" class="inline-flex items-center mt-4 text-purple-600 font-semibold text-sm group-hover:gap-2 transition-all gap-1">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Ministry 7 - Safeguarding (NEW STANDALONE) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-b-4 border-red-500">
                <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-red-500 transition">
                    <i class="fas fa-shield-alt text-2xl text-red-600 group-hover:text-white transition"></i>
                </div>
                <h3 class="font-bold text-xl text-[#1E3A5F] mb-2">Safeguarding Office</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-3">
                    Protecting children and vulnerable adults, creating safe environments, and promoting child protection policies across all diocesan institutions.
                </p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Child Protection</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Vulnerable Adults</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Safe Environment</span>
                </div>
                <a href="#" class="inline-flex items-center mt-4 text-red-600 font-semibold text-sm group-hover:gap-2 transition-all gap-1">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Ministry 8 - Finance & Administration -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-b-4 border-blue-500">
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-500 transition">
                    <i class="fas fa-chart-line text-2xl text-blue-600 group-hover:text-white transition"></i>
                </div>
                <h3 class="font-bold text-xl text-[#1E3A5F] mb-2">Finance & Administration</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-3">
                    Official documents, strategic plans, procurement notices, administrative announcements.
                </p>
                <div class="flex flex-wrap gap-2 mt-2">
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Documents</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Procurement</span>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Reports</span>
                </div>
                <a href="#" class="inline-flex items-center mt-4 text-blue-600 font-semibold text-sm group-hover:gap-2 transition-all gap-1">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
        </div>
        
        <!-- View All Ministries Button -->
        <div class="text-center mt-12">
            <a href="#" class="inline-flex items-center bg-[#0EA5E9] text-white px-8 py-3 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md gap-2">
                View All Ministries <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
    </div>
</section>

<!-- Parish Quick Links Section -->
<section class="py-16 md:py-20 bg-gradient-to-br from-[#1E3A5F] to-[#0EA5E9]">
    <div class="max-w-7xl mx-auto px-5">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mt-2 font-serif text-white">
                Parish Quick Links
            </h2>
            <div class="w-20 h-1 bg-white/50 mx-auto mt-4 rounded-full"></div>
            <p class="text-white/80 mt-4 max-w-2xl mx-auto">
                Quickly find and connect with parishes across Mzuzu diocese 
            </p>
        </div>
        
        <!-- Deanery Sections -->
        <div class="space-y-10">
            
            <!-- NORTHERN DEANERY -->
            <div>
                <h3 class="text-2xl font-bold text-white mb-4 border-l-4 border-white pl-4">Northern Deanery</h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    
                    <!-- Rumphi — St. Denis Parish -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Denis Parish</h4>
                                <p class="text-white/70 text-sm">Rumphi</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mzambazi — St. John's Parish -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. John's Parish</h4>
                                <p class="text-white/70 text-sm">Mzambazi</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mpherembe -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">Mpherembe Parish</h4>
                                <p class="text-white/70 text-sm">Mpherembe</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            
            <!-- CENTRAL DEANERY -->
            <div>
                <h3 class="text-2xl font-bold text-white mb-4 border-l-4 border-white pl-4">Central Deanery</h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    
                    <!-- St. Peter's Cathedral Parish -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Peter's Cathedral Parish</h4>
                                <p class="text-white/70 text-sm">Mzuzu</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Alphonsus Rodriguez Parish, Masasa -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Alphonsus Rodriguez Parish</h4>
                                <p class="text-white/70 text-sm">Masasa</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Albert the Great Parish -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Albert the Great Parish</h4>
                                <p class="text-white/70 text-sm">Mzuzu</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Martin de Porres Parish, Chizani -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Martin de Porres Parish</h4>
                                <p class="text-white/70 text-sm">Chizani</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Thomas the Apostle Parish -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Thomas the Apostle Parish</h4>
                                <p class="text-white/70 text-sm">Mzuzu</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Padre Pio Parish -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Padre Pio Parish</h4>
                                <p class="text-white/70 text-sm">Mzuzu</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Joseph's Parish, Nkhata Bay -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Joseph's Parish</h4>
                                <p class="text-white/70 text-sm">Nkhata Bay</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Mary's Parish, Kasitu -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Mary's Parish</h4>
                                <p class="text-white/70 text-sm">Kasitu</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Augustine Parish -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Augustine Parish</h4>
                                <p class="text-white/70 text-sm">Bwengu</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Michael's Parish, Ekwendeni -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Michael's Parish</h4>
                                <p class="text-white/70 text-sm">Ekwendeni</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            
            <!-- SOUTHERN DEANERY -->
            <div>
                <h3 class="text-2xl font-bold text-white mb-4 border-l-4 border-white pl-4">Southern Deanery</h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    
                    <!-- St. Thérèse of the Child Jesus Parish, Katete -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Thérèse of the Child Jesus Parish</h4>
                                <p class="text-white/70 text-sm">Katete</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Paul's Parish -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Paul's Parish</h4>
                                <p class="text-white/70 text-sm">Southern Deanery</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Utatu Woyera Parish -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">Utatu Woyera Parish</h4>
                                <p class="text-white/70 text-sm">Southern Deanery</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Monica Parish, Embangweni -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Monica Parish</h4>
                                <p class="text-white/70 text-sm">Embangweni</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- St. Francis de Sales Parish, Edingeni -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">St. Francis de Sales Parish</h4>
                                <p class="text-white/70 text-sm">Edingeni</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Holy Cross Parish, Nkhamenya -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">Holy Cross Parish</h4>
                                <p class="text-white/70 text-sm">Nkhamenya</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Holy Family Parish, Bowe -->
                    <div class="parish-card bg-white/10 backdrop-blur-sm rounded-2xl p-4 hover:bg-white/20 transition-all duration-300 group cursor-pointer">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:bg-white transition flex-shrink-0">
                                <i class="fas fa-church text-lg text-white group-hover:text-[#0EA5E9] transition"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white">Holy Family Parish</h4>
                                <p class="text-white/70 text-sm">Bowe</p>
                                <a href="#" class="inline-flex items-center mt-1 text-white/60 text-xs hover:text-white transition gap-1">
                                    View Details <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            
        </div>
        
        <!-- View All Parishes Button -->
        <div class="text-center mt-12">
            <a href="#" class="inline-flex items-center bg-white text-[#1E3A5F] px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition shadow-md gap-2">
                View All Parishes <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
    </div>
</section>

<section class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
            <span class="text-[#0EA5E9] font-semibold tracking-wide text-sm uppercase">
                <i class="fas fa-images mr-2"></i> Moments of Faith
            </span>
            <h2 class="text-3xl md:text-4xl font-bold mt-2 font-serif text-[#1E3A5F]">
                Photo & Media Highlights
            </h2>
            <div class="w-20 h-1 bg-[#0EA5E9] mx-auto mt-4 rounded-full"></div>
            <p class="text-gray-500 mt-4 max-w-2xl mx-auto">
                Capturing the life, faith, and community moments across Mzuzu Diocese
            </p>
        </div>
        
        <!-- Featured Video / Media Spotlight -->
        <div class="grid lg:grid-cols-2 gap-8 mb-12">
            
            <!-- Featured Video -->
            <div class="group relative rounded-2xl overflow-hidden shadow-xl">
                <img src="{{ asset('images/carousel/carousel1.jpg') }}" 
                     class="w-full h-80 object-cover group-hover:scale-105 transition duration-500"
                     alt="Featured Video">
                <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                    <div class="w-20 h-20 bg-[#0EA5E9] rounded-full flex items-center justify-center cursor-pointer hover:bg-[#0284C7] transition shadow-lg">
                        <i class="fas fa-play text-white text-3xl ml-1"></i>
                    </div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-6">
                    <p class="text-white text-sm font-semibold">Featured Video</p>
                    <h3 class="text-white text-xl font-bold">Bishop's Easter Message 2026</h3>
                </div>
            </div>
            
            <!-- Photo Gallery Preview - Reduced to 2 images -->
            <div class="grid grid-cols-2 gap-3">
                <div class="relative rounded-xl overflow-hidden h-40 cursor-pointer group">
                    <img src="{{ asset('images/news/news1.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                         alt="Mass Celebration">
                    <div class="absolute inset-0 bg-black/30 group-hover:bg-black/20 transition"></div>
                </div>
                <div class="relative rounded-xl overflow-hidden h-40 cursor-pointer group">
                    <img src="{{ asset('images/news/news2.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                         alt="Official Opening">
                    <div class="absolute inset-0 bg-black/30 group-hover:bg-black/20 transition"></div>
                </div>
            </div>
        </div>
        
        <!-- Photo Gallery Grid - Reduced to 4 images -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            
            <!-- Gallery Item 1 -->
            <div class="group relative rounded-xl overflow-hidden cursor-pointer aspect-square">
                <img src="{{ asset('images/carousel/carousel1.jpg') }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                     alt="Gallery Image 1">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                    <i class="fas fa-search-plus text-white text-2xl"></i>
                </div>
            </div>
            
            <!-- Gallery Item 2 -->
            <div class="group relative rounded-xl overflow-hidden cursor-pointer aspect-square">
                <img src="{{ asset('images/carousel/carousel2.jpg') }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                     alt="Gallery Image 2">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                    <i class="fas fa-search-plus text-white text-2xl"></i>
                </div>
            </div>
            
            <!-- Gallery Item 3 -->
            <div class="group relative rounded-xl overflow-hidden cursor-pointer aspect-square">
                <img src="{{ asset('images/carousel/carousel3.jpg') }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                     alt="Gallery Image 3">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                    <i class="fas fa-search-plus text-white text-2xl"></i>
                </div>
            </div>
            
            <!-- Gallery Item 4 -->
            <div class="group relative rounded-xl overflow-hidden cursor-pointer aspect-square">
                <img src="{{ asset('images/news/news1.jpg') }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                     alt="Gallery Image 4">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                    <i class="fas fa-search-plus text-white text-2xl"></i>
                </div>
            </div>
            
        </div>
        
        <!-- View Full Gallery Button -->
        <div class="text-center mt-10">
            <a href="#" class="inline-flex items-center bg-[#0EA5E9] text-white px-8 py-3 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md gap-2">
                <i class="fas fa-images mr-2"></i> View Full Gallery
            </a>
        </div>
        
    </div>
</section>











@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const track = document.getElementById('carouselTrack');
        const slides = track.children;
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const dots = document.querySelectorAll('.dot');
        const captionTitle = document.getElementById('captionTitle');
        const captionSubtitle = document.getElementById('captionSubtitle');
        
        // Captions for each slide
        const captions = [
            {
                title: "Welcome to Mzuzu Archdiocese",
                subtitle: "A community of faith, hope, and service in northern Malawi"
            },
            {
                title: "Walking Together in Faith",
                subtitle: "Join us in our journey of spiritual growth and community development"
            },
            {
                title: "Go and Work Quietly",
                subtitle: "Serving God's people through humility, dedication, and love"
            }
        ];
        
        let currentIndex = 0;
        let autoPlayInterval;
        const totalSlides = slides.length;
        
        // Update carousel position and captions
        function updateCarousel(index) {
            track.style.transform = `translateX(-${index * 100}%)`;
            
            // Update captions with fade effect
            captionTitle.style.opacity = '0';
            captionSubtitle.style.opacity = '0';
            
            setTimeout(() => {
                captionTitle.textContent = captions[index].title;
                captionSubtitle.textContent = captions[index].subtitle;
                captionTitle.style.opacity = '1';
                captionSubtitle.style.opacity = '1';
            }, 200);
            
            // Update active dot
            dots.forEach((dot, i) => {
                if (i === index) {
                    dot.classList.remove('bg-white/50');
                    dot.classList.add('bg-white', 'w-6');
                } else {
                    dot.classList.add('bg-white/50');
                    dot.classList.remove('bg-white', 'w-6');
                }
            });
        }
        
        // Next slide
        function nextSlide() {
            currentIndex = (currentIndex + 1) % totalSlides;
            updateCarousel(currentIndex);
            resetAutoPlay();
        }
        
        // Previous slide
        function prevSlide() {
            currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
            updateCarousel(currentIndex);
            resetAutoPlay();
        }
        
        // Reset autoplay timer
        function resetAutoPlay() {
            clearInterval(autoPlayInterval);
            autoPlayInterval = setInterval(nextSlide, 5000);
        }
        
        // Event listeners
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);
        if (prevBtn) prevBtn.addEventListener('click', prevSlide);
        
        // Dot click navigation
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentIndex = index;
                updateCarousel(currentIndex);
                resetAutoPlay();
            });
        });
        
        // Start autoplay
        autoPlayInterval = setInterval(nextSlide, 5000);
        
        // Pause autoplay on hover
        const carouselContainer = document.querySelector('.relative.w-full.overflow-hidden');
        if (carouselContainer) {
            carouselContainer.addEventListener('mouseenter', () => {
                clearInterval(autoPlayInterval);
            });
            
            carouselContainer.addEventListener('mouseleave', () => {
                autoPlayInterval = setInterval(nextSlide, 5000);
            });
        }
        
        // Initial caption opacity
        captionTitle.style.transition = 'opacity 0.3s ease';
        captionSubtitle.style.transition = 'opacity 0.3s ease';
        captionTitle.style.opacity = '1';
        captionSubtitle.style.opacity = '1';
    });
</script>


