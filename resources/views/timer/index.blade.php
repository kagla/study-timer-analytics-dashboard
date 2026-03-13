<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Timer') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div x-data="timerApp()" x-init="init()" class="space-y-6">

                {{-- Timer Circle --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 sm:p-10 flex flex-col items-center">

                        {{-- Status Label --}}
                        <div class="mb-4">
                            <span x-show="state === 'idle'" class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-600">
                                {{ __('Ready') }}
                            </span>
                            <span x-show="state === 'running'" x-cloak class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-700">
                                <span class="mr-1.5 h-2 w-2 rounded-full bg-green-500 animate-pulse"></span>
                                {{ __('Focusing') }}
                            </span>
                            <span x-show="state === 'paused'" x-cloak class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-700">
                                {{ __('Paused') }}
                            </span>
                            <span x-show="state === 'break'" x-cloak class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-700">
                                <span class="mr-1.5 h-2 w-2 rounded-full bg-blue-500 animate-pulse"></span>
                                {{ __('Break') }}
                            </span>
                        </div>

                        {{-- Circular Progress --}}
                        <div class="relative w-56 h-56 sm:w-72 sm:h-72">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 200 200">
                                {{-- Background circle --}}
                                <circle cx="100" cy="100" r="90" fill="none"
                                        stroke="#e5e7eb" stroke-width="8" />
                                {{-- Progress circle --}}
                                <circle cx="100" cy="100" r="90" fill="none"
                                        :stroke="progressColor"
                                        stroke-width="8"
                                        stroke-linecap="round"
                                        :stroke-dasharray="circumference"
                                        :stroke-dashoffset="dashOffset"
                                        class="transition-[stroke-dashoffset] duration-1000 ease-linear" />
                            </svg>
                            {{-- Time Display --}}
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-5xl sm:text-6xl font-mono font-bold tabular-nums"
                                      :class="state === 'break' ? 'text-blue-600' : 'text-gray-900'"
                                      x-text="display"></span>
                                <span class="mt-1 text-sm text-gray-400" x-show="state !== 'idle'" x-cloak
                                      x-text="state === 'break' ? '{{ __('Break Time') }}' : selectedSubjectName || '{{ __('No Subject') }}'"></span>
                            </div>
                        </div>

                        {{-- Control Buttons --}}
                        <div class="mt-8 flex items-center gap-4">
                            {{-- Start --}}
                            <button x-show="state === 'idle'"
                                    @click="start()"
                                    :disabled="saving"
                                    class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-600 text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg x-show="!saving" class="w-7 h-7 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                                <svg x-show="saving" x-cloak class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </button>

                            {{-- Pause --}}
                            <button x-show="state === 'running'" x-cloak
                                    @click="pause()"
                                    class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-yellow-500 text-white hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition shadow-lg">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                                </svg>
                            </button>

                            {{-- Resume --}}
                            <button x-show="state === 'paused'" x-cloak
                                    @click="resume()"
                                    class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-600 text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition shadow-lg">
                                <svg class="w-7 h-7 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                            </button>

                            {{-- Stop (visible during running/paused/break) --}}
                            <button x-show="state !== 'idle'" x-cloak
                                    @click="stop()"
                                    :disabled="saving"
                                    class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-500 text-white hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2 transition shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg x-show="!saving" class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6 6h12v12H6z"/>
                                </svg>
                                <svg x-show="saving" x-cloak class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </button>

                            {{-- Skip break --}}
                            <button x-show="state === 'break'" x-cloak
                                    @click="skipBreak()"
                                    class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-200 text-gray-600 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition"
                                    title="{{ __('Skip Break') }}">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Settings Panel --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" x-show="state === 'idle'">
                    <div class="p-6 space-y-5">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">{{ __('Settings') }}</h3>

                        {{-- Subject Selection --}}
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Subject') }}</label>
                            <select id="subject" x-model="selectedSubject" @change="onSubjectChange()"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">{{ __('-- Select Subject --') }}</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}" data-color="{{ $subject->color }}" data-name="{{ $subject->name }}">
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($subjects->isEmpty())
                                <p class="mt-1 text-sm text-gray-400">
                                    {{ __('No subjects yet.') }}
                                    <a href="{{ route('subjects.create') }}" class="text-indigo-600 hover:underline">{{ __('Create one') }}</a>
                                </p>
                            @endif
                        </div>

                        {{-- Focus Duration --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Focus Duration') }}</label>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="preset in focusPresets" :key="preset">
                                    <button type="button"
                                            @click="focusMinutes = preset"
                                            :class="focusMinutes === preset
                                                ? 'bg-indigo-600 text-white border-indigo-600'
                                                : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                                            class="px-4 py-2 border rounded-lg text-sm font-medium transition">
                                        <span x-text="preset + '{{ __('min') }}'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- Break Duration --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-sm font-medium text-gray-700">{{ __('Break Duration') }}</label>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" x-model="breakEnabled" class="sr-only peer">
                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                            <div x-show="breakEnabled" x-collapse>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="preset in breakPresets" :key="preset">
                                        <button type="button"
                                                @click="breakMinutes = preset"
                                                :class="breakMinutes === preset
                                                    ? 'bg-blue-600 text-white border-blue-600'
                                                    : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                                                class="px-4 py-2 border rounded-lg text-sm font-medium transition">
                                            <span x-text="preset + '{{ __('min') }}'"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Sound --}}
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <label class="block text-sm font-medium text-gray-700">{{ __('Notification Sound') }}</label>
                                    <button type="button" @click="playSound()"
                                            class="text-gray-400 hover:text-indigo-600 transition" title="{{ __('Test Sound') }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                                        </svg>
                                    </button>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" x-model="soundEnabled" class="sr-only peer">
                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Session Info (visible while running) --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" x-show="state !== 'idle'" x-cloak>
                    <div class="p-6">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">{{ __('Current Session') }}</h3>
                        <dl class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-gray-500">{{ __('Subject') }}</dt>
                                <dd class="mt-1 font-medium text-gray-900" x-text="selectedSubjectName || '{{ __('None') }}'"></dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">{{ __('Focus Time') }}</dt>
                                <dd class="mt-1 font-medium text-gray-900" x-text="focusMinutes + '{{ __(' min') }}'"></dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">{{ __('Elapsed') }}</dt>
                                <dd class="mt-1 font-medium text-gray-900" x-text="elapsedDisplay"></dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">{{ __('Status') }}</dt>
                                <dd class="mt-1 font-medium" :class="{
                                    'text-green-600': state === 'running',
                                    'text-yellow-600': state === 'paused',
                                    'text-blue-600': state === 'break'
                                }" x-text="stateLabel"></dd>
                            </div>
                        </dl>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Notification Sound (silent fallback) --}}
    <template x-data x-if="false">
        <audio id="notification-sound" preload="auto">
            <source src="data:audio/wav;base64,UklGRigAAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQQAAAB/f39/" type="audio/wav">
        </audio>
    </template>

    @push('scripts')
    <script>
    function timerApp() {
        return {
            // State: idle | running | paused | break
            state: 'idle',

            // Settings
            focusPresets: [1, 15, 25, 45, 60],
            breakPresets: [1, 3, 5, 10, 15],
            focusMinutes: 25,
            breakMinutes: 5,
            breakEnabled: true,
            selectedSubject: '',
            selectedSubjectName: '',
            selectedSubjectColor: '',
            soundEnabled: true,
            audioCtx: null,

            // Timer internals
            totalSeconds: 0,
            remainingSeconds: 0,
            elapsedFocusSeconds: 0,
            interval: null,
            startedAt: null,

            // Session tracking
            currentSessionId: null,
            saving: false,

            // SVG
            circumference: 2 * Math.PI * 90,

            init() {
                this.resetDisplay();
            },

            get display() {
                const mins = Math.floor(this.remainingSeconds / 60);
                const secs = this.remainingSeconds % 60;
                return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
            },

            get dashOffset() {
                if (this.totalSeconds === 0) return 0;
                const progress = this.remainingSeconds / this.totalSeconds;
                return this.circumference * (1 - progress);
            },

            get progressColor() {
                if (this.state === 'break') return '#3b82f6';
                if (this.state === 'paused') return '#eab308';

                if (this.selectedSubjectColor) return this.selectedSubjectColor;

                if (this.totalSeconds === 0) return '#6366f1';
                const ratio = this.remainingSeconds / this.totalSeconds;
                if (ratio > 0.5) return '#22c55e';
                if (ratio > 0.2) return '#eab308';
                return '#ef4444';
            },

            get elapsedDisplay() {
                const mins = Math.floor(this.elapsedFocusSeconds / 60);
                const secs = this.elapsedFocusSeconds % 60;
                return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
            },

            get stateLabel() {
                const labels = {
                    running: '{{ __("Focusing") }}',
                    paused: '{{ __("Paused") }}',
                    break: '{{ __("Break") }}',
                    idle: '{{ __("Ready") }}'
                };
                return labels[this.state] || '';
            },

            onSubjectChange() {
                const select = document.getElementById('subject');
                const option = select.options[select.selectedIndex];
                this.selectedSubjectName = option.dataset.name || '';
                this.selectedSubjectColor = option.dataset.color || '';
            },

            resetDisplay() {
                this.totalSeconds = this.focusMinutes * 60;
                this.remainingSeconds = this.totalSeconds;
            },

            async start() {
                if (!this.selectedSubject) {
                    this.notify('{{ __("Please select a subject first.") }}');
                    return;
                }

                this.startedAt = new Date();

                // Initialize AudioContext on user gesture
                this.initAudio();

                // Create session in DB
                const session = await this.apiRequest('POST', '{{ route("api.study-sessions.store") }}', {
                    subject_id: this.selectedSubject,
                    started_at: this.startedAt.toISOString(),
                });

                if (!session) return;

                this.currentSessionId = session.session.id;
                this.state = 'running';
                this.totalSeconds = this.focusMinutes * 60;
                this.remainingSeconds = this.totalSeconds;
                this.elapsedFocusSeconds = 0;
                this.tick();
            },

            pause() {
                this.state = 'paused';
                this.clearInterval();
            },

            resume() {
                this.state = 'running';
                this.tick();
            },

            async stop() {
                this.clearInterval();

                if (this.currentSessionId && this.elapsedFocusSeconds >= 60) {
                    // Save partial session (at least 1 minute)
                    await this.finishSession();
                    this.notify('{{ __("Session stopped and saved.") }}');
                } else if (this.currentSessionId) {
                    // Too short, delete it
                    await this.deleteSession();
                    this.notify('{{ __("Session discarded (less than 1 minute).") }}');
                }

                this.currentSessionId = null;
                this.state = 'idle';
                this.elapsedFocusSeconds = 0;
                this.resetDisplay();
            },

            skipBreak() {
                this.clearInterval();
                this.currentSessionId = null;
                this.state = 'idle';
                this.resetDisplay();
                this.notify('{{ __("Break skipped. Ready for next session!") }}');
            },

            tick() {
                this.clearInterval();
                this.interval = setInterval(() => {
                    if (this.remainingSeconds <= 0) {
                        this.clearInterval();
                        this.onTimerEnd();
                        return;
                    }
                    this.remainingSeconds--;

                    if (this.state === 'running') {
                        this.elapsedFocusSeconds++;
                    }
                }, 1000);
            },

            async onTimerEnd() {
                if (this.state === 'running' || this.state === 'paused') {
                    // Focus session ended — save to DB
                    this.playSound();
                    await this.finishSession();
                    this.notify('{{ __("Focus session complete! Great job!") }}');

                    if (this.breakEnabled && this.breakMinutes > 0) {
                        this.startBreak();
                    } else {
                        this.currentSessionId = null;
                        this.state = 'idle';
                        this.resetDisplay();
                    }
                } else if (this.state === 'break') {
                    this.playSound();
                    this.notify('{{ __("Break is over. Ready for the next session!") }}');
                    this.currentSessionId = null;
                    this.state = 'idle';
                    this.resetDisplay();
                }
            },

            startBreak() {
                this.state = 'break';
                this.totalSeconds = this.breakMinutes * 60;
                this.remainingSeconds = this.totalSeconds;
                this.tick();
            },

            // --- API helpers ---

            async finishSession() {
                if (!this.currentSessionId) return;

                await this.apiRequest('PATCH', `/api/study-sessions/${this.currentSessionId}`, {
                    ended_at: new Date().toISOString(),
                });
            },

            async deleteSession() {
                if (!this.currentSessionId) return;

                await this.apiRequest('DELETE', `/api/study-sessions/${this.currentSessionId}`);
            },

            async apiRequest(method, url, body = null) {
                this.saving = true;
                try {
                    const options = {
                        method: method === 'PATCH' || method === 'DELETE' ? 'POST' : method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                    };

                    if (body) {
                        if (method === 'PATCH') body._method = 'PATCH';
                        if (method === 'DELETE') body = { _method: 'DELETE' };
                        options.body = JSON.stringify(body);
                    } else if (method === 'DELETE') {
                        options.body = JSON.stringify({ _method: 'DELETE' });
                    }

                    const response = await fetch(url, options);
                    const data = await response.json();

                    if (!response.ok) {
                        const errorMsg = data.message || data.errors
                            ? Object.values(data.errors || {}).flat().join(', ') || data.message
                            : '{{ __("An error occurred.") }}';
                        this.notify(errorMsg);
                        return null;
                    }

                    return data;
                } catch (error) {
                    this.notify('{{ __("Network error. Please check your connection.") }}');
                    return null;
                } finally {
                    this.saving = false;
                }
            },

            // --- Utilities ---

            clearInterval() {
                if (this.interval) {
                    clearInterval(this.interval);
                    this.interval = null;
                }
            },

            initAudio() {
                if (this.audioCtx) return;
                try {
                    this.audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                } catch (e) {}
            },

            playSound() {
                if (!this.soundEnabled) return;

                try {
                    // Ensure AudioContext exists (create on demand if test button clicked)
                    if (!this.audioCtx) {
                        this.audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                    }
                    const ctx = this.audioCtx;

                    // Resume if suspended (browser autoplay policy)
                    if (ctx.state === 'suspended') ctx.resume();

                    // 3 ascending beeps: C6 → E6 → G6
                    const notes = [1047, 1319, 1568];
                    notes.forEach((freq, i) => {
                        const offset = i * 0.25;
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.frequency.value = freq;
                        osc.type = 'sine';
                        gain.gain.setValueAtTime(0, ctx.currentTime + offset);
                        gain.gain.linearRampToValueAtTime(0.4, ctx.currentTime + offset + 0.02);
                        gain.gain.setValueAtTime(0.4, ctx.currentTime + offset + 0.15);
                        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + offset + 0.35);
                        osc.start(ctx.currentTime + offset);
                        osc.stop(ctx.currentTime + offset + 0.35);
                    });
                } catch (e) {}
            },

            notify(message) {
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification('Study Timer', { body: message });
                } else if ('Notification' in window && Notification.permission !== 'denied') {
                    Notification.requestPermission();
                }
                this.$dispatch('timer-notification', { message });
            }
        };
    }
    </script>
    @endpush
</x-app-layout>
