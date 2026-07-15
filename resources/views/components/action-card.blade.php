@props([
    'title',
    'description' => null,
    'icon' => null,
    'color' => 'blue',
    'subtitle' => null,
    'href' => null,
])

@php
$colorMap = [
    'blue' => ['bg' => 'bg-primary-50', 'text' => 'text-primary-700', 'icon' => 'text-primary-600'],
    'green' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'icon' => 'text-emerald-500'],
    'red' => ['bg' => 'bg-red-50', 'text' => 'text-red-600', 'icon' => 'text-red-500'],
    'orange' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'icon' => 'text-amber-500'],
    'purple' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'icon' => 'text-purple-500'],
    'slate' => ['bg' => 'bg-slate-50', 'text' => 'text-slate-600', 'icon' => 'text-slate-500'],
];
$c = $colorMap[$color] ?? $colorMap['blue'];
@endphp

@php $tag = $href ? 'a' : 'div'; @endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif class="relative overflow-hidden bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all duration-200 {{ $href ? 'group cursor-pointer' : '' }}">
    <div class="absolute -right-7 -top-7 h-24 w-24 rounded-full {{ $c['bg'] }} opacity-70"></div>
    <div class="flex items-start justify-between">
        <div class="flex-1">
            <p class="relative text-base font-semibold text-slate-900">{{ $title }}</p>
            @if($description)
                <p class="text-sm {{ $c['text'] }} mt-1">{{ $description }}</p>
            @endif
        </div>
        @if($icon)
            <div class="relative p-3 rounded-2xl {{ $c['bg'] }} {{ $c['icon'] }} transition-transform duration-200 group-hover:scale-105">
                {!! $icon !!}
            </div>
        @endif
    </div>
    @if($href)
        <div class="mt-5 flex items-center text-xs font-semibold {{ $c['text'] }} group-hover:gap-2 transition-all">
            <span>Lihat detail</span>
            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </div>
    @endif
</{{ $tag }}>
