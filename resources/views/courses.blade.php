<x-guest-layout>
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

        <!-- Title -->
        <h1 class="text-3xl font-bold mb-10 text-center">
            <span class="text-blue-700">Courses</span>
            <span class="text-orange-400">List</span>
        </h1>

        <!-- Tabs -->
        <div class="flex justify-center gap-2 mb-10">
            <button class="px-4 py-2 bg-white border border-gray-300 rounded hover:bg-gray-50">All</button>
            <button class="px-4 py-2 bg-orange-100 text-orange-500 border border-orange-300 rounded">Opened</button>
            <button class="px-4 py-2 bg-white border border-gray-300 rounded hover:bg-gray-50">Coming Soon</button>
            <button class="px-4 py-2 bg-white border border-gray-300 rounded hover:bg-gray-50">Archived</button>
        </div>

        <!-- Sort -->
        <div class="flex justify-end mb-6 gap-4">
            <select class="border border-gray-300 rounded px-3 py-1">
                <option value="Choose Courses" default selected disabled>Choose Courses</option>
                <option>Sort by: Popular Class</option>
                <option>Sort by: Newest</option>
                <option>Sort by: Name</option>
            </select>
        </div>

        <!-- Fetch Courses -->
        @php
            $courses = \App\Models\Course::where('is_active', true)->get();
        @endphp

        @if($courses->isEmpty())
            <p class="text-center text-gray-500">No courses found.</p>
        @else

        <!-- GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($courses as $course)
                <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">

                    <!-- Icon Section -->
                    <div class="bg-blue-700 flex items-center justify-center h-40">
                        <img src="{{ asset('storage/' . $course->icon) }}"
                             alt="Course Icon"
                             class="h-20 w-20 object-contain">
                    </div>

                    <!-- Content -->
                    <div class="p-4 flex flex-col gap-3">

                        <!-- Title -->
                        <h2 class="text-xl font-bold">{{ $course->name }}</h2>

                        <!-- Description -->
                        <p class="text-gray-600 text-sm">
                            {{ $course->description }}
                        </p>

                        <!-- Buttons -->
                        <div class="flex flex-col gap-3 mt-2">

                            <!-- Demo + Enroll -->
                            <div class="flex gap-2">
                                <a href="#"
                                   class="flex-1 text-center border border-orange-400 text-orange-400 rounded-lg py-2 text-sm hover:bg-orange-50 transition">
                                    Demo
                                </a>

                                <a href="#"
                                   class="flex-1 text-center border border-orange-400 text-orange-400 rounded-lg py-2 text-sm hover:bg-orange-50 transition">
                                    Enroll Now
                                </a>
                            </div>

                            <!-- Download button -->
                            <a href="#"
                               class="text-center bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600 transition text-sm">
                                Download Curriculum
                            </a>

                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-10 gap-2">
            <a href="#" class="px-3 py-1 bg-orange-500 text-white rounded">1</a>
            <a href="#" class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50">2</a>
            <a href="#" class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50">3</a>
            <a href="#" class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50">4</a>
        </div>

        @endif
    </div>
</x-guest-layout>
