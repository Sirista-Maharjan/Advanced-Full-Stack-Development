@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h1>Courses</h1>

<a href="{{ route('courses.create') }}" class="btn btn-primary mb-3">
    Create Course
</a>

<div class="mb-3">
    <input
        type="text"
        id="courseSearch"
        class="form-control"
        placeholder="Search courses by name..."
        autocomplete="off"
    >
</div>

<div id="courseResults">

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="courseTableBody">
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }} weeks</td>
                <td>{{ number_format($course->fee, 2) }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                <td>
                    <a href="{{ route('courses.show', $course) }}">View</a>

                    @can('manage-course', $course)
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>

                        <x-delete-form :action="route('courses.destroy', $course)" />
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">No courses found.</td>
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
                <td colspan="7" class="text-center">Searching...</td>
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
                        <td colspan="7" class="text-center">
                            No courses found.
                        </td>
                    </tr>
                `;
                return;
            }

            data.courses.forEach(course => {

                const row = document.createElement('tr');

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
                    cell.textContent = value;
                    row.appendChild(cell);
                });

                const actions = document.createElement('td');

                const viewLink = document.createElement('a');
                viewLink.href = `/courses/${course.id}`;
                viewLink.textContent = 'View';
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
                    <td colspan="7" class="text-center text-danger">
                        Something went wrong. Please try again.
                    </td>
                </tr>
            `;
        }
    }

});
</script>

@endsection
