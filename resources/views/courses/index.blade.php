@extends('layouts.app')
@section('title', 'Courses')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Add Course</a>
    </div>

    {{-- Workshop 5: search box --}}
    <div class="mb-3">
        <label for="course-search" class="form-label">Search Courses</label>
        <input type="search" id="course-search" class="form-control" placeholder="Search by course name...">
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} wks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>
                        <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No courses found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div id="course-pagination">
        {{ $courses->links() }}
    </div>

    {{-- Workshop 5: fetch search with debounce + abort --}}
    <script>
    const searchInput   = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const csrfToken     = '{{ csrf_token() }}';

    let searchTimeout;
    let courseController = null;

    async function searchCourses(search) {
        // Abort the previous request before sending a new one
        if (courseController) courseController.abort();
        courseController = new AbortController();

        const params = new URLSearchParams({ search });

        try {
            const response = await fetch(`/courses/search?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: courseController.signal
            });

            if (!response.ok) {
                throw new Error(`Server error: ${response.status}`);
            }

            const courses = await response.json();

            // Hide page links while a search is active
            document.querySelector('#course-pagination').style.display = search.trim() ? 'none' : '';

            if (courses.length === 0) {
                courseResults.innerHTML = `<tr><td colspan="7">No courses found.</td></tr>`;
                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            if (error.name === 'AbortError') return;   // cancelled on purpose
            console.error(error);
            courseResults.innerHTML =
                `<tr><td colspan="7" class="text-danger">Could not load courses. Please try again.</td></tr>`;
        }
    }

    // Debounced search: wait 300ms after typing stops
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => searchCourses(this.value), 300);
    });

    function buildTableRow(course) {
        const fee = Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const status = course.is_active
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-secondary">Inactive</span>';

        return `
        <tr>
            <td>${course.id}</td>
            <td>${course.name}</td>
            <td>${course.duration} wks</td>
            <td>${fee}</td>
            <td>${course.difficulty}</td>
            <td>${status}</td>
            <td class="text-end">
                <a href="/courses/${course.id}" class="btn btn-sm btn-info">View</a>
                <a href="/courses/${course.id}/edit" class="btn btn-sm btn-warning">Edit</a>
                <form action="/courses/${course.id}" method="POST" class="d-inline"
                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>`;
    }
    </script>
@endsection