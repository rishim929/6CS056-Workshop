@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="mx-auto max-w-2xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

    <h1 class="mb-6 text-2xl font-bold text-gray-800">
        Edit Student Information
    </h1>

    @include('partials.errors')

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <x-form-input
            name="name"
            label="Name"
            :value="$student->name"
            :required="true"
        />

        <x-form-input
            name="email"
            label="Email"
            type="email"
            :value="$student->email"
            :required="true"
        />

        <x-form-input
            name="phone"
            label="Phone"
            :value="$student->phone"
        />

        <x-form-textarea
            name="address"
            label="Address"
            :value="$student->address"
            rows="4"
        />

        <x-form-input
            name="date_of_birth"
            label="Date of Birth"
            type="date"
            :value="$student->date_of_birth?->format('Y-m-d')"
        />

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">

            <button
                type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2 font-semibold text-white hover:bg-blue-700 transition cursor-pointer"
            >
                Update Student
            </button>

            <a
                href="{{ route('students.index') }}"
                class="rounded-lg bg-gray-200 px-5 py-2 text-center font-semibold text-gray-700 hover:bg-gray-300 transition"
            >
                Back to Students
            </a>

        </div>

    </form>

</div>

@endsection