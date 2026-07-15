@props([
    'color' => 'default',
    'size' => 'sm',
])

@php
$colors = [
    'default' => 'bg-slate-100 text-slate-700',
    'primary' => 'bg-primary-50 text-primary-800',
    'success' => 'bg-emerald-50 text-emerald-700',
    'warning' => 'bg-amber-50 text-amber-700',
    'danger' => 'bg-red-50 text-red-700',
    'purple' => 'bg-violet-50 text-violet-700',
    'info' => 'bg-sky-50 text-sky-700',
];
$sizes = [
    'xs' => 'px-1.5 py-0.5 text-[10px]',
    'sm' => 'px-2.5 py-1 text-xs',
    'md' => 'px-3 py-1.5 text-sm',
];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center font-semibold rounded-full ring-1 ring-inset ring-black/5 ' . ($colors[$color] ?? $colors['default']) . ' ' . ($sizes[$size] ?? $sizes['sm'])]) }}>
    {{ $slot }}
</span>
