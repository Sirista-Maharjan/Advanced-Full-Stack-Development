@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="mx-auto max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Student</h1>
        <p class="mt-1 text-sm text-gray-500">
            Update the student's information.
        </p>
    </div>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        @include('student._form')

        <div class="mt-6 flex flex-wrap gap-3">
            <button
                type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700"
            >
                Update Student
            </button>

            <a
                href="{{ route('students.show', $student) }}"
                class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
            >
                Cancel
            </a>
        </div>
    </form>

</div>

@endsection
