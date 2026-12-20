@extends('layouts.app')

@section('title', 'Student Management')

@section('content')

    <h1>Student Management</h1>

    <a href="{{ route('students.create') }}">Add New Student</a>

    <br><br>

    {{-- Student Search --}}
    <div>
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <br>

    {{-- Student Table --}}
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

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <br>

    {{-- Pagination Controls --}}
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

    </div>

    <script>

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        // Escape HTML values
        function escapeStudentHtml(value) {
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

        // Format Date of Birth
        function formatDateOfBirth(value) {

            if (!value) {
                return 'Not available';
            }

            const date = String(value).split('T')[0];

            const [year, month, day] = date.split('-');

            const months = [
                'Jan', 'Feb', 'Mar', 'Apr',
                'May', 'Jun', 'Jul', 'Aug',
                'Sep', 'Oct', 'Nov', 'Dec'
            ];

            return `${day} ${months[Number(month) - 1]} ${year}`;
        }

        // Load students using Fetch API
        async function loadStudents(page = 1) {

            // Cancel previous request
            if (studentController) {
                studentController.abort();
            }

            // Create new AbortController
            studentController = new AbortController();

            const currentController = studentController;

            const search = studentSearch.value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            try {

                const response = await fetch(url, {
                    signal: currentController.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                // Ignore outdated responses
                if (currentController !== studentController) {
                    return;
                }

                // Render student records
                studentTableBody.innerHTML = renderStudents(data);

                // Update pagination state
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Render student records
        function renderStudents(data) {

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="7">No students found.</td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            data.students.forEach(student => {

                studentTableRows += `
                    <tr>
                        <td>${escapeStudentHtml(student.id)}</td>
                        <td>${escapeStudentHtml(student.name)}</td>
                        <td>${escapeStudentHtml(student.email)}</td>
                        <td>${escapeStudentHtml(student.phone)}</td>
                        <td>${escapeStudentHtml(student.address)}</td>
                        <td>${formatDateOfBirth(student.date_of_birth)}</td>

                        <td>
                            <a href="/students/${student.id}">View</a>

                            <a href="/students/${student.id}/edit">Edit</a>

                            <form
                                action="/students/${student.id}"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to delete this student?')"
                            >
                                <input
                                    type="hidden"
                                    name="_token"
                                    value="{{ csrf_token() }}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Update pagination controls
        function updateStudentPagination(currentStudentPage, lastStudentPage) {

            const previousButton =
                document.querySelector('#student-previous');

            const nextButton =
                document.querySelector('#student-next');

            const pageLabel =
                document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;

            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        // Load first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next button
        document.querySelector('#student-next')
            .addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

        // Previous button
        document.querySelector('#student-previous')
            .addEventListener('click', function () {

                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

        // Debounced student search
        studentSearch.addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 500);

        });

    </script>

@endsection
