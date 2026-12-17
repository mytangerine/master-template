<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') — {{ config('app.name', 'Laravel') }}</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('styles')
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased selection:bg-zinc-950 selection:text-white">
    @php
        $user = auth()->user();
        $userName = $user?->name ?? 'Administrator';
        $userRole = $user?->role ?? 'user';
        $userInitials = collect(explode(' ', trim($userName)))
            ->filter()
            ->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'AD';

        $mainNav = [
            ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'href' => Route::has('admin.dashboard') ? route('admin.dashboard') : url('/preview/admin'), 'active' => request()->routeIs('admin.dashboard') || request()->is('preview/admin')],
            ['label' => 'Berita', 'icon' => 'newspaper', 'href' => Route::has('admin.berita.index') ? route('admin.berita.index') : url('/preview/table'), 'active' => request()->routeIs('admin.berita*') || request()->is('preview/table') || request()->is('preview/form')],
            ['label' => 'Kategori', 'icon' => 'tags', 'href' => Route::has('admin.kategori.index') ? route('admin.kategori.index') : '#kategori', 'active' => request()->routeIs('admin.kategori*')],
            ['label' => 'Profil', 'icon' => 'building-2', 'href' => Route::has('admin.profil.index') ? route('admin.profil.index') : '#profil', 'active' => request()->routeIs('admin.profil*')],
            ['label' => 'Galeri', 'icon' => 'images', 'href' => Route::has('admin.galeri.index') ? route('admin.galeri.index') : '#galeri', 'active' => request()->routeIs('admin.galeri*')],
            ['label' => 'Pesan', 'icon' => 'mail', 'href' => Route::has('admin.pesan.index') ? route('admin.pesan.index') : '#pesan', 'active' => request()->routeIs('admin.pesan*')],
        ];

        $adminNav = [
            ['label' => 'Pengguna', 'icon' => 'users', 'href' => Route::has('admin.users.index') ? route('admin.users.index') : '#pengguna', 'active' => request()->routeIs('admin.users*')],
            ['label' => 'Pengaturan', 'icon' => 'settings', 'href' => Route::has('admin.settings.index') ? route('admin.settings.index') : '#pengaturan', 'active' => request()->routeIs('admin.settings*')],
        ];
    @endphp

    <div class="flex min-h-screen">
        <!-- Mobile sidebar backdrop -->
        <div
            id="admin-sidebar-backdrop"
            hidden
            class="fixed inset-0 z-40 bg-zinc-950/25 transition-opacity lg:hidden"
            aria-hidden="true"
        ></div>

        <!-- Compact 240px Swiss-Grid Left Sidebar -->
        <aside
            id="admin-sidebar"
            data-collapsed="false"
            aria-label="Sidebar navigasi"
            class="fixed inset-y-0 left-0 z-50 flex w-60 -translate-x-full flex-col border-r border-zinc-200 bg-white shadow-none transition-all duration-200 lg:static lg:w-60 lg:translate-x-0"
        >
            <div class="flex h-14 items-center justify-between border-b border-zinc-200 px-4">
                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/preview/admin') }}" class="flex min-w-0 items-center gap-2.5 rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-zinc-950 text-white">
                        <x-lucide-building-2 class="h-3.5 w-3.5" aria-hidden="true" />
                    </span>
                    <span data-sidebar-text class="truncate text-sm font-semibold tracking-tight text-zinc-950">
                        {{ config('app.name', 'AdminPanel') }}
                    </span>
                </a>

                <button
                    type="button"
                    id="admin-sidebar-close"
                    aria-label="Tutup sidebar"
                    class="inline-flex items-center justify-center rounded-md p-1.5 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 lg:hidden"
                >
                    <x-lucide-x class="h-4 w-4" aria-hidden="true" />
                </button>
            </div>

            <nav aria-label="Menu Admin" class="flex-1 overflow-y-auto px-2.5 py-3">
                <ul class="space-y-0.5">
                    @foreach ($mainNav as $item)
                        <li>
                            <a
                                href="{{ $item['href'] }}"
                                title="{{ $item['label'] }}"
                                @if ($item['active']) aria-current="page" @endif
                                class="group relative flex items-center gap-2.5 rounded-md px-3 py-2 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 {{ $item['active'] ? 'bg-zinc-100 font-medium text-zinc-950' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}"
                            >
                                @if ($item['active'])
                                    <span aria-hidden="true" class="absolute inset-y-1.5 left-0 w-0.5 bg-zinc-950"></span>
                                @endif
                                <x-dynamic-component
                                    :component="'lucide-' . $item['icon']"
                                    class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-zinc-950' : 'text-zinc-400 group-hover:text-zinc-700' }}"
                                    aria-hidden="true"
                                />
                                <span data-sidebar-text class="truncate">{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if(auth()->user()?->role === 'admin')
                    <div class="mt-5 border-t border-zinc-200 pt-3">
                        <p data-sidebar-text class="px-3 pb-1.5 font-mono text-[10px] font-medium uppercase tracking-wider text-zinc-400">
                            Administrasi
                        </p>
                        <ul class="space-y-0.5">
                            @foreach ($adminNav as $item)
                                <li>
                                    <a
                                        href="{{ $item['href'] }}"
                                        title="{{ $item['label'] }}"
                                        @if ($item['active']) aria-current="page" @endif
                                        class="group relative flex items-center gap-2.5 rounded-md px-3 py-2 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 {{ $item['active'] ? 'bg-zinc-100 font-medium text-zinc-950' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}"
                                    >
                                        @if ($item['active'])
                                            <span aria-hidden="true" class="absolute inset-y-1.5 left-0 w-0.5 bg-zinc-950"></span>
                                        @endif
                                        <x-dynamic-component
                                            :component="'lucide-' . $item['icon']"
                                            class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-zinc-950' : 'text-zinc-400 group-hover:text-zinc-700' }}"
                                            aria-hidden="true"
                                        />
                                        <span data-sidebar-text class="truncate">{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </nav>

            <div class="border-t border-zinc-200 p-2.5">
                <a
                    href="{{ url('/preview/public') }}"
                    title="Lihat Situs Publik"
                    class="flex items-center gap-2.5 rounded-md px-3 py-2 text-xs font-medium text-zinc-500 transition-colors hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                >
                    <x-lucide-globe class="h-4 w-4 shrink-0 text-zinc-400" aria-hidden="true" />
                    <span data-sidebar-text class="truncate">Lihat Situs Publik</span>
                </a>
            </div>
        </aside>

        <!-- Main content wrapper -->
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-14 items-center justify-between gap-4 border-b border-zinc-200 bg-white px-4 shadow-none sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        id="admin-sidebar-open"
                        aria-label="Buka sidebar"
                        aria-controls="admin-sidebar"
                        aria-expanded="false"
                        class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white p-1.5 text-zinc-600 shadow-none hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 lg:hidden"
                    >
                        <x-lucide-menu class="h-4 w-4" aria-hidden="true" />
                    </button>

                    <button
                        type="button"
                        id="admin-sidebar-collapse"
                        aria-label="Ciutkan atau lebarkan sidebar"
                        aria-pressed="false"
                        class="hidden items-center justify-center rounded-md border border-zinc-200 bg-white p-1.5 text-zinc-600 shadow-none transition-colors hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 lg:inline-flex"
                    >
                        <x-lucide-panel-left-close id="sidebar-icon-collapse" class="h-4 w-4" aria-hidden="true" />
                        <x-lucide-panel-left-open id="sidebar-icon-expand" class="hidden h-4 w-4" aria-hidden="true" />
                    </button>

                    <div class="min-w-0 truncate text-sm font-semibold tracking-tight text-zinc-950">
                        @yield('header', 'Dashboard')
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <div class="flex items-center gap-2 rounded-md border border-zinc-200 bg-zinc-50 px-2 py-1">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-zinc-950 text-[11px] font-medium text-white">
                            {{ $userInitials }}
                        </span>
                        <div class="hidden items-center gap-2 sm:flex">
                            <span class="max-w-36 truncate text-xs font-medium text-zinc-950">{{ $userName }}</span>
                            <span class="rounded-md border border-zinc-200 bg-white px-1.5 py-0.5 font-mono text-[10px] uppercase tracking-wider text-zinc-500">
                                {{ $userRole }}
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ Route::has('logout') ? route('logout') : url('/preview/login') }}">
                        @csrf
                        @if (! Route::has('logout'))
                            @method('GET')
                        @endif
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 rounded-md border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-700 shadow-none transition-colors hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                        >
                            <x-lucide-log-out class="h-3.5 w-3.5 text-zinc-500" aria-hidden="true" />
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 space-y-6 p-4 sm:p-6 lg:p-8">
                @include('components.alert')

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (() => {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');
            const collapseBtn = document.getElementById('admin-sidebar-collapse');
            const iconCollapse = document.getElementById('sidebar-icon-collapse');
            const iconExpand = document.getElementById('sidebar-icon-expand');
            const storageKey = 'admin-sidebar-collapsed';

            if (!sidebar) {
                return;
            }

            const applyCollapsed = (collapsed) => {
                sidebar.dataset.collapsed = String(collapsed);
                sidebar.classList.toggle('lg:w-16', collapsed);
                sidebar.classList.toggle('lg:w-60', !collapsed);

                sidebar.querySelectorAll('[data-sidebar-text]').forEach((el) => {
                    el.classList.toggle('lg:hidden', collapsed);
                });

                sidebar.querySelectorAll('nav a, div.border-t a').forEach((link) => {
                    link.classList.toggle('lg:justify-center', collapsed);
                    link.classList.toggle('lg:px-2', collapsed);
                });

                if (collapseBtn) {
                    collapseBtn.setAttribute('aria-pressed', String(collapsed));
                }
                if (iconCollapse && iconExpand) {
                    iconCollapse.classList.toggle('hidden', collapsed);
                    iconExpand.classList.toggle('hidden', !collapsed);
                }
            };

            const setMobileOpen = (isOpen) => {
                sidebar.classList.toggle('-translate-x-full', !isOpen);
                sidebar.classList.toggle('translate-x-0', isOpen);
                if (backdrop) {
                    backdrop.hidden = !isOpen;
                }
                if (openBtn) {
                    openBtn.setAttribute('aria-expanded', String(isOpen));
                }
            };

            try {
                if (localStorage.getItem(storageKey) === 'true') {
                    applyCollapsed(true);
                }
            } catch (_) {
                // Ignore storage errors in restricted contexts
            }

            collapseBtn?.addEventListener('click', () => {
                const next = sidebar.dataset.collapsed !== 'true';
                applyCollapsed(next);
                try {
                    localStorage.setItem(storageKey, String(next));
                } catch (_) {
                    // Ignore storage errors
                }
            });

            openBtn?.addEventListener('click', () => setMobileOpen(true));
            closeBtn?.addEventListener('click', () => setMobileOpen(false));
            backdrop?.addEventListener('click', () => setMobileOpen(false));

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && backdrop && !backdrop.hidden) {
                    setMobileOpen(false);
                    openBtn?.focus();
                }
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
