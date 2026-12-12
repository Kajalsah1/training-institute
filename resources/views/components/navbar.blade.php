@php
    $link = 'block px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white';
    $active = 'block px-3 py-2 rounded-md text-sm font-medium bg-gray-700 text-white';
@endphp

<nav class="bg-gray-900 text-white">
    <div class="mx-auto max-w-6xl px-4 py-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">

        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight">Training Institute</a>

        <div class="flex flex-wrap items-center gap-2">
            @guest
                <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? $active : $link }}">Register</a>
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? $active : $link }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? $active : $link }}">Courses</a>
                <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? $active : $link }}">Students</a>

                <span class="px-3 py-2 text-sm text-gray-400">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-2 rounded-md text-sm font-medium border border-gray-600 text-gray-300 hover:bg-gray-700 hover:text-white cursor-pointer">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>

    </div>
</nav>
