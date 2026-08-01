@extends('layouts.app')

@section('title', 'Mass Intentions - Catholic Diocese of Mzuzu')

@section('content')

<!-- Mass Intentions Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Mass Intentions
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Request a Mass to be offered for your loved ones or special intentions
            </p>
        </div>
        
        <!-- Introduction -->
        <div class="mb-12">
            <p class="text-gray-600 leading-relaxed text-base sm:text-lg">
                The Holy Mass is the greatest prayer we can offer. You may request a Mass to be celebrated 
                for the repose of a departed soul, for healing, thanksgiving, or any special intention. 
                Mass intentions are offered at our parishes across the Diocese.
            </p>
        </div>
        
        <!-- Request Form and Info -->
        <div class="grid md:grid-cols-3 gap-8">
            
            <!-- Left Column: Information -->
            <div class="md:col-span-1 space-y-6">
                
                <!-- What is a Mass Intention? -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9]">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-question-circle text-[#0EA5E9]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">What is a Mass Intention?</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        A Mass Intention is a request for a priest to offer the Holy Mass for a specific 
                        person or intention. It is a powerful way to intercede for your loved ones.
                    </p>
                </div>
                
                <!-- Why Request a Mass -->
                <div class="bg-gray-50 rounded-2xl p-6 border-l-4 border-[#1E3A5F]">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#1E3A5F]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-heart text-[#1E3A5F]"></i>
                        </div>
                        <h3 class="font-bold text-[#1E3A5F]">Why Request a Mass?</h3>
                    </div>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li>• For the repose of departed loved ones</li>
                        <li>• For healing of the sick</li>
                        <li>• For thanksgiving and blessings</li>
                        <li>• For special intentions and needs</li>
                        <li>• For anniversaries and birthdays</li>
                    </ul>
                </div>
                
                <!-- Contact for More Info -->
                <div class="bg-[#0EA5E9]/5 rounded-2xl p-6 border border-[#0EA5E9]/20">
                    <h4 class="font-bold text-[#1E3A5F] text-sm mb-2">Need Help?</h4>
                    <p class="text-sm text-gray-500">Contact the Pastoral Office for assistance</p>
                    <div class="mt-3 space-y-1 text-sm text-gray-600">
                        <p><i class="fas fa-phone text-[#0EA5E9] w-5"></i> +265 (0) 123 456 789</p>
                        <p><i class="fas fa-envelope text-[#0EA5E9] w-5"></i> pastoral@mzuzudiocese.org</p>
                    </div>
                </div>
                
            </div>
            
            <!-- Right Column: Request Form -->
            <div class="md:col-span-2">
                <div class="bg-gray-50 rounded-2xl p-6 sm:p-8">
                    <h2 class="text-xl font-bold font-serif text-[#1E3A5F] mb-6">Request a Mass Intention</h2>
                    
                    <form class="space-y-4">
                        <!-- Your Name -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Your Name *</label>
                            <input type="text" 
                                   placeholder="Enter your full name" 
                                   class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                        </div>
                        
                        <!-- Your Email -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Your Email *</label>
                            <input type="email" 
                                   placeholder="Enter your email address" 
                                   class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                        </div>
                        
                        <!-- Your Phone -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Your Phone Number</label>
                            <input type="tel" 
                                   placeholder="Enter your phone number" 
                                   class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                        </div>
                        
                        <!-- Intention Type -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Type of Intention *</label>
                            <select class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                                <option value="">— Select an option —</option>
                                <option value="repose">For the Repose of a Departed Soul</option>
                                <option value="healing">For Healing of the Sick</option>
                                <option value="thanksgiving">For Thanksgiving</option>
                                <option value="anniversary">For an Anniversary</option>
                                <option value="birthday">For a Birthday</option>
                                <option value="special">For a Special Intention</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <!-- Intention Details -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Intention Details *</label>
                            <textarea rows="4" 
                                      placeholder="Please provide details about your intention (name of deceased, person to pray for, special occasion, etc.)" 
                                      class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent"></textarea>
                        </div>
                        
                        <!-- Preferred Parish -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Preferred Parish</label>
                            <select class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                                <option value="">— Select a parish —</option>
                                <option value="cathedral">St. Peter's Cathedral, Mzuzu</option>
                                <option value="st-joseph">St. Joseph the Worker, Chibavi</option>
                                <option value="our-lady">Our Lady of Fatima, Zolozolo</option>
                                <option value="st-patrick">St. Patrick's, Rumphi</option>
                                <option value="sacred-heart">Sacred Heart, Mzuzu</option>
                                <option value="st-anne">St. Anne's, Nkhata Bay</option>
                                <option value="st-john">St. John's, Mzambazi</option>
                                <option value="holy-trinity">Holy Trinity, Mbalachanda</option>
                                <option value="other">Other (specify below)</option>
                            </select>
                        </div>
                        
                        <!-- Other Parish -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">If Other, please specify</label>
                            <input type="text" 
                                   placeholder="Enter parish name" 
                                   class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                        </div>
                        
                        <!-- Preferred Date -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Preferred Date (Optional)</label>
                            <input type="date" 
                                   class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                        </div>
                        
                       
                        <!-- Submit Button -->
                        <button type="submit" class="w-full bg-[#0EA5E9] text-white py-3 rounded-lg font-bold hover:bg-[#0284C7] transition shadow-md">
                            <i class="fas fa-praying-hands mr-2"></i> Submit Mass Intention
                        </button>
                        
                        <p class="text-xs text-gray-400 text-center mt-2">
                            * Fields are required. Your request will be forwarded to the chosen parish.
                        </p>
                    </form>
                </div>
            </div>
            
        </div>
        
        
        
    </div>
</section>

@endsection