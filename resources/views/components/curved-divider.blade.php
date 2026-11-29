@props(['fill' => '#FAFAF8', 'position' => 'top'])

<div @class([
    'pointer-events-none absolute inset-x-0 w-full leading-none',
    'top-0' => $position === 'top',
    'bottom-0' => $position === 'bottom',
]) aria-hidden="true">
    <svg viewBox="0 0 1440 64" preserveAspectRatio="none" class="block h-10 w-full sm:h-12 lg:h-16" fill="{{ $fill }}">
        <path d="M0,64 H1440 C1080,0 360,0 0,64 Z" />
    </svg>
</div>
