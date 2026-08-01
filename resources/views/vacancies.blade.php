@extends('layouts.app')

@section('title', 'Vacancies - Catholic Diocese of Mzuzu')

@section('content')

<!-- Vacancies Content -->
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-6xl mx-auto px-5">
        
        <!-- Page Title -->
        <div class="mb-12 text-center">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold font-serif text-[#1E3A5F] mb-4">
                Vacancies
            </h1>
            <div class="w-24 h-1 bg-[#0EA5E9] mx-auto rounded-full"></div>
            <p class="mt-4 text-sm sm:text-base md:text-lg text-gray-500 max-w-2xl mx-auto">
                Employment, internships, and volunteer opportunities within the Diocese of Mzuzu
            </p>
        </div>
        
        
        
        <!-- Email Subscription for Vacancy Alerts -->
        <div class="mb-12 bg-[#0EA5E9]/5 rounded-2xl p-6 sm:p-8 border border-[#0EA5E9]/20">
            <div class="flex flex-col md:flex-row items-center gap-4">
                <div class="flex-1">
                    <h3 class="text-lg sm:text-xl font-bold text-[#1E3A5F]">Get Vacancy Alerts</h3>
                    <p class="text-sm text-gray-500">Subscribe to receive email notifications when new vacancies are posted.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                    <input type="email" 
                           placeholder="Your email address" 
                           class="flex-1 px-4 py-2 rounded-lg border border-gray-300 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] focus:border-transparent">
                    <button class="bg-[#0EA5E9] text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#0284C7] transition whitespace-nowrap">
                        <i class="fas fa-bell mr-2"></i> Subscribe
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Category Tabs -->
        <div class="flex flex-wrap justify-center gap-3 mb-10">
            <button class="category-tab active bg-[#0EA5E9] text-white px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0284C7] transition shadow-md" data-category="all">
                All
            </button>
            <button class="category-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0EA5E9] hover:text-white transition" data-category="schools">
                Schools
            </button>
            <button class="category-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0EA5E9] hover:text-white transition" data-category="healthcare">
                Healthcare
            </button>
            <button class="category-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0EA5E9] hover:text-white transition" data-category="administration">
                Administration
            </button>
            <button class="category-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0EA5E9] hover:text-white transition" data-category="pastoral">
                Pastoral
            </button>
            <button class="category-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-bold text-sm hover:bg-[#0EA5E9] hover:text-white transition" data-category="internships">
                Internships
            </button>
        </div>
        
        <!-- Current Job Openings -->
        <div class="mb-12">
            <h2 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F] mb-6">Current Job Openings</h2>
            <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
            
            <div class="space-y-4">
                
                <!-- Job Opening 1 - Schools -->
                <div class="vacancy-item bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9] hover:shadow-lg transition" data-category="schools">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-2 py-0.5 rounded-full font-semibold">Schools</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Active</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#1E3A5F]">Secondary School Teacher - Mathematics</h3>
                            <p class="text-sm text-gray-500">St. Peter's Secondary School, Mzuzu</p>
                            <p class="text-sm text-gray-500">Deadline: August 30, 2026</p>
                        </div>
                        <a href="#" class="bg-[#0EA5E9] text-white px-6 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition whitespace-nowrap">
                            View Details
                        </a>
                    </div>
                </div>
                
                <!-- Job Opening 2 - Healthcare -->
                <div class="vacancy-item bg-gray-50 rounded-2xl p-6 border-l-4 border-[#1E3A5F] hover:shadow-lg transition" data-category="healthcare">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-2 py-0.5 rounded-full font-semibold">Healthcare</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Active</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#1E3A5F]">Clinical Officer</h3>
                            <p class="text-sm text-gray-500">St. John's Hospital, Nkhata Bay</p>
                            <p class="text-sm text-gray-500">Deadline: August 25, 2026</p>
                        </div>
                        <a href="#" class="bg-[#0EA5E9] text-white px-6 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition whitespace-nowrap">
                            View Details
                        </a>
                    </div>
                </div>
                
                <!-- Job Opening 3 - Administration -->
                <div class="vacancy-item bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9] hover:shadow-lg transition" data-category="administration">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs bg-[#0EA5E9]/10 text-[#0EA5E9] px-2 py-0.5 rounded-full font-semibold">Administration</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Active</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#1E3A5F]">Finance Officer</h3>
                            <p class="text-sm text-gray-500">Diocesan Finance Office, Mzuzu</p>
                            <p class="text-sm text-gray-500">Deadline: September 5, 2026</p>
                        </div>
                        <a href="#" class="bg-[#0EA5E9] text-white px-6 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition whitespace-nowrap">
                            View Details
                        </a>
                    </div>
                </div>
                
                <!-- Job Opening 4 - Pastoral -->
                <div class="vacancy-item bg-gray-50 rounded-2xl p-6 border-l-4 border-[#1E3A5F] hover:shadow-lg transition" data-category="pastoral">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs bg-[#1E3A5F]/10 text-[#1E3A5F] px-2 py-0.5 rounded-full font-semibold">Pastoral</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Active</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#1E3A5F]">Youth Coordinator</h3>
                            <p class="text-sm text-gray-500">Pastoral Directorate, Mzuzu</p>
                            <p class="text-sm text-gray-500">Deadline: September 10, 2026</p>
                        </div>
                        <a href="#" class="bg-[#0EA5E9] text-white px-6 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition whitespace-nowrap">
                            View Details
                        </a>
                    </div>
                </div>
                
                <!-- Job Opening 5 - Internship -->
                <div class="vacancy-item bg-gray-50 rounded-2xl p-6 border-l-4 border-[#0EA5E9] hover:shadow-lg transition" data-category="internships">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full font-semibold">Internship</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Active</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#1E3A5F]">Communications Intern</h3>
                            <p class="text-sm text-gray-500">Diocesan Communications Office, Mzuzu</p>
                            <p class="text-sm text-gray-500">Deadline: September 15, 2026</p>
                        </div>
                        <a href="#" class="bg-[#0EA5E9] text-white px-6 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition whitespace-nowrap">
                            View Details
                        </a>
                    </div>
                </div>
                
                <!-- Job Opening 6 - Volunteer -->
                <div class="vacancy-item bg-gray-50 rounded-2xl p-6 border-l-4 border-[#1E3A5F] hover:shadow-lg transition" data-category="pastoral">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full font-semibold">Volunteer</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Active</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#1E3A5F]">Youth Ministry Volunteer</h3>
                            <p class="text-sm text-gray-500">Pastoral Directorate, Mzuzu</p>
                            <p class="text-sm text-gray-500">Deadline: September 20, 2026</p>
                        </div>
                        <a href="#" class="bg-[#0EA5E9] text-white px-6 py-2 rounded-lg font-semibold text-sm hover:bg-[#0284C7] transition whitespace-nowrap">
                            View Details
                        </a>
                    </div>
                </div>
                
            </div>
        </div>
        
        <!-- Application Guidelines -->
        <div class="mb-12 bg-gray-50 rounded-2xl p-6 sm:p-8 border-l-4 border-[#0EA5E9]">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-[#0EA5E9]/10 rounded-full flex items-center justify-center">
                    <i class="fas fa-file-alt text-[#0EA5E9] text-lg sm:text-xl"></i>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F]">Application Guidelines</h2>
            </div>
            
            <div class="space-y-3 text-sm sm:text-base text-gray-600">
                <p><span class="font-semibold text-[#1E3A5F]">1.</span> Review the job description carefully to ensure you meet the qualifications.</p>
                <p><span class="font-semibold text-[#1E3A5F]">2.</span> Prepare your application package including:</p>
                <ul class="ml-6 list-disc space-y-1 text-gray-500">
                    <li>Cover letter addressed to the HR Office</li>
                    <li>Updated Curriculum Vitae (CV)</li>
                    <li>Copies of academic and professional certificates</li>
                    <li>Three reference letters (one from a parish priest or religious leader)</li>
                    <li>Application form (download below)</li>
                </ul>
                <p><span class="font-semibold text-[#1E3A5F]">3.</span> Submit your application by the deadline stated in the job posting.</p>
                <p><span class="font-semibold text-[#1E3A5F]">4.</span> Shortlisted candidates will be contacted for interviews.</p>
            </div>
            
            <!-- Downloadable Forms -->
            <div class="mt-6">
                <h4 class="font-semibold text-[#1E3A5F] mb-3">Download Application Forms</h4>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="#" class="flex items-center gap-3 bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200">
                        <i class="fas fa-file-pdf text-red-500 text-lg"></i>
                        <span class="text-sm text-gray-700">Application Form (PDF)</span>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                    <a href="#" class="flex items-center gap-3 bg-white p-3 rounded-lg hover:shadow-md transition border border-gray-200">
                        <i class="fas fa-file-word text-blue-500 text-lg"></i>
                        <span class="text-sm text-gray-700">Application Form (Word)</span>
                        <span class="text-xs text-[#0EA5E9] font-medium flex items-center gap-1 ml-auto">
                            <i class="fas fa-download"></i> Download
                        </span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Contact HR Office -->
        <div class="mb-12 bg-[#1E3A5F]/5 rounded-2xl p-6 sm:p-8">
            <h3 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F] mb-4 text-center">Contact the HR Office</h3>
            <p class="text-gray-600 text-center text-sm sm:text-base mb-6">
                For inquiries about vacancies, internships, or volunteer opportunities, please contact our Human Resources Office.
            </p>
            <div class="flex flex-col sm:flex-row flex-wrap justify-center gap-4 sm:gap-6 text-xs sm:text-sm">
                <div class="flex items-center justify-center gap-2 text-gray-600">
                    <i class="fas fa-phone text-[#0EA5E9]"></i>
                    <span>+265 (0) 123 456 789</span>
                </div>
                <div class="flex items-center justify-center gap-2 text-gray-600">
                    <i class="fas fa-envelope text-[#0EA5E9]"></i>
                    <span>hr@mzuzudiocese.org</span>
                </div>
                <div class="flex items-center justify-center gap-2 text-gray-600">
                    <i class="fas fa-map-marker-alt text-[#0EA5E9]"></i>
                    <span>Diocese of Mzuzu, P.O. Box 150, Mzuzu, Malawi</span>
                </div>
            </div>
        </div>
        
        <!-- Past Vacancies (Archival System) -->
        <div class="mb-12">
            <h2 class="text-xl sm:text-2xl font-bold font-serif text-[#1E3A5F] mb-6">Past Vacancies</h2>
            <div class="w-16 h-1 bg-[#0EA5E9] rounded-full mb-6"></div>
            
            <div class="space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg border border-gray-200 hover:shadow-md transition">
                    <div>
                        <h4 class="font-semibold text-[#1E3A5F] text-sm">Primary School Teacher - English</h4>
                        <p class="text-xs text-gray-500">St. Mary's Primary School | Closed: July 15, 2026</p>
                    </div>
                    <span class="text-xs text-gray-400 mt-2 sm:mt-0">Archived</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg border border-gray-200 hover:shadow-md transition">
                    <div>
                        <h4 class="font-semibold text-[#1E3A5F] text-sm">Nurse - Midwife</h4>
                        <p class="text-xs text-gray-500">St. Joseph's Health Centre | Closed: June 30, 2026</p>
                    </div>
                    <span class="text-xs text-gray-400 mt-2 sm:mt-0">Archived</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg border border-gray-200 hover:shadow-md transition">
                    <div>
                        <h4 class="font-semibold text-[#1E3A5F] text-sm">Administrative Assistant</h4>
                        <p class="text-xs text-gray-500">Diocesan Finance Office | Closed: June 10, 2026</p>
                    </div>
                    <span class="text-xs text-gray-400 mt-2 sm:mt-0">Archived</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between bg-gray-50 p-4 rounded-lg border border-gray-200 hover:shadow-md transition">
                    <div>
                        <h4 class="font-semibold text-[#1E3A5F] text-sm">Community Development Officer</h4>
                        <p class="text-xs text-gray-500">Catholic Development Department | Closed: May 30, 2026</p>
                    </div>
                    <span class="text-xs text-gray-400 mt-2 sm:mt-0">Archived</span>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="#" class="inline-flex items-center text-[#0EA5E9] font-semibold hover:text-[#0284C7] transition text-sm">
                    View All Past Vacancies <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-[#0EA5E9] font-semibold hover:text-[#0284C7] transition text-sm sm:text-base">
                <i class="fas fa-arrow-left mr-2"></i> Back to Home
            </a>
        </div>
        
    </div>
</section>

<script>
    // ─── Category Filtering ─────────────────────────────────────────────────────
    
    const tabs = document.querySelectorAll('.category-tab');
    const items = document.querySelectorAll('.vacancy-item');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Remove active class from all tabs
            tabs.forEach(t => {
                t.classList.remove('active', 'bg-[#0EA5E9]', 'text-white');
                t.classList.add('bg-gray-200', 'text-gray-700');
            });
            
            // Add active class to clicked tab
            this.classList.add('active', 'bg-[#0EA5E9]', 'text-white');
            this.classList.remove('bg-gray-200', 'text-gray-700');
            
            // Get selected category
            const selectedCategory = this.getAttribute('data-category');
            
            // Filter items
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

@endsection