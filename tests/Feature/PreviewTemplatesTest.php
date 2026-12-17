<?php

use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

test('all preview routes render successfully without a database', function (string $uri, string $expectedText) {
    $response = $this->get($uri);

    $response->assertSuccessful();
    $response->assertSee($expectedText, escape: false);
})->with([
    'public layout preview' => ['/preview/public', '[01 / LAYANAN]'],
    'admin layout preview' => ['/preview/admin', 'Ringkasan Sistem'],
    'guest login preview' => ['/preview/login', 'Masuk ke Panel Admin'],
    'crud table template' => ['/preview/table', 'Daftar Berita'],
    'crud form template' => ['/preview/form', 'Buat Data Berita Baru'],
]);

test('public layout renders announcement bar, navigation links, and 3-column footer', function () {
    $response = $this->get('/preview/public');

    $response->assertSuccessful()
        ->assertSee('[PEMBARUAN]')
        ->assertSee('Beranda')
        ->assertSee('Profil')
        ->assertSee('Berita')
        ->assertSee('Galeri')
        ->assertSee('Kontak')
        ->assertSee('[02 / INFRASTRUKTUR]')
        ->assertSee('Kontak &amp; Media Sosial', escape: false);
});

test('admin layout uses 240px sidebar and gates admin-only navigation links', function () {
    $this->get('/preview/admin')
        ->assertSuccessful()
        ->assertSee('w-60')
        ->assertDontSee('Pengguna')
        ->assertDontSee('Pengaturan');

    $staff = User::factory()->make(['name' => 'Staf Redaksi']);
    $staff->role = 'editor';

    $this->actingAs($staff)
        ->get('/preview/admin')
        ->assertSuccessful()
        ->assertSee('Staf Redaksi')
        ->assertDontSee('Pengguna')
        ->assertDontSee('Pengaturan');

    $admin = User::factory()->make(['name' => 'Super Admin']);
    $admin->role = 'admin';

    $this->actingAs($admin)
        ->get('/preview/admin')
        ->assertSuccessful()
        ->assertSee('Super Admin')
        ->assertSee('Pengguna')
        ->assertSee('Pengaturan');
});

test('alert component displays session success, session error, and validation errors', function () {
    session()->flash('success', 'Data berhasil disimpan.');
    session()->flash('error', 'Terjadi kesalahan saat memproses.');

    $errorBag = new ViewErrorBag;
    $errorBag->put('default', new MessageBag(['title' => ['Judul wajib diisi.']]));
    view()->share('errors', $errorBag);

    $html = Blade::render('<x-alert />');

    expect($html)
        ->toContain('Data berhasil disimpan.')
        ->toContain('Terjadi kesalahan saat memproses.')
        ->toContain('Judul wajib diisi.')
        ->toContain('data-alert-dismiss');
});

test('stat-card component renders uppercase label, tabular-nums value, and optional subtitle', function () {
    $html = Blade::render('<x-stat-card title="Total Berita" value="1,240" subtitle="+18% bulan ini" icon="newspaper" />');

    expect($html)
        ->toContain('Total Berita')
        ->toContain('uppercase')
        ->toContain('1,240')
        ->toContain('tabular-nums')
        ->toContain('+18% bulan ini');
});

test('form crud template renders inline validation errors', function () {
    $errorBag = new ViewErrorBag;
    $errorBag->put('default', new MessageBag([
        'title' => ['Judul konten harus diisi.'],
        'category_id' => ['Kategori wajib dipilih.'],
    ]));
    view()->share('errors', $errorBag);

    $html = view('templates.form-crud')->render();

    expect($html)
        ->toContain('Judul konten harus diisi.')
        ->toContain('Kategori wajib dipilih.')
        ->toContain('aria-invalid="true"');
});

test('starter blade templates strictly adhere to pure monochrome and sharp radius rules', function () {
    $files = [
        resource_path('views/layouts/public.blade.php'),
        resource_path('views/layouts/admin.blade.php'),
        resource_path('views/layouts/guest.blade.php'),
        resource_path('views/components/alert.blade.php'),
        resource_path('views/components/stat-card.blade.php'),
        resource_path('views/templates/table-crud.blade.php'),
        resource_path('views/templates/form-crud.blade.php'),
    ];

    foreach ($files as $file) {
        $content = file_get_contents($file);

        expect($content)
            ->not->toMatch('/rounded-(lg|xl|2xl|3xl|full)/')
            ->not->toMatch('/\b(blue|emerald|green|red|amber|yellow|purple|violet|fuchsia|indigo|pink|rose|teal|cyan|sky|lime|orange)-\d+/')
            ->not->toMatch('/bg-gradient-to-/')
            ->not->toMatch('/shadow-(sm|md|lg|xl|2xl)/')
            ->not->toMatch('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u');
    }
});

test('admin logout form falls back cleanly to preview login without 405 error', function () {
    $response = $this->get('/preview/admin');

    $response->assertSuccessful()
        ->assertSee('action="'.url('/preview/login').'"', escape: false)
        ->assertSee('<input type="hidden" name="_method" value="GET">', escape: false);

    $logoutAttempt = $this->from('/preview/admin')
        ->post('/preview/login', ['_method' => 'GET']);

    $logoutAttempt->assertRedirect('/preview/admin')
        ->assertSessionHas('success', 'Simulasi aksi berhasil dijalankan.');
});

test('preview form actions and fallback route handle mutating methods without 405 errors', function (string $method, string $uri) {
    $response = $this->from($uri)->call($method, $uri);

    $response->assertRedirect($uri)
        ->assertSessionHas('success', 'Simulasi aksi berhasil dijalankan.');
})->with([
    'login post' => ['POST', '/preview/login'],
    'table delete' => ['DELETE', '/preview/table'],
    'form post' => ['POST', '/preview/form'],
    'form put' => ['PUT', '/preview/form'],
    'admin patch' => ['PATCH', '/preview/admin'],
]);

test('dummy crud forms target preview endpoints when resource routes are absent', function () {
    $this->get('/preview/table')
        ->assertSuccessful()
        ->assertSee('action="'.url('/preview/table').'"', escape: false);

    $this->get('/preview/form')
        ->assertSuccessful()
        ->assertSee('action="'.url('/preview/form').'"', escape: false);
});
