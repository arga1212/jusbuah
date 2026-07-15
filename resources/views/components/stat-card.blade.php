@props([
    'label' => '',
    'title' => null,
    'value' => '',
    'subtitle' => null,
    'icon' => null,
    'color' => 'primary',
    'trend' => null,
    'trendUp' => true,
])

@php
$colorMap = [
    'primary' => 'bg-primary-50 text-primary-700',
    'blue' => 'bg-primary-50 text-primary-700',
    'success' => 'bg-emerald-50 text-emerald-600',
    'green' => 'bg-emerald-50 text-emerald-600',
    'warning' => 'bg-amber-50 text-amber-600',
    'danger' => 'bg-red-50 text-red-600',
    'red' => 'bg-red-50 text-red-600',
    'purple' => 'bg-purple-50 text-purple-600',
];
$iconColor = $colorMap[$color] ?? $colorMap['primary'];
@endphp

<x-card class="group relative overflow-hidden p-5 sm:p-6">
    <div class="absolute inset-x-0 top-0 h-1 {{ str_replace('text-', 'bg-', explode(' ', $iconColor)[1] ?? 'bg-primary-600') }} opacity-80"></div>
    <div class="flex items-start justify-between">
        <div class="space-y-1.5">
            <p class="text-sm font-medium text-slate-500">{{ $title ?? $label }}</p>
            <p class="numeric text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">{{ $value }}</p>
            @if($subtitle)
                <p class="text-xs text-slate-400">{{ $subtitle }}</p>
            @endif
            @if($trend)
                <p class="flex items-center gap-1 text-xs font-medium {{ $trendUp ? 'text-emerald-600' : 'text-red-600' }}">
                    @if($trendUp)
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17l5-5 5 5M7 7l5 5 5-5"/></svg>
                    @else
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 7l-5 5-5-5m0 10l5-5 5 5"/></svg>
                    @endif
                    {{ $trend }}
                </p>
            @endif
        </div>
        @if($icon)
            <div class="flex-shrink-0 rounded-2xl p-3 {{ $iconColor }} transition-transform duration-200 group-hover:scale-105">
                {!! $icon !!}
            </div>
        @endif
    </div>
</x-card>
