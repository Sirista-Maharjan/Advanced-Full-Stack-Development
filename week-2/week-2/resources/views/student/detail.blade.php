@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
        <p class="mt-1 text-sm text-gray-500">
            View information about this student.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-900">
                {{ $student->name }}
            </h2>
        </div>

        <div class="divide-y divide-gray-100 px-6">
            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="text-sm text-gray-900 sm:col-span-2">{{ $student->id }}</p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="text-sm text-gray-900 sm:col-span-2">{{ $student->name }}</p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Email</p>
                <p class="break-words text-sm text-gray-900 sm:col-span-2">{{ $student->email }}</p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Phone</p>
                <p class="text-sm text-gray-900 sm:col-span-2">{{ $student->phone }}</p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Address</p>
                <p class="whitespace-pre-line text-sm text-gray-900 sm:col-span-2">{{ $student->address }}</p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->date_of_birth?->format('d M Y') }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Age</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>
        </div>

        <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100">
                Back to Students
            </a>
        </div>
    </div>
</div>

@endsection