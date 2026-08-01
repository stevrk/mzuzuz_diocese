@extends('layouts.app')

@section('title', 'Contact Us - Catholic Diocese of Mzuzu')

@section('content')

<!-- Contact Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-6xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Contact Us
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Get in touch with the Catholic Diocese of Mzuzu
            </p>
        </div>
        
        <!-- Two Column Layout -->
        <div class="grid lg:grid-cols-2 gap-10">
            
            <!-- LEFT COLUMN: Contact Information -->
            <div>
                <!-- Diocese Office Contacts -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F] mb-4">Diocese Office Contacts</h2>
                    <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
                    
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-[#0EA5E9] text-lg"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-[#1E3A5F]">Physical Address</p>
                                <p class="text-gray-500 text-sm">Catholic Diocese of Mzuzu, Mzuzu, Malawi</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-mailbox text-[#0EA5E9] text-lg"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-[#1E3A5F]">Postal Address</p>
                                <p class="text-gray-500 text-sm">P.O. Box 150, Mzuzu, Malawi</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Email Addresses and Phone Numbers -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F] mb-4">Email & Phone</h2>
                    <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
                    
                    <div class="space-y-4">
                        <!-- General -->
                        <div class="bg-gray-50 rounded-xl p-4 border-l-4 border-[#0EA5E9]">
                            <p class="font-semibold text-[#1E3A5F] text-sm">General Inquiries</p>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 mt-1 text-sm">
                                <span class="text-gray-600"><i class="fas fa-envelope text-[#0EA5E9] w-5"></i> info@mzuzudiocese.org</span>
                                <span class="text-gray-600"><i class="fas fa-phone text-[#0EA5E9] w-5"></i> +265 (0) 123 456 789</span>
                            </div>
                        </div>
                        
                        <!-- Bishop's Office -->
                        <div class="bg-gray-50 rounded-xl p-4 border-l-4 border-[#1E3A5F]">
                            <p class="font-semibold text-[#1E3A5F] text-sm">Bishop's Office</p>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 mt-1 text-sm">
                                <span class="text-gray-600"><i class="fas fa-envelope text-[#1E3A5F] w-5"></i> bishop@mzuzudiocese.org</span>
                                <span class="text-gray-600"><i class="fas fa-phone text-[#1E3A5F] w-5"></i> +265 (0) 123 456 789</span>
                            </div>
                        </div>
                        
                        <!-- Finance Office -->
                        <div class="bg-gray-50 rounded-xl p-4 border-l-4 border-[#0EA5E9]">
                            <p class="font-semibold text-[#1E3A5F] text-sm">Finance Office</p>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 mt-1 text-sm">
                                <span class="text-gray-600"><i class="fas fa-envelope text-[#0EA5E9] w-5"></i> finance@mzuzudiocese.org</span>
                                <span class="text-gray-600"><i class="fas fa-phone text-[#0EA5E9] w-5"></i> +265 (0) 123 456 789</span>
                            </div>
                        </div>
                        
                        <!-- Pastoral Office -->
                        <div class="bg-gray-50 rounded-xl p-4 border-l-4 border-[#1E3A5F]">
                            <p class="font-semibold text-[#1E3A5F] text-sm">Pastoral Office</p>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 mt-1 text-sm">
                                <span class="text-gray-600"><i class="fas fa-envelope text-[#1E3A5F] w-5"></i> pastoral@mzuzudiocese.org</span>
                                <span class="text-gray-600"><i class="fas fa-phone text-[#1E3A5F] w-5"></i> +265 (0) 123 456 789</span>
                            </div>
                        </div>
                        
                        <!-- Human Resources -->
                        <div class="bg-gray-50 rounded-xl p-4 border-l-4 border-[#0EA5E9]">
                            <p class="font-semibold text-[#1E3A5F] text-sm">Human Resources</p>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 mt-1 text-sm">
                                <span class="text-gray-600"><i class="fas fa-envelope text-[#0EA5E9] w-5"></i> hr@mzuzudiocese.org</span>
                                <span class="text-gray-600"><i class="fas fa-phone text-[#0EA5E9] w-5"></i> +265 (0) 123 456 789</span>
                            </div>
                        </div>
                        
                        <!-- Social Development -->
                        <div class="bg-gray-50 rounded-xl p-4 border-l-4 border-[#1E3A5F]">
                            <p class="font-semibold text-[#1E3A5F] text-sm">Social Development</p>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 mt-1 text-sm">
                                <span class="text-gray-600"><i class="fas fa-envelope text-[#1E3A5F] w-5"></i> socialdevelopment@mzuzudiocese.org</span>
                                <span class="text-gray-600"><i class="fas fa-phone text-[#1E3A5F] w-5"></i> +265 (0) 123 456 789</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Office Locations -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F] mb-4">Office Locations</h2>
                    <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
                    
                    <div class="space-y-3">
                        <div class="flex items-start gap-3 bg-gray-50 rounded-xl p-4">
                            <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-building text-[#0EA5E9]"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-[#1E3A5F] text-sm">Diocesan Curia</p>
                                <p class="text-gray-500 text-xs">Mzuzu City, near St. Peter's Cathedral</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-gray-50 rounded-xl p-4">
                            <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-church text-[#1E3A5F]"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-[#1E3A5F] text-sm">Pastoral Centre</p>
                                <p class="text-gray-500 text-xs">Mzuzu, along M1 Road</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 bg-gray-50 rounded-xl p-4">
                            <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-hospital text-[#0EA5E9]"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-[#1E3A5F] text-sm">St. John's Hospital</p>
                                <p class="text-gray-500 text-xs">Nkhata Bay</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media Links -->
                <div>
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F] mb-4">Connect With Us</h2>
                    <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
                    
                    <div class="flex flex-wrap gap-3">
                        <a href="#" class="w-12 h-12 bg-[#1877F2] text-white rounded-full flex items-center justify-center hover:scale-110 transition shadow-md">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-[#FF0000] text-white rounded-full flex items-center justify-center hover:scale-110 transition shadow-md">
                            <i class="fab fa-youtube text-lg"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-[#25D366] text-white rounded-full flex items-center justify-center hover:scale-110 transition shadow-md">
                            <i class="fab fa-whatsapp text-lg"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-[#1DA1F2] text-white rounded-full flex items-center justify-center hover:scale-110 transition shadow-md">
                            <i class="fab fa-twitter text-lg"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-[#E4405F] text-white rounded-full flex items-center justify-center hover:scale-110 transition shadow-md">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- RIGHT COLUMN: Online Contact Form -->
            <div>
                <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 sticky top-24">
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F] mb-6">Send Us a Message</h2>
                    <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
                    
                    <form class="space-y-4">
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
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number</label>
                            <input type="tel" 
                                   placeholder="Enter your phone number" 
                                   class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                        </div>
                        
                        <!-- Subject -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Subject *</label>
                            <select class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                                <option value="">— Select a subject —</option>
                                <option value="general">General Inquiry</option>
                                <option value="pastoral">Pastoral Matter</option>
                                <option value="finance">Finance / Donation</option>
                                <option value="event">Event Registration</option>
                                <option value="vacancy">Vacancy / Employment</option>
                                <option value="mass">Mass Intention</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <!-- Message -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Message *</label>
                            <textarea rows="5" 
                                      placeholder="Type your message here..." 
                                      class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent"></textarea>
                        </div>
                        
                        <!-- Terms -->
                        <div class="flex items-start gap-2">
                            <input type="checkbox" class="mt-1 text-[#0EA5E9]">
                            <p class="text-xs text-gray-500">I agree to the processing of my personal data for the purpose of responding to my inquiry.</p>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="w-full bg-[#0EA5E9] text-white py-3 rounded-lg font-bold hover:bg-[#0284C7] transition shadow-md">
                            <i class="fas fa-paper-plane mr-2"></i> Send Message
                        </button>
                        
                        <p class="text-xs text-gray-400 text-center mt-2">
                            * Fields are required. We will respond to your message within 2-3 business days.
                        </p>
                    </form>
                </div>
            </div>
            
        </div>
        
        
    </div>
</section>

@endsection