@php
    $theme = 'light';
    if (Auth::check()) {
        $setting = \App\Models\Setting::where('user_id', Auth::id())->where('key', 'theme')->first();
        if ($setting) {
            $theme = $setting->value;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ $theme === 'dark' ? 'dark' : '' }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'XiaoMu Dashboard')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Noto+Sans+SC:wght@400;500;700&display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet">
    @stack('styles')
    @livewireStyles
</head>

<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 font-display"
    x-data="{ sidebarOpen: false }">
    <x-lms.preloader />
    <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-clip">

        @yield('header')

        <div class="flex flex-1 relative min-w-0">

            <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity
                class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm md:hidden" style="display: none;"></div>

            @yield('sidebar')

            <div class="flex-1 flex flex-col min-w-0">

                @yield('content')

                @include('portal.layouts.footer')
            </div>
        </div>

        @include('portal.layouts.components.delete-modal')
        <x-lms.file-preview-modal />
    </div>

    <div x-data="{
            messages: [],
            remove(mid) {
                this.messages = this.messages.filter(m => m.id !== mid)
            }
        }"
        @notify.window="
            let id = Date.now();
            messages.push({ id, message: $event.detail.msg, type: $event.detail.type || 'info' });
            setTimeout(() => remove(id), 3000)
        "
        class="fixed bottom-10 right-10 z-[100] flex flex-col gap-3 pointer-events-none">
        <template x-for="m in messages" :key="m.id">
            <div x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-4"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="pointer-events-auto flex items-center gap-3 px-6 py-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-2xl min-w-[300px]">
                <div :class="{
                    'bg-primary/10 text-primary': m.type === 'info',
                    'bg-emerald-500/10 text-emerald-500': m.type === 'success',
                    'bg-amber-500/10 text-amber-500': m.type === 'warning'
                }" class="size-10 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]" x-text="m.type === 'success' ? 'check_circle' : (m.type === 'warning' ? 'warning' : 'info')"></span>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-black text-slate-800 dark:text-white" x-text="m.message"></p>
                </div>
                <button @click="remove(m.id)" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        </template>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        window.togglePasswordVisibility = function(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const icon = btn.querySelector('.material-symbols-outlined');
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                if (icon) icon.textContent = 'visibility';
            }
        };
    </script>

    <x-lms.seasonal-overlay />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @livewireScripts
    @stack('scripts')
</body>

</html>
