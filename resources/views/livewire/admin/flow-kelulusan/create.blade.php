@php
    $isEdit = $stepId !== null;
@endphp

<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-4xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-[28px] border border-slate-200 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-white shadow-[0_28px_80px_rgba(15,23,42,0.28)]">
            <div class="px-6 py-7 lg:px-8">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-200">
                    {{ $isEdit ? 'Edit Konten' : 'Tambah Konten Baru' }}
                </div>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-white sm:text-4xl">
                    {{ $isEdit ? 'Edit Flow Lulus SBM' : 'Tambah Flow Lulus SBM' }}
                </h1>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                    {{ $isEdit ? 'Perbarui informasi konten flow, alert, atau notifikasi untuk siswa lulus.' : 'Buat konten baru untuk flow, alert, atau notifikasi yang akan ditampilkan ke siswa lulus.' }}
                </p>
            </div>
        </div>

        @if(session('message'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800 shadow-sm">
                {{ session('message') }}
            </div>
        @endif

        <div class="rounded-[24px] border border-slate-200 bg-white shadow-sm">
            <div class="space-y-5 px-6 py-6">
                <div class="rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 p-4">
                    <div class="flex flex-col gap-3">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-700">Template Cepat</div>
                            <h3 class="mt-1 text-sm font-semibold text-amber-950">Contoh alert pengingat kegiatan</h3>
                            <p class="mt-1 text-sm leading-6 text-amber-800">Satu klik untuk membuat contoh alert "Cap 3 Jari" yang akan tampil sebagai pengingat agenda 2 hari lagi di dashboard siswa.</p>
                        </div>
                        <button wire:click="createFingerprintAlertExample" type="button" class="inline-flex w-full items-center justify-center rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-600">
                            Buat Contoh Alert
                        </button>
                    </div>
                </div>

                <form wire:submit="save" class="space-y-5">
                    <div class="rounded-2xl border border-slate-200 p-4">
                        <div class="mb-4">
                            <h3 class="text-sm font-semibold text-slate-900">Informasi Dasar</h3>
                            <p class="mt-1 text-xs leading-5 text-slate-500">Tentukan tipe konten dan urutan tampil di sisi siswa.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Urutan</label>
                                <input type="number" wire:model="urutan" min="1" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
                                @error('urutan') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Jenis Konten</label>
                                <select wire:model="jenis" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
                                    @foreach($jenisOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('jenis') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="mb-1.5 block text-sm font-medium text-slate-700">Judul Konten</label>
                            <input type="text" wire:model="judul" placeholder="Contoh: Registrasi Ulang SBM" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
                            @error('judul') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div class="mt-4">
                            <label class="mb-1.5 block text-sm font-medium text-slate-700">Deskripsi</label>
                            <textarea wire:model="deskripsi" rows="5" placeholder="Jelaskan instruksi atau informasi yang perlu dibaca siswa." class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"></textarea>
                            @error('deskripsi') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4">
                        <div class="mb-4">
                            <h3 class="text-sm font-semibold text-slate-900">Aksi Tambahan</h3>
                            <p class="mt-1 text-xs leading-5 text-slate-500">Tambahkan tombol aksi bila siswa perlu membuka halaman lain.</p>
                        </div>

                        <div class="grid gap-4">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Label Tombol</label>
                                <input type="text" wire:model="cta_label" placeholder="Contoh: Buka Formulir" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
                                @error('cta_label') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">URL Tombol</label>
                                <input type="url" wire:model="cta_url" placeholder="https://..." class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
                                @error('cta_url') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4">
                        <div class="mb-4">
                            <h3 class="text-sm font-semibold text-slate-900">Penjadwalan</h3>
                            <p class="mt-1 text-xs leading-5 text-slate-500">Atur periode tampil dan tanggal kegiatan agar alert lebih informatif di dashboard siswa.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Tampil Mulai</label>
                                <input type="date" wire:model="tanggal_mulai" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
                                @error('tanggal_mulai') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Tampil Sampai</label>
                                <input type="date" wire:model="tanggal_berakhir" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
                                @error('tanggal_berakhir') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal Kegiatan</label>
                                <input type="date" wire:model="tanggal_kegiatan" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
                                @error('tanggal_kegiatan') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm leading-6 text-sky-800">
                        Gunakan <span class="font-semibold">Step Flow</span> untuk urutan proses utama. Gunakan <span class="font-semibold">Informasi</span>, <span class="font-semibold">Alert</span>, atau <span class="font-semibold">Notifikasi</span> untuk kartu pengumuman yang muncul terpisah di dashboard siswa.
                    </div>

                    <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <input type="checkbox" wire:model="is_active" class="rounded border-slate-300 text-slate-900 focus:ring-slate-400">
                        <span class="text-sm font-medium text-slate-700">Tampilkan konten ini ke siswa yang lulus seleksi SBM</span>
                    </label>

                    <div class="flex gap-3">
                        <a href="{{ route('admin.flow-kelulusan.index') }}" class="inline-flex flex-1 items-center justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                            {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Konten' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
