@props([
    'title',
    'value',
    'subtitle' => null,
    'icon' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-md border border-zinc-200 bg-white p-5 shadow-none']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="truncate text-xs font-medium uppercase tracking-wider text-zinc-500">{{ $title }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-zinc-950 tabular-nums">{{ $value }}</p>
        </div>

        @if (isset($iconSlot) && $iconSlot->isNotEmpty())
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-zinc-200 bg-zinc-50 text-zinc-600">
                {{ $iconSlot }}
            </div>
        @elseif (filled($icon))
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-zinc-200 bg-zinc-50 text-zinc-600">
                <x-dynamic-component :component="'lucide-' . $icon" class="h-4 w-4" aria-hidden="true" />
            </div>
        @endif
    </div>

    @if (filled($subtitle))
        <p class="mt-2 text-xs text-zinc-500">{{ $subtitle }}</p>
    @endif
</div>
