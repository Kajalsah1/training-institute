@extends('layouts.app')
@section('title', 'Courses')

@section('content')
    {{-- Header: title + description + Add button --}}
    <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="text-sm text-gray-500">Manage all courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-block text-center px-4 py-2 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700">
            + Add Course
        </a>
    </div>

    {{-- Workshop 5: search box --}}
    <div class="mb-4">
        <label for="course-search" class="block mb-1 text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..."
               class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
    </div>

    {{-- Table panel (scrolls sideways on mobile) --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full min-w-[700px] text-sm text-left">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">#</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Duration</th>
                    <th class="px-4 py-3 font-semibold">Fee</th>
                    <th class="px-4 py-3 font-semibold">Difficulty</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
            @forelse ($courses as $course)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $course->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }} wks</td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                    <td class="px-4 py-3">{{ $course->difficulty }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('courses.show', $course) }}" class="px-3 py-1 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="px-3 py-1 rounded-md bg-blue-600 text-white hover:bg-blue-700">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded-md bg-red-600 text-white hover:bg-red-700 cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div id="course-pagination" class="mt-4">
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

            document.querySelector('#course-pagination').style.display = search.trim() ? 'none' : '';

            if (courses.length === 0) {
                courseResults.innerHTML = `<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>`;
                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            if (error.name === 'AbortError') return;
            console.error(error);
            courseResults.innerHTML =
                `<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Could not load courses. Please try again.</td></tr>`;
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => searchCourses(this.value), 300);
    });

    function buildTableRow(course) {
        const fee = Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const status = course.is_active
            ? '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Active</span>'
            : '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-600">Inactive</span>';

        return `
        <tr class="border-b border-gray-100 hover:bg-gray-50">
            <td class="px-4 py-3">${course.id}</td>
            <td class="px-4 py-3 font-medium text-gray-900">${course.name}</td>
            <td class="px-4 py-3 whitespace-nowrap">${course.duration} wks</td>
            <td class="px-4 py-3 whitespace-nowrap">${fee}</td>
            <td class="px-4 py-3">${course.difficulty}</td>
            <td class="px-4 py-3">${status}</td>
            <td class="px-4 py-3 whitespace-nowrap">
                <div class="flex justify-end gap-2">
                    <a href="/courses/${course.id}" class="px-3 py-1 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100">View</a>
                    <a href="/courses/${course.id}/edit" class="px-3 py-1 rounded-md bg-blue-600 text-white hover:bg-blue-700">Edit</a>
                    <form action="/courses/${course.id}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="px-3 py-1 rounded-md bg-red-600 text-white hover:bg-red-700 cursor-pointer">Delete</button>
                    </form>
                </div>
            </td>
        </tr>`;
    }
    </script>
@endsection
