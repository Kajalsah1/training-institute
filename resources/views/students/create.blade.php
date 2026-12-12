@extends('layouts.app')
@section('title', 'Add Student')

@section('content')
    <div class="w-full md:max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Add Student</h1>
        <p class="text-sm text-gray-500 mb-6">Fill in the details to register a new student.</p>

        <form action="{{ route('students.store') }}" method="POST">
            @include('students._form')
        </form>
    </div>
@endsection
