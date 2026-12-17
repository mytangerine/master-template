@props([
    'type' => null,
    'message' => null,
])

@php
    $hasSuccess = session()->has('success');
    $hasError = session()->has('error');
    $hasValidationErrors = isset($errors) && $errors->any();
    $hasExplicit = filled($message) || (isset($slot) && $slot->isNotEmpty());

    $alerts = [];

    if ($hasExplicit) {
        $resolvedType = in_array($type, ['success', 'error', 'warning', 'info'], true) ? $type : 'info';
        $alerts[] = [
            'type' => $resolvedType,
            'message' => $message,
            'slot' => isset($slot) && $slot->isNotEmpty() ? $slot : null,
            'items' => [],
        ];
    }

    if ($hasSuccess) {
        $alerts[] = [
            'type' => 'success',
            'message' => session('success'),
            'slot' => null,
            'items' => [],
        ];
    }

    if ($hasError) {
        $alerts[] = [
            'type' => 'error',
            'message' => session('error'),
            'slot' => null,
            'items' => [],
        ];
    }

    if ($hasValidationErrors) {
        $alerts[] = [
            'type' => 'error',
            'message' => 'Terdapat kesalahan pada isian formulir:',
            'slot' => null,
            'items' => $errors->all(),
        ];
    }

    $styles = [
        'success' => [
            'container' => 'border-zinc-200 border-l-2 border-l-zinc-950 bg-white text-zinc-950',
            'icon' => 'text-zinc-950',
            'button' => 'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-zinc-950',
            'role' => 'status',
        ],
        'error' => [
            'container' => 'border-zinc-950 bg-zinc-950 text-white',
            'icon' => 'text-white',
            'button' => 'text-zinc-300 hover:bg-zinc-800 hover:text-white focus-visible:outline-white',
            'role' => 'alert',
        ],
        'warning' => [
            'container' => 'border-zinc-300 border-l-2 border-l-zinc-950 bg-zinc-100 text-zinc-950',
            'icon' => 'text-zinc-900',
            'button' => 'text-zinc-500 hover:bg-zinc-200 hover:text-zinc-950 focus-visible:outline-zinc-950',
            'role' => 'status',
        ],
        'info' => [
            'container' => 'border-zinc-200 bg-white text-zinc-900',
            'icon' => 'text-zinc-700',
            'button' => 'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-zinc-950',
            'role' => 'status',
        ],
    ];
@endphp

@if (count($alerts) > 0)
    <div @if (isset($attributes)) {{ $attributes->merge(['class' => 'space-y-3']) }} @else class="space-y-3" @endif>
        @foreach ($alerts as $alert)
            @php
                $style = $styles[$alert['type']] ?? $styles['info'];
            @endphp
            <div
                data-alert
                role="{{ $style['role'] }}"
                class="flex items-start justify-between gap-3 rounded-md border px-4 py-3 text-sm shadow-none {{ $style['container'] }}"
            >
                <div class="flex min-w-0 items-start gap-3">
                    @if ($alert['type'] === 'success')
                        <x-lucide-circle-check class="mt-0.5 h-4 w-4 shrink-0 {{ $style['icon'] }}" aria-hidden="true" />
                    @elseif ($alert['type'] === 'error')
                        <x-lucide-circle-alert class="mt-0.5 h-4 w-4 shrink-0 {{ $style['icon'] }}" aria-hidden="true" />
                    @elseif ($alert['type'] === 'warning')
                        <x-lucide-triangle-alert class="mt-0.5 h-4 w-4 shrink-0 {{ $style['icon'] }}" aria-hidden="true" />
                    @else
                        <x-lucide-info class="mt-0.5 h-4 w-4 shrink-0 {{ $style['icon'] }}" aria-hidden="true" />
                    @endif

                    <div class="min-w-0 flex-1 leading-relaxed">
                        @if (filled($alert['message']))
                            <p class="font-medium">{{ $alert['message'] }}</p>
                        @endif

                        @if ($alert['slot'])
                            <div>{{ $alert['slot'] }}</div>
                        @endif

                        @if (count($alert['items']) > 0)
                            <ul class="mt-1.5 list-disc space-y-0.5 pl-4 text-xs opacity-90">
                                @foreach ($alert['items'] as $errorItem)
                                    <li>{{ $errorItem }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <button
                    type="button"
                    data-alert-dismiss
                    aria-label="Tutup notifikasi"
                    class="inline-flex shrink-0 items-center justify-center rounded-md p-1 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 {{ $style['button'] }}"
                >
                    <x-lucide-x class="h-4 w-4" aria-hidden="true" />
                </button>
            </div>
        @endforeach
    </div>

    @once
        <script>
            if (!window.__alertDismissBound) {
                window.__alertDismissBound = true;
                document.addEventListener('click', (event) => {
                    const button = event.target.closest('[data-alert-dismiss]');
                    if (!button) {
                        return;
                    }
                    const alertBox = button.closest('[data-alert]');
                    if (alertBox) {
                        alertBox.remove();
                    }
                });
            }
        </script>
    @endonce
@endif
