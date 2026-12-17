@extends('layouts.admin')

@php
    $isEdit = isset($item);
@endphp

@section('title', $isEdit ? 'Edit Berita' : 'Tambah Berita')
@section('header', $isEdit ? 'Edit Berita' : 'Tambah Berita')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a
                href="{{ Route::has('admin.berita.index') ? route('admin.berita.index') : url('/preview/table') }}"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500 transition-colors hover:text-zinc-950"
            >
                <x-lucide-arrow-left class="h-3.5 w-3.5" aria-hidden="true" />
                <span>Kembali ke Daftar</span>
            </a>
            <h1 class="mt-2 text-xl font-semibold tracking-tight text-zinc-950">
                {{ $isEdit ? 'Perbarui Data Berita' : 'Buat Data Berita Baru' }}
            </h1>
            <p class="mt-1 text-sm text-zinc-500">
                Lengkapi informasi di bawah ini sebelum menyimpan ke sistem.
            </p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="max-w-3xl overflow-hidden rounded-md border border-zinc-200 bg-white shadow-none">
        <form
            method="POST"
            action="{{ $isEdit ? (Route::has('admin.berita.update') ? route('admin.berita.update', $item) : url('/preview/form')) : (Route::has('admin.berita.store') ? route('admin.berita.store') : url('/preview/form')) }}"
            enctype="multipart/form-data"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="space-y-6 p-6">
                <!-- Text Input -->
                <div>
                    <label for="title" class="block text-sm font-medium text-zinc-950">
                        Judul Konten <span class="font-mono text-xs text-zinc-500" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $item->title ?? '') }}"
                        placeholder="Contoh: Peluncuran Layanan Portal Terpadu 2026"
                        required
                        @error('title')
                            aria-invalid="true"
                            aria-describedby="title-error"
                        @else
                            aria-describedby="title-help"
                        @enderror
                        class="mt-1.5 block w-full rounded-md border px-3 py-2 text-sm text-zinc-950 placeholder:text-zinc-400 transition-colors focus:border-zinc-950 focus:outline-none focus:ring-0 {{ $errors->has('title') ? 'border-zinc-950 bg-zinc-50' : 'border-zinc-200 bg-white' }}"
                    >
                    @error('title')
                        <p id="title-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-zinc-950">
                            <x-lucide-circle-alert class="h-3.5 w-3.5 shrink-0 text-zinc-950" aria-hidden="true" />
                            <span>{{ $message }}</span>
                        </p>
                    @else
                        <p id="title-help" class="mt-1.5 text-xs text-zinc-500">
                            Gunakan judul yang ringkas dan deskriptif (maksimal 150 karakter).
                        </p>
                    @enderror
                </div>

                <!-- Select Dropdowns -->
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-zinc-950">
                            Kategori <span class="font-mono text-xs text-zinc-500" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="category_id"
                            name="category_id"
                            required
                            @error('category_id')
                                aria-invalid="true"
                                aria-describedby="category-error"
                            @enderror
                            class="mt-1.5 block w-full rounded-md border px-3 py-2 text-sm text-zinc-950 transition-colors focus:border-zinc-950 focus:outline-none focus:ring-0 {{ $errors->has('category_id') ? 'border-zinc-950 bg-zinc-50' : 'border-zinc-200 bg-white' }}"
                        >
                            <option value="">Pilih kategori...</option>
                            @foreach ($categories ?? ['1' => 'Laporan', '2' => 'Pengumuman', '3' => 'Berita Korporat', '4' => 'Kegiatan'] as $catId => $catLabel)
                                <option value="{{ $catId }}" @selected((string) old('category_id', $item->category_id ?? '') === (string) $catId)>
                                    {{ $catLabel }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p id="category-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-zinc-950">
                                <x-lucide-circle-alert class="h-3.5 w-3.5 shrink-0 text-zinc-950" aria-hidden="true" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-zinc-950">
                            Status Publikasi
                        </label>
                        <select
                            id="status"
                            name="status"
                            @error('status')
                                aria-invalid="true"
                                aria-describedby="status-error"
                            @enderror
                            class="mt-1.5 block w-full rounded-md border px-3 py-2 text-sm text-zinc-950 transition-colors focus:border-zinc-950 focus:outline-none focus:ring-0 {{ $errors->has('status') ? 'border-zinc-950 bg-zinc-50' : 'border-zinc-200 bg-white' }}"
                        >
                            <option value="draft" @selected(old('status', $item->status ?? 'draft') === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $item->status ?? '') === 'published')>Publikasi</option>
                            <option value="archived" @selected(old('status', $item->status ?? '') === 'archived')>Arsip</option>
                        </select>
                        @error('status')
                            <p id="status-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-zinc-950">
                                <x-lucide-circle-alert class="h-3.5 w-3.5 shrink-0 text-zinc-950" aria-hidden="true" />
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- File Upload Preview Box -->
                <div>
                    <label for="thumbnail" class="block text-sm font-medium text-zinc-950">
                        Gambar Sampul
                    </label>

                    @php
                        $existingImage = $item->thumbnail_url ?? null;
                    @endphp

                    <div
                        id="upload-dropzone"
                        class="mt-1.5 rounded-md border border-dashed p-5 transition-colors {{ $errors->has('thumbnail') ? 'border-zinc-950 bg-zinc-50' : 'border-zinc-300 bg-zinc-50/60 hover:border-zinc-400' }}"
                    >
                        <input
                            type="file"
                            id="thumbnail"
                            name="thumbnail"
                            accept="image/png,image/jpeg,image/webp"
                            class="sr-only"
                            @error('thumbnail')
                                aria-invalid="true"
                                aria-describedby="thumbnail-error"
                            @enderror
                        >

                        <!-- Empty / Upload Prompt State -->
                        <div id="upload-placeholder" class="{{ $existingImage ? 'hidden' : 'flex' }} flex-col items-center justify-center text-center">
                            <div class="flex h-10 w-10 items-center justify-center rounded-md border border-zinc-200 bg-white text-zinc-600">
                                <x-lucide-cloud-upload class="h-5 w-5" aria-hidden="true" />
                            </div>
                            <div class="mt-3 text-sm text-zinc-600">
                                <label
                                    for="thumbnail"
                                    class="cursor-pointer font-medium text-zinc-950 underline underline-offset-4 hover:text-zinc-700"
                                >
                                    Pilih berkas gambar
                                </label>
                                <span>atau seret ke area ini</span>
                            </div>
                            <p class="mt-1 text-xs text-zinc-500">
                                Format PNG, JPG, atau WEBP (maks. 2 MB, rasio 16:9 disarankan).
                            </p>
                        </div>

                        <!-- Preview State -->
                        <div id="upload-preview-box" class="{{ $existingImage ? 'flex' : 'hidden' }} flex-col gap-4 sm:flex-row sm:items-center">
                            <div class="h-24 w-40 shrink-0 overflow-hidden rounded-md border border-zinc-200 bg-white">
                                <img
                                    id="upload-preview-img"
                                    src="{{ $existingImage ?? '' }}"
                                    alt="Pratinjau gambar sampul"
                                    class="h-full w-full object-cover"
                                >
                            </div>

                            <div class="min-w-0 flex-1">
                                <p id="upload-file-name" class="truncate text-sm font-medium text-zinc-950">
                                    {{ $existingImage ? basename($existingImage) : '' }}
                                </p>
                                <p id="upload-file-meta" class="mt-0.5 text-xs text-zinc-500 tabular-nums">
                                    {{ $existingImage ? 'Gambar tersimpan saat ini' : '' }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <label
                                        for="thumbnail"
                                        class="cursor-pointer rounded-md border border-zinc-200 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-700 transition-colors hover:bg-zinc-100 hover:text-zinc-950"
                                    >
                                        Ganti Gambar
                                    </label>
                                    <button
                                        type="button"
                                        id="upload-remove-btn"
                                        class="rounded-md border border-zinc-200 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-700 transition-colors hover:border-zinc-950 hover:bg-zinc-950 hover:text-white"
                                    >
                                        Hapus Pilihan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @error('thumbnail')
                        <p id="thumbnail-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-zinc-950">
                            <x-lucide-circle-alert class="h-3.5 w-3.5 shrink-0 text-zinc-950" aria-hidden="true" />
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Textarea -->
                <div>
                    <label for="content" class="block text-sm font-medium text-zinc-950">
                        Isi / Ringkasan Konten <span class="font-mono text-xs text-zinc-500" aria-hidden="true">*</span>
                    </label>
                    <textarea
                        id="content"
                        name="content"
                        rows="5"
                        required
                        placeholder="Tuliskan isi berita atau ringkasan informasi secara lengkap..."
                        @error('content')
                            aria-invalid="true"
                            aria-describedby="content-error"
                        @else
                            aria-describedby="content-help"
                        @enderror
                        class="mt-1.5 block w-full rounded-md border px-3 py-2 text-sm text-zinc-950 placeholder:text-zinc-400 transition-colors focus:border-zinc-950 focus:outline-none focus:ring-0 {{ $errors->has('content') ? 'border-zinc-950 bg-zinc-50' : 'border-zinc-200 bg-white' }}"
                    >{{ old('content', $item->content ?? '') }}</textarea>
                    @error('content')
                        <p id="content-error" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-zinc-950">
                            <x-lucide-circle-alert class="h-3.5 w-3.5 shrink-0 text-zinc-950" aria-hidden="true" />
                            <span>{{ $message }}</span>
                        </p>
                    @else
                        <p id="content-help" class="mt-1.5 text-xs text-zinc-500">
                            Pastikan ejaan dan format paragraf sudah sesuai pedoman penulisan.
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions Footer -->
            <div class="flex items-center justify-end gap-3 border-t border-zinc-200 bg-zinc-50 px-6 py-4">
                <a
                    href="{{ Route::has('admin.berita.index') ? route('admin.berita.index') : url('/preview/table') }}"
                    class="inline-flex items-center justify-center rounded-md border border-zinc-200 bg-white px-4 py-2 text-sm font-medium text-zinc-700 shadow-none transition-colors hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-zinc-950 px-4 py-2 text-sm font-medium text-white shadow-none transition-colors hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950"
                >
                    <x-lucide-save class="h-4 w-4" aria-hidden="true" />
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const input = document.getElementById('thumbnail');
            const dropzone = document.getElementById('upload-dropzone');
            const placeholder = document.getElementById('upload-placeholder');
            const previewBox = document.getElementById('upload-preview-box');
            const previewImg = document.getElementById('upload-preview-img');
            const fileNameEl = document.getElementById('upload-file-name');
            const fileMetaEl = document.getElementById('upload-file-meta');
            const removeBtn = document.getElementById('upload-remove-btn');
            let currentObjectUrl = null;

            if (!input || !dropzone || !placeholder || !previewBox || !previewImg) {
                return;
            }

            const formatBytes = (bytes) => {
                if (bytes < 1024) {
                    return `${bytes} B`;
                }
                if (bytes < 1024 * 1024) {
                    return `${(bytes / 1024).toFixed(1)} KB`;
                }
                return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
            };

            const showFilePreview = (file) => {
                if (!file || !file.type.startsWith('image/')) {
                    return;
                }

                if (currentObjectUrl) {
                    URL.revokeObjectURL(currentObjectUrl);
                }

                currentObjectUrl = URL.createObjectURL(file);
                previewImg.src = currentObjectUrl;
                if (fileNameEl) {
                    fileNameEl.textContent = file.name;
                }
                if (fileMetaEl) {
                    fileMetaEl.textContent = `${formatBytes(file.size)} · Siap diunggah`;
                }

                placeholder.classList.add('hidden');
                placeholder.classList.remove('flex');
                previewBox.classList.remove('hidden');
                previewBox.classList.add('flex');
            };

            const clearPreview = () => {
                input.value = '';
                if (currentObjectUrl) {
                    URL.revokeObjectURL(currentObjectUrl);
                    currentObjectUrl = null;
                }
                previewImg.removeAttribute('src');
                if (fileNameEl) {
                    fileNameEl.textContent = '';
                }
                if (fileMetaEl) {
                    fileMetaEl.textContent = '';
                }
                previewBox.classList.add('hidden');
                previewBox.classList.remove('flex');
                placeholder.classList.remove('hidden');
                placeholder.classList.add('flex');
            };

            input.addEventListener('change', () => {
                if (input.files && input.files[0]) {
                    showFilePreview(input.files[0]);
                }
            });

            removeBtn?.addEventListener('click', clearPreview);

            ['dragenter', 'dragover'].forEach((evt) => {
                dropzone.addEventListener(evt, (event) => {
                    event.preventDefault();
                    dropzone.classList.add('border-zinc-950', 'bg-zinc-100');
                });
            });

            ['dragleave', 'drop'].forEach((evt) => {
                dropzone.addEventListener(evt, (event) => {
                    event.preventDefault();
                    dropzone.classList.remove('border-zinc-950', 'bg-zinc-100');
                });
            });

            dropzone.addEventListener('drop', (event) => {
                const files = event.dataTransfer?.files;
                if (!files || !files[0] || !files[0].type.startsWith('image/')) {
                    return;
                }
                const dt = new DataTransfer();
                dt.items.add(files[0]);
                input.files = dt.files;
                showFilePreview(files[0]);
            });
        })();
    </script>
@endpush
