@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

    <div class="mx-auto max-w-4xl">

        {{-- Page Heading --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Student Details
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                View detailed information about this student.
            </p>
        </div>

        {{-- Student Details Card --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">Student ID</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $student->id }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Student Name</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $student->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Email Address</p>
                    <p class="mt-1 break-words font-semibold text-gray-900">
                        {{ $student->email }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Phone Number</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $student->phone }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Address</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $student->address ?? 'Not available' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Age</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            {{-- Action Buttons --}}
            <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">

                <a href="{{ route('students.edit', $student) }}"
                   class="rounded-lg bg-blue-600 px-5 py-3 text-center font-semibold text-white transition hover:bg-blue-700">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                   class="rounded-lg bg-gray-200 px-5 py-3 text-center font-semibold text-gray-800 transition hover:bg-gray-300">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

@endsection