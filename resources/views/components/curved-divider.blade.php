@props(['fill' => '#F8F8F6', 'position' => 'top'])

<div @class([
    'pointer-events-none absolute inset-x-0 w-full leading-none',
    'top-0' => $position === 'top',
    'bottom-0' => $position === 'bottom',
]) aria-hidden="true">
    <svg viewBox="0 0 1440 96" preserveAspectRatio="none" class="block h-12 w-full sm:h-16 lg:h-24" fill="{{ $fill }}">
        <path d="M0,96 Q720,0 1440,96 L1440,96 L0,96 Z" />
    </svg>
</div>
