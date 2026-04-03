@php
    $aktifCount = $aktifCount ?? 0;
    $stepCount = $stepCount ?? 0;
    $announcementCount = $announcementCount ?? 0;
    $scheduledCount = $scheduledCount ?? 0;
@endphp

<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
       <div class="overflow-hidden rounded-[28px] border border-purple-100 bg-white shadow-[0_20px_50px_rgba(139,92,246,0.1)]">
    <div class="grid gap-8 px-6 py-8 lg:grid-cols-[1.4fr_1fr] lg:px-10 lg:py-10">
        
        <div class="flex flex-col justify-center">
            <div class="inline-flex w-fit items-center gap-2 rounded-full bg-purple-50 px-4 py-1.5 text-[11px] font-bold uppercase tracking-wider text-purple-600 border border-purple-100">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-600"></span>
                </span>
                Admin Console
            </div>
            
            <h1 class="mt-5 text-3xl font-bold tracking-tight text-slate-800 sm:text-4xl">
                Flow Lulus <span class="text-purple-600">Seleksi SBM</span>
            </h1>
            
            <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-500">
                Kelola alur tindak lanjut, pengumuman penting, dan notifikasi siswa lulus dalam satu dashboard yang modern dan terstruktur.
            </p>
            
            <div class="mt-8 flex flex-wrap gap-2">
                <span class="rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600 border border-slate-100">
                    Terintegrasi Siswa
                </span>
                <span class="rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600 border border-slate-100">
                    Infomasi Terpusat
                </span>
                <span class="rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600 border border-slate-100">
                    Alert Ready
                </span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="group rounded-2xl border border-purple-50 bg-purple-50/30 p-5 transition-all hover:bg-purple-50">
                <div class="text-[11px] font-bold uppercase tracking-widest text-purple-400">Total Konten</div>
                <div class="mt-2 text-4xl font-black text-purple-700">{{ $steps->count() }}</div>
                <div class="mt-2 text-[11px] leading-tight text-purple-600/70 font-medium">Item flow & pengumuman</div>
            </div>

            <div class="group rounded-2xl border border-emerald-50 bg-emerald-50/30 p-5 transition-all hover:bg-emerald-50">
                <div class="text-[11px] font-bold uppercase tracking-widest text-emerald-500">Aktif</div>
                <div class="mt-2 text-4xl font-black text-emerald-600">{{ $aktifCount }}</div>
                <div class="mt-2 text-[11px] leading-tight text-emerald-600/70 font-medium">Sedang tayang ke siswa</div>
            </div>

            <div class="group rounded-2xl border border-blue-50 bg-blue-50/30 p-5 transition-all hover:bg-blue-50">
                <div class="text-[11px] font-bold uppercase tracking-widest text-blue-500">Step Flow</div>
                <div class="mt-2 text-4xl font-black text-blue-600">{{ $stepCount }}</div>
                <div class="mt-2 text-[11px] leading-tight text-blue-600/70 font-medium">Panduan utama lulus</div>
            </div>

            <div class="group rounded-2xl border border-orange-50 bg-orange-50/30 p-5 transition-all hover:bg-orange-50">
                <div class="text-[11px] font-bold uppercase tracking-widest text-orange-500">Alert & Info</div>
                <div class="mt-2 text-4xl font-black text-orange-600">{{ $announcementCount }}</div>
                <div class="mt-2 text-[11px] leading-tight text-orange-600/70 font-medium">Notifikasi & pengumuman</div>
            </div>
        </div>

    </div>
</div>
        @if(session('message'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800 shadow-sm">
                {{ session('message') }}
            </div>
        @endif

        <div class="rounded-[24px] border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Daftar Konten</div>
                        <h2 class="mt-2 text-xl font-semibold text-slate-900">Semua Konten Flow</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-500">Kelola konten flow, alert, dan notifikasi untuk siswa lulus.</p>
                    </div>
                    <a href="{{ route('admin.flow-kelulusan.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Konten
                    </a>
                </div>
            </div>

            <div class="px-6 py-6">
                @forelse($steps as $step)
                    @php
                        $badgeClasses = match($step->jenis) {
                            'informasi' => 'bg-sky-100 text-sky-700',
                            'alert' => 'bg-amber-100 text-amber-700',
                            'notifikasi' => 'bg-rose-100 text-rose-700',
                            default => 'bg-violet-100 text-violet-700',
                        };
                    @endphp
                    <div class="group flex items-center gap-4 border-b border-slate-100 py-4 transition last:border-0 hover:bg-slate-50">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-sm font-bold text-white">
                            {{ $step->urutan }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-base font-semibold text-slate-900">{{ $step->judul }}</h3>
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $badgeClasses }}">
                                    {{ ucfirst($step->jenis ?: 'step') }}
                                </span>
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $step->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $step->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $step->deskripsi }}</p>
                        </div>

                        <div class="flex shrink-0 gap-2">
                            <button wire:click="toggleActive({{ $step->id }})" type="button" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100">
                                {{ $step->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                            <a href="{{ route('admin.flow-kelulusan.edit', $step->id) }}" class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-medium text-sky-700 transition hover:bg-sky-100">
                                Edit
                            </a>
                            <button wire:click="delete({{ $step->id }})" wire:confirm="Yakin hapus konten ini?" type="button" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 transition hover:bg-rose-100">
                                Hapus
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-slate-200 text-lg font-semibold text-slate-600">+</div>
                        <h3 class="mt-3 text-base font-semibold text-slate-900">Belum ada konten</h3>
                        <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                            Tambahkan konten pertama untuk flow, alert, atau notifikasi siswa lulus.
                        </p>
                        <a href="{{ route('admin.flow-kelulusan.create') }}" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Konten
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
