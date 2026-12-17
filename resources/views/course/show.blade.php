<x-layouts.app title="Course Details">
<h1 class="mb-6 text-2xl font-semibold text-gray-900">Course Details</h1>

<section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">

<p><span class="block text-sm text-gray-500">Name</span><span class="mt-1 block font-medium text-gray-900">{{ $course->name }}</span></p>

<p><span class="block text-sm text-gray-500">Description</span><span class="mt-1 block font-medium text-gray-900">{{ $course->description }}</span></p>

<p><span class="block text-sm text-gray-500">Duration</span><span class="mt-1 block font-medium text-gray-900">{{ $course->duration }}</span></p>

<p><span class="block text-sm text-gray-500">Fee</span><span class="mt-1 block font-medium text-gray-900">{{ $course->fee }}</span></p>

<p><span class="block text-sm text-gray-500">Difficulty</span><span class="mt-1 block font-medium text-gray-900">{{ $course->difficulty }}</span></p>

<p><span class="block text-sm text-gray-500">Active</span><span class="mt-1 block font-medium text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</span></p>
</div>

<div class="mt-6 flex flex-wrap gap-3"><a class="rounded-md border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50" href="{{ route('courses.index') }}">Back to Courses</a><a class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700" href="{{ route('courses.edit', $course) }}">Edit Course</a></div>
</section>
</x-layouts.app>
