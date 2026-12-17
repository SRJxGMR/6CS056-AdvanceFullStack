<x-layouts.app title="Register">
    <section class="mx-auto w-full max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-semibold text-gray-900">Create Account</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
        @csrf

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Name:</label>
            <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="text" name="name"
                   value="{{ old('name') }}" required>
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Email:</label>
            <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="email" name="email"
                   value="{{ old('email') }}" required>
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Password:</label>
            <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="password" name="password" required>
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Confirm Password:</label>
            <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="password"
                   name="password_confirmation" required>
        </div>

        <button type="submit" class="w-full rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Register</button>
    </form>

    <p class="mt-5 text-center text-sm text-gray-600">
        Already have an account?
        <a class="font-medium text-blue-700 hover:text-blue-900" href="{{ route('login') }}">Login</a>
    </p>
    </section>
</x-layouts.app>
