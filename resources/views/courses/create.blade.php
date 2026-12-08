@extends('layouts.app')

@section('title', 'Add New Course')

@section('content')

    <h1>Add New Course</h1>

    @include('partials.errors')

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <label>Course Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
        <br><br>

        <label>Description:</label><br>
        <textarea name="description">{{ old('description') }}</textarea>
        <br><br>

        <label>Duration (Weeks):</label><br>
        <input type="number" name="duration" value="{{ old('duration') }}" min="1" required>
        <br><br>

        <label>Fee:</label><br>
<input type="number" name="fee" step="0.01" value="{{ old('fee') }}" required>        <br><br>

        <label>Difficulty:</label><br>
        <select name="difficulty" required>
            <option value="">Select Difficulty</option>
            <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
        <br><br>

        <label>Status:</label><br>
        <select name="is_active" required>
            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
        </select>
        <br><br>

        <button type="submit">Save Course</button>
    </form>

    <br>

    <a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection