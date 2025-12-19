<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>EZY Skills</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-white-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-screen mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        <footer class="bg-[#003F7D] text-white py-12 px-6 md:px-12 mt-20">
        <div class="max-w-7xl mx-auto">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 border-b border-gray-700 pb-10">
                
                <div class="lg:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <img src="{{ asset('storage/images/footer-logo.png') }}" alt="Ezy Skills Logo" class="h-8">
                        <span class="text-2xl font-bold">EZY SKILLS</span>
                    </div>
                    
                    <p class="text-wihte-300 text-sm max-w-sm mb-6">
                        Let Us build your career together Be the first person to transform yourself with our unique & world class corporate level trainings.
                    </p>

                    <h4 class="text-lg font-semibold mb-3">Subscribe Our Newsletter</h4>
                    <div class="flex">
                        <input 
                            type="email" 
                            placeholder="Your Email address" 
                            class="p-3 w-full max-w-xs bg-transparent border-b border-gray-500 text-sm text-white focus:outline-none focus:border-[#FF8B36]"
                            aria-label="Email subscription"
                        />
                        <button class="bg-[#FF8B36] w-12 h-16 flex-shrink-0 flex items-center justify-center rounded-r-lg">
                            <span class="text-white text-xl">></span>
                        </button>
                    </div>
                </div>

                <div>
                    <h4 class="text-2xl font-semibold mb-6">Quick <span class="text-[#FF8B36]">Links</span></h4>
                    <ul class="space-y-3 text-gray-300 text-base">
                        <li><a href="#" class="hover:text-[#FF8B36] transition duration-150 text-decoration-none text-white">Home</a></li>
                        <li><a href="#" class="hover:text-[#FF8B36] transition duration-150 text-decoration-none text-white">Our Story</a></li>
                        <li><a href="#" class="hover:text-[#FF8B36] transition duration-150 text-decoration-none text-white">Best Courses</a></li>
                        <li><a href="#" class="hover:text-[#FF8B36] transition duration-150 text-decoration-none text-white">Your FAQ's</a></li>
                        <li><a href="#" class="hover:text-[#FF8B36] transition duration-150 text-decoration-none text-white">Cancellation & Refunds</a></li>
                        <li><a href="#" class="hover:text-[#FF8B36] transition duration-150 text-decoration-none text-white">Contact Us</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-2xl font-semibold mb-6">Contact <span class="text-[#FF8B36]">Us</span></h4>
                    <address class="space-y-4 text-gray-300 text-base not-italic">
                        <div class="flex items-start space-x-3">
                            <span class="text-xl pt-1">📍</span> 
                            <p>
                                Navakethan Complex, 6th Floor, 605, 606 A&P opp, Clock Tower, SD Road, Secunderabad, Telangana 500003
                            </p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="text-xl">📧</span> 
                            <p><a href="mailto:info@ezyskills.in" class="hover:text-[#FF8B36] text-decoration-none text-white">info@ezyskills.in</a></p>
                        </div>
                        <div class="flex flex-col space-y-1">
                            <div class="flex items-center space-x-3">
                                <span class="text-xl">📞</span> 
                                <p><a href="tel:+918428448903" class="hover:text-[#FF8B36] text-decoration-none text-white">+91 8428448903</a></p>
                            </div>
                             <p class="ml-8"><a href="tel:+919475484959" class="hover:text-[#FF8B36] text-decoration-none text-white">+91 9475484959</a></p>
                        </div>
                    </address>
                </div>

            </div>

            <div class="flex flex-col md:flex-row justify-between items-center pt-5 text-gray-400 text-sm">
                
                <div class="flex space-x-4 order-1 md:order-2">
                    <a href="#" class="hover:text-white transition duration-150 text-decoration-none text-white">Terms & Conditions</a>
                    <a href="#" class="hover:text-white transition duration-150 text-decoration-none text-white">Privacy Policy</a>
                </div>

                <div class="flex space-x-6 order-2 md:order-1 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition duration-150 text-decoration-none text-white">f</a> <a href="#" class="hover:text-white transition duration-150 text-decoration-none text-white">t</a> <a href="#" class="hover:text-white transition duration-150 text-decoration-none text-white">in</a> <a href="#" class="hover:text-white transition duration-150 text-decoration-none text-white">i</a> </div>
            </div>

        </div>
    </footer>
    </body>
</html>
