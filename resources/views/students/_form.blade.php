@php
    $label = 'block mb-1 text-sm font-medium text-gray-700';
    $input = 'block w-full rounded-md border bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500';
    $ok    = 'border-gray-300';
    $bad   = 'border-red-500';
    $error = 'mt-1 text-sm text-red-600';
@endphp

@csrf

<div class="space-y-4">
    <div>
        <label for="name" class="{{ $label }}">Full name</label>
        <input type="text" id="name" name="name"
               class="{{ $input }} @error('name') {{ $bad }} @else {{ $ok }} @enderror"
               value="{{ old('name', $student->name ?? '') }}">
        @error('name') <p class="{{ $error }}">{{ $message }}</p> @enderror
    </div>

    {{-- Email + Phone: 1 column on mobile, 2 on medium+ --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label for="email" class="{{ $label }}">Email</label>
            <input type="email" id="email" name="email"
                   class="{{ $input }} @error('email') {{ $bad }} @else {{ $ok }} @enderror"
                   value="{{ old('email', $student->email ?? '') }}">
            @error('email') <p class="{{ $error }}">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="{{ $label }}">Phone</label>
            <input type="text" id="phone" name="phone"
                   class="{{ $input }} @error('phone') {{ $bad }} @else {{ $ok }} @enderror"
                   value="{{ old('phone', $student->phone ?? '') }}">
            @error('phone') <p class="{{ $error }}">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="address" class="{{ $label }}">Address</label>
        <textarea id="address" name="address" rows="2"
                  class="{{ $input }} @error('address') {{ $bad }} @else {{ $ok }} @enderror">{{ old('address', $student->address ?? '') }}</textarea>
        @error('address') <p class="{{ $error }}">{{ $message }}</p> @enderror
    </div>

    <div class="md:w-1/2">
        <label for="date_of_birth" class="{{ $label }}">Date of birth</label>
        <input type="date" id="date_of_birth" name="date_of_birth"
               class="{{ $input }} @error('date_of_birth') {{ $bad }} @else {{ $ok }} @enderror"
               value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth->format('Y-m-d') : '') }}">
        @error('date_of_birth') <p class="{{ $error }}">{{ $message }}</p> @enderror
    </div>
</div>

{{-- Buttons: stacked on mobile, side by side on small+ --}}
<div class="flex flex-col gap-2 mt-6 sm:flex-row">
    <button type="submit"
            class="px-4 py-2 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700 cursor-pointer">
        Save
    </button>
    <a href="{{ route('students.index') }}"
       class="px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 text-center hover:bg-gray-100">
        Cancel
    </a>
</div>
