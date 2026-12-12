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
        <label for="name" class="{{ $label }}">Course name</label>
        <input type="text" id="name" name="name"
               class="{{ $input }} @error('name') {{ $bad }} @else {{ $ok }} @enderror"
               value="{{ old('name', $course->name ?? '') }}">
        @error('name') <p class="{{ $error }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="{{ $label }}">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="{{ $input }} @error('description') {{ $bad }} @else {{ $ok }} @enderror">{{ old('description', $course->description ?? '') }}</textarea>
        @error('description') <p class="{{ $error }}">{{ $message }}</p> @enderror
    </div>

    {{-- 1 column on mobile, 3 columns on medium+ --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div>
            <label for="duration" class="{{ $label }}">Duration (weeks)</label>
            <input type="number" id="duration" name="duration" min="1"
                   class="{{ $input }} @error('duration') {{ $bad }} @else {{ $ok }} @enderror"
                   value="{{ old('duration', $course->duration ?? '') }}">
            @error('duration') <p class="{{ $error }}">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="fee" class="{{ $label }}">Fee</label>
            <input type="number" step="0.01" min="0" id="fee" name="fee"
                   class="{{ $input }} @error('fee') {{ $bad }} @else {{ $ok }} @enderror"
                   value="{{ old('fee', $course->fee ?? '') }}">
            @error('fee') <p class="{{ $error }}">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="difficulty" class="{{ $label }}">Difficulty</label>
            <select id="difficulty" name="difficulty"
                    class="{{ $input }} @error('difficulty') {{ $bad }} @else {{ $ok }} @enderror">
                <option value="">-- Select --</option>
                @foreach (['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}"
                        @selected(old('difficulty', $course->difficulty ?? '') === $level)>
                        {{ $level }}
                    </option>
                @endforeach
            </select>
            @error('difficulty') <p class="{{ $error }}">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex items-center gap-2">
        <input type="checkbox" id="is_active" name="is_active" value="1"
               class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
               @checked(old('is_active', $course->is_active ?? true))>
        <label for="is_active" class="text-sm text-gray-700">Currently offered (active)</label>
    </div>
</div>

{{-- Buttons: stacked on mobile, side by side on small+ --}}
<div class="flex flex-col gap-2 mt-6 sm:flex-row">
    <button type="submit"
            class="px-4 py-2 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700 cursor-pointer">
        Save
    </button>
    <a href="{{ route('courses.index') }}"
       class="px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 text-center hover:bg-gray-100">
        Cancel
    </a>
</div>
