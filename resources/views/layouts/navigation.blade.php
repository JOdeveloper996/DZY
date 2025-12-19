<nav class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto ps-0 pe-4 sm:pe-6 lg:pe-8">
        <div class="flex justify-between h-24 items-center">

            <div class="flex items-center space-x-4 ms-4">

                <x-nav-link :href="route('welcome')" class="me-6">
                    <x-application-logo class="block h-2 w-6 fill-current text-gray-500" />
                </x-nav-link>
                <x-nav-link :href="route('welcome')" :active="request()->routeIs('welcome')">
                    {{ ('Home') }}
                </x-nav-link>

             <x-nav-link :href="route('course-selector')" :active="request()->routeIs('course-selector')">
    {{ ('Course Selector') }}
</x-nav-link>

  <x-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.index')">
    {{ __('Courses') }}
</x-nav-link>


                <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                    {{ ('About Us') }}
                </x-nav-link>

                <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                    {{ ('Contact Us') }}
                </x-nav-link>

                <x-nav-link :href="route('faq')" :active="request()->routeIs('faq')">
                    {{ ('FAQ') }}
                </x-nav-link>
            </div>

            @auth
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('dashboard')">
                            {{ ('Dashboard') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ ('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ ('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            @endauth

            @guest
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-3">
                <x-nav-link :href="route('login')">
                    <strong
                        class="px-10 py-2 border border-orange-600 text-orange-600 dark:text-orange-400 
                            text-sm font-medium rounded-md
                            hover:bg-orange-600 hover:text-white
                            transition ease-in-out duration-150">
                        {{ ('Log In') }}
                    </strong>
                </x-nav-link>

                <x-nav-link href="{{ route('register') }}"
                    class="px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition ease-in-out duration-150">
                    {{ ('Create Account') }}
</x-nav-link>
            </div>
            @endguest

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>


    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden w-full">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('welcome')" :active="request()->routeIs('welcome')">
                {{ ('Home') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.index')">
                {{ ('Courses') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                {{ ('About Us') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                {{ ('Contact Us') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('faq')" :active="request()->routeIs('faq')">
                {{ ('FAQ') }}
            </x-responsive-nav-link>
        </div>

        @auth
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600 px-4">
            <div class="font-medium text-base text-gray-800 dark:text-gray-200">
                {{ Auth::user()->name }}
            </div>
            <div class="font-medium text-sm text-gray-500">
                {{ Auth::user()->email }}
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('dashboard')">
                    {{ ('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ ('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ ('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @endauth

        @guest
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600 px-4">
            <x-responsive-nav-link :href="route('login')">
                <strong class="text-blue-600">{{ ('Log In') }}</strong>
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('register')">
                <strong class="text-blue-600">{{ ('Create Account') }}</strong>
            </x-responsive-nav-link>
        </div>
        @endguest
    </div>
</nav>