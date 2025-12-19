<x-guest-layout>
    
<div class="w-full py-16 px-4 sm:px-6 lg:px-8 bg-white-100 min-h-[calc(100vh-80px)] flex flex-col justify-center">

    <h1 class="text-5xl font-extrabold text-[#003F7D] text-center mb-16">
        Choose The <span class="text-[#FF8B36]">Course</span>
    </h1>

    <div class="max-w-[1350px] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

        <div class="flex justify-center lg:justify-end">
            <div class="bg-white p-10 rounded-3xl shadow-2xl border border-gray-100 w-full max-w-xl min-h-[450px] flex flex-col justify-center">
                
                <h3 class="text-2xl font-bold text-[#003F7D] mb-8 text-center">
                    Ok, Let me help you
                </h3>
                
                <div class="flex justify-center gap-6">
                    
                    <a href="" 
                       class="
                            flex flex-col items-center justify-center p-6 shadow-lg 
                            font-bold text-xl leading-tight text-center
                            
                            /* INITIAL STATE */
                            bg-white 
                            text-[#F2831F] 
                            border-[5px] border-solid border-[#F2831F]
                            
                            /* DIMENSIONS */
                            w-[225.61px] 
                            h-[379px] 
                            rounded-[59px] 
                            
                            /* HOVER STATE */
                            transition-all duration-300 ease-in-out
                            hover:bg-[#F2831F] 
                            hover:text-white
                            hover:scale-105 hover:shadow-xl
                        ">
                        <span>Discover Course</span>
                    </a>

                    <a href="#" 
                       class="
                            flex flex-col items-center justify-center p-6 shadow-lg 
                            font-bold text-xl leading-tight text-center
                            
                            /* INITIAL STATE */
                            bg-white 
                            text-[#003F7D] 
                            border-[5px] border-solid border-[#003F7D] 
                            
                            /* DIMENSIONS */
                            w-[225.61px] 
                            h-[379px] 
                            rounded-[59px] 
                            
                            /* HOVER STATE: FILL WITH #003F7D AND WHITE TEXT */
                            transition-all duration-300 ease-in-out
                            hover:bg-[#003F7D] 
                            hover:text-white
                            hover:scale-105 hover:shadow-xl
                        ">
                        <span>Suggest Course</span>
                    </a>
                </div>
                
            </div>
        </div>

        <div class="flex justify-center lg:justify-start">
            <div class="relative max-w-xl w-full">
                <img src="{{ asset('storage/images/choose-course.png') }}" 
                     alt="Illustration" 
                     class="w-full h-auto object-contain">
            </div>
        </div>
        
    </div>
</div>
</x-guest-layout>