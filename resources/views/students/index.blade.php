@extends('layouts.app')
@section('title', 'Students')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Students</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
    </div>

    {{-- Workshop 5: search box --}}
    <div class="mb-3">
        <label for="student-search" class="form-label">Search Students</label>
        <input type="search" id="student-search" class="form-control" placeholder="Search students...">
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Date of birth</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                {{-- Students will be loaded using Fetch API --}}
            </tbody>
        </table>
    </div>

    {{-- Workshop 5: pagination controls --}}
    <div id="student-pagination" class="d-flex justify-content-center align-items-center gap-3">
        <button type="button" id="student-previous" class="btn btn-outline-secondary" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn btn-outline-secondary">Next</button>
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

        // Abort the previous request, create a new AbortController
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
                `<tr><td colspan="6" class="text-center text-danger">Could not load students. Please try again.</td></tr>`;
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
            return `<tr><td colspan="6" class="text-center text-muted">No students found.</td></tr>`;
        }

        let studentTableRows = '';
        data.students.forEach(student => {
            studentTableRows += `
            <tr>
                <td>${student.id}</td>
                <td>${student.name}</td>
                <td>${student.email}</td>
                <td>${student.phone}</td>
                <td>${formatDate(student.date_of_birth)}</td>
                <td class="text-end">
                    <a href="/students/${student.id}" class="btn btn-sm btn-info">View</a>
                    <a href="/students/${student.id}/edit" class="btn btn-sm btn-warning">Edit</a>
                    <form action="/students/${student.id}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this student?');">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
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