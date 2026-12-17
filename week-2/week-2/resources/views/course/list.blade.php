@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
        <p class="mt-1 text-sm text-gray-500">
            Manage and view all available courses.
        </p>
    </div>

    <a
        href="{{ route('courses.create') }}"
        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700"
    >
        + Create Course
    </a>
</div>

<div class="mb-5">
    <input
        type="text"
        id="courseSearch"
        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        placeholder="Search courses by name..."
        autocomplete="off"
    >
</div>

<div id="courseResults" class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">

    <table class="w-full min-w-[750px] divide-y divide-gray-200 text-left text-sm">
        <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
            <tr>
                <th class="px-5 py-4">ID</th>
                <th class="px-5 py-4">Name</th>
                <th class="px-5 py-4">Duration</th>
                <th class="px-5 py-4">Fee</th>
                <th class="px-5 py-4">Difficulty</th>
                <th class="px-5 py-4">Active</th>
                <th class="px-5 py-4">Actions</th>
            </tr>
        </thead>

        <tbody id="courseTableBody" class="divide-y divide-gray-100 text-gray-700">
        @forelse($courses as $course)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-4">{{ $course->id }}</td>
                <td class="px-5 py-4 font-medium text-gray-900">{{ $course->name }}</td>
                <td class="px-5 py-4">{{ $course->duration }} weeks</td>
                <td class="px-5 py-4">{{ number_format($course->fee, 2) }}</td>
                <td class="px-5 py-4">{{ $course->difficulty }}</td>
                <td class="px-5 py-4">
                    @if($course->is_active)
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">Yes</span>
                    @else
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">No</span>
                    @endif
                </td>

                <td class="whitespace-nowrap px-5 py-4">
                    <a
                        href="{{ route('courses.show', $course) }}"
                        class="font-medium text-blue-600 hover:underline"
                    >View</a>

                    @can('manage-course', $course)
                        <a
                            href="{{ route('courses.edit', $course) }}"
                            class="ml-3 font-medium text-indigo-600 hover:underline"
                        >Edit</a>

                        <span class="ml-2 inline-block">
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </span>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                    No courses found.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('courseSearch');
    const tableBody = document.getElementById('courseTableBody');

    let debounceTimer;
    let controller;

    searchInput.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {
            searchCourses();
        }, 300);

    });

    async function searchCourses() {

        const search = searchInput.value;

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                    Searching...
                </td>
            </tr>
        `;

        try {

            const response = await fetch(
                `{{ route('courses.search') }}?search=${encodeURIComponent(search)}`,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: controller.signal
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load courses.');
            }

            const data = await response.json();

            tableBody.innerHTML = '';

            if (data.courses.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                `;
                return;
            }

            data.courses.forEach(course => {

                const row = document.createElement('tr');
                row.className = 'border-b border-gray-100 text-gray-700 hover:bg-gray-50';

                const values = [
                    course.id,
                    course.name,
                    course.duration + ' weeks',
                    Number(course.fee).toFixed(2),
                    course.difficulty,
                    course.is_active ? 'Yes' : 'No'
                ];

                values.forEach(value => {
                    const cell = document.createElement('td');
                    cell.className = 'px-5 py-4';
                    cell.textContent = value;
                    row.appendChild(cell);
                });

                const actions = document.createElement('td');
                actions.className = 'px-5 py-4';

                const viewLink = document.createElement('a');
                viewLink.href = `/courses/${course.id}`;
                viewLink.textContent = 'View';
                viewLink.className = 'font-medium text-blue-600 hover:underline';

                actions.appendChild(viewLink);

                row.appendChild(actions);
                tableBody.appendChild(row);

            });

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-red-600">
                        Something went wrong. Please try again.
                    </td>
                </tr>
            `;
        }
    }

});
</script>

@endsection
