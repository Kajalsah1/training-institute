@extends('layouts.app')
@section('title', $course->name)

@section('content')
    {{-- Heading + actions --}}
    <div class="flex flex-col gap-4 mb-6 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm text-gray-500">Course details</p>
            <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('courses.index') }}"
               class="px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 text-center hover:bg-gray-100">Back</a>
            <a href="{{ route('courses.edit', $course) }}"
               class="px-4 py-2 rounded-md bg-blue-600 text-white text-center font-medium hover:bg-blue-700">Edit</a>
        </div>
    </div>

    {{-- Info card: 1 column on mobile, 2 on medium+ --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">
        <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Description</dt>
                <dd class="mt-1 text-gray-900">{{ $course->description }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Duration</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Fee</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Status</dt>
                <dd class="mt-1">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Created</dt>
                <dd class="mt-1 text-gray-900">{{ $course->created_at }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Updated</dt>
                <dd class="mt-1 text-gray-900">{{ $course->updated_at }}</dd>
            </div>
        </dl>
    </div>
@endsection
