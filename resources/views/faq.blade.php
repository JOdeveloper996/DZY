<x-guest-layout>

    <!-- Top Hero Section (Orange Background) -->
    <div class="top-hero">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-32 z-10">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white text-center drop-shadow-lg">
                Frequently Asked Questions
            </h1>
        </div>
    </div>

    <!-- Main Content Card (White, Overlapping) -->
    <main class="flex-grow">
        <div class="relative -mt-40 md:-mt-32 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 z-20">
            <div class="bg-white rounded-3xl shadow-2xl p-6 md:p-10 lg:p-12">
                
                <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">General Inquiries</h2>

                <!-- FAQ Accordion Structure using Alpine.js -->
                <div x-data="{ openId: 1 }" class="space-y-4">
                    
                    {{-- 1. Question 1 --}}
                    <div x-data="{ id: 1 }" class="border-b border-gray-200 py-4">
                        <button @click="openId = openId === id ? null : id" 
                                :aria-expanded="openId === id"
                                class="flex justify-between items-start w-full text-left text-lg font-semibold text-gray-800 focus:outline-none">
                            <span class="pt-1">Who is eligible for this program?</span>
                            <div class="faq-icon-plus text-ezy-orange w-6 h-6 flex-shrink-0 relative">
                                <!-- Plus/Minus Icon using SVG -->
                                <svg class="absolute inset-0 transition-transform duration-300" 
                                     :class="{ 'rotate-0': openId !== id, 'rotate-45': openId === id }" 
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                            </div>
                        </button>
                        
                        <div x-show="openId === id" x-collapse>
                            <div class="pt-4 text-gray-600 space-y-3 pl-1">
                                <p>Any Degree/Btech/BE/Mtech/Final year, Passed outs, Individuals, Employees are eligible for the program.</p>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Question 2 --}}
                    <div x-data="{ id: 2 }" class="border-b border-gray-200 py-4">
                        <button @click="openId = openId === id ? null : id" 
                                :aria-expanded="openId === id"
                                class="flex justify-between items-start w-full text-left text-lg font-semibold text-gray-800 focus:outline-none">
                            <span class="pt-1">What is the duration of the program?</span>
                            <div class="faq-icon-plus text-ezy-orange w-6 h-6 flex-shrink-0 relative">
                                <svg class="absolute inset-0 transition-transform duration-300" 
                                     :class="{ 'rotate-0': openId !== id, 'rotate-45': openId === id }" 
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                            </div>
                        </button>
                        
                        <div x-show="openId === id" x-collapse>
                            <div class="pt-4 text-gray-600 pl-1">
                                The program duration varies between 4 and 6 months depending on the course selection and student pace.
                            </div>
                        </div>
                    </div>
                    
                    {{-- 3. Question 3 --}}
                    <div x-data="{ id: 3 }" class="border-b border-gray-200 py-4">
                        <button @click="openId = openId === id ? null : id" 
                                :aria-expanded="openId === id"
                                class="flex justify-between items-start w-full text-left text-lg font-semibold text-gray-800 focus:outline-none">
                            <span class="pt-1">Do I get the assured placement?</span>
                            <div class="faq-icon-plus text-ezy-orange w-6 h-6 flex-shrink-0 relative">
                                <svg class="absolute inset-0 transition-transform duration-300" 
                                     :class="{ 'rotate-0': openId !== id, 'rotate-45': openId === id }" 
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                            </div>
                        </button>
                        
                        <div x-show="openId === id" x-collapse>
                            <div class="pt-4 text-gray-600 pl-1">
                                While we offer extensive career support, interview preparation, and connect you with our hiring partners, placement assurance is subject to candidate performance and market conditions.
                            </div>
                        </div>
                    </div>

                    {{-- 4. Question 4 --}}
                    <div x-data="{ id: 4 }" class="border-b border-gray-200 py-4">
                        <button @click="openId = openId === id ? null : id" 
                                :aria-expanded="openId === id"
                                class="flex justify-between items-start w-full text-left text-lg font-semibold text-gray-800 focus:outline-none">
                            <span class="pt-1">Can we take this course online?</span>
                            <div class="faq-icon-plus text-ezy-orange w-6 h-6 flex-shrink-0 relative">
                                <svg class="absolute inset-0 transition-transform duration-300" 
                                     :class="{ 'rotate-0': openId !== id, 'rotate-45': openId === id }" 
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                            </div>
                        </button>
                        
                        <div x-show="openId === id" x-collapse>
                            <div class="pt-4 text-gray-600 pl-1">
                                Yes, all of our courses are available in a fully online, live-interactive format, allowing you to participate from anywhere in the world.
                            </div>
                        </div>
                    </div>

                </div>
                <!-- End of FAQ Accordion -->
    </x-guest-layout>