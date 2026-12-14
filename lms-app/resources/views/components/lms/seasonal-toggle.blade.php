@props([
    'variant' => 'lms',
])

@php
    $theme = (string) config('app.seasonal_theme', 'none');
@endphp

@if ($theme !== '' && $theme !== 'none')
    @php
        $baseClass = match ($variant) {
            'public' => 'relative flex h-10 w-10 items-center justify-center rounded-full border shadow-sm transition-all duration-300 focus:outline-none active:scale-95 cursor-pointer',
            'portal' => 'size-9 flex items-center justify-center rounded-xl border transition-colors cursor-pointer',
            'admin' => 'relative flex items-center justify-center rounded-lg size-10 border transition-colors cursor-pointer',
            default => 'w-9 h-9 rounded-xl border flex items-center justify-center text-xs transition-all btn-tactile cursor-pointer',
        };

        $activeClass = match ($theme) {
            'tet' => 'bg-rose-50 dark:bg-rose-950/50 border-rose-200 dark:border-rose-800/70 text-rose-500 dark:text-rose-300 hover:bg-rose-100/80 dark:hover:bg-rose-900/50',
            'summer' => 'bg-amber-50 dark:bg-amber-950/50 border-amber-200 dark:border-amber-800/70 text-amber-500 dark:text-amber-300 hover:bg-amber-100/80 dark:hover:bg-amber-900/50',
            default => 'bg-sky-50 dark:bg-sky-950/50 border-sky-200 dark:border-sky-800/70 text-sky-500 dark:text-sky-300 hover:bg-sky-100/80 dark:hover:bg-sky-900/50',
        };

        $labelOn = match ($theme) {
            'christmas' => __('Tắt hiệu ứng Giáng sinh'),
            'tet' => __('Tắt hiệu ứng Tết'),
            'summer' => __('Tắt hiệu ứng Mùa hè'),
            default => __('Tắt hiệu ứng theo mùa'),
        };

        $labelOff = match ($theme) {
            'christmas' => __('Bật hiệu ứng Giáng sinh'),
            'tet' => __('Bật hiệu ứng Tết'),
            'summer' => __('Bật hiệu ứng Mùa hè'),
            default => __('Bật hiệu ứng theo mùa'),
        };
    @endphp

    <button
        type="button"
        data-seasonal-root
        x-data="seasonalToggle({ on: @js($labelOn), off: @js($labelOff) })"
        @click="toggle()"
        :title="tooltip"
        :aria-label="tooltip"
        :aria-pressed="isEnabled ? 'true' : 'false'"
        :class="isEnabled
            ? '{{ $activeClass }}'
            : 'bg-white dark:bg-slate-800 border-[#e8e2d9] dark:border-slate-700 text-slate-400 dark:text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-slate-600 dark:hover:text-slate-300'"
        class="{{ $baseClass }}"
    >
        <svg
            class="w-4 h-4 pointer-events-none transition-transform duration-300"
            :class="isEnabled ? 'rotate-0 scale-100' : '-rotate-45 scale-90 opacity-70'"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <line x1="12" y1="2" x2="12" y2="22" />
            <line x1="2" y1="12" x2="22" y2="12" />
            <line x1="4.93" y1="4.93" x2="19.07" y2="19.07" />
            <line x1="19.07" y1="4.93" x2="4.93" y2="19.07" />
            <polyline points="9.5 4.5 12 7 14.5 4.5" />
            <polyline points="9.5 19.5 12 17 14.5 19.5" />
            <polyline points="4.5 9.5 7 12 4.5 14.5" />
            <polyline points="19.5 9.5 17 12 19.5 14.5" />
        </svg>
    </button>
@endif
