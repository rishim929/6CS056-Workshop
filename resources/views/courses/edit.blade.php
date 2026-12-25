@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="mx-auto max-w-2xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

    <h1 class="mb-6 text-2xl font-bold text-gray-800">
        Edit Course
    </h1>

    @include('partials.errors')

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <x-form-input
            name="name"
            label="Course Name"
            :value="$course->name"
            :required="true"
        />

        <x-form-textarea
            name="description"
            label="Description"
            :value="$course->description"
            rows="4"
        />

        <x-form-input
            name="duration"
            label="Duration (Weeks)"
            type="number"
            :value="$course->duration"
            min="1"
            :required="true"
        />

        <x-form-input
            name="fee"
            label="Fee"
            type="number"
            :value="$course->fee"
            step="0.01"
            min="0"
            :required="true"
        />

        <x-form-select
            name="difficulty"
            label="Difficulty"
            :required="true"
        >
            <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
        </x-form-select>

        <x-form-select
            name="is_active"
            label="Status"
            :required="true"
        >
            <option value="1" {{ old('is_active', (int) $course->is_active) == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('is_active', (int) $course->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
        </x-form-select>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">

            <button
                type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2 font-semibold text-white hover:bg-blue-700 transition cursor-pointer"
            >
                Update Course
            </button>

            <a
                href="{{ route('courses.show', $course) }}"
                class="rounded-lg bg-gray-200 px-5 py-2 text-center font-semibold text-gray-700 hover:bg-gray-300 transition"
            >
                View Course
            </a>

            <a
                href="{{ route('courses.index') }}"
                class="rounded-lg bg-gray-200 px-5 py-2 text-center font-semibold text-gray-700 hover:bg-gray-300 transition"
            >
                Back to Courses
            </a>

        </div>

    </form>

</div>

@endsection