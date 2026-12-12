@extends('layouts.app')
@section('title', 'Students')

@section('content')
    {{-- Header: title + description + Add button --}}
    <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="text-sm text-gray-500">Manage all students enrolled at the institute.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-block text-center px-4 py-2 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700">
            + Add Student
        </a>
    </div>

    {{-- Workshop 5: search box --}}
    <div class="mb-4">
        <label for="student-search" class="block mb-1 text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..."
               class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
    </div>

    {{-- Table panel (scrolls sideways on mobile) --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full min-w-[700px] text-sm text-left">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">#</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Phone</th>
                    <th class="px-4 py-3 font-semibold">Date of birth</th>
                    <th class="px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                {{-- Students will be loaded using Fetch API --}}
            </tbody>
        </table>
    </div>

    {{-- Workshop 5: pagination controls --}}
    <div id="student-pagination" class="flex justify-center items-center gap-3 mt-4">
        <button type="button" id="student-previous" disabled
                class="px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
            Previous
        </button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next"
                class="px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
            Next
        </button>
    </div>

    <script>
    // 3.7 Pagination state
    let currentStudentPage = 1;
    let lastStudentPage    = 1;
    let studentController  = null;
    let studentSearchTimeout;

    const studentTableBody = document.querySelector('#student-table-body');
    const csrfToken        = '{{ csrf_token() }}';

    // 3.8 + 3.13 Load students with Fetch
    async function loadStudents(page = 1) {
        const search = document.querySelector('#student-search').value.trim();

        const params = new URLSearchParams({ page });
        if (search) params.append('search', search);
        const url = `/students/data?${params}`;

        if (studentController) studentController.abort();
        studentController = new AbortController();

        try {
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                signal: studentController.signal
            });

            if (!response.ok) {
                throw new Error(`Server error: ${response.status}`);
            }

            const data = await response.json();

            studentTableBody.innerHTML = renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage    = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            console.error(error);
            studentTableBody.innerHTML =
                `<tr><td colspan="6" class="px-4 py-6 text-center text-red-600">Could not load students. Please try again.</td></tr>`;
        }
    }

    function formatDate(value) {
        if (!value) return '';
        return new Date(value).toLocaleDateString('en-GB', {
            day: '2-digit', month: 'short', year: 'numeric', timeZone: 'UTC'
        });
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return `<tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>`;
        }

        let studentTableRows = '';
        data.students.forEach(student => {
            studentTableRows += `
            <tr class="border-b border-gray-100 hover:bg-gray-50">
                <td class="px-4 py-3">${student.id}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${student.name}</td>
                <td class="px-4 py-3">${student.email}</td>
                <td class="px-4 py-3 whitespace-nowrap">${student.phone}</td>
                <td class="px-4 py-3 whitespace-nowrap">${formatDate(student.date_of_birth)}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <div class="flex justify-end gap-2">
                        <a href="/students/${student.id}" class="px-3 py-1 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100">View</a>
                        <a href="/students/${student.id}/edit" class="px-3 py-1 rounded-md bg-blue-600 text-white hover:bg-blue-700">Edit</a>
                        <form action="/students/${student.id}" method="POST"
                              onsubmit="return confirm('Delete this student?');">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="px-3 py-1 rounded-md bg-red-600 text-white hover:bg-red-700 cursor-pointer">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>`;
        });
        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton     = document.querySelector('#student-next');
        const pageLabel      = document.querySelector('#student-page');

        previousButton.disabled = currentStudentPage === 1;
        nextButton.disabled     = currentStudentPage === lastStudentPage;
        pageLabel.textContent   = `Page ${currentStudentPage} of ${lastStudentPage}`;
    }

    // 3.9 Initial load
    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    // 3.10 Next
    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage >= lastStudentPage) return;
        loadStudents(currentStudentPage + 1);
    });

    // 3.11 Previous
    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage <= 1) return;
        loadStudents(currentStudentPage - 1);
    });

    // 3.12 Debounced search, always from page 1
    document.querySelector('#student-search').addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
    });
    </script>
@endsection
