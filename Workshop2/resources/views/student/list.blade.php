<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="search-wrap">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." autocomplete="off">
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="student-results">
                {{-- Students will be loaded using Fetch API --}}
            </tbody>
        </table>
    </div>

    <div class="pagination" aria-label="Student pagination">
        <button type="button" id="student-previous" class="btn">Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn">Next</button>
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
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            const csrfToken = document.querySelector('meta[name="csrftoken"]')?.getAttribute('content') ?? '';

            return data.students.map(student => {
                const studentId = Number(student.id);

                return `
                    <tr>
                        <td>${studentId}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td class="actions">
                            <a href="/students/${studentId}">View</a>
                            <a href="/students/${studentId}/edit">Edit</a>
                            <form action="/students/${studentId}" method="POST" class="inlineform" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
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

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {
                const response = await fetch(`${studentDataUrl}?${params}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Student data failed (${response.status})`);
                }

                const data = await response.json();
                document.querySelector('#student-results').innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                document.querySelector('#student-results').innerHTML = '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
                console.error(error);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);

            document.querySelector('#student-next').addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

            document.querySelector('#student-previous').addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            document.querySelector('#student-search').addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(() => {
                    loadStudents(1);
                }, 300);
            });
        });
    </script>
</x-layouts.app>