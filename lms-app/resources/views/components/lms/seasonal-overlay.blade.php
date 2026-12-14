@php
    $allowedThemes = ['christmas', 'tet', 'summer', 'autumn'];
    $rawTheme = (string) config('app.seasonal_theme', 'none');
    $theme = in_array($rawTheme, $allowedThemes, true) ? $rawTheme : 'none';
@endphp

@if ($theme !== 'none')
    <canvas
        data-seasonal-root
        x-data="seasonalCanvas(@js($theme))"
        x-show="$store.seasonal?.enabled"
        x-transition:enter="transition-opacity ease-out duration-500"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        aria-hidden="true"
        class="seasonal-canvas fixed inset-0 w-full h-full pointer-events-none z-[60]"
    ></canvas>
    @includeIf("components.lms.seasonal.{$theme}")
@endif
