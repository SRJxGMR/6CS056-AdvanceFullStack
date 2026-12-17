<x-layouts.app title="Courses">
<header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"><div><h1 class="text-2xl font-semibold text-gray-900">Courses</h1><p class="mt-1 text-sm text-gray-600">Browse and manage available courses.</p></div>
<a href="{{ route('courses.create') }}" class="inline-flex justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Add Course</a></header>

@if(session('success'))
    <p class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-green-700">{{ session('success') }}</p>
@endif

<div class="mb-4 max-w-md">
    <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
    >
</div>

<div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm"><table class="w-full min-w-[600px] text-left text-sm">
    <thead class="bg-gray-100 text-xs uppercase text-gray-600">
        <tr>
            <th class="px-4 py-3 font-semibold">ID</th>
            <th class="px-4 py-3 font-semibold">Name</th>
            <th class="px-4 py-3 font-semibold">Duration</th>
            <th class="px-4 py-3 font-semibold">Fee</th>
            <th class="px-4 py-3 font-semibold">Difficulty</th>
            <th class="px-4 py-3 font-semibold">Actions</th>
        </tr>
    </thead>

    <tbody id="course-results">

    @forelse($courses as $course)

        <tr class="border-b border-gray-100 hover:bg-gray-50">
            <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>

            <td class="whitespace-nowrap px-4 py-3">{{ $course->name }}</td>

            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>

            <td class="whitespace-nowrap px-4 py-3">Rs. {{ number_format($course->fee, 2) }}</td>

            <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>

            <td class="whitespace-nowrap px-4 py-3"><div class="flex items-center gap-3">
                <a class="font-medium text-blue-700 hover:text-blue-900" href="{{ route('courses.show', $course->id) }}">
                    View
                </a>

                <a class="font-medium text-blue-700 hover:text-blue-900" href="{{ route('courses.edit', $course->id) }}">
                    Edit
                </a>

                <form
                    action="{{ route('courses.destroy', $course->id) }}"
                    method="POST"
                    class="inline-form"
                    onsubmit="return confirm('Are you sure you want to delete this record?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        Delete
                    </button>
                </form></div>
            </td>
        </tr>

    @empty

        <tr class="border-b border-gray-100">
            <td colspan="6" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
        </tr>

    @endforelse

</tbody>
</table></div>
<script>

const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');

// Store the timeout
let searchTimeout;

// Store the previous request controller
let courseController = null;


// Search courses using Fetch API
async function searchCourses(search) {

    // Cancel the previous request
    if (courseController) {
        courseController.abort();
    }

    // Create a new AbortController
    courseController = new AbortController();

    // Build URL parameters
    const params = new URLSearchParams();

    params.append('search', search);

    // Build search URL
    const url = `/courses/search?${params.toString()}`;

    try {

        // Send Fetch request
        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json'
            },
            signal: courseController.signal
        });

        // Check response status
        if (!response.ok) {
            throw new Error('Failed to search courses.');
        }

        // Convert response to JSON
        const courses = await response.json();

        // Clear existing rows
        courseResults.innerHTML = '';

        // Check if courses exist
        if (courses.length === 0) {

            courseResults.innerHTML = `
                <tr>
                    <td colspan="6">No courses found.</td>
                </tr>
            `;

            return;
        }

        // Create table rows
        courses.forEach(course => {

            courseResults.insertAdjacentHTML(
                'beforeend',
                buildTableRow(course)
            );

        });

    } catch (error) {

        // Ignore cancelled requests
        if (error.name === 'AbortError') {
            return;
        }

        console.error('Course search error:', error);

        courseResults.innerHTML = `
            <tr>
                <td colspan="6">
                    Unable to load courses. Please try again.
                </td>
            </tr>
        `;
    }
}


// Build HTML for each course
function buildTableRow(course) {

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    return `
        <tr class="border-b border-gray-100 hover:bg-gray-50">

            <td class="whitespace-nowrap px-4 py-3">${course.id}</td>

            <td class="whitespace-nowrap px-4 py-3">${escapeHTML(course.name)}</td>

            <td class="whitespace-nowrap px-4 py-3">${course.duration}</td>

            <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>

            <td class="whitespace-nowrap px-4 py-3">${escapeHTML(course.difficulty)}</td>

            <td class="whitespace-nowrap px-4 py-3"><div class="flex items-center gap-3">

                <a class="font-medium text-blue-700 hover:text-blue-900" href="/courses/${course.id}">
                    View
                </a>

                <a class="font-medium text-blue-700 hover:text-blue-900" href="/courses/${course.id}/edit">
                    Edit
                </a>

                <form
                    action="/courses/${course.id}"
                    method="POST"
                    class="inline-form"
                    onsubmit="return confirm('Are you sure you want to delete this record?')"
                >

                    <input
                        type="hidden"
                        name="_token"
                        value="${csrfToken}"
                    >

                    <input
                        type="hidden"
                        name="_method"
                        value="DELETE"
                    >

                    <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        Delete
                    </button>

                </form></div>

            </td>

        </tr>
    `;
}


// Escape text before inserting it into HTML
function escapeHTML(value) {

    return String(value ?? '').replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[character]);

}


// Debounced search
searchInput.addEventListener('input', function() {

    // Clear previous timeout
    clearTimeout(searchTimeout);

    // Start a new timeout
    searchTimeout = setTimeout(() => {

        searchCourses(this.value);

    }, 400);

});

</script>
</x-layouts.app>
