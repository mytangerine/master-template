<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk') — {{ config('app.name', 'Laravel') }}</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('styles')
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased selection:bg-zinc-950 selection:text-white">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6">
        <div class="mb-6 flex flex-col items-center gap-3 text-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950">
                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-zinc-950 text-white">
                    <x-lucide-lock class="h-4 w-4" aria-hidden="true" />
                </span>
                <span class="text-sm font-semibold tracking-tight text-zinc-950">
                    @yield('brand', config('app.name', 'Portal Admin'))
                </span>
            </a>
        </div>

        <main class="w-full max-w-md rounded-md border border-zinc-200 bg-white p-6 shadow-none sm:p-8">
            <div class="mb-5 empty:hidden">
                @include('components.alert')
            </div>

            @yield('content')
        </main>

        <footer class="mt-6 flex items-center gap-4 text-xs text-zinc-500">
            <a href="{{ url('/preview/public') }}" class="inline-flex items-center gap-1 transition-colors hover:text-zinc-950">
                <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                <span>Kembali ke Beranda</span>
            </a>
            <span aria-hidden="true" class="text-zinc-300">|</span>
            <span>&copy; {{ date('Y') }} {{ config('app.name', 'Korporat') }}</span>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
