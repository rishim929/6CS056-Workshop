@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="mx-auto max-w-4xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Course Details
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            View detailed information about this course.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            <div>
                <p class="text-sm font-medium text-gray-500">Course ID</p>
                <p class="mt-1 text-base font-semibold text-gray-800">
                    {{ $course->id }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Course Name</p>
                <p class="mt-1 text-base font-semibold text-gray-800">
                    {{ $course->name }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="mt-1 text-base text-gray-800">
                    {{ $course->description ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="mt-1 text-base font-semibold text-gray-800">
                    {{ $course->duration }} weeks
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="mt-1 text-base font-semibold text-gray-800">
                    {{ number_format((float) $course->fee, 2) }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="mt-1 text-base font-semibold text-gray-800">
                    {{ $course->difficulty }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Status</p>

                <span class="mt-1 inline-flex rounded-full px-3 py-1 text-sm font-medium
                    {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

        </div>

        <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">

            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-lg bg-blue-600 px-5 py-2 text-center font-semibold text-white transition hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-lg bg-gray-200 px-5 py-2 text-center font-semibold text-gray-700 transition hover:bg-gray-300">
                Back to Courses
            </a>

        </div>

    </div>

</div>

@endsection