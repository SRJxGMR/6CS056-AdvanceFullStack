<x-layouts.app title="Edit Course">
<section class="mx-auto w-full max-w-2xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
<h1 class="mb-6 text-2xl font-semibold text-gray-900">Edit Course</h1>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p class="text-sm text-red-600">{{ $error }}</p>
    @endforeach
@endif

<form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <label class="block text-sm font-medium text-gray-700">Course Name</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="text" name="name"
           value="{{ old('name', $course->name) }}" required>

    <label class="block text-sm font-medium text-gray-700">Description</label>
    <textarea class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" name="description">{{ old('description', $course->description) }}</textarea>

    <label class="block text-sm font-medium text-gray-700">Duration</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="number" name="duration"
           value="{{ old('duration', $course->duration) }}" required>

    <label class="block text-sm font-medium text-gray-700">Fee</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="number" name="fee" step="0.01"
           value="{{ old('fee', $course->fee) }}" required>

    <label class="block text-sm font-medium text-gray-700">Difficulty</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="text" name="difficulty"
           value="{{ old('difficulty', $course->difficulty) }}" required>

    <label class="text-sm font-medium text-gray-700">Active</label>
    <input type="checkbox" name="is_active" value="1"
           {{ old('is_active', $course->is_active) ? 'checked' : '' }}>

    <div class="flex flex-wrap gap-3"><button type="submit" class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Update Course</button>
    <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50">Cancel</a></div>
</form>
</section>
</x-layouts.app>
