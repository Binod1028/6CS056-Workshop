<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Browse, search, and manage enrolled students.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Create Student</a>
    </div>

    <div class="mb-5 max-w-md">
        <label for="student-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." autocomplete="off" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-sm">
                <thead class="bg-gray-100 text-left text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-results" class="divide-y divide-gray-200"></tbody>
            </table>
        </div>
    </div>

    <div class="mt-5 flex items-center justify-end gap-3" aria-label="Student pagination">
        <button type="button" id="student-previous" class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next" class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;
        const studentDataUrl = @json(route('students.data'));

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
            }

            const csrfToken = document.querySelector('meta[name="csrftoken"]')?.getAttribute('content') ?? '';
            return data.students.map(student => {
                const studentId = Number(student.id);
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3">${studentId}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="/students/${studentId}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                                <a href="/students/${studentId}/edit" class="font-medium text-blue-600 hover:text-blue-800">Edit</a>
                                <form action="/students/${studentId}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="cursor-pointer rounded-md border border-red-200 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-50">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>`;
            }).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');
            previousButton.disabled = currentPage === 1;
            nextButton.disabled = currentPage === lastPage;
            pageLabel.textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({ search, page: String(page) });
            if (studentController) studentController.abort();
            studentController = new AbortController();

            try {
                const response = await fetch(`${studentDataUrl}?${params}`, { signal: studentController.signal, headers: { 'Accept': 'application/json' } });
                if (!response.ok) throw new Error(`Student data failed (${response.status})`);
                const data = await response.json();
                document.querySelector('#student-results').innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') return;
                document.querySelector('#student-results').innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Unable to load students. Please try again.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
            document.querySelector('#student-next').addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
            });
            document.querySelector('#student-previous').addEventListener('click', function () {
                if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
            });
            document.querySelector('#student-search').addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
            });
        });
    </script>
</x-layouts.app>