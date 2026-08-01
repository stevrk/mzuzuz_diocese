@extends('layouts.app')

@section('title', 'Event Registration - Catholic Diocese of Mzuzu')

@section('content')

<!-- Event Registration Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Event Registration
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Register for upcoming diocesan events, retreats, and conferences
            </p>
        </div>
        
        <!-- Upcoming Events Section -->
        <div>
            <h2 class="text-xl font-bold font-serif text-[#1E3A5F] mb-6">Upcoming Events</h2>
            <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
            
            <div class="space-y-4">
                
                <!-- Event 1 -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-2 py-0.5 rounded-full font-semibold">Upcoming</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Open</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#1E3A5F]">Priestly Ordination Mass</h3>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-500 mt-1">
                                <span><i class="fas fa-calendar-alt text-[#0EA5E9]"></i> March 15, 2026</span>
                                <span><i class="fas fa-clock text-[#0EA5E9]"></i> 9:00 AM</span>
                                <span><i class="fas fa-map-marker-alt text-[#0EA5E9]"></i> St. Peter's Cathedral, Mzuzu</span>
                                <span><i class="fas fa-users text-[#0EA5E9]"></i> Spaces: 150</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-2">Join us for the ordination of new priests to serve in the Diocese of Mzuzu.</p>
                        </div>
                        <button onclick="openModal('Priestly Ordination Mass', 'March 15, 2026', '9:00 AM', 'St. Peter\'s Cathedral, Mzuzu')" 
                                class="bg-[#0EA5E9] text-white px-6 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition whitespace-nowrap">
                            Register
                        </button>
                    </div>
                </div>
                
                <!-- Event 2 -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#1E3A5F] hover:shadow-lg transition">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-2 py-0.5 rounded-full font-semibold">Upcoming</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Open</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#1E3A5F]">Diocesan Youth Gathering</h3>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-500 mt-1">
                                <span><i class="fas fa-calendar-alt text-[#1E3A5F]"></i> March 22, 2026</span>
                                <span><i class="fas fa-clock text-[#1E3A5F]"></i> 10:00 AM</span>
                                <span><i class="fas fa-map-marker-alt text-[#1E3A5F]"></i> Pastoral Centre, Mzuzu</span>
                                <span><i class="fas fa-users text-[#1E3A5F]"></i> Spaces: 200</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-2">Annual youth gathering featuring talks, worship, fellowship, and leadership training for ages 15-35.</p>
                        </div>
                        <button onclick="openModal('Diocesan Youth Gathering', 'March 22, 2026', '10:00 AM', 'Pastoral Centre, Mzuzu')" 
                                class="bg-[#0EA5E9] text-white px-6 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition whitespace-nowrap">
                            Register
                        </button>
                    </div>
                </div>
                
                <!-- Event 3 -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9] hover:shadow-lg transition">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-2 py-0.5 rounded-full font-semibold">Upcoming</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Open</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#1E3A5F]">Education Conference</h3>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-500 mt-1">
                                <span><i class="fas fa-calendar-alt text-[#0EA5E9]"></i> April 5, 2026</span>
                                <span><i class="fas fa-clock text-[#0EA5E9]"></i> 8:00 AM</span>
                                <span><i class="fas fa-map-marker-alt text-[#0EA5E9]"></i> Catholic University, Mzuzu</span>
                                <span><i class="fas fa-users text-[#0EA5E9]"></i> Spaces: 100</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-2">Conference for educators, administrators, and stakeholders in Catholic education.</p>
                        </div>
                        <button onclick="openModal('Education Conference', 'April 5, 2026', '8:00 AM', 'Catholic University, Mzuzu')" 
                                class="bg-[#0EA5E9] text-white px-6 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition whitespace-nowrap">
                            Register
                        </button>
                    </div>
                </div>
                
            </div>
            
            <div class="text-center mt-6">
                <a href="#" class="inline-flex items-center text-[#0EA5E9] font-semibold hover:text-[#0284C7] transition text-sm">
                    View All Events <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-12 text-center">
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
                <!-- Hidden field to store event name -->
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
                
                <!-- Special Needs / Requirements -->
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
        // Set event details in modal
        document.getElementById('modalEventName').textContent = name;
        document.getElementById('modalEventNameInput').value = name;
        document.getElementById('modalEventDate').innerHTML = '<i class="far fa-calendar-alt mr-1"></i> ' + date;
        document.getElementById('modalEventTime').innerHTML = '<i class="far fa-clock mr-1"></i> ' + time;
        document.getElementById('modalEventVenue').innerHTML = '<i class="fas fa-map-marker-alt mr-1"></i> ' + venue;
        
        // Show modal
        document.getElementById('registrationModal').classList.remove('hidden');
        
        // Prevent body scroll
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
    
    // ─── Form submission (for demo) ────────────────────────────────────────────
    
    document.getElementById('registrationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get the event name
        const eventName = document.getElementById('modalEventNameInput').value;
        
        // Show success message
        alert('Thank you! You have successfully registered for "' + eventName + '". You will receive a confirmation email shortly.');
        
        // Close modal
        closeModal();
        
        // Reset form (optional)
        this.reset();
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