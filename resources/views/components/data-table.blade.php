@props([])

<x-card class="overflow-hidden">
    @if(isset($filters))
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <div class="flex flex-wrap items-end gap-4">
                {{ $filters }}
            </div>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            @if(isset($head))
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        {{ $head }}
                    </tr>
                </thead>
            @endif
            <tbody class="divide-y divide-slate-100">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if(isset($pagination))
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $pagination }}
        </div>
    @endif

    @if(isset($empty))
        {{ $empty }}
    @endif
</x-card>
