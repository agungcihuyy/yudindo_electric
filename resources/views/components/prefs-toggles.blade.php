@props(['onLight' => false, 'showTheme' => true])

@php
    $groupClasses = $onLight
        ? 'border-[#112428]/10 bg-white/70'
        : 'border-[#112428]/10 bg-white/70 dark:border-white/15 dark:bg-white/5';

    $activeClasses = $onLight
        ? 'bg-[#112428] text-white shadow-2xs'
        : 'bg-[#112428] text-white shadow-2xs dark:bg-white dark:text-[#112428]';

    $inactiveClasses = $onLight
        ? 'text-[#5C6F73] hover:text-[#112428]'
        : 'text-[#5C6F73] hover:text-[#112428] dark:text-slate-400 dark:hover:text-white';

    $themeClasses = $onLight
        ? 'border-[#112428]/10 bg-white/70 text-[#112428] hover:border-[#0E8A80]/40 hover:text-[#0E8A80]'
        : 'border-[#112428]/10 bg-white/70 text-[#112428] hover:border-[#0E8A80]/40 hover:text-[#0E8A80] dark:border-white/15 dark:bg-white/5 dark:text-white dark:hover:border-white/30 dark:hover:text-[#2DD4BF]';
@endphp

{{--
    Universal language + theme controls.
    Used by the public navbar, the login header, and the dashboard header so
    every surface reads/writes the same localStorage keys (yudindo_lang,
    yudindo_theme) through the shared Alpine store.
--}}
<div {{ $attributes->merge(['class' => 'flex items-center gap-1.5']) }}>
    <div
        role="group"
        x-bind:aria-label="$store.prefs.t('ui.language')"
        class="flex items-center rounded-full border p-0.5 text-[10px] font-bold tracking-wide backdrop-blur-md {{ $groupClasses }}"
    >
        <button
            type="button"
            x-on:click="$store.prefs.setLang('id')"
            x-bind:aria-pressed="$store.prefs.lang === 'id'"
            aria-label="Bahasa Indonesia"
            class="cursor-pointer rounded-full px-2 py-1 leading-none transition-colors duration-200"
            x-bind:class="$store.prefs.lang === 'id' ? '{{ $activeClasses }}' : '{{ $inactiveClasses }}'"
        >ID</button>
        <button
            type="button"
            x-on:click="$store.prefs.setLang('en')"
            x-bind:aria-pressed="$store.prefs.lang === 'en'"
            aria-label="English"
            class="cursor-pointer rounded-full px-2 py-1 leading-none transition-colors duration-200"
            x-bind:class="$store.prefs.lang === 'en' ? '{{ $activeClasses }}' : '{{ $inactiveClasses }}'"
        >EN</button>
    </div>

    @if ($showTheme)
        <button
            type="button"
            data-theme-toggle
            x-on:click="$store.prefs.toggleTheme()"
            x-bind:aria-label="$store.prefs.theme === 'dark' ? $store.prefs.t('ui.lightMode') : $store.prefs.t('ui.darkMode')"
            x-bind:title="$store.prefs.theme === 'dark' ? $store.prefs.t('ui.light') : $store.prefs.t('ui.dark')"
            class="relative flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center overflow-hidden rounded-full border backdrop-blur-md transition-all duration-300 active:scale-90 {{ $themeClasses }}"
        >
            {{-- Moon: currently light, click for dark. --}}
            <svg
                x-show="$store.prefs.theme !== 'dark'"
                x-cloak
                x-transition:enter="transition duration-300 ease-out"
                x-transition:enter-start="opacity-0 -rotate-90 scale-50"
                x-transition:enter-end="opacity-100 rotate-0 scale-100"
                x-transition:leave="transition duration-200 ease-in"
                x-transition:leave-start="opacity-100 rotate-0 scale-100"
                x-transition:leave-end="opacity-0 rotate-90 scale-50"
                class="absolute h-3.5 w-3.5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
            </svg>
            {{-- Sun: currently dark, click for light. --}}
            <svg
                x-show="$store.prefs.theme === 'dark'"
                x-cloak
                x-transition:enter="transition duration-300 ease-out"
                x-transition:enter-start="opacity-0 rotate-90 scale-50"
                x-transition:enter-end="opacity-100 rotate-0 scale-100"
                x-transition:leave="transition duration-200 ease-in"
                x-transition:leave-start="opacity-100 rotate-0 scale-100"
                x-transition:leave-end="opacity-0 -rotate-90 scale-50"
                class="absolute h-3.5 w-3.5 text-amber-400"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="12" cy="12" r="4" />
                <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41" />
            </svg>
        </button>
    @endif
</div>
