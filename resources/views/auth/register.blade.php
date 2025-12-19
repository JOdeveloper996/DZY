<x-guest-layout>
<div class="min-h-screen w-full flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8 bg-gray-50">

    <!-- MAIN CONTAINER (same as login) -->
    <div class="w-full max-w-[1350px] grid grid-cols-1 lg:grid-cols-[1fr,1.5fr] xl:grid-cols-2 gap-10 p-5">

        <!-- LEFT SIDE: REGISTER CARD -->
        <div class="flex justify-center items-center">
            <div class="bg-white p-8 sm:p-10 rounded-2xl shadow-2xl border border-white-100 max-w-lg w-full">

                <h2 class="text-4xl font-extrabold text-[#003F7D] mb-8 text-center">
                    Create <span class="text-[#FF8B36]">Account</span>
                </h2>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div>
                        <label for="name" class="block font-medium text-sm text-gray-700 mb-1">Name</label>
                        <input id="name"
                            class="block mt-1 w-full border border-gray-200 rounded-lg p-3 px-4 shadow-sm 
                                   transition-all focus:border-[#003F7D] focus:ring-1 focus:ring-[#003F7D] focus:outline-none"
                            type="text" name="name" required autofocus placeholder="Enter your full name" />
                    </div>

                    <div class="mt-4">
                        <label for="email" class="block font-medium text-sm text-gray-700 mb-1">Email Address</label>
                        <input id="email"
                            class="block mt-1 w-full border border-gray-200 rounded-lg p-3 px-4 shadow-sm 
                                   transition-all focus:border-[#003F7D] focus:ring-1 focus:ring-[#003F7D] focus:outline-none"
                            type="email" name="email" required placeholder="name@company.com" />
                    </div>

                    <div class="mt-4">
                        <label for="password" class="block font-medium text-sm text-gray-700 mb-1">Password</label>
                        <input id="password"
                            class="block mt-1 w-full border border-gray-200 rounded-lg p-3 px-4 shadow-sm 
                                   transition-all focus:border-[#003F7D] focus:ring-1 focus:ring-[#003F7D] focus:outline-none"
                            type="password" name="password" required placeholder="Enter your password" />
                    </div>

                    <div class="mt-4">
                        <label for="password_confirmation" class="block font-medium text-sm text-gray-700 mb-1">Confirm Password</label>
                        <input id="password_confirmation"
                            class="block mt-1 w-full border border-gray-200 rounded-lg p-3 px-4 shadow-sm 
                                   transition-all focus:border-[#003F7D] focus:ring-1 focus:ring-[#003F7D] focus:outline-none"
                            type="password" name="password_confirmation" required placeholder="Confirm your password" />
                    </div>

                    <div class="mt-6 flex justify-center">
                        <button type="submit"
                            class="bg-[#003F7D] text-white font-semibold rounded-lg shadow-md transition-all 
                                   hover:bg-[#00305a] w-[205px] h-[38px] flex items-center justify-center">
                            Create Account
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-[#003F7D] transition duration-150">
                            Already Registered? <span class="font-semibold underline">Login Here</span>
                        </a>
                    </div>
                </form>

                <!-- Divider -->
                <div class="flex items-center my-6">
                    <div class="flex-grow border-t border-gray-300"></div>
                    <span class="flex-shrink mx-4 text-gray-500 text-sm font-semibold">or</span>
                    <div class="flex-grow border-t border-gray-300"></div>
                </div>

                <!-- SOCIAL BUTTONS -->
                <div class="flex flex-col gap-3 w-full">
                    <button class="bg-[#F8F8F8] border border-gray-300 text-gray-700 font-semibold py-2.5 
                                   rounded-lg shadow-sm transition duration-150 hover:bg-gray-200 w-full 
                                   flex items-center justify-center gap-2">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" class="w-5 h-5" />
                        <span class="text-sm">Sign in with Google</span>
                    </button>

                    <button class="bg-[#F8F8F8] border border-gray-300 text-gray-700 font-semibold py-2.5 
                                   rounded-lg shadow-sm transition duration-150 hover:bg-gray-200 w-full 
                                   flex items-center justify-center gap-2">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/51/Facebook_f_logo_%282019%29.svg" class="w-5 h-5" />
                        <span class="text-sm">Sign in with Facebook</span>
                    </button>

                    <button class="bg-[#F8F8F8] border border-gray-300 text-gray-700 font-semibold py-2.5 
                                   rounded-lg shadow-sm transition duration-150 hover:bg-gray-200 w-full 
                                   flex items-center justify-center gap-2">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg" class="w-5 h-5" />
                        <span class="text-sm">Sign in with Apple</span>
                    </button>
                </div>

                <p class="text-xs text-center text-gray-500 mt-6 px-4">
                    By continuing, you agree to the
                    <a href="#" class="text-[#FF8B36] font-semibold hover:underline">Terms of Service</a> and
                    <a href="#" class="text-[#FF8B36] font-semibold hover:underline">Privacy Policy</a>
                </p>

            </div>
        </div>

        <!-- RIGHT SIDE IMAGE (same as login) -->
        <div class="hidden lg:flex items-center justify-center">
            <div class="relative w-full max-w-[650px] p-6 rounded-3xl bg-white shadow-2xl border border-gray-100 min-h-[500px] flex items-center justify-center">

                <img src="{{ asset('storage/images/signupimage.png') }}" 
                     alt="Signup Illustration"
                     class="w-full h-auto object-contain">
            </div>
        </div>

    </div>
</div>
</x-guest-layout>
