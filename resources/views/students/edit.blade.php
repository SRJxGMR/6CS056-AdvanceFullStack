<x-layouts.app title="Edit Student">
<section class="mx-auto w-full max-w-2xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
<h1 class="mb-6 text-2xl font-semibold text-gray-900">Edit Student</h1>
<form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
@csrf
@method('PUT')
<x-students.form :student="$student" />
<div class="flex flex-wrap gap-3"><button type="submit" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Update Student</button>
<a class="rounded-md border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50" href="{{ route('students.show', $student) }}">Cancel</a></div>
</form>
</section>
</x-layouts.app>
