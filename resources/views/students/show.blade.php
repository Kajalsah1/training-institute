@extends('layouts.app')
@section('title', $student->name)

@section('content')
    {{-- Heading + actions --}}
    <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm text-gray-500">Student details</p>
            <h1 class="text-2xl font-bold text-gray-900">{{ $student->name }}</h1>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('students.index') }}"
               class="px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 text-center hover:bg-gray-100">Back</a>
            <a href="{{ route('students.edit', $student) }}"
               class="px-4 py-2 rounded-md bg-blue-600 text-white text-center font-medium hover:bg-blue-700">Edit</a>
        </div>
    </div>

    {{-- Info card: 1 column on mobile, 2 on medium+ --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">
        <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <dt class="text-sm text-gray-500">Email</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900 break-all">{{ $student->email }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Phone</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $student->phone }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Address</dt>
                <dd class="mt-1 text-gray-900">{{ $student->address }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Date of birth</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $student->date_of_birth->format('d M Y') }}</dd>
            </div>
            <div></div>
            <div>
                <dt class="text-sm text-gray-500">Created</dt>
                <dd class="mt-1 text-gray-900">{{ $student->created_at }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Updated</dt>
                <dd class="mt-1 text-gray-900">{{ $student->updated_at }}</dd>
            </div>
        </dl>
    </div>
@endsection
