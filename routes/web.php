<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Temporary UI Starter Preview Routes
|--------------------------------------------------------------------------
| Routes below allow inspecting all 7 Blade starter templates immediately
| without database setup. Remove or replace before production deployment.
*/
Route::prefix('preview')->group(function () {
    Route::get('/public', function () {
        return Blade::render(<<<'BLADE'
            @extends('layouts.public')

            @section('title', 'Beranda — Pratinjau Template Publik')

            @section('content')
                <!-- Editorial Hero Section -->
                <section class="border-b border-zinc-200 bg-white">
                    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                        <div class="max-w-3xl">
                            <p class="font-mono text-xs uppercase tracking-wider text-zinc-500">
                                [00 / PORTAL RESMI KORPORAT]
                            </p>
                            <h1 class="mt-4 text-3xl font-semibold tracking-tight text-zinc-950 sm:text-5xl sm:leading-[1.1]">
                                Infrastruktur informasi publik yang presisi, ringkas, dan terverifikasi.
                            </h1>
                            <p class="mt-5 max-w-2xl text-base leading-relaxed text-zinc-600 sm:text-lg">
                                Akses profil institusi, publikasi berita resmi, dokumentasi kegiatan, serta kanal komunikasi terpadu dalam satu sistem editorial monokrom berpresisi tinggi.
                            </p>
                            <div class="mt-8 flex flex-wrap items-center gap-3">
                                <a
                                    href="{{ url('/preview/admin') }}"
                                    class="inline-flex items-center gap-2 rounded-md bg-zinc-950 px-4 py-2.5 text-sm font-medium text-white shadow-none transition-colors hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                                >
                                    <span>Buka Panel Admin</span>
                                    <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                                </a>
                                <a
                                    href="#layanan"
                                    class="inline-flex items-center gap-2 rounded-md border border-zinc-200 bg-white px-4 py-2.5 text-sm font-medium text-zinc-950 shadow-none transition-colors hover:bg-zinc-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                                >
                                    <span>Pelajari Infrastruktur</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Structured Feature & Metrics Grid (Spade-inspired hairline dividers) -->
                <section id="layanan" class="mx-auto max-w-6xl px-4 pt-14 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 divide-y divide-zinc-200 rounded-md border border-zinc-200 bg-white md:grid-cols-3 md:divide-x md:divide-y-0">
                        <div class="p-6 sm:p-8">
                            <p class="font-mono text-xs uppercase tracking-wider text-zinc-500">
                                [01 / LAYANAN]
                            </p>
                            <p class="mt-4 text-3xl font-semibold tracking-tight text-zinc-950 tabular-nums">
                                99.98%
                            </p>
                            <h2 class="mt-2 text-sm font-semibold text-zinc-950">
                                Ketersediaan Portal Layanan
                            </h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">
                                Akses informasi publik dan pengajuan permohonan data berjalan kontinu dengan pemantauan operasional real-time.
                            </p>
                        </div>

                        <div class="p-6 sm:p-8">
                            <p class="font-mono text-xs uppercase tracking-wider text-zinc-500">
                                [02 / INFRASTRUKTUR]
                            </p>
                            <p class="mt-4 text-3xl font-semibold tracking-tight text-zinc-950 tabular-nums">
                                34 Kantor
                            </p>
                            <h2 class="mt-2 text-sm font-semibold text-zinc-950">
                                Integrasi Unit Regional
                            </h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">
                                Seluruh publikasi, kategori arsip, dan dokumentasi galeri tersinkronisasi terpusat di setiap wilayah operasional.
                            </p>
                        </div>

                        <div class="p-6 sm:p-8">
                            <p class="font-mono text-xs uppercase tracking-wider text-zinc-500">
                                [03 / PUBLIKASI]
                            </p>
                            <p class="mt-4 text-3xl font-semibold tracking-tight text-zinc-950 tabular-nums">
                                &lt; 2 Jam
                            </p>
                            <h2 class="mt-2 text-sm font-semibold text-zinc-950">
                                Waktu Respons Kanal Resmi
                            </h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">
                                Setiap pesan masuk dan permintaan verifikasi dokumen ditangani langsung oleh tim redaksi dan layanan teknis.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Latest Publications Grid -->
                <section id="berita-terbaru" class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="font-mono text-xs uppercase tracking-wider text-zinc-500">[04 / BERITA TERBARU]</p>
                            <h2 class="mt-1.5 text-xl font-semibold tracking-tight text-zinc-950">Publikasi &amp; Siaran Resmi</h2>
                        </div>
                        <a href="#" class="inline-flex items-center gap-1 text-sm font-medium text-zinc-950 underline underline-offset-4 transition-colors hover:text-zinc-600">
                            <span>Lihat seluruh arsip</span>
                            <x-lucide-chevron-right class="h-4 w-4" aria-hidden="true" />
                        </a>
                    </div>

                    <div class="mt-6 grid grid-cols-1 divide-y divide-zinc-200 rounded-md border border-zinc-200 bg-white md:grid-cols-3 md:divide-x md:divide-y-0">
                        @foreach ([
                            ['tag' => 'LAPORAN', 'date' => '15 DES 2026', 'title' => 'Laporan Kinerja Operasional Kuartal IV Tahun 2026', 'desc' => 'Ringkasan capaian layanan publik, efisiensi anggaran, serta realisasi program kerja kuartal keempat.'],
                            ['tag' => 'PENGUMUMAN', 'date' => '12 DES 2026', 'title' => 'Pembaruan Standar Layanan dan Jam Operasional', 'desc' => 'Penyesuaian jadwal layanan terpadu guna meningkatkan kecepatan respons bagi seluruh pemangku kepentingan.'],
                            ['tag' => 'KEGIATAN', 'date' => '04 DES 2026', 'title' => 'Rapat Koordinasi Nasional Mitra Strategis Daerah', 'desc' => 'Sinkronisasi agenda implementasi sistem informasi terintegrasi di seluruh kantor perwakilan regional.'],
                        ] as $post)
                            <article class="flex flex-col justify-between p-6 transition-colors hover:bg-zinc-50/70">
                                <div>
                                    <div class="flex items-center justify-between gap-2 font-mono text-[11px] uppercase tracking-wider text-zinc-500">
                                        <span class="rounded-md border border-zinc-200 bg-zinc-50 px-2 py-0.5 text-zinc-700">
                                            {{ $post['tag'] }}
                                        </span>
                                        <time class="tabular-nums">{{ $post['date'] }}</time>
                                    </div>
                                    <h3 class="mt-4 text-base font-semibold leading-snug tracking-tight text-zinc-950">
                                        <a href="#" class="hover:underline hover:underline-offset-4">{{ $post['title'] }}</a>
                                    </h3>
                                    <p class="mt-2 text-sm leading-relaxed text-zinc-600">
                                        {{ $post['desc'] }}
                                    </p>
                                </div>

                                <div class="mt-6 border-t border-zinc-200 pt-4">
                                    <a href="#" class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-950 transition-colors hover:text-zinc-600">
                                        <span>Baca selengkapnya</span>
                                        <x-lucide-arrow-right class="h-3.5 w-3.5" aria-hidden="true" />
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endsection
        BLADE);
    })->name('preview.public');

    Route::get('/admin', function () {
        return Blade::render(<<<'BLADE'
            @extends('layouts.admin')

            @section('title', 'Dashboard')
            @section('header', 'Dashboard')

            @section('content')
                <x-alert
                    type="info"
                    message="Pratinjau panel admin aktif. Gunakan menu samping untuk memeriksa halaman Tabel CRUD dan Formulir CRUD."
                />

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-xl font-semibold tracking-tight text-zinc-950">Ringkasan Sistem</h1>
                        <p class="mt-1 text-sm text-zinc-500">Pantau statistik konten publikasi, dokumentasi, dan pesan masuk.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a
                            href="{{ url('/preview/table') }}"
                            class="inline-flex items-center gap-2 rounded-md border border-zinc-200 bg-white px-3.5 py-2 text-sm font-medium text-zinc-700 shadow-none transition-colors hover:bg-zinc-100 hover:text-zinc-950"
                        >
                            <span>Lihat Tabel CRUD</span>
                        </a>
                        <a
                            href="{{ url('/preview/form') }}"
                            class="inline-flex items-center gap-2 rounded-md bg-zinc-950 px-3.5 py-2 text-sm font-medium text-white shadow-none transition-colors hover:bg-zinc-800"
                        >
                            <x-lucide-plus class="h-4 w-4" aria-hidden="true" />
                            <span>Tambah Data</span>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <x-stat-card
                        title="Total Berita"
                        value="128"
                        subtitle="+12 artikel bulan ini"
                        icon="newspaper"
                    />
                    <x-stat-card
                        title="Kategori Aktif"
                        value="8"
                        subtitle="Seluruh topik terindeks"
                        icon="tags"
                    />
                    <x-stat-card
                        title="Media Galeri"
                        value="342"
                        subtitle="1.4 GB penyimpanan terpakai"
                        icon="images"
                    />
                    <x-stat-card
                        title="Pesan Belum Dibaca"
                        value="14"
                        subtitle="Rata-rata respons 2 jam"
                        icon="mail"
                    />
                </div>

                <div class="overflow-hidden rounded-md border border-zinc-200 bg-white shadow-none">
                    <div class="flex items-center justify-between border-b border-zinc-200 bg-zinc-50/80 px-6 py-3.5">
                        <div>
                            <h2 class="text-sm font-semibold text-zinc-950">Aktivitas Publikasi Terkini</h2>
                            <p class="mt-0.5 text-xs text-zinc-500">Pembaruan konten terakhir di portal.</p>
                        </div>
                        <a href="{{ url('/preview/table') }}" class="text-xs font-medium text-zinc-950 underline underline-offset-4 hover:text-zinc-600">
                            Kelola Semua
                        </a>
                    </div>

                    <div class="divide-y divide-zinc-200">
                        @foreach ([
                            ['title' => 'Laporan Kinerja Operasional Kuartal IV Tahun 2026', 'author' => 'Rina Kusuma', 'time' => '15 Des 2026, 09:40', 'status' => 'Publikasi', 'published' => true],
                            ['title' => 'Pembaruan Standar Layanan Publik dan Jam Operasional', 'author' => 'Budi Santoso', 'time' => '12 Des 2026, 14:15', 'status' => 'Publikasi', 'published' => true],
                            ['title' => 'Rencana Strategis Transformasi Infrastruktur Digital', 'author' => 'Rina Kusuma', 'time' => '09 Des 2026, 11:20', 'status' => 'Draft', 'published' => false],
                        ] as $activity)
                            <div class="flex flex-col justify-between gap-2 px-6 py-4 transition-colors hover:bg-zinc-50/80 sm:flex-row sm:items-center">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-zinc-950">{{ $activity['title'] }}</p>
                                    <p class="mt-0.5 text-xs text-zinc-500">Oleh {{ $activity['author'] }}</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-3">
                                    <span class="rounded-md border px-2 py-0.5 text-xs font-medium {{ $activity['published'] ? 'border-zinc-900 bg-zinc-900 text-white' : 'border-zinc-300 bg-zinc-100 text-zinc-700' }}">
                                        {{ $activity['status'] }}
                                    </span>
                                    <span class="text-xs text-zinc-500 tabular-nums">{{ $activity['time'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endsection
        BLADE);
    })->name('preview.admin');

    Route::get('/login', function () {
        return Blade::render(<<<'BLADE'
            @extends('layouts.guest')

            @section('title', 'Masuk ke Akun')

            @section('content')
                <div>
                    <h1 class="text-lg font-semibold tracking-tight text-zinc-950">Masuk ke Panel Admin</h1>
                    <p class="mt-1 text-sm text-zinc-500">Masukkan email dan kata sandi Anda untuk melanjutkan.</p>
                </div>

                <form method="POST" action="{{ url('/preview/login') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-zinc-950">
                            Alamat Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            autocomplete="username"
                            autocorrect="off"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                            placeholder="nama@perusahaan.co.id"
                            class="mt-1.5 block w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-950 placeholder:text-zinc-400 transition-colors focus:border-zinc-950 focus:outline-none focus:ring-0"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-medium text-zinc-950">
                                Kata Sandi
                            </label>
                            <a href="#" class="text-xs font-medium text-zinc-600 underline underline-offset-4 hover:text-zinc-950">
                                Lupa kata sandi?
                            </a>
                        </div>
                        <div class="relative mt-1.5">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan kata sandi"
                                class="block w-full rounded-md border border-zinc-200 bg-white py-2 pl-3 pr-10 text-sm text-zinc-950 placeholder:text-zinc-400 transition-colors focus:border-zinc-950 focus:outline-none focus:ring-0"
                            >
                            <button
                                type="button"
                                id="toggle-password-visibility"
                                aria-pressed="false"
                                aria-label="Tampilkan kata sandi"
                                class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-1 text-zinc-400 transition-colors hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                            >
                                <x-lucide-eye class="h-4 w-4" aria-hidden="true" />
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            class="h-4 w-4 rounded-sm border-zinc-300 text-zinc-950 accent-zinc-950 focus:ring-0"
                        >
                        <label for="remember" class="text-sm text-zinc-600">
                            Ingat sesi masuk saya
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center rounded-md bg-zinc-950 px-4 py-2.5 text-sm font-medium text-white shadow-none transition-colors hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                    >
                        Masuk
                    </button>
                </form>

                <script>
                    (() => {
                        const toggleBtn = document.getElementById('toggle-password-visibility');
                        const passwordInput = document.getElementById('password');
                        if (!toggleBtn || !passwordInput) {
                            return;
                        }
                        toggleBtn.addEventListener('click', () => {
                            const isHidden = passwordInput.type === 'password';
                            passwordInput.type = isHidden ? 'text' : 'password';
                            toggleBtn.setAttribute('aria-pressed', String(isHidden));
                            toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                        });
                    })();
                </script>
            @endsection
        BLADE);
    })->name('preview.login');

    Route::view('/table', 'templates.table-crud')->name('preview.table');
    Route::view('/form', 'templates.form-crud')->name('preview.form');
});

Route::match(['post', 'put', 'patch', 'delete'], '/preview/{any?}', fn () => back()->with('success', 'Simulasi aksi berhasil dijalankan.'))->where('any', '.*');
