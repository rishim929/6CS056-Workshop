@extends('layouts.app')

@section('title', 'Course Management')

@section('content')

    {{-- Page Heading --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Course Management
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage, search, and maintain all available courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white transition hover:bg-blue-700">
            Add New Course
        </a>
    </div>

    {{-- Course Search --}}
    <div class="mb-6">
        <label for="course-search"
               class="mb-2 block text-sm font-medium text-gray-700">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >
    </div>

    {{-- Course Table --}}
    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[950px] text-left text-sm text-gray-700">

            <thead class="bg-gray-100 text-xs uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-4 py-4 font-semibold">ID</th>
                    <th class="px-4 py-4 font-semibold">Name</th>
                    <th class="px-4 py-4 font-semibold">Description</th>
                    <th class="px-4 py-4 font-semibold">Duration (Weeks)</th>
                    <th class="px-4 py-4 font-semibold">Fee</th>
                    <th class="px-4 py-4 font-semibold">Difficulty</th>
                    <th class="px-4 py-4 font-semibold">Status</th>
                    <th class="whitespace-nowrap px-4 py-4 font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">

                @forelse($courses as $course)

                    <tr class="border-b border-gray-200 transition hover:bg-gray-50">

                        <td class="px-4 py-3">{{ $course->id }}</td>

                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $course->name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $course->description }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $course->duration }}
                        </td>

                        <td class="px-4 py-3">
                            {{ number_format((float) $course->fee, 2) }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $course->difficulty }}
                        </td>

                        <td class="px-4 py-3">
                            @if($course->is_active)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">

                            <a href="{{ route('courses.show', $course) }}"
                               class="font-medium text-blue-600 hover:text-blue-800">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="ml-2 font-medium text-indigo-600 hover:text-indigo-800">
                                Edit
                            </a>

                            <form action="{{ route('courses.destroy', $course) }}"
                                  method="POST"
                                  class="ml-2 inline-block">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="cursor-pointer rounded-lg bg-red-600 px-3 py-1.5 text-white transition hover:bg-red-700"
                                        onclick="return confirm('Are you sure you want to delete this course?')">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $courses->links() }}
    </div>


    {{-- Course Search JavaScript --}}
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
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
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
                        <td colspan="8" class="px-4 py-8 text-center text-red-600">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        function buildTableRow(course) {
            return `
                <tr class="border-b border-gray-200 transition hover:bg-gray-50">

                    <td class="px-4 py-3">${escapeHtml(course.id)}</td>

                    <td class="px-4 py-3 font-medium text-gray-900">
                        ${escapeHtml(course.name)}
                    </td>

                    <td class="px-4 py-3">
                        ${escapeHtml(course.description)}
                    </td>

                    <td class="px-4 py-3">
                        ${escapeHtml(course.duration)}
                    </td>

                    <td class="px-4 py-3">
                        ${Number(course.fee).toFixed(2)}
                    </td>

                    <td class="px-4 py-3">
                        ${escapeHtml(course.difficulty)}
                    </td>

                    <td class="px-4 py-3">
                        ${course.is_active
                            ? '<span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">Active</span>'
                            : '<span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">Inactive</span>'
                        }
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">

                        <a href="/courses/${course.id}"
                           class="font-medium text-blue-600 hover:text-blue-800">
                            View
                        </a>

                        <a href="/courses/${course.id}/edit"
                           class="ml-2 font-medium text-indigo-600 hover:text-indigo-800">
                            Edit
                        </a>

                        <form action="/courses/${course.id}"
                              method="POST"
                              class="ml-2 inline-block"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                            <input type="hidden"
                                   name="_token"
                                   value="{{ csrf_token() }}">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button type="submit"
                                    class="cursor-pointer rounded-lg bg-red-600 px-3 py-1.5 text-white transition hover:bg-red-700">
                                Delete
                            </button>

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