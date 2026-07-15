@props([
    'label' => '',
])

<div>
    @if($label)
        <label class="block text-xs font-medium text-slate-500 mb-1.5">{{ $label }}</label>
    @endif
    {{ $slot }}
</div>
