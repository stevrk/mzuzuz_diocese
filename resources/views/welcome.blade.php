@extends('layouts.app')

@section('title', 'Home - Mzuzu Diocese')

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
<!-- Daily Spiritual Nourishment Section -->
<section class="py-16 md:py-20 bg-[#1E3A5F]">
    <div class="max-w-7xl mx-auto px-5">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
            <span class="text-[#0EA5E9] font-semibold tracking-wide text-sm uppercase">
                <i class="fas fa-praying-hands mr-2"></i> Daily Spiritual Nourishment
            </span>
            <h2 class="text-3xl md:text-4xl font-bold mt-2 font-serif text-white">
                Feed Your Soul
            </h2>
            <div class="w-20 h-1 bg-[#0EA5E9] mx-auto mt-4 rounded-full"></div>
            <p class="text-white/70 mt-4 max-w-2xl mx-auto">
                Start your day with spiritual nourishment through daily scripture, reflection, and the lives of the saints
            </p>
        </div>
        
        <!-- Daily Spiritual Nourishment Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Verse of the Day -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/15 transition-all duration-300 group">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-[#0EA5E9]/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-bible text-[#0EA5E9] text-lg"></i>
                    </div>
                    <h3 class="font-bold text-white text-lg">Verse of the Day</h3>
                </div>
                <div class="border-t border-white/10 pt-4">
                    <p class="text-white/90 italic text-base leading-relaxed">
                        "For I know the plans I have for you, declares the Lord, plans to prosper you and not to harm you, plans to give you hope and a future."
                    </p>
                    <p class="text-[#0EA5E9] text-sm mt-2 font-semibold">— Jeremiah 29:11</p>
                </div>
                <!--<a href="#" class="inline-flex items-center mt-4 text-white/60 text-sm hover:text-white transition gap-1">
                    Read More <i class="fas fa-arrow-right text-xs"></i>
                </a>-->
            </div>
            
            <!-- Today's Mass Readings -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/15 transition-all duration-300 group">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-[#0EA5E9]/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-book-open text-[#0EA5E9] text-lg"></i>
                    </div>
                    <h3 class="font-bold text-white text-lg">Mass Readings</h3>
                </div>
                <div class="border-t border-white/10 pt-4 space-y-3">
                    <div>
                        <p class="text-[#0EA5E9] text-xs font-semibold">First Reading</p>
                        <p class="text-white/80 text-sm">Isaiah 55:10-11</p>
                    </div>
                    <div>
                        <p class="text-[#0EA5E9] text-xs font-semibold">Responsorial Psalm</p>
                        <p class="text-white/80 text-sm">Psalm 65:10, 11, 12-13, 14</p>
                    </div>
                    <div>
                        <p class="text-[#0EA5E9] text-xs font-semibold">Gospel</p>
                        <p class="text-white/80 text-sm">Matthew 13:1-23</p>
                    </div>
                </div>
                <!--<a href="#" class="inline-flex items-center mt-4 text-white/60 text-sm hover:text-white transition gap-1">
                    Read More <i class="fas fa-arrow-right text-xs"></i>
                </a>-->
            </div>
            
            <!-- Daily Reflection -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/15 transition-all duration-300 group">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-[#0EA5E9]/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-lightbulb text-[#0EA5E9] text-lg"></i>
                    </div>
                    <h3 class="font-bold text-white text-lg">Daily Reflection</h3>
                </div>
                <div class="border-t border-white/10 pt-4">
                    <p class="text-white/80 text-sm leading-relaxed">
                        "The seed that falls on good soil represents those who hear the word, accept it, and bear fruit. Today, let us examine the soil of our hearts and ask: Am I ready to receive God's word and let it transform my life?"
                    </p>
                </div>
                <!--<a href="#" class="inline-flex items-center mt-4 text-white/60 text-sm hover:text-white transition gap-1">
                    Read More <i class="fas fa-arrow-right text-xs"></i>
                </a>-->
            </div>
            
            <!-- Saint of the Day -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/15 transition-all duration-300 group">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-[#0EA5E9]/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-crown text-[#0EA5E9] text-lg"></i>
                    </div>
                    <h3 class="font-bold text-white text-lg">Saint of the Day</h3>
                </div>
                <div class="border-t border-white/10 pt-4">
                    <div class="flex items-center gap-3">
                        <div class="w-16 h-16 bg-[#0EA5E9]/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-[#0EA5E9] text-2xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-white">St. Francis of Assisi</p>
                            <p class="text-white/60 text-xs">Patron Saint of Ecology</p>
                        </div>
                    </div>
                    <p class="text-white/70 text-sm mt-3 leading-relaxed">
                        St. Francis of Assisi (1181-1226) is known for his love of creation, his simple way of life, and his profound devotion to Christ. He founded the Franciscan Order and is remembered for his prayer "Lord, make me an instrument of your peace."
                    </p>
                </div>
                <!--<a href="#" class="inline-flex items-center mt-4 text-white/60 text-sm hover:text-white transition gap-1">
                    Read More <i class="fas fa-arrow-right text-xs"></i>
                </a>-->
            </div>
            
        </div>
        
        <!-- View All Button 
        <div class="text-center mt-12">
            <a href="#" class="inline-flex items-center bg-[#0EA5E9] text-white px-8 py-3 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md gap-2">
                View All Daily Readings <i class="fas fa-arrow-right"></i>
            </a>
        </div>-->
        
    </div>
</section>
<!-- Diocese at a Glance Section -->
<section class="py-12 md:py-16 bg-gradient-to-br from-[#0EA5E9] to-[#0284C7]">
    <div class="max-w-7xl mx-auto px-5">
        
        <!-- Section Header -->
        <div class="text-center mb-10">
            <span class="text-white/80 font-semibold tracking-wide text-sm uppercase">
                <i class="fas fa-church mr-2"></i> Quick Overview
            </span>
            <h2 class="text-3xl md:text-4xl font-bold mt-2 font-serif text-white">
                Diocese at a Glance
            </h2>
            <div class="w-20 h-1 bg-white/50 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            
            <!-- Parishes -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 group">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">20+</div>
                <p class="text-white/80 text-sm font-medium">Parishes</p>
                <div class="w-12 h-0.5 bg-white/30 mx-auto mt-3 group-hover:w-16 transition-all duration-300"></div>
            </div>
            
            <!-- Priests -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 group">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">60+</div>
                <p class="text-white/80 text-sm font-medium">Priests</p>
                <div class="w-12 h-0.5 bg-white/30 mx-auto mt-3 group-hover:w-16 transition-all duration-300"></div>
            </div>
            
            <!-- Catholics -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 group">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">700,000+</div>
                <p class="text-white/80 text-sm font-medium">Catholics</p>
                <div class="w-12 h-0.5 bg-white/30 mx-auto mt-3 group-hover:w-16 transition-all duration-300"></div>
            </div>
            
            <!-- Institutions -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-300 group">
                <div class="text-4xl md:text-5xl font-bold text-white mb-2">200+</div>
                <p class="text-white/80 text-sm font-medium">Institutions</p>
                <div class="w-12 h-0.5 bg-white/30 mx-auto mt-3 group-hover:w-16 transition-all duration-300"></div>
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
        
        <!-- No Content Message -->
        <div class="bg-white rounded-2xl shadow-md p-12 text-center max-w-3xl mx-auto">
            <div class="text-6xl text-[#0EA5E9]/30 mb-4">
                <i class="fas fa-inbox"></i>
            </div>
            <h3 class="text-2xl font-bold text-[#1E3A5F] mb-3">No News or Announcements</h3>
            <p class="text-gray-500 text-lg mb-2">There are currently no news, announcements, or events at the moment.</p>
            <p class="text-gray-400 text-sm">Please check back later for updates from the Diocese of Mzuzu.</p>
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
        
        <!-- No Events Message -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-12 text-center max-w-3xl mx-auto border border-white/20">
            <div class="text-6xl text-white/40 mb-4">
                <i class="fas fa-calendar-times"></i>
            </div>
            <h3 class="text-2xl font-bold text-white mb-3">No Upcoming Events</h3>
            <p class="text-white/80 text-lg mb-2">There are currently no events or celebrations scheduled at the moment.</p>
            <p class="text-white/60 text-sm">Please check back later for upcoming events from the Diocese of Mzuzu.</p>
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


