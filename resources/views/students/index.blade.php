@extends('layouts.app')

@section('title', 'Student Management')

@section('content')

    <h1>Student Management</h1>

    <a href="{{ route('students.create') }}">Add New Student</a>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->address }}</td>
                    <td>{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</td>

                    <td>
                        <a href="{{ route('students.show', $student) }}">View</a>

                        <a href="{{ route('students.edit', $student) }}">Edit</a>

                        <form
                            action="{{ route('students.destroy', $student) }}"
                            method="POST"
                            style="display:inline;"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $students->links() }}

@endsection