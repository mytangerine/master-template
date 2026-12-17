<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Korporat'))</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-zinc-50 text-zinc-950 antialiased selection:bg-zinc-950 selection:text-white">
    @php
        $navItems = [
            ['label' => 'Beranda', 'href' => Route::has('home') ? route('home') : url('/preview/public'), 'active' => request()->routeIs('home') || request()->is('preview/public')],
            ['label' => 'Profil', 'href' => Route::has('profil') ? route('profil') : '#profil', 'active' => request()->routeIs('profil*')],
            ['label' => 'Berita', 'href' => Route::has('berita.index') ? route('berita.index') : '#berita', 'active' => request()->routeIs('berita*')],
            ['label' => 'Galeri', 'href' => Route::has('galeri.index') ? route('galeri.index') : '#galeri', 'active' => request()->routeIs('galeri*')],
            ['label' => 'Kontak', 'href' => Route::has('kontak') ? route('kontak') : '#kontak', 'active' => request()->routeIs('kontak*')],
        ];
    @endphp

    <!-- Top Announcement Bar -->
    <div class="border-b border-zinc-800 bg-zinc-950 text-zinc-100 text-xs">
        <div class="mx-auto flex max-w-6xl items-center justify-center gap-2.5 px-4 py-2 text-center sm:px-6 lg:px-8">
            @hasSection('announcement')
                @yield('announcement')
            @else
                <span class="font-mono text-[11px] uppercase tracking-wider text-zinc-400">[PEMBARUAN]</span>
                <span class="truncate text-zinc-200">Laporan Operasional &amp; Standar Layanan Publik 2026 kini tersedia.</span>
                <a href="#layanan" class="shrink-0 font-medium text-white underline underline-offset-4 transition-colors hover:text-zinc-300">
                    Lihat ringkasan
                </a>
            @endif
        </div>
    </div>

    <!-- Sticky Monochrome Header -->
    <header class="sticky top-0 z-40 border-b border-zinc-200 bg-white shadow-none">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950">
                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-zinc-950 text-white">
                    <x-lucide-building-2 class="h-3.5 w-3.5" aria-hidden="true" />
                </span>
                <span class="text-sm font-semibold tracking-tight text-zinc-950">
                    @yield('brand', config('app.name', 'Nama Perusahaan'))
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 md:flex">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['href'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="rounded-md px-3 py-1.5 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 {{ $item['active'] ? 'bg-zinc-100 font-medium text-zinc-950' : 'text-zinc-500 hover:bg-zinc-50 hover:text-zinc-950' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a
                        href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/preview/admin') }}"
                        class="hidden items-center gap-1.5 rounded-md border border-zinc-200 bg-white px-3 py-1.5 text-sm font-medium text-zinc-900 shadow-none transition-colors hover:bg-zinc-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 sm:inline-flex"
                    >
                        <x-lucide-layout-dashboard class="h-3.5 w-3.5 text-zinc-500" aria-hidden="true" />
                        <span>Dashboard</span>
                    </a>
                @else
                    <a
                        href="{{ Route::has('login') ? route('login') : url('/preview/login') }}"
                        class="hidden items-center gap-1.5 rounded-md bg-zinc-950 px-3.5 py-1.5 text-sm font-medium text-white shadow-none transition-colors hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 sm:inline-flex"
                    >
                        <span>Masuk</span>
                    </a>
                @endauth

                <button
                    type="button"
                    id="public-menu-toggle"
                    aria-expanded="false"
                    aria-controls="public-mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white p-2 text-zinc-700 shadow-none transition-colors hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 md:hidden"
                >
                    <x-lucide-menu id="public-menu-icon-open" class="h-5 w-5" aria-hidden="true" />
                    <x-lucide-x id="public-menu-icon-close" class="hidden h-5 w-5" aria-hidden="true" />
                </button>
            </div>
        </div>

        <div id="public-mobile-menu" hidden class="border-t border-zinc-200 bg-white md:hidden">
            <nav aria-label="Navigasi seluler" class="mx-auto max-w-6xl space-y-1 px-4 py-3 sm:px-6">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['href'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="block rounded-md px-3 py-2 text-sm transition-colors {{ $item['active'] ? 'bg-zinc-100 font-medium text-zinc-950' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="mt-3 border-t border-zinc-200 pt-3">
                    @auth
                        <a
                            href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/preview/admin') }}"
                            class="flex w-full items-center justify-center gap-2 rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm font-medium text-zinc-900 hover:bg-zinc-100"
                        >
                            <x-lucide-layout-dashboard class="h-4 w-4 text-zinc-500" aria-hidden="true" />
                            <span>Dashboard Admin</span>
                        </a>
                    @else
                        <a
                            href="{{ Route::has('login') ? route('login') : url('/preview/login') }}"
                            class="flex w-full items-center justify-center rounded-md bg-zinc-950 px-3 py-2 text-sm font-medium text-white hover:bg-zinc-800"
                        >
                            Masuk ke Portal
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @if (session()->has('success') || session()->has('error') || (isset($errors) && $errors->any()))
            <div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6 lg:px-8">
                @include('components.alert')
            </div>
        @endif

        @yield('content')
    </main>

    <!-- 3-Column Monochrome Footer -->
    <footer class="mt-auto border-t border-zinc-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3 lg:gap-12">
                <div class="space-y-4">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-md bg-zinc-950 text-white">
                            <x-lucide-building-2 class="h-3.5 w-3.5" aria-hidden="true" />
                        </span>
                        <span class="text-sm font-semibold tracking-tight text-zinc-950">
                            {{ config('app.name', 'Nama Perusahaan') }}
                        </span>
                    </a>
                    <p class="max-w-xs text-sm leading-relaxed text-zinc-500">
                        Menyediakan informasi layanan, publikasi berita resmi, serta dokumentasi kegiatan institusi secara transparan dan terstruktur.
                    </p>
                </div>

                <div>
                    <h2 class="font-mono text-xs font-medium uppercase tracking-wider text-zinc-950">Tautan Cepat</h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @foreach ($navItems as $item)
                            <li>
                                <a href="{{ $item['href'] }}" class="text-zinc-500 transition-colors hover:text-zinc-950">
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h2 class="font-mono text-xs font-medium uppercase tracking-wider text-zinc-950">Kontak &amp; Media Sosial</h2>
                    <ul class="mt-4 space-y-3 text-sm text-zinc-500">
                        <li class="flex items-start gap-2.5">
                            <x-lucide-map-pin class="mt-0.5 h-4 w-4 shrink-0 text-zinc-400" aria-hidden="true" />
                            <span>Jl. Jenderal Sudirman No. 120, Jakarta Pusat 10220</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <x-lucide-phone class="h-4 w-4 shrink-0 text-zinc-400" aria-hidden="true" />
                            <span class="tabular-nums">(021) 555-0192</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <x-lucide-mail class="h-4 w-4 shrink-0 text-zinc-400" aria-hidden="true" />
                            <a href="mailto:kontak@perusahaan.co.id" class="transition-colors hover:text-zinc-950">kontak@perusahaan.co.id</a>
                        </li>
                    </ul>

                    <div class="mt-5 flex items-center gap-2">
                        <a
                            href="#website"
                            aria-label="Situs web resmi"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-zinc-200 bg-white text-zinc-500 shadow-none transition-colors hover:border-zinc-950 hover:text-zinc-950"
                        >
                            <x-lucide-globe class="h-4 w-4" aria-hidden="true" />
                        </a>
                        <a
                            href="#bagikan"
                            aria-label="Media sosial"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-zinc-200 bg-white text-zinc-500 shadow-none transition-colors hover:border-zinc-950 hover:text-zinc-950"
                        >
                            <x-lucide-share-2 class="h-4 w-4" aria-hidden="true" />
                        </a>
                        <a
                            href="mailto:kontak@perusahaan.co.id"
                            aria-label="Kirim email"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-zinc-200 bg-white text-zinc-500 shadow-none transition-colors hover:border-zinc-950 hover:text-zinc-950"
                        >
                            <x-lucide-mail class="h-4 w-4" aria-hidden="true" />
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-zinc-200 pt-6 text-xs text-zinc-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ config('app.name', 'Nama Perusahaan') }}. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-4">
                    <a href="#privasi" class="transition-colors hover:text-zinc-950">Kebijakan Privasi</a>
                    <a href="#syarat" class="transition-colors hover:text-zinc-950">Syarat &amp; Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        (() => {
            const toggleButton = document.getElementById('public-menu-toggle');
            const mobileMenu = document.getElementById('public-mobile-menu');
            const openIcon = document.getElementById('public-menu-icon-open');
            const closeIcon = document.getElementById('public-menu-icon-close');

            if (!toggleButton || !mobileMenu) {
                return;
            }

            const setMenuState = (isOpen) => {
                mobileMenu.hidden = !isOpen;
                toggleButton.setAttribute('aria-expanded', String(isOpen));
                toggleButton.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
                if (openIcon && closeIcon) {
                    openIcon.classList.toggle('hidden', isOpen);
                    closeIcon.classList.toggle('hidden', !isOpen);
                }
            };

            toggleButton.addEventListener('click', () => {
                setMenuState(mobileMenu.hidden);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !mobileMenu.hidden) {
                    setMenuState(false);
                    toggleButton.focus();
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768 && !mobileMenu.hidden) {
                    setMenuState(false);
                }
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
