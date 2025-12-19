<x-app-$_layout>

@section('content')

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- Search + Tabs -->
    <div class="flex justify-between items-center mb-6">
        <input type="text" placeholder="Search The Course Here"
               class="border rounded-lg px-4 py-2 w-80">
    </div>

    <!-- Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @foreach($courses as $course)
        <div class="bg-white shadow-md rounded-xl overflow-hidden hover:shadow-xl transition">

            <!-- Icon Section -->
            <div class="bg-[#033b70] h-44 flex justify-center items-center">
                <img src="{{ asset('storage/icons/' . $course->icon) }}"
                     alt="{{ $course->name }}" class="h-20 w-20">
            </div>

            <!-- Content Section -->
            <div class="p-4">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">
                    {{ $course->name }}
                </h3>

                <p class="text-sm text-gray-600 mb-3">
                    {{ Str::limit($course->description, 110) }}
                </p>

                <div class="flex items-center gap-2 text-xs text-orange-500 mb-3">
                    <button class="border rounded-full px-3 py-1 text-xs hover:bg-orange-100">
                        Live Demo
                    </button>
                    <button class="border rounded-full px-3 py-1 text-xs hover:bg-orange-100">
                        Enroll Now
                    </button>
                </div>

                <button class="text-white bg-orange-500 w-full py-2 rounded-lg text-center text-sm hover:bg-orange-600">
                    Download Curriculum
                </button>
            </div>

        </div>
        @endforeach

    </div>

    <!-- Pagination -->
    <div class="flex justify-center mt-8">
        {{ $courses->links() }}
    </div>

</div>

@endsection
</x-app-layout