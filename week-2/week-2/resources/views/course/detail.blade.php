@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
        <p class="mt-1 text-sm text-gray-500">
            View information about this course.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-900">
                {{ $course->name }}
            </h2>
        </div>

        <div class="divide-y divide-gray-100 px-6">
            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="text-sm text-gray-900 sm:col-span-2">{{ $course->id }}</p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="text-sm text-gray-900 sm:col-span-2">{{ $course->name }}</p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="whitespace-pre-line text-sm text-gray-900 sm:col-span-2">{{ $course->description }}</p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="text-sm text-gray-900 sm:col-span-2">{{ $course->duration }} weeks</p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ number_format($course->fee, 2) }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="text-sm text-gray-900 sm:col-span-2">{{ $course->difficulty }}</p>
            </div>

            <div class="grid grid-cols-1 gap-2 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Status</p>
                <div class="sm:col-span-2">
                    @if($course->is_active)
                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                            Active
                        </span>
                    @else
                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                            Inactive
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}"
               class="inline-flex justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100">
                Back to Courses
            </a>
        </div>
    </div>
</div>

@endsection