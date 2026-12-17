<x-layouts.app title="Student Details">
<h1 class="mb-6 text-2xl font-semibold text-gray-900">Student Details</h1>
<section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
<p><strong class="block text-sm font-medium text-gray-500">ID</strong><span class="mt-1 block text-gray-900">{{ $student->id }}</span></p>
<p><strong class="block text-sm font-medium text-gray-500">Name</strong><span class="mt-1 block text-gray-900">{{ $student->name }}</span></p>
<p><strong class="block text-sm font-medium text-gray-500">Email</strong><span class="mt-1 block text-gray-900">{{ $student->email }}</span></p>
<p><strong class="block text-sm font-medium text-gray-500">Phone</strong><span class="mt-1 block text-gray-900">{{ $student->phone }}</span></p>
<p><strong class="block text-sm font-medium text-gray-500">Address</strong><span class="mt-1 block text-gray-900">{{ $student->address }}</span></p>
<p><strong class="block text-sm font-medium text-gray-500">Date of Birth</strong><span class="mt-1 block text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</span></p>
<p><strong class="block text-sm font-medium text-gray-500">Age</strong><span class="mt-1 block text-gray-900">{{ $student->age ?? 'Not available' }}</span></p>
</div>
<div class="mt-6 flex flex-wrap gap-3"><a href="{{ route('students.edit', $student) }}" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Edit Student</a>
<a class="rounded-md border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50" href="{{ route('students.index') }}">Back to Students</a></div>
</section>
</x-layouts.app>
