@php
    $colors = ['#EF4444', '#F97316', '#EAB308', '#22C55E', '#06B6D4', '#3B82F6', '#8B5CF6', '#EC4899'];
@endphp

<div class="space-y-6">
    <!-- Subject Name -->
    <div>
        <x-input-label for="name" :value="__('Subject Name')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                      :value="old('name', $subject->name ?? '')"
                      maxlength="50" required autofocus placeholder="e.g. Mathematics" />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <!-- Color Palette -->
    <div x-data="{ selectedColor: '{{ old('color', $subject->color ?? '#3B82F6') }}' }">
        <x-input-label :value="__('Color')" />
        <input type="hidden" name="color" :value="selectedColor">

        <div class="mt-2 flex flex-wrap gap-3">
            @foreach ($colors as $color)
                <button type="button"
                        @click="selectedColor = '{{ $color }}'"
                        class="w-10 h-10 rounded-full border-2 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2"
                        :class="selectedColor === '{{ $color }}' ? 'border-gray-900 scale-110 ring-2 ring-offset-2 ring-gray-400' : 'border-transparent hover:scale-105'"
                        style="background-color: {{ $color }}"
                        title="{{ $color }}">
                    <span x-show="selectedColor === '{{ $color }}'" class="flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </span>
                </button>
            @endforeach
        </div>

        <div class="mt-3 flex items-center space-x-2">
            <label for="custom-color" class="text-sm text-gray-500">{{ __('Custom:') }}</label>
            <input type="color" id="custom-color" :value="selectedColor"
                   @input="selectedColor = $event.target.value"
                   class="h-8 w-14 cursor-pointer rounded border border-gray-300">
            <span class="text-sm font-mono text-gray-500" x-text="selectedColor"></span>
        </div>

        <x-input-error class="mt-2" :messages="$errors->get('color')" />
    </div>

    <!-- Actions -->
    <div class="flex items-center gap-4">
        <x-primary-button>{{ __('Save') }}</x-primary-button>
        <a href="{{ route('subjects.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">{{ __('Cancel') }}</a>
    </div>
</div>
