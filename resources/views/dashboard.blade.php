<x-app-layout>
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
    @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
                {{-- Today --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-lg bg-indigo-50 p-3">
                                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">{{ __('Today') }}</p>
                                <p class="text-2xl font-bold text-gray-900">
                                    @if ($todayMinutes >= 60)
                                        {{ floor($todayMinutes / 60) }}<span class="text-base font-normal text-gray-500">h</span>
                                        {{ $todayMinutes % 60 }}<span class="text-base font-normal text-gray-500">m</span>
                                    @else
                                        {{ $todayMinutes }}<span class="text-base font-normal text-gray-500">m</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- This Week --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-lg bg-green-50 p-3">
                                <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">{{ __('This Week') }}</p>
                                <p class="text-2xl font-bold text-gray-900">
                                    @if ($weekMinutes >= 60)
                                        {{ floor($weekMinutes / 60) }}<span class="text-base font-normal text-gray-500">h</span>
                                        {{ $weekMinutes % 60 }}<span class="text-base font-normal text-gray-500">m</span>
                                    @else
                                        {{ $weekMinutes }}<span class="text-base font-normal text-gray-500">m</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- This Month --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 rounded-lg bg-amber-50 p-3">
                                <svg class="h-6 w-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">{{ __('This Month') }}</p>
                                <p class="text-2xl font-bold text-gray-900">
                                    @if ($monthMinutes >= 60)
                                        {{ floor($monthMinutes / 60) }}<span class="text-base font-normal text-gray-500">h</span>
                                        {{ $monthMinutes % 60 }}<span class="text-base font-normal text-gray-500">m</span>
                                    @else
                                        {{ $monthMinutes }}<span class="text-base font-normal text-gray-500">m</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Charts --}}
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                {{-- Daily Bar Chart (wider) --}}
                <div class="lg:col-span-3 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">{{ __('Last 7 Days') }}</h3>
                        @if ($dailyStats->sum('minutes') > 0)
                            <div class="relative" style="height: 280px;">
                                <canvas id="dailyChart"></canvas>
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                                <svg class="h-12 w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                </svg>
                                <p class="text-sm">{{ __('No study data yet.') }}</p>
                                <a href="{{ route('timer') }}" class="mt-2 text-sm text-indigo-600 hover:underline">{{ __('Start studying') }}</a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Subject Pie Chart --}}
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">{{ __('This Week by Subject') }}</h3>
                        @if ($subjectStats->isNotEmpty())
                            <div class="relative flex justify-center" style="height: 220px;">
                                <canvas id="subjectChart"></canvas>
                            </div>
                            {{-- Legend --}}
                            <div class="mt-4 space-y-2">
                                @foreach ($subjectStats as $stat)
                                    <div class="flex items-center justify-between text-sm">
                                        <div class="flex items-center space-x-2">
                                            <span class="inline-block w-3 h-3 rounded-full flex-shrink-0" style="background-color: {{ $stat['color'] }}"></span>
                                            <span class="text-gray-700">{{ $stat['name'] }}</span>
                                        </div>
                                        <span class="font-medium text-gray-900">
                                            @if ($stat['minutes'] >= 60)
                                                {{ floor($stat['minutes'] / 60) }}h {{ $stat['minutes'] % 60 }}m
                                            @else
                                                {{ $stat['minutes'] }}m
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                                <svg class="h-12 w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                                </svg>
                                <p class="text-sm">{{ __('No data for this week.') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Helper: format minutes to "Xh Ym" or "Ym"
        function formatMinutes(m) {
            if (m >= 60) return Math.floor(m / 60) + 'h ' + (m % 60) + 'm';
            return m + 'm';
        }

        // --- Daily Bar Chart ---
        const dailyEl = document.getElementById('dailyChart');
        if (dailyEl) {
            const dailyData = @json($dailyStats->values());
            new Chart(dailyEl, {
                type: 'bar',
                data: {
                    labels: dailyData.map(d => d.label + ' (' + d.day + ')'),
                    datasets: [{
                        label: '{{ __("Study Time") }}',
                        data: dailyData.map(d => d.minutes),
                        backgroundColor: dailyData.map(d =>
                            d.date === '{{ now()->format("Y-m-d") }}' ? '#6366f1' : '#a5b4fc'
                        ),
                        borderRadius: 6,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => formatMinutes(ctx.raw)
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: v => formatMinutes(v)
                            },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // --- Subject Doughnut Chart ---
        const subjectEl = document.getElementById('subjectChart');
        if (subjectEl) {
            const subjectData = @json($subjectStats->values());
            new Chart(subjectEl, {
                type: 'doughnut',
                data: {
                    labels: subjectData.map(s => s.name),
                    datasets: [{
                        data: subjectData.map(s => s.minutes),
                        backgroundColor: subjectData.map(s => s.color),
                        borderWidth: 2,
                        borderColor: '#ffffff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => ctx.label + ': ' + formatMinutes(ctx.raw)
                            }
                        }
                    }
                }
            });
        }
    });
    </script>
    @endpush
</x-app-layout>
