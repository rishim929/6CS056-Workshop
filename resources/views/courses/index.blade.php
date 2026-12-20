@extends('layouts.app')

@section('title', 'Course Management')

@section('content')

    <h1>Course Management</h1>

    <a href="{{ route('courses.create') }}">Add New Course</a>

    <br><br>

    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Duration (Weeks)</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ number_format((float) $course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a> |
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>

                        <form action="{{ route('courses.destroy', $course) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this course?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    {{ $courses->links() }}

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        let courseController = null;

        async function searchCourses(search) {

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            try {
                const params = new URLSearchParams({
                    search: search
                });

                const response = await fetch(
                    `{{ route('courses.search') }}?${params.toString()}`,
                    {
                        signal: courseController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load courses.');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="8">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="8">Unable to load courses. Please try again.</td>
                    </tr>
                `;
            }
        }

        function buildTableRow(course) {
            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.description)}</td>
                    <td>${escapeHtml(course.duration)}</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Active' : 'Inactive'}</td>

                    <td>
                        <a href="/courses/${course.id}">View</a> |
                        <a href="/courses/${course.id}/edit">Edit</a>

                        <form action="/courses/${course.id}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                            <input type="hidden"
                                   name="_token"
                                   value="{{ csrf_token() }}">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        let searchTimeout;

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            const search = this.value;

            searchTimeout = setTimeout(function () {
                searchCourses(search);
            }, 500);
        });
    </script>

@endsection
