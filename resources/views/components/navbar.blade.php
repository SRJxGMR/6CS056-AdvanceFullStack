
<nav class="bg-gray-900 text-white shadow-md">
    <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                <a href="{{ url('/') }}"
               class="break-words text-xl font-bold tracking-wide">
                Training Institute
            </a>

            <div class="flex flex-wrap items-center gap-2">

                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-4 py-2 text-sm font-medium transition-colors
                   hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-white
                   {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="rounded-md px-4 py-2 text-sm font-medium transition-colors
                   hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-white
                   {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                    Students
                </a>

                @guest
                    <a href="{{ route('login') }}"
                       class="rounded-md px-4 py-2 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-white">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-md bg-blue-600 px-4 py-2 font-medium
                       hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        Register
                    </a>
                @endguest

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="cursor-pointer rounded-md bg-red-600 px-4 py-2 font-medium
                                text-white transition-colors hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </div>
</nav>
