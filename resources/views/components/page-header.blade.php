@props(['title' => '', 'subtitle' => ''])

<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
    <div class="min-w-0">
        <p class="section-kicker mb-2">Monitoring Buah</p>
        <h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>
    @if(isset($actions))
        <div class="flex items-center gap-3">
            {{ $actions }}
        </div>
    @endif
</div>
