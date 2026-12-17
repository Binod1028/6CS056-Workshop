<x-layouts.app title="Course Details">
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Course Details</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-x-8 gap-y-5 md:grid-cols-2">
                <div><dt class="text-sm text-gray-500">ID</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->id }}</dd></div>
                <div><dt class="text-sm text-gray-500">Name</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->name }}</dd></div>
                <div class="md:col-span-2"><dt class="text-sm text-gray-500">Description</dt><dd class="mt-1 text-gray-900">{{ $course->description }}</dd></div>
                <div><dt class="text-sm text-gray-500">Duration</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->duration }} weeks</dd></div>
                <div><dt class="text-sm text-gray-500">Fee</dt><dd class="mt-1 font-semibold text-gray-900">Rs. {{ number_format((float) $course->fee, 2) }}</dd></div>
                <div><dt class="text-sm text-gray-500">Difficulty</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</dd></div>
                <div><dt class="text-sm text-gray-500">Active</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd></div>
            </dl>

            <div class="mt-6 flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:items-center">
                <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700">Edit Course</a>
                <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 px-4 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Back to Courses</a>
            </div>
        </div>
    </div>
</x-layouts.app>