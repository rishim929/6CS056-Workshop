<nav class="bg-gray-900 text-white shadow-md">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">

        {{-- Application Brand --}}
        <a href="{{ route('login') }}"
           class="text-xl font-bold transition hover:text-blue-300">
            Training Institute
        </a>

        {{-- Navigation Links --}}
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-4">

            @auth

                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 transition hover:bg-gray-700 hover:text-blue-300
                   {{ request()->routeIs('students.*') ? 'bg-gray-700 text-blue-300 font-semibold' : '' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 transition hover:bg-gray-700 hover:text-blue-300
                   {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-blue-300 font-semibold' : '' }}">
                    Courses
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="w-full cursor-pointer rounded-md px-3 py-2 text-left transition hover:bg-gray-700 hover:text-blue-300 md:w-auto">
                        Logout
                    </button>
                </form>

            @endauth

            @guest

                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 transition hover:bg-gray-700 hover:text-blue-300
                   {{ request()->routeIs('login') ? 'bg-gray-700 text-blue-300 font-semibold' : '' }}">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 transition hover:bg-gray-700 hover:text-blue-300
                   {{ request()->routeIs('register') ? 'bg-gray-700 text-blue-300 font-semibold' : '' }}">
                    Register
                </a>

            @endguest

        </div>

    </div>
</nav>