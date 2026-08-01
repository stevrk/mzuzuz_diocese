@extends('layouts.app')

@section('title', 'Events & Celebrations - Catholic Diocese of Mzuzu')

@section('content')

<!-- Events & Celebrations Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-6xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Events & Celebrations
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Join us for upcoming liturgical celebrations, gatherings, and community events
            </p>
        </div>
        
        <!-- Category Tabs -->
        <div class="flex flex-wrap justify-center gap-3 mb-10">
            <button class="category-tab active bg-[#0EA5E9] text-white px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0284C7] transition shadow-md" data-category="all">
                All Events
            </button>
            <button class="category-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0EA5E9] hover:text-white transition" data-category="liturgical">
                Liturgical
            </button>
            <button class="category-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0EA5E9] hover:text-white transition" data-category="youth">
                Youth
            </button>
            <button class="category-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0EA5E9] hover:text-white transition" data-category="education">
                Education
            </button>
            <button class="category-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0EA5E9] hover:text-white transition" data-category="community">
                Community
            </button>
        </div>
        
        <!-- Events Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Event 1: Liturgical -->
            <div class="event-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group" data-category="liturgical">
                <div class="relative overflow-hidden h-48">
                    <img src="{{ asset('images/carousel/carousel1.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                         alt="Priestly Ordination Mass">
                    <div class="absolute top-4 left-4 bg-[#0EA5E9] text-white text-xs font-bold px-3 py-1 rounded-full">
                        Liturgical
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                        <div class="flex items-center gap-4 text-white text-sm">
                            <span><i class="far fa-calendar-alt mr-1"></i> March 15, 2026</span>
                            <span><i class="far fa-clock mr-1"></i> 9:00 AM</span>
                        </div>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-[#1E3A5F] group-hover:text-[#0EA5E9] transition">
                        Priestly Ordination Mass
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="fas fa-map-marker-alt text-[#0EA5E9] mr-1"></i> St. Peter's Cathedral, Mzuzu
                    </p>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Join us for the ordination of new priests to serve in the Diocese of Mzuzu.
                    </p>
                    <button onclick="openModal('Priestly Ordination Mass', 'March 15, 2026', '9:00 AM', 'St. Peter\'s Cathedral, Mzuzu')" 
                            class="mt-4 bg-[#0EA5E9] text-white px-5 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition">
                        <i class="fas fa-calendar-plus mr-1"></i> Register
                    </button>
                </div>
            </div>
            
            <!-- Event 2: Youth -->
            <div class="event-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group" data-category="youth">
                <div class="relative overflow-hidden h-48">
                    <img src="{{ asset('images/carousel/carousel2.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                         alt="Diocesan Youth Gathering">
                    <div class="absolute top-4 left-4 bg-purple-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                        Youth
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                        <div class="flex items-center gap-4 text-white text-sm">
                            <span><i class="far fa-calendar-alt mr-1"></i> March 22, 2026</span>
                            <span><i class="far fa-clock mr-1"></i> 10:00 AM</span>
                        </div>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-[#1E3A5F] group-hover:text-[#0EA5E9] transition">
                        Diocesan Youth Gathering
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="fas fa-map-marker-alt text-purple-600 mr-1"></i> Pastoral Centre, Mzuzu
                    </p>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Annual youth gathering featuring talks, worship, fellowship, and leadership training for ages 15-35.
                    </p>
                    <button onclick="openModal('Diocesan Youth Gathering', 'March 22, 2026', '10:00 AM', 'Pastoral Centre, Mzuzu')" 
                            class="mt-4 bg-[#0EA5E9] text-white px-5 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition">
                        <i class="fas fa-calendar-plus mr-1"></i> Register
                    </button>
                </div>
            </div>
            
            <!-- Event 3: Education -->
            <div class="event-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group" data-category="education">
                <div class="relative overflow-hidden h-48">
                    <img src="{{ asset('images/carousel/carousel3.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                         alt="Education Conference">
                    <div class="absolute top-4 left-4 bg-green-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                        Education
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                        <div class="flex items-center gap-4 text-white text-sm">
                            <span><i class="far fa-calendar-alt mr-1"></i> April 5, 2026</span>
                            <span><i class="far fa-clock mr-1"></i> 8:00 AM</span>
                        </div>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-[#1E3A5F] group-hover:text-[#0EA5E9] transition">
                        Education Conference
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="fas fa-map-marker-alt text-green-600 mr-1"></i> Catholic University, Mzuzu
                    </p>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Conference for educators, administrators, and stakeholders in Catholic education.
                    </p>
                    <button onclick="openModal('Education Conference', 'April 5, 2026', '8:00 AM', 'Catholic University, Mzuzu')" 
                            class="mt-4 bg-[#0EA5E9] text-white px-5 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition">
                        <i class="fas fa-calendar-plus mr-1"></i> Register
                    </button>
                </div>
            </div>
            
            <!-- Event 4: Community -->
            <div class="event-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group" data-category="community">
                <div class="relative overflow-hidden h-48">
                    <img src="{{ asset('images/news/news1.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                         alt="Community Outreach">
                    <div class="absolute top-4 left-4 bg-orange-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                        Community
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                        <div class="flex items-center gap-4 text-white text-sm">
                            <span><i class="far fa-calendar-alt mr-1"></i> April 12, 2026</span>
                            <span><i class="far fa-clock mr-1"></i> 2:00 PM</span>
                        </div>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-[#1E3A5F] group-hover:text-[#0EA5E9] transition">
                        Community Outreach Program
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="fas fa-map-marker-alt text-orange-600 mr-1"></i> Various Locations
                    </p>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Join us in serving our communities through various outreach programs and activities.
                    </p>
                    <button onclick="openModal('Community Outreach Program', 'April 12, 2026', '2:00 PM', 'Various Locations')" 
                            class="mt-4 bg-[#0EA5E9] text-white px-5 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition">
                        <i class="fas fa-calendar-plus mr-1"></i> Register
                    </button>
                </div>
            </div>
            
            <!-- Event 5: Liturgical -->
            <div class="event-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group" data-category="liturgical">
                <div class="relative overflow-hidden h-48">
                    <img src="{{ asset('images/news/news2.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                         alt="Easter Vigil Mass">
                    <div class="absolute top-4 left-4 bg-[#0EA5E9] text-white text-xs font-bold px-3 py-1 rounded-full">
                        Liturgical
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                        <div class="flex items-center gap-4 text-white text-sm">
                            <span><i class="far fa-calendar-alt mr-1"></i> April 19, 2026</span>
                            <span><i class="far fa-clock mr-1"></i> 7:00 PM</span>
                        </div>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-[#1E3A5F] group-hover:text-[#0EA5E9] transition">
                        Easter Vigil Mass
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="fas fa-map-marker-alt text-[#0EA5E9] mr-1"></i> St. Peter's Cathedral, Mzuzu
                    </p>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        Join us for the most solemn celebration of the Church's liturgical year, celebrating the Resurrection of Christ.
                    </p>
                    <button onclick="openModal('Easter Vigil Mass', 'April 19, 2026', '7:00 PM', 'St. Peter\'s Cathedral, Mzuzu')" 
                            class="mt-4 bg-[#0EA5E9] text-white px-5 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition">
                        <i class="fas fa-calendar-plus mr-1"></i> Register
                    </button>
                </div>
            </div>
            
            <!-- Event 6: Youth -->
            <div class="event-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group" data-category="youth">
                <div class="relative overflow-hidden h-48">
                    <img src="{{ asset('images/news/news3.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                         alt="Youth Retreat">
                    <div class="absolute top-4 left-4 bg-purple-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                        Youth
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                        <div class="flex items-center gap-4 text-white text-sm">
                            <span><i class="far fa-calendar-alt mr-1"></i> April 26, 2026</span>
                            <span><i class="far fa-clock mr-1"></i> 8:00 AM</span>
                        </div>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-[#1E3A5F] group-hover:text-[#0EA5E9] transition">
                        Youth Leadership Retreat
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="fas fa-map-marker-alt text-purple-600 mr-1"></i> Pastoral Centre, Mzuzu
                    </p>
                    <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                        A weekend retreat for young leaders to deepen their faith and develop leadership skills.
                    </p>
                    <button onclick="openModal('Youth Leadership Retreat', 'April 26, 2026', '8:00 AM', 'Pastoral Centre, Mzuzu')" 
                            class="mt-4 bg-[#0EA5E9] text-white px-5 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition">
                        <i class="fas fa-calendar-plus mr-1"></i> Register
                    </button>
                </div>
            </div>
            
        </div>
        
        <!-- View All Button (Load More) -->
        <div class="text-center mt-12">
            <a href="#" class="inline-flex items-center bg-[#0EA5E9] text-white px-8 py-3 rounded-full font-bold hover:bg-[#0284C7] transition shadow-md gap-2 text-sm">
                <i class="fas fa-sync-alt mr-2"></i> Load More Events
            </a>
        </div>
        
        <!-- Back Button -->
        <div class="mt-10 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-[#0EA5E9] font-semibold hover:text-[#0284C7] transition text-sm sm:text-base">
                <i class="fas fa-arrow-left mr-2"></i> Back to Home
            </a>
        </div>
        
    </div>
</section>

<!-- Modal Overlay -->
<div id="registrationModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold font-serif text-[#1E3A5F]">Register for Event</h2>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition text-2xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Modal Body -->
        <div class="p-6">
            <!-- Selected Event Display -->
            <div class="bg-[#0EA5E9]/5 rounded-lg p-4 border border-[#0EA5E9]/20 mb-6">
                <p class="text-xs text-gray-500">You are registering for:</p>
                <p id="modalEventName" class="font-bold text-[#1E3A5F] text-lg">Event Name</p>
                <div class="flex flex-wrap gap-3 text-sm text-gray-500 mt-1">
                    <span id="modalEventDate"><i class="far fa-calendar-alt mr-1"></i> Date</span>
                    <span id="modalEventTime"><i class="far fa-clock mr-1"></i> Time</span>
                    <span id="modalEventVenue"><i class="fas fa-map-marker-alt mr-1"></i> Venue</span>
                </div>
            </div>
            
            <form class="space-y-4" id="registrationForm">
                <input type="hidden" id="modalEventNameInput" value="">
                
                <!-- Full Name -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name *</label>
                    <input type="text" 
                           placeholder="Enter your full name" 
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                </div>
                
                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address *</label>
                    <input type="email" 
                           placeholder="Enter your email address" 
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                </div>
                
                <!-- Phone -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number *</label>
                    <input type="tel" 
                           placeholder="Enter your phone number" 
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                </div>
                
                <!-- Number of Participants -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Number of Participants</label>
                    <select class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                        <option value="10+">10+</option>
                    </select>
                </div>
                
                <!-- Special Needs -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Special Needs / Requirements</label>
                    <textarea rows="3" 
                              placeholder="Any special requirements (dietary, accessibility, etc.)" 
                              class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent"></textarea>
                </div>
                
                <!-- Terms -->
                <div class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1 text-[#0EA5E9]">
                    <p class="text-xs text-gray-500">I confirm that the information provided is accurate and I agree to receive communication regarding this event.</p>
                </div>
                
                <!-- Submit Button -->
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#0EA5E9] text-white py-3 rounded-lg font-bold hover:bg-[#0284C7] transition shadow-md">
                        <i class="fas fa-check-circle mr-2"></i> Register Now
                    </button>
                    <button type="button" onclick="closeModal()" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                        Cancel
                    </button>
                </div>
                
                <p class="text-xs text-gray-400 text-center mt-2">
                    * Fields are required. You will receive a confirmation email upon successful registration.
                </p>
            </form>
        </div>
    </div>
</div>

<script>
    // ─── Modal Functions ───────────────────────────────────────────────────────
    
    function openModal(name, date, time, venue) {
        document.getElementById('modalEventName').textContent = name;
        document.getElementById('modalEventNameInput').value = name;
        document.getElementById('modalEventDate').innerHTML = '<i class="far fa-calendar-alt mr-1"></i> ' + date;
        document.getElementById('modalEventTime').innerHTML = '<i class="far fa-clock mr-1"></i> ' + time;
        document.getElementById('modalEventVenue').innerHTML = '<i class="fas fa-map-marker-alt mr-1"></i> ' + venue;
        
        document.getElementById('registrationModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeModal() {
        document.getElementById('registrationModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    // ─── Close modal on outside click ──────────────────────────────────────────
    
    document.getElementById('registrationModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
    
    // ─── Close modal on Escape key ─────────────────────────────────────────────
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
    
    // ─── Form submission ────────────────────────────────────────────────────────
    
    document.getElementById('registrationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const eventName = document.getElementById('modalEventNameInput').value;
        alert('Thank you! You have successfully registered for "' + eventName + '". You will receive a confirmation email shortly.');
        closeModal();
        this.reset();
    });
    
    // ─── Category Filtering ─────────────────────────────────────────────────────
    
    const tabs = document.querySelectorAll('.category-tab');
    const items = document.querySelectorAll('.event-item');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => {
                t.classList.remove('active', 'bg-[#0EA5E9]', 'text-white');
                t.classList.add('bg-gray-200', 'text-gray-700');
            });
            
            this.classList.add('active', 'bg-[#0EA5E9]', 'text-white');
            this.classList.remove('bg-gray-200', 'text-gray-700');
            
            const selectedCategory = this.getAttribute('data-category');
            
            items.forEach(item => {
                if (selectedCategory === 'all' || item.getAttribute('data-category') === selectedCategory) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>

<style>
    /* Smooth modal animation */
    #registrationModal .bg-white {
        animation: modalFadeIn 0.3s ease;
    }
    
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }
</style>

@endsection