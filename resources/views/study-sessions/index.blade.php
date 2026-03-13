<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Study Log') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Filters --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6">
                    <form method="GET" action="{{ route('study-sessions.index') }}" class="flex flex-col sm:flex-row sm:items-end gap-4">
                        {{-- Period --}}
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Period') }}</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach (['today' => __('Today'), 'week' => __('This Week'), 'month' => __('This Month'), 'all' => __('All')] as $value => $label)
                                    <button type="submit" name="period" value="{{ $value }}"
                                            class="px-3 py-1.5 rounded-lg text-sm font-medium border transition
                                            {{ $period === $value ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                                        {{ $label }}
                                    </button>
                                @endforeach
                                @if ($subjectId)
                                    <input type="hidden" name="subject" value="{{ $subjectId }}">
                                @endif
                            </div>
                        </div>

                        {{-- Subject --}}
                        <div class="sm:w-48">
                            <label for="subject-filter" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Subject') }}</label>
                            <select id="subject-filter" name="subject" onchange="this.form.submit()"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">{{ __('All Subjects') }}</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ (string) $subjectId === (string) $subject->id ? 'selected' : '' }}>
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="period" value="{{ $period }}">
                        </div>
                    </form>
                </div>
            </div>

            {{-- Summary --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-4 py-3 sm:px-6 flex items-center justify-between border-b border-gray-100">
                    <span class="text-sm text-gray-500">
                        {{ __('Total') }}: <strong class="text-gray-900">{{ $sessions->total() }}</strong> {{ __('sessions') }}
                    </span>
                    <span class="text-sm text-gray-500">
                        {{ __('Study Time') }}:
                        <strong class="text-gray-900">
                            @if ($totalMinutes >= 60)
                                {{ floor($totalMinutes / 60) }}{{ __('h') }} {{ $totalMinutes % 60 }}{{ __('m') }}
                            @else
                                {{ $totalMinutes }}{{ __('m') }}
                            @endif
                        </strong>
                    </span>
                </div>

                @if ($sessions->isEmpty())
                    <div class="p-12 text-center text-gray-400">
                        <svg class="mx-auto h-12 w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="text-sm font-semibold text-gray-900">{{ __('No study records yet') }}</h3>
                        <p class="mt-1 text-sm text-gray-500">{{ __('Complete a timer session to see your study history.') }}</p>
                        <div class="mt-4">
                            <a href="{{ route('timer') }}"
                               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                                {{ __('Start Timer') }}
                            </a>
                        </div>
                    </div>
                @else
                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6">{{ __('Subject') }}</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6">{{ __('Started') }}</th>
                                    <th class="hidden sm:table-cell px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6">{{ __('Ended') }}</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6">{{ __('Duration') }}</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6"></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" x-data>
                                @foreach ($sessions as $session)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 whitespace-nowrap sm:px-6">
                                            <div class="flex items-center space-x-2">
                                                <span class="inline-block w-3 h-3 rounded-full flex-shrink-0" style="background-color: {{ $session->subject->color }}"></span>
                                                <span class="text-sm font-medium text-gray-900">{{ $session->subject->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 sm:px-6">
                                            {{ $session->started_at->format('m/d H:i') }}
                                        </td>
                                        <td class="hidden sm:table-cell px-4 py-3 whitespace-nowrap text-sm text-gray-500 sm:px-6">
                                            {{ $session->ended_at->format('H:i') }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-right font-medium text-gray-900 sm:px-6">
                                            @if ($session->duration_minutes >= 60)
                                                {{ floor($session->duration_minutes / 60) }}h {{ $session->duration_minutes % 60 }}m
                                            @else
                                                {{ $session->duration_minutes }}m
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right sm:px-6"
                                            x-data="{ confirmDelete: false }">
                                            <button @click="confirmDelete = true"
                                                    class="text-red-400 hover:text-red-600 transition" title="{{ __('Delete') }}">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>

                                            {{-- Delete Confirmation Modal --}}
                                            <div x-show="confirmDelete" x-cloak
                                                 class="fixed inset-0 z-50 flex items-center justify-center bg-gray-500/75">
                                                <div class="bg-white rounded-lg shadow-xl p-6 max-w-sm mx-4" @click.outside="confirmDelete = false">
                                                    <h3 class="text-lg font-medium text-gray-900">{{ __('Delete Record') }}</h3>
                                                    <p class="mt-2 text-sm text-gray-500">
                                                        {{ __('Are you sure you want to delete this study record?') }}
                                                        <br>
                                                        <strong>{{ $session->subject->name }}</strong> —
                                                        {{ $session->started_at->format('m/d H:i') }}
                                                        ({{ $session->duration_minutes }}{{ __('m') }})
                                                    </p>
                                                    <div class="mt-4 flex justify-end space-x-3">
                                                        <button type="button" @click="confirmDelete = false"
                                                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                                            {{ __('Cancel') }}
                                                        </button>
                                                        <form method="POST" action="{{ route('study-sessions.destroy', $session) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <input type="hidden" name="period" value="{{ $period }}">
                                                            @if ($subjectId)
                                                                <input type="hidden" name="subject" value="{{ $subjectId }}">
                                                            @endif
                                                            <button type="submit"
                                                                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700">
                                                                {{ __('Delete') }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if ($sessions->hasPages())
                        <div class="px-4 py-3 border-t border-gray-200 sm:px-6">
                            {{ $sessions->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
