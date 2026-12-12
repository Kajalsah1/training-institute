@extends('layouts.app')
@section('title', 'Edit Course')

@section('content')
    <div class="w-full md:max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Edit Course</h1>
        <p class="text-sm text-gray-500 mb-6">Update the course details below.</p>

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @method('PUT')
            @include('courses._form')
        </form>
    </div>
@endsection
