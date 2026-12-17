@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="mx-auto max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

    <h1 class="mb-6 text-2xl font-bold text-gray-800">
        Login
    </h1>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div class="mb-5">
            <label class="mb-2 block text-sm font-medium text-gray-700" for="email">
                Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >

            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="mb-2 block text-sm font-medium text-gray-700" for="password">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >

            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
        >
            Log In
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-gray-600">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">
            Register here
        </a>
    </p>

</div>
@endsection
