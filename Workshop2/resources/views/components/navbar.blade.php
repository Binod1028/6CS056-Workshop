<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight hover:text-blue-300">Student Course App</a>

        <div class="flex flex-col items-stretch gap-2 md:flex-row md:items-center">
            @guest
                <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-center text-sm font-medium hover:bg-gray-800">Register</a>
                <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-center text-sm font-medium hover:bg-gray-800">Login</a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}" class="rounded-md px-3 py-2 text-center text-sm font-medium {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'hover:bg-gray-800' }}">Students</a>
                <a href="{{ route('courses.index') }}" class="rounded-md px-3 py-2 text-center text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'hover:bg-gray-800' }}">Courses</a>
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="w-full cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-white hover:bg-red-700 md:w-auto">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>