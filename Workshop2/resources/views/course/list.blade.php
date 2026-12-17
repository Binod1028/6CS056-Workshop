<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage the courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Create Course</a>
    </div>

    <div class="mb-5 max-w-md">
        <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search courses..." autocomplete="off" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-sm">
                <thead class="bg-gray-100 text-left text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ number_format((float) $course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-600 hover:text-blue-800">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchUrl = @json(route('courses.search'));
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        async function searchCourses(search) {
            if (courseController) courseController.abort();
            courseController = new AbortController();
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`${courseSearchUrl}?${params}`, { signal: courseController.signal, headers: { 'Accept': 'application/json' } });
                if (!response.ok) throw new Error(`Course search failed (${response.status})`);
                const courses = await response.json();
                courseResults.innerHTML = courses.length ? courses.map(buildTableRow).join('') : '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') return;
                courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Unable to load courses. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrftoken"]')?.getAttribute('content') ?? '';
            const courseId = Number(course.id);

            return `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${courseId}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="/courses/${courseId}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                            <a href="/courses/${courseId}/edit" class="font-medium text-blue-600 hover:text-blue-800">Edit</a>
                            <form action="/courses/${courseId}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md border border-red-200 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-50">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>`;
        }
    </script>
</x-layouts.app>