@extends('layouts.admin')

@section('title', 'Manajemen Berita')
@section('header', 'Berita')

@section('content')
    @php
        $rows = $items ?? collect([
            [
                'id' => 1,
                'title' => 'Laporan Kinerja Operasional Kuartal IV Tahun 2026',
                'slug' => 'laporan-kinerja-operasional-q4-2026',
                'category' => 'Laporan',
                'status' => 'published',
                'date' => '15 Des 2026',
            ],
            [
                'id' => 2,
                'title' => 'Pembaruan Standar Layanan Publik dan Jam Operasional',
                'slug' => 'pembaruan-standar-layanan-publik',
                'category' => 'Pengumuman',
                'status' => 'published',
                'date' => '12 Des 2026',
            ],
            [
                'id' => 3,
                'title' => 'Rencana Strategis Transformasi Infrastruktur Digital',
                'slug' => 'rencana-strategis-infrastruktur-digital',
                'category' => 'Berita Korporat',
                'status' => 'draft',
                'date' => '09 Des 2026',
            ],
            [
                'id' => 4,
                'title' => 'Dokumentasi Rapat Koordinasi Nasional Mitra Daerah',
                'slug' => 'rapat-koordinasi-nasional-mitra',
                'category' => 'Kegiatan',
                'status' => 'published',
                'date' => '04 Des 2026',
            ],
            [
                'id' => 5,
                'title' => 'Arsip Pedoman Tata Kelola Dokumen Internal 2025',
                'slug' => 'arsip-pedoman-tata-kelola-2025',
                'category' => 'Pengumuman',
                'status' => 'archived',
                'date' => '28 Nov 2026',
            ],
        ]);

        $statusBadges = [
            'published' => [
                'label' => 'Publikasi',
                'classes' => 'border-zinc-900 bg-zinc-900 text-white',
            ],
            'draft' => [
                'label' => 'Draft',
                'classes' => 'border-zinc-300 bg-zinc-100 text-zinc-700',
            ],
            'archived' => [
                'label' => 'Arsip',
                'classes' => 'border-zinc-200 bg-white text-zinc-500',
            ],
        ];
    @endphp

    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-950">Daftar Berita</h1>
            <p class="mt-1 text-sm text-zinc-500">
                Kelola publikasi artikel, pengumuman resmi, dan status penayangan konten.
            </p>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <a
                href="{{ Route::has('admin.berita.create') ? route('admin.berita.create') : url('/preview/form') }}"
                class="inline-flex items-center justify-center gap-2 rounded-md bg-zinc-950 px-3.5 py-2 text-sm font-medium text-white shadow-none transition-colors hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
            >
                <x-lucide-plus class="h-4 w-4" aria-hidden="true" />
                <span>Tambah Data</span>
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="overflow-hidden rounded-md border border-zinc-200 bg-white shadow-none">
        <!-- Search & Filter Bar -->
        <div class="border-b border-zinc-200 p-4 sm:px-6">
            <search>
                <form method="GET" action="{{ url()->current() }}" class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="relative flex-1 sm:max-w-xs">
                            <label for="table-search" class="sr-only">Cari data</label>
                            <x-lucide-search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" aria-hidden="true" />
                            <input
                                type="search"
                                id="table-search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Cari judul atau kata kunci..."
                                autocorrect="off"
                                autocapitalize="none"
                                spellcheck="false"
                                class="w-full rounded-md border border-zinc-200 bg-white py-2 pl-9 pr-3 text-sm text-zinc-950 placeholder:text-zinc-400 transition-colors focus:border-zinc-950 focus:outline-none focus:ring-0"
                            >
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <label for="filter-category" class="sr-only">Filter kategori</label>
                            <select
                                id="filter-category"
                                name="kategori"
                                class="rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-700 transition-colors focus:border-zinc-950 focus:outline-none focus:ring-0"
                            >
                                <option value="">Semua Kategori</option>
                                <option value="laporan" @selected(request('kategori') === 'laporan')>Laporan</option>
                                <option value="pengumuman" @selected(request('kategori') === 'pengumuman')>Pengumuman</option>
                                <option value="berita-korporat" @selected(request('kategori') === 'berita-korporat')>Berita Korporat</option>
                                <option value="kegiatan" @selected(request('kategori') === 'kegiatan')>Kegiatan</option>
                            </select>

                            <label for="filter-status" class="sr-only">Filter status</label>
                            <select
                                id="filter-status"
                                name="status"
                                class="rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-700 transition-colors focus:border-zinc-950 focus:outline-none focus:ring-0"
                            >
                                <option value="">Semua Status</option>
                                <option value="published" @selected(request('status') === 'published')>Publikasi</option>
                                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                                <option value="archived" @selected(request('status') === 'archived')>Arsip</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm font-medium text-zinc-700 shadow-none transition-colors hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                        >
                            <x-lucide-filter class="h-3.5 w-3.5 text-zinc-500" aria-hidden="true" />
                            <span>Terapkan</span>
                        </button>

                        @if (request()->hasAny(['q', 'kategori', 'status']))
                            <a
                                href="{{ url()->current() }}"
                                class="inline-flex items-center rounded-md px-2.5 py-2 text-sm font-medium text-zinc-500 transition-colors hover:text-zinc-950"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </search>
        </div>

        <!-- Responsive Data Table -->
        <div tabindex="0" role="region" aria-label="Tabel daftar berita" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-left text-sm">
                <thead class="border-b border-zinc-200 bg-zinc-50/80">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-mono text-[11px] font-medium uppercase tracking-wider text-zinc-500">
                            Judul
                        </th>
                        <th scope="col" class="px-6 py-3 font-mono text-[11px] font-medium uppercase tracking-wider text-zinc-500">
                            Kategori
                        </th>
                        <th scope="col" class="px-6 py-3 font-mono text-[11px] font-medium uppercase tracking-wider text-zinc-500">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 font-mono text-[11px] font-medium uppercase tracking-wider text-zinc-500">
                            Tanggal
                        </th>
                        <th scope="col" class="px-6 py-3 text-right font-mono text-[11px] font-medium uppercase tracking-wider text-zinc-500">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 bg-white">
                    @forelse ($rows as $row)
                        @php
                            $rowId = data_get($row, 'id');
                            $rowTitle = data_get($row, 'title');
                            $rowSlug = data_get($row, 'slug');
                            $rowCategory = data_get($row, 'category');
                            $rowStatus = data_get($row, 'status', 'draft');
                            $rowDate = data_get($row, 'date');
                            $badge = $statusBadges[$rowStatus] ?? $statusBadges['draft'];
                        @endphp
                        <tr class="transition-colors hover:bg-zinc-50/80">
                            <td class="px-6 py-4">
                                <div class="max-w-md">
                                    <p class="font-medium text-zinc-950">{{ $rowTitle }}</p>
                                    @if (filled($rowSlug))
                                        <p class="mt-0.5 truncate font-mono text-xs text-zinc-500">/{{ $rowSlug }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-zinc-600">
                                {{ $rowCategory }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-medium {{ $badge['classes'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-zinc-500 tabular-nums">
                                {{ $rowDate }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a
                                        href="{{ Route::has('admin.berita.edit') ? route('admin.berita.edit', $rowId) : url('/preview/form') }}"
                                        class="inline-flex items-center gap-1.5 rounded-md border border-zinc-200 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-700 shadow-none transition-colors hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                                    >
                                        <x-lucide-pencil class="h-3.5 w-3.5 text-zinc-500" aria-hidden="true" />
                                        <span>Edit</span>
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ Route::has('admin.berita.destroy') ? route('admin.berita.destroy', $rowId) : url('/preview/table') }}"
                                        data-delete-form
                                        data-item-title="{{ $rowTitle }}"
                                        class="inline"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-md border border-zinc-200 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-700 shadow-none transition-colors hover:border-zinc-950 hover:bg-zinc-950 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                                        >
                                            <x-lucide-trash-2 class="h-3.5 w-3.5" aria-hidden="true" />
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-md border border-zinc-200 bg-zinc-50 text-zinc-400">
                                        <x-lucide-file-text class="h-5 w-5" aria-hidden="true" />
                                    </div>
                                    <p class="mt-3 text-sm font-medium text-zinc-950">Belum ada data</p>
                                    <p class="mt-1 text-xs text-zinc-500">
                                        Mulai dengan menambahkan data baru atau ubah kata kunci pencarian Anda.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Slot -->
        <div class="border-t border-zinc-200 bg-white px-4 py-3 sm:px-6">
            @hasSection('pagination')
                @yield('pagination')
            @elseif (isset($items) && is_object($items) && method_exists($items, 'links'))
                {{ $items->links() }}
            @else
                <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">
                    <p class="text-xs text-zinc-500 tabular-nums">
                        Menampilkan <span class="font-medium text-zinc-950">1</span> sampai <span class="font-medium text-zinc-950">5</span> dari <span class="font-medium text-zinc-950">24</span> data
                    </p>

                    <nav aria-label="Navigasi halaman" class="inline-flex items-center gap-1">
                        <span
                            aria-disabled="true"
                            class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-md border border-zinc-200 bg-zinc-50 text-zinc-400"
                        >
                            <x-lucide-chevron-left class="h-4 w-4" aria-hidden="true" />
                            <span class="sr-only">Sebelumnya</span>
                        </span>

                        <a
                            href="#"
                            aria-current="page"
                            class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-zinc-950 bg-zinc-950 px-2.5 text-xs font-medium text-white tabular-nums"
                        >
                            1
                        </a>
                        <a
                            href="#"
                            class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-zinc-200 bg-white px-2.5 text-xs font-medium text-zinc-700 tabular-nums transition-colors hover:bg-zinc-100 hover:text-zinc-950"
                        >
                            2
                        </a>
                        <a
                            href="#"
                            class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-zinc-200 bg-white px-2.5 text-xs font-medium text-zinc-700 tabular-nums transition-colors hover:bg-zinc-100 hover:text-zinc-950"
                        >
                            3
                        </a>

                        <a
                            href="#"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-zinc-200 bg-white text-zinc-700 transition-colors hover:bg-zinc-100 hover:text-zinc-950"
                        >
                            <x-lucide-chevron-right class="h-4 w-4" aria-hidden="true" />
                            <span class="sr-only">Berikutnya</span>
                        </a>
                    </nav>
                </div>
            @endif
        </div>
    </div>

    <!-- Accessible Monochrome Delete Confirmation Dialog -->
    <dialog
        id="delete-confirm-dialog"
        aria-labelledby="delete-dialog-title"
        aria-describedby="delete-dialog-desc"
        class="m-auto w-full max-w-sm rounded-md border border-zinc-200 bg-white p-0 text-zinc-950 shadow-none backdrop:bg-zinc-950/35"
    >
        <div class="p-6">
            <div class="flex items-start gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-zinc-200 bg-zinc-100 text-zinc-950">
                    <x-lucide-triangle-alert class="h-4 w-4" aria-hidden="true" />
                </div>
                <div class="min-w-0 flex-1">
                    <h2 id="delete-dialog-title" class="text-sm font-semibold text-zinc-950">Konfirmasi Penghapusan</h2>
                    <p id="delete-dialog-desc" class="mt-1.5 text-xs leading-relaxed text-zinc-500">
                        Apakah Anda yakin ingin menghapus <span id="delete-dialog-item-name" class="font-medium text-zinc-950">data ini</span>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 border-t border-zinc-200 bg-zinc-50 px-6 py-3">
            <button
                type="button"
                id="delete-dialog-cancel"
                class="rounded-md border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-700 transition-colors hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
            >
                Batal
            </button>
            <button
                type="button"
                id="delete-dialog-confirm"
                class="rounded-md bg-zinc-950 px-3 py-1.5 text-xs font-medium text-white transition-colors hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
            >
                Ya, Hapus
            </button>
        </div>
    </dialog>
@endsection

@push('scripts')
    <script>
        (() => {
            const dialog = document.getElementById('delete-confirm-dialog');
            const itemNameEl = document.getElementById('delete-dialog-item-name');
            const cancelBtn = document.getElementById('delete-dialog-cancel');
            const confirmBtn = document.getElementById('delete-dialog-confirm');
            let pendingForm = null;

            if (!dialog) {
                return;
            }

            document.addEventListener('submit', (event) => {
                const form = event.target.closest('form[data-delete-form]');
                if (!form) {
                    return;
                }

                if (form.dataset.confirmed === 'true') {
                    return;
                }

                event.preventDefault();
                pendingForm = form;

                if (itemNameEl) {
                    itemNameEl.textContent = form.dataset.itemTitle || 'data ini';
                }

                if (typeof dialog.showModal === 'function') {
                    dialog.showModal();
                    cancelBtn?.focus();
                } else if (window.confirm(`Hapus "${form.dataset.itemTitle || 'data ini'}"?`)) {
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
            });

            cancelBtn?.addEventListener('click', () => {
                pendingForm = null;
                dialog.close();
            });

            confirmBtn?.addEventListener('click', () => {
                if (!pendingForm) {
                    dialog.close();
                    return;
                }
                const targetForm = pendingForm;
                pendingForm = null;
                targetForm.dataset.confirmed = 'true';
                dialog.close();
                targetForm.submit();
            });

            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    pendingForm = null;
                    dialog.close();
                }
            });
        })();
    </script>
@endpush
