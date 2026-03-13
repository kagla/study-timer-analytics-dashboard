<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Subjects') }}
            </h2>
            <a href="{{ route('subjects.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                + {{ __('New Subject') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-50 p-4">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if ($subjects->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                        <h3 class="mt-2 text-sm font-semibold text-gray-900">{{ __('No subjects yet') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Add your first subject to start tracking study time.') }}</p>
                        <div class="mt-6">
                            <a href="{{ route('subjects.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150">
                                + {{ __('New Subject') }}
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($subjects as $subject)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <span class="inline-block w-4 h-4 rounded-full flex-shrink-0" style="background-color: {{ $subject->color }}"></span>
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $subject->name }}</h3>
                                    </div>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium" style="background-color: {{ $subject->color }}20; color: {{ $subject->color }}">
                                        {{ $subject->color }}
                                    </span>
                                </div>

                                <p class="mt-3 text-sm text-gray-500">
                                    {{ __('Study sessions') }}: {{ $subject->study_sessions_count }}
                                </p>

                                <div class="mt-4 flex items-center space-x-3">
                                    <a href="{{ route('subjects.edit', $subject) }}"
                                       class="inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition ease-in-out duration-150">
                                        {{ __('Edit') }}
                                    </a>

                                    <form method="POST" action="{{ route('subjects.destroy', $subject) }}"
                                          x-data="{ showConfirm: false }"
                                          @submit.prevent="showConfirm = true">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 border border-red-300 rounded-md text-xs font-medium text-red-700 bg-white hover:bg-red-50 transition ease-in-out duration-150">
                                            {{ __('Delete') }}
                                        </button>

                                        <!-- Confirmation Modal -->
                                        <div x-show="showConfirm" x-cloak
                                             class="fixed inset-0 z-50 flex items-center justify-center bg-gray-500/75">
                                            <div class="bg-white rounded-lg shadow-xl p-6 max-w-sm mx-4" @click.outside="showConfirm = false">
                                                <h3 class="text-lg font-medium text-gray-900">{{ __('Delete Subject') }}</h3>
                                                <p class="mt-2 text-sm text-gray-500">
                                                    <strong>{{ $subject->name }}</strong>{{ __(' will be permanently deleted.') }}
                                                </p>
                                                @if ($subject->study_sessions_count > 0)
                                                    <div class="mt-3 rounded-md bg-amber-50 p-3">
                                                        <p class="text-sm text-amber-800">
                                                            {{ __('Warning: This subject has :count study session(s). They will also be deleted.', ['count' => $subject->study_sessions_count]) }}
                                                        </p>
                                                    </div>
                                                @endif
                                                <div class="mt-4 flex justify-end space-x-3">
                                                    <button type="button" @click="showConfirm = false"
                                                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                                        {{ __('Cancel') }}
                                                    </button>
                                                    <button type="button"
                                                            @click="$el.closest('form').submit()"
                                                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700">
                                                        {{ __('Delete') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
