@extends('layouts.app')

@section('title', 'Student Management')

@section('content')

    {{-- Page Heading --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Student Management
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage, search, and maintain student records.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2 text-center font-semibold text-white transition hover:bg-blue-700">
            Add New Student
        </a>
    </div>

    {{-- Student Search --}}
    <div class="mb-6">
        <label for="student-search"
               class="mb-2 block text-sm font-medium text-gray-700">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email, or phone..."
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >
    </div>

    {{-- Student Table --}}
    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">

        <table class="w-full min-w-[900px] text-left text-sm text-gray-700">

            <thead class="bg-gray-100 text-xs uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Phone</th>
                    <th class="px-4 py-3 font-semibold">Address</th>
                    <th class="px-4 py-3 font-semibold">Date of Birth</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-200">
            </tbody>

        </table>

    </div>

    {{-- Pagination Controls --}}
    <div id="student-pagination"
         class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <p id="student-results-info"
           class="text-sm text-gray-600">
        </p>

        <div class="flex items-center justify-center">
            <button
                type="button"
                id="student-previous"
                disabled
                aria-label="Previous page"
                class="rounded-l-lg border border-gray-300 bg-white px-4 py-2 text-gray-600 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40"
            >
                &#10094;
            </button>

            <div id="student-page-numbers" class="flex">
            </div>

            <button
                type="button"
                id="student-next"
                disabled
                aria-label="Next page"
                class="rounded-r-lg border border-gray-300 bg-white px-4 py-2 text-gray-600 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40"
            >
                &#10095;
            </button>
        </div>

    </div>

    <script>

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let totalStudentResults = 0;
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

            if (studentController) {
                studentController.abort();
            }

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

                if (currentController !== studentController) {
                    return;
                }

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                totalStudentResults = data.total ?? 0;

                updateStudentPagination();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-red-600">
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
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            data.students.forEach(student => {

                studentTableRows += `
                    <tr class="border-b border-gray-200 transition hover:bg-gray-50">

                        <td class="px-4 py-3">
                            ${escapeStudentHtml(student.id)}
                        </td>

                        <td class="px-4 py-3 font-medium text-gray-900">
                            ${escapeStudentHtml(student.name)}
                        </td>

                        <td class="px-4 py-3">
                            ${escapeStudentHtml(student.email)}
                        </td>

                        <td class="px-4 py-3">
                            ${escapeStudentHtml(student.phone)}
                        </td>

                        <td class="px-4 py-3">
                            ${escapeStudentHtml(student.address)}
                        </td>

                        <td class="px-4 py-3">
                            ${formatDateOfBirth(student.date_of_birth)}
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">

                            <a href="{{ url('/students') }}/${student.id}"
                               class="font-medium text-blue-600 hover:text-blue-800">
                                View
                            </a>

                            <a href="{{ url('/students') }}/${student.id}/edit"
                               class="ml-2 font-medium text-indigo-600 hover:text-indigo-800">
                                Edit
                            </a>

                            <form
                                action="{{ url('/students') }}/${student.id}"
                                method="POST"
                                class="ml-2 inline-block"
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

                                <button
                                    type="submit"
                                    class="cursor-pointer rounded-lg bg-red-600 px-3 py-1.5 text-white transition hover:bg-red-700"
                                >
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Update numbered pagination
        function updateStudentPagination() {

            const previousButton =
                document.querySelector('#student-previous');

            const nextButton =
                document.querySelector('#student-next');

            const pageNumbers =
                document.querySelector('#student-page-numbers');

            const resultsInfo =
                document.querySelector('#student-results-info');

            previousButton.disabled = currentStudentPage === 1;

            nextButton.disabled = currentStudentPage === lastStudentPage;

            const perPage = 10;

            const firstResult = totalStudentResults === 0
                ? 0
                : ((currentStudentPage - 1) * perPage) + 1;

            const lastResult = Math.min(
                currentStudentPage * perPage,
                totalStudentResults
            );

            resultsInfo.textContent =
                `Showing ${firstResult} to ${lastResult} of ${totalStudentResults} results`;

            let pageButtons = '';

            for (let page = 1; page <= lastStudentPage; page++) {

                const activeClass = page === currentStudentPage
                    ? 'bg-blue-100 text-blue-700 font-semibold'
                    : 'bg-white text-gray-700 hover:bg-gray-100';

                pageButtons += `
                    <button
                        type="button"
                        data-page="${page}"
                        class="border-y border-gray-300 px-4 py-2 ${activeClass}"
                    >
                        ${page}
                    </button>
                `;
            }

            pageNumbers.innerHTML = pageButtons;

            pageNumbers.querySelectorAll('button').forEach(button => {

                button.addEventListener('click', function () {

                    const selectedPage = Number(this.dataset.page);

                    if (selectedPage !== currentStudentPage) {
                        loadStudents(selectedPage);
                    }

                });

            });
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
             
