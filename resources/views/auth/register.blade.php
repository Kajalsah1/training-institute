@extends('layouts.app')

@section('title', 'Register')

@section('content')
@php
    $label = 'block mb-1 text-sm font-medium text-gray-700';
    $input = 'block w-full rounded-md border bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500';
    $error = 'mt-1 text-sm text-red-600';
@endphp

<div class="flex items-center justify-center py-8">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-1">Register</h2>
        <p class="text-sm text-gray-500 text-center mb-6">Create your account to get started.</p>

        <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="{{ $label }}">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="{{ $input }} @error('name') border-red-500 @else border-gray-300 @enderror">
                @error('name') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="{{ $label }}">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="{{ $input }} @error('email') border-red-500 @else border-gray-300 @enderror">
                @error('email') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="{{ $label }}">Password</label>
                <input type="password" id="password" name="password"
                       class="{{ $input }} @error('password') border-red-500 @else border-gray-300 @enderror">
                @error('password') <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="{{ $label }}">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="{{ $input }} border-gray-300">
            </div>

            <button type="submit"
                    class="w-full px-4 py-2 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700 cursor-pointer">
                Register
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Already registered?
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:underline">Login</a>
        </p>
    </div>
</div>
@endsection
