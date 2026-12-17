<x-layouts.app title="Students">
    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"><div><h1 class="text-2xl font-semibold text-gray-900">Students</h1><p class="mt-1 text-sm text-gray-600">Browse and manage student records.</p></div>
    <a href="{{ route('students.create') }}" class="inline-flex justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Add Student</a></header>

    <div class="mb-4 max-w-md">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
        <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="search" id="student-search" placeholder="Search students...">
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm"><table class="w-full min-w-[600px] text-left text-sm">
        <thead class="bg-gray-100 text-xs uppercase text-gray-600">
            <tr>
                <th class="px-4 py-3 font-semibold">ID</th>
                <th class="px-4 py-3 font-semibold">Name</th>
                <th class="px-4 py-3 font-semibold">Email</th>
                <th class="px-4 py-3 font-semibold">Phone</th>
                <th class="px-4 py-3 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body"></tbody>
    </table></div>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled class="rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 disabled:opacity-50">Previous</button>
        <span id="student-page" class="text-sm text-gray-600">Page 1 of 1</span>
        <button type="button" id="student-next" disabled class="rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 disabled:opacity-50">Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[character]);
        }

        function renderStudents(data) {
            if (!data.students.length) {
                return '<tr><td class="px-4 py-6 text-center text-gray-500" colspan="5">No students found.</td></tr>';
            }

            return data.students.map(student => `
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${escapeHTML(student.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHTML(student.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHTML(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHTML(student.phone)}</td>
                    <td class="whitespace-nowrap px-4 py-3"><div class="flex gap-3">
                        <a class="font-medium text-blue-700 hover:text-blue-900" href="/students/${encodeURIComponent(student.id)}">View</a>
                        <a class="font-medium text-blue-700 hover:text-blue-900" href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage <= 1;
            document.querySelector('#student-next').disabled = currentPage >= lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage} of ${lastPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) studentController.abort();
            studentController = new AbortController();

            const params = new URLSearchParams({ page: String(page) });
            if (studentSearch.value.trim()) params.set('search', studentSearch.value.trim());

            try {
                const response = await fetch(`{{ route('students.data') }}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal
                });
                if (!response.ok) throw new Error('Failed to load students.');

                const data = await response.json();
                studentTableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') return;
                console.error('Student loading error:', error);
                studentTableBody.innerHTML = '<tr><td class="px-4 py-6 text-center text-red-600" colspan="5">Unable to load students. Please try again.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));

        document.querySelector('#student-next').addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
        });

        document.querySelector('#student-previous').addEventListener('click', () => {
            if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
        });

        studentSearch.addEventListener('input', () => {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 400);
        });
    </script>
</x-layouts.app>
