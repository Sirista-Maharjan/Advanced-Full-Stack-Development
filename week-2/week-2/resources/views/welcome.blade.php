@extends('layouts.app')

@section('title', 'Welcome')

@section('content')

<div class="rounded-xl border border-gray-200 bg-white px-6 py-12 text-center shadow-sm">
    <h1 class="text-3xl font-bold text-gray-900">
        Training Institute
    </h1>

    <p class="mt-3 text-gray-600">
        Manage courses and students.
    </p>

    @guest
        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('login') }}"
               class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                Log In
            </a>

            <a href="{{ route('register') }}"
               class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100">
                Register
            </a>
        </div>
    @endguest

    @auth
        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('courses.index') }}"
               class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                Courses
            </a>

            <a href="{{ route('students.index') }}"
               class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100">
                Students
            </a>
        </div>
    @endauth
</div>

@endsection