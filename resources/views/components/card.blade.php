@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'bg-white/95 rounded-2xl border border-slate-200/80 p-5 shadow-card transition-shadow duration-200 hover:shadow-card-hover sm:p-6 ' . $class]) }}>
    {{ $slot }}
</div>
