
<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center h-16">

            <!-- Website Logo / Brand -->
            <a href="{{ url('/') }}"
               class="text-2xl font-bold text-blue-600">
                Training Institute
            </a>

            <!-- Navigation Links -->
            <div class="flex items-center gap-6">

                <a href="{{ url('/') }}"
                   class="text-gray-700 hover:text-blue-600 font-medium transition">
                    Home
                </a>

                @guest
                    <a href="{{ route('register') }}"
                       class="text-gray-700 hover:text-blue-600 font-medium transition">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('courses.index') }}"
                       class="font-medium transition
                       {{ request()->routeIs('courses.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="font-medium transition
                       {{ request()->routeIs('students.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                        Students
                    </a>

                    <!-- Logout Form -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                            Log Out
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </div>
</nav>
