<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

/* Scope all styles to dashboard content only, not navbar */
/* Scope all styles to dashboard content only, not navbar */
.dashboard-content *{box-sizing:border-box;}
.dashboard-content{background:#f0f2f5;color:#0f172a;font-family:'Inter',sans-serif;min-height:100vh;}

.shell{max-width:1200px;margin:0 auto;padding:2rem 1rem;}

.hero{background:#fff;border:1px solid #c9cdd6;border-radius:16px;padding:2rem;margin-bottom:1.5rem;}
.hero-tag{display:inline-flex;align-items:center;gap:6px;background:#e8eaed;border:1px solid #c9cdd6;border-radius:8px;padding:4px 12px;font-size:11px;font-weight:600;text-transform:uppercase;color:#4b5563;margin-bottom:1rem;}
.hero h1{font-size:1.75rem;font-weight:700;line-height:1.3;color:#0f172a;margin-bottom:.5rem;}
.hero-sub{font-size:.875rem;color:#6b7280;line-height:1.6;margin-bottom:1rem;}
.stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;margin-top:1.5rem;}
@media(max-width:640px){.stats-grid{grid-template-columns:1fr;}}
.stat-card{background:#f0f2f5;border:1px solid #c9cdd6;border-radius:12px;padding:1rem;}
.stat-label{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:#6b7280;margin-bottom:.5rem;}
.stat-val{font-size:1.25rem;font-weight:700;color:#0f172a;}
.stat-val.lulus{color:#10b981;}
.stat-val.tidak{color:#ef4444;}

.main-grid{display:grid;grid-template-columns:1fr 340px;gap:1.5rem;}
@media(max-width:860px){.main-grid{grid-template-columns:1fr;}}

.profile-card{background:#fff;border:1px solid #c9cdd6;border-radius:16px;padding:2rem;}
.profile-name{font-size:1.25rem;font-weight:700;color:#0f172a;}
.profile-email{font-size:.875rem;color:#6b7280;margin-top:.25rem;}
.badge{display:inline-flex;align-items:center;gap:5px;margin-top:.75rem;padding:6px 12px;border-radius:8px;font-size:.75rem;font-weight:600;}
.badge.lulus{background:#10b981;color:#fff;}
.badge.tidak{background:#ef4444;color:#fff;}
.profile-fields{display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-top:1.25rem;}
@media(max-width:640px){.profile-fields{grid-template-columns:1fr;}}
.field{background:#f5f6f8;border:1px solid #c9cdd6;border-radius:12px;padding:.875rem;}
.field-label{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:#6b7280;margin-bottom:.35rem;}
.field-val{font-size:.875rem;font-weight:500;color:#0f172a;}
.btn-primary{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;margin-top:1.25rem;padding:.875rem;background:#0f172a;border:none;border-radius:12px;color:#fff;font-size:.875rem;font-weight:600;text-decoration:none;cursor:pointer;transition:all .2s;}
.btn-primary:hover{background:#1e293b;}

.flow-section{background:#fff;border:1px solid #c9cdd6;border-radius:16px;padding:2rem;margin-top:1.5rem;}
.steps{display:grid;gap:.75rem;margin-top:1.5rem;}
.step{display:grid;grid-template-columns:40px 1fr;gap:1rem;padding:1.25rem;background:#f5f6f8;border:1px solid #c9cdd6;border-radius:12px;transition:all .2s;}
.step:hover{border-color:#9ca3af;box-shadow:0 4px 12px rgba(0,0,0,.08);}
.step-num{width:40px;height:40px;border-radius:10px;background:#0f172a;color:#fff;display:flex;align-items:center;justify-content:center;font-size:1rem;font-weight:700;flex-shrink:0;}
.step-content{display:flex;flex-direction:column;gap:.5rem;}
.step-title{font-size:1rem;font-weight:700;color:#0f172a;line-height:1.4;}
.step-desc{font-size:.875rem;color:#6b7280;line-height:1.6;}
.step-cta{display:inline-flex;align-items:center;gap:6px;margin-top:.25rem;padding:6px 12px;background:#e8eaed;border:1px solid #c9cdd6;border-radius:8px;font-size:.8125rem;font-weight:600;color:#0f172a;text-decoration:none;transition:all .2s;align-self:flex-start;}
.step-cta:hover{background:#d1d5db;}
.step-cta svg{width:14px;height:14px;}
.step-empty{text-align:center;padding:2.5rem 1.5rem;background:#f5f6f8;border:1px dashed #9ca3af;border-radius:12px;}
.step-empty-title{font-size:1rem;font-weight:700;color:#0f172a;margin-bottom:.5rem;}
.step-empty-desc{font-size:.875rem;color:#6b7280;line-height:1.6;max-width:400px;margin:0 auto;}

.right-col{display:flex;flex-direction:column;gap:1.5rem;}
.score-card{background:#fff;border:1px solid #c9cdd6;border-radius:16px;padding:1.5rem;}
.section-eyebrow{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:#6b7280;margin-bottom:.5rem;}
.scores{display:flex;flex-direction:column;gap:.75rem;margin-top:1rem;}
.score-row{display:flex;align-items:center;gap:.75rem;}
@media(max-width:520px){.score-row{align-items:flex-start;flex-direction:column;}}
.score-name{font-size:.8125rem;color:#6b7280;min-width:140px;flex-shrink:0;}
/* Hapus .score-bar yang lama, ganti dengan ini */
.score-bar {
  height: 100%;
  border-radius: 99px;
  transition: width 1s ease;
}

/* Warna per-baris — tambahkan nth-child ke setiap .score-row */
.score-row:nth-child(1) .score-bar { background: #c0392b; } /* Pengetahuan Umum — Merah */
.score-row:nth-child(2) .score-bar { background: #27ae60; } /* Pengetahuan Komputer — Hijau */
.score-row:nth-child(3) .score-bar { background: #f1c40f; } /* Tes Logika — Kuning Emas */
.score-row:nth-child(4) .score-bar { background: #4e2d8a; } /* Tes Gambar — Ungu/Navy */
.score-row:nth-child(5) .score-bar { background: #e67e22; } /* Interview — Oranye */

/* Warnain juga angka nilainya */
.score-row:nth-child(1) .score-num { color: #c0392b; }
.score-row:nth-child(2) .score-num { color: #27ae60; }
.score-row:nth-child(3) .score-num { color: #b8860b; } /* kuning lebih gelap biar kebaca */
.score-row:nth-child(4) .score-num { color: #4e2d8a; }
.score-row:nth-child(5) .score-num { color: #e67e22; }

/* Track bar sedikit lebih tebal biar warnanya keliatan */
.score-bar-wrap {
  flex: 1;
  height: 8px; /* naikkan dari 6px */
  background: #d1d5db;
  border-radius: 99px;
  overflow: hidden;
  width: 100%;
}

.announce-card{background:#fff;border:1px solid #c9cdd6;border-radius:16px;padding:1.5rem;}
.announce-preview{background:#f5f6f8;border:1px solid #c9cdd6;border-radius:12px;padding:1rem;margin-top:1rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;}
.announce-label{font-size:.8125rem;color:#6b7280;}
.announce-title{font-size:.9375rem;font-weight:600;color:#0f172a;margin-top:.25rem;}
.btn-outline{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;margin-top:1rem;padding:.75rem;background:#fff;border:1px solid #c9cdd6;border-radius:12px;color:#0f172a;font-size:.875rem;font-weight:600;text-decoration:none;cursor:pointer;transition:all .2s;}
.btn-outline:hover{background:#f5f6f8;border-color:#9ca3af;}

.modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,.65);backdrop-filter:blur(8px);z-index:9998;display:flex;align-items:center;justify-content:center;padding:1rem;opacity:0;animation:fadeIn .3s ease forwards;}
@keyframes fadeIn{to{opacity:1}}
.modal-container{position:relative;background:#fff;border-radius:20px;max-width:480px;width:100%;max-height:90vh;overflow:hidden;box-shadow:0 24px 60px rgba(15,23,42,.25);transform:scale(.94);animation:scaleUp .3s cubic-bezier(.4,0,.2,1) forwards;}
@keyframes scaleUp{to{transform:scale(1)}}
.modal-header{position:relative;padding:1.75rem 1.75rem 1.25rem;background:#f5f6f8;border-bottom:1px solid #c9cdd6;}
.modal-close{position:absolute;top:1.25rem;right:1.25rem;width:32px;height:32px;border-radius:10px;background:#fff;border:1px solid #c9cdd6;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;z-index:1;}
.modal-close:hover{background:#f0f2f5;border-color:#9ca3af;}
.modal-close svg{width:16px;height:16px;color:#6b7280;}
.modal-body{padding:1.25rem;max-height:calc(90vh - 160px);overflow-y:auto;}
.modal-body::-webkit-scrollbar{width:6px;}
.modal-body::-webkit-scrollbar-track{background:transparent;}
.modal-body::-webkit-scrollbar-thumb{background:rgba(15,23,42,.2);border-radius:99px;}
.modal-body::-webkit-scrollbar-thumb:hover{background:rgba(15,23,42,.35);}
.alert-modal-card{background:#fff;border:1.5px solid #c9cdd6;border-radius:16px;padding:1.25rem;margin-bottom:1rem;transition:all .2s;}
.alert-modal-card:hover{border-color:#9ca3af;box-shadow:0 4px 12px rgba(15,23,42,.1);}
.alert-modal-card.informasi{background:#eff6ff;border-color:#93c5fd;}
.alert-modal-card.alert{background:#fef3c7;border-color:#fbbf24;}
.alert-modal-card.notifikasi{background:#fee2e2;border-color:#fca5a5;}
.alert-modal-kind{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:8px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;margin-bottom:.75rem;}
.alert-modal-card.informasi .alert-modal-kind{background:#3b82f6;color:#fff;}
.alert-modal-card.alert .alert-modal-kind{background:#f59e0b;color:#fff;}
.alert-modal-card.notifikasi .alert-modal-kind{background:#ef4444;color:#fff;}
.alert-modal-title{font-size:1.0625rem;font-weight:700;color:#0f172a;margin-bottom:.625rem;line-height:1.35;}
.alert-modal-desc{font-size:.875rem;color:#64748b;line-height:1.65;margin-bottom:.625rem;}
.alert-modal-meta{font-size:.75rem;color:#94a3b8;margin-bottom:.5rem;}
.alert-modal-deadline{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;background:#fff;border:1px solid #c9cdd6;border-radius:8px;font-size:.75rem;font-weight:600;color:#0f172a;margin-top:.5rem;}
.alert-modal-cta{display:inline-flex;align-items:center;gap:6px;margin-top:.75rem;padding:8px 16px;background:#0f172a;border:none;border-radius:10px;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;transition:all .2s;}
.alert-modal-cta:hover{background:#1e293b;transform:translateX(2px);}
.alert-modal-cta svg{width:14px;height:14px;}
.modal-pagination{display:flex;align-items:center;justify-content:center;gap:.5rem;padding:1rem;border-top:1px solid #c9cdd6;background:#f5f6f8;}
.modal-pagination-dot{width:8px;height:8px;border-radius:50%;background:#c9cdd6;cursor:pointer;transition:all .25s;}
.modal-pagination-dot.active{width:24px;border-radius:99px;background:#0f172a;}
.modal-pagination-dot:hover:not(.active){background:#9ca3af;transform:scale(1.15);}

.news-section{background:#fff;border:1px solid #c9cdd6;border-radius:16px;padding:2rem;margin-top:1.5rem;}
.section-title{font-size:1.125rem;font-weight:700;color:#0f172a;margin-bottom:.5rem;}
.section-sub{font-size:.875rem;color:#6b7280;margin-bottom:1.5rem;line-height:1.6;}
.news-grid{display:grid;gap:1rem;}
@media(min-width:640px){.news-grid{grid-template-columns:repeat(2,1fr);}}
.news-card{background:#f5f6f8;border:1px solid #c9cdd6;border-radius:12px;padding:1.25rem;transition:all .2s;}
.news-card:hover{border-color:#9ca3af;box-shadow:0 4px 12px rgba(0,0,0,.08);}
.news-card-info{border-left:3px solid #3b82f6;}
.news-card-alert{border-left:3px solid #f59e0b;}
.news-card-notif{border-left:3px solid #ef4444;}
.news-card-header{display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.75rem;}
.news-card-badge{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;padding:4px 8px;border-radius:6px;}
.news-card-info .news-card-badge{background:#dbeafe;color:#1e40af;}
.news-card-alert .news-card-badge{background:#fef3c7;color:#92400e;}
.news-card-notif .news-card-badge{background:#fee2e2;color:#991b1b;}
.news-card-deadline{font-size:11px;font-weight:600;color:#6b7280;}
.news-card-title{font-size:1rem;font-weight:700;color:#0f172a;margin-bottom:.5rem;line-height:1.4;}
.news-card-desc{font-size:.875rem;color:#6b7280;line-height:1.6;margin-bottom:.75rem;}
.news-card-date{display:flex;align-items:center;gap:6px;font-size:.75rem;color:#9ca3af;margin-bottom:.75rem;}
.news-card-cta{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:#0f172a;border-radius:8px;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;transition:all .2s;}
.news-card-cta:hover{background:#1e293b;}
.news-card-cta svg{width:14px;height:14px;}
</style>

@if(!$peserta)
<div class="shell">
  <div class="announce-card" style="text-align:center; padding:2rem;">
    <div class="section-title">Data Tidak Ditemukan</div>
    <p style="margin-top:.75rem; color:var(--muted); line-height:1.7;">Data peserta belum tersedia. Silakan hubungi admin.</p>
  </div>
</div>
@else
@php
  $nilaiUmum = (int) ($peserta->pengetahuan_umum ?? 0);
  $nilaiKomputer = (int) ($peserta->pengetahuan_komputer ?? 0);
  $nilaiLogika = (int) ($peserta->tes_logika ?? 0);
  $nilaiGambar = (int) ($peserta->tes_gambar ?? 0);
  $nilaiInterview = is_numeric($peserta->interview) ? (int) $peserta->interview : null;
  $totalRata = round(($nilaiUmum + $nilaiKomputer + $nilaiLogika + $nilaiGambar) / 4, 1);
  $today = \Carbon\Carbon::today();
@endphp

<div class="shell">

  <div class="main-grid">
    <div>
      <div class="profile-card">
        <div class="profile-name">{{ $peserta->nama }}</div>
        <div class="profile-email">{{ auth()->user()->email }}</div>
        <div class="profile-fields">
          <div class="field"><div class="field-label">No Peserta</div><div class="field-val">{{ $peserta->no_peserta }}</div></div>
          <div class="field"><div class="field-label">Sekolah Asal</div><div class="field-val">{{ $peserta->sekolah_asal }}</div></div>
          <div class="field"><div class="field-label">Jurusan</div><div class="field-val">{{ $peserta->jurusan }}</div></div>
          <div class="field"><div class="field-label">Gelombang & Tahun</div><div class="field-val">Gelombang {{ $peserta->gelombang ?? '-' }} · {{ $peserta->tahun ?? '-' }}</div></div>
          <div class="field"><div class="field-label">NIS</div><div class="field-val">{{ $peserta->nis ?? '-' }}</div></div>
          <div class="field"><div class="field-label">Tempat, Tgl Lahir</div><div class="field-val">{{ $peserta->tempat_lahir && $peserta->tanggal_lahir ? $peserta->tempat_lahir . ', ' . \Carbon\Carbon::parse($peserta->tanggal_lahir)->format('d F Y') : '-' }}</div></div>
        </div>
<a href="{{ route('siswa.hasil-seleksi') }}"
   class="flex w-full items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition mt-4">
   Lihat Hasil Seleksi
</a>     </div>

      @if($peserta->kelulusan === 'lulus' && $announcements->isNotEmpty())
      <div class="news-section">
        <div class="section-eyebrow" style="color:#6b7280;">Pengumuman Terbaru</div>
        <div class="section-title">Info & Pengumuman Penting</div>
        <div class="section-sub">Informasi terbaru dan pengumuman penting untuk siswa yang lulus seleksi SBM.</div>
        
        <div class="news-grid">
          @foreach($announcements as $announcement)
          @php
            $jenis = $announcement->jenis ?: 'informasi';
            $tanggalKegiatan = $announcement->tanggal_kegiatan;
            $selisihHari = $tanggalKegiatan ? $today->diffInDays($tanggalKegiatan, false) : null;
            $deadlineLabel = null;

            if ($tanggalKegiatan) {
                if ($selisihHari === 0) {
                    $deadlineLabel = 'Hari ini';
                } elseif ($selisihHari === 1) {
                    $deadlineLabel = 'Besok';
                } elseif ($selisihHari === 2) {
                    $deadlineLabel = '2 hari lagi';
                } elseif ($selisihHari > 2) {
                    $deadlineLabel = $selisihHari . ' hari lagi';
                } else {
                    $deadlineLabel = 'Sudah lewat';
                }
            }
            
            $cardClass = match($jenis) {
                'alert' => 'news-card-alert',
                'notifikasi' => 'news-card-notif',
                default => 'news-card-info',
            };
          @endphp
          <div class="news-card {{ $cardClass }}">
            <div class="news-card-header">
              <span class="news-card-badge">{{ ucfirst($jenis) }}</span>
              @if($deadlineLabel)
              <span class="news-card-deadline">{{ $deadlineLabel }}</span>
              @endif
            </div>
            <h3 class="news-card-title">{{ $announcement->judul }}</h3>
            <p class="news-card-desc">{{ $announcement->deskripsi }}</p>
            @if($announcement->tanggal_kegiatan)
            <div class="news-card-date">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
              {{ $announcement->tanggal_kegiatan->format('d F Y') }}
            </div>
            @endif
            @if($announcement->cta_label && $announcement->cta_url)
            <a href="{{ $announcement->cta_url }}" target="_blank" rel="noopener" class="news-card-cta">
              {{ $announcement->cta_label }}
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            @endif
          </div>
          @endforeach
        </div>
      </div>
      @endif

      @if($peserta->kelulusan === 'lulus' && $announcements->isNotEmpty())
      <div id="alertModal" class="modal-overlay" style="display:none;">
        <div class="modal-container">
          <div class="modal-header">
            <div class="modal-close" onclick="closeAlertModal()">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div class="section-eyebrow" style="color:#6b7280;">Pengumuman Penting</div>
            <div class="section-title" style="font-size:1.25rem;">Info & Alert Untuk Siswa Lulus</div>
            <p style="font-size:.8125rem;color:#64748b;margin-top:.5rem;line-height:1.6;">Pengumuman penting dari admin untuk siswa yang lulus seleksi SBM.</p>
          </div>
          <div class="modal-body">
            @foreach($announcements as $index => $announcement)
            @php
              $jenis = $announcement->jenis ?: 'informasi';
              $tanggalKegiatan = $announcement->tanggal_kegiatan;
              $selisihHari = $tanggalKegiatan ? $today->diffInDays($tanggalKegiatan, false) : null;
              $deadlineLabel = null;

              if ($tanggalKegiatan) {
                  if ($selisihHari === 0) {
                      $deadlineLabel = 'Agenda hari ini';
                  } elseif ($selisihHari === 1) {
                      $deadlineLabel = 'Agenda besok';
                  } elseif ($selisihHari === 2) {
                      $deadlineLabel = 'Agenda 2 hari lagi';
                  } elseif ($selisihHari > 2) {
                      $deadlineLabel = 'Agenda ' . $selisihHari . ' hari lagi';
                  } else {
                      $deadlineLabel = 'Agenda sudah lewat ' . abs($selisihHari) . ' hari';
                  }
              }
            @endphp
            <div class="alert-modal-card {{ $jenis }}" data-alert-index="{{ $index }}">
              <span class="alert-modal-kind">{{ ucfirst($jenis) }}</span>
              <div class="alert-modal-title">{{ $announcement->judul }}</div>
              <div class="alert-modal-desc">{{ $announcement->deskripsi }}</div>
              <div class="alert-modal-meta">
                {{ $announcement->tanggal_mulai ? 'Tampil mulai ' . $announcement->tanggal_mulai->format('d M Y') : 'Tampil sekarang' }}
                {{ $announcement->tanggal_berakhir ? ' • berakhir ' . $announcement->tanggal_berakhir->format('d M Y') : '' }}
                @if($announcement->tanggal_kegiatan)
                  <br>Tanggal kegiatan: {{ $announcement->tanggal_kegiatan->format('d M Y') }}
                @endif
              </div>
              @if($deadlineLabel)
              <div class="alert-modal-deadline">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ $deadlineLabel }}
              </div>
              @endif
              @if($announcement->cta_label && $announcement->cta_url)
              <a href="{{ $announcement->cta_url }}" target="_blank" rel="noopener" class="alert-modal-cta">
                {{ $announcement->cta_label }}
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
              </a>
              @endif
            </div>
            @endforeach
          </div>
          @if($announcements->count() > 1)
          <div class="modal-pagination">
            @foreach($announcements as $index => $announcement)
            <div class="modal-pagination-dot {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}" onclick="scrollToAlert({{ $index }})"></div>
            @endforeach
          </div>
          @endif
        </div>
      </div>
      @endif

   @if($peserta->kelulusan === 'lulus')
<div class="max-w-3xl mx-auto mt-16">

  <!-- Header -->
  <div class="mb-12">
    <h2 class="text-2xl font-semibold text-gray-900 tracking-tight">
      Next Steps
    </h2>
    <p class="text-sm text-gray-600 mt-2 max-w-md">
      Selesaikan tahapan berikut secara berurutan untuk melanjutkan proses pendaftaran.
    </p>
  </div>

  <!-- Timeline -->
  <div class="relative">

    <!-- vertical line -->
    <div class="absolute left-[9px] top-0 bottom-0 w-px bg-gray-300"></div>

    <div class="space-y-10">
      @forelse($flowSteps as $step)
      <div class="relative flex items-start gap-4 group">

        <!-- dot -->
        <div class="relative z-10 mt-1">
          <div class="w-[18px] h-[18px] rounded-full border border-gray-400 bg-white flex items-center justify-center">
            <div class="w-2 h-2 rounded-full bg-gray-600 group-hover:bg-black transition"></div>
          </div>
        </div>

        <!-- content -->
        <div class="flex-1 pb-2">

          <div class="flex items-center justify-between">
            <h3 class="text-[15px] font-semibold text-gray-900 leading-none">
              {{ $step->judul }}
            </h3>
            <span class="text-xs text-gray-500 font-medium">
              {{ str_pad($step->urutan, 2, '0', STR_PAD_LEFT) }}
            </span>
          </div>

          <p class="text-sm text-gray-600 mt-2 leading-relaxed max-w-xl">
            {{ $step->deskripsi }}
          </p>

          @if($step->cta_label && $step->cta_url)
          <a href="{{ $step->cta_url }}" target="_blank"
             class="inline-flex items-center gap-1 mt-3 text-sm font-medium text-gray-800 hover:text-black transition">
            {{ $step->cta_label }}
            <span class="translate-x-0 group-hover:translate-x-1 transition-transform duration-200">→</span>
          </a>
          @endif

        </div>
      </div>
      @empty

      <!-- Empty -->
      <div class="pl-6">
        <p class="text-sm text-gray-600">
          Belum ada langkah lanjutan saat ini.
        </p>

        <a href="{{ route('siswa.hasil-seleksi') }}"
           class="inline-flex items-center mt-4 text-sm font-semibold text-gray-900 hover:opacity-70 transition">
          Lihat Hasil Seleksi →
        </a>
      </div>

      @endforelse
    </div>

  </div>
</div>
@endif
    </div>

    <div class="right-col">
      <div class="score-card">
        <div class="section-eyebrow">Ringkasan Nilai</div>
        <div class="section-title" style="font-size:1rem;">Hasil Komponen Tes Seleksi</div>
        <div class="scores" id="scores">
          <div class="score-row">
            <div class="score-name">Pengetahuan Umum</div>
            <div class="score-bar-wrap"><div class="score-bar" style="width:{{ max(0, min(100, $nilaiUmum)) }}%;"></div></div>
            <div class="score-num">{{ $nilaiUmum }}</div>
          </div>
          <div class="score-row">
            <div class="score-name">Pengetahuan Komputer</div>
            <div class="score-bar-wrap"><div class="score-bar" style="width:{{ max(0, min(100, $nilaiKomputer)) }}%;"></div></div>
            <div class="score-num">{{ $nilaiKomputer }}</div>
          </div>
          <div class="score-row">
            <div class="score-name">Tes Logika</div>
            <div class="score-bar-wrap"><div class="score-bar" style="width:{{ max(0, min(100, $nilaiLogika)) }}%;"></div></div>
            <div class="score-num">{{ $nilaiLogika }}</div>
          </div>
          <div class="score-row">
            <div class="score-name">Tes Gambar</div>
            <div class="score-bar-wrap"><div class="score-bar" style="width:{{ max(0, min(100, $nilaiGambar)) }}%;"></div></div>
            <div class="score-num">{{ $nilaiGambar }}</div>
          </div>
          <div class="score-row">
            <div class="score-name">Interview</div>
            <div class="score-num">{{ $peserta->interview ?: '-' }}</div>
          </div>
        </div>

        <div style="margin-top:1.25rem;padding:1rem;background:#fafafa;border:1px solid #e5e7eb;border-radius:12px;display:flex;justify-content:space-between;align-items:center;">
          <div style="font-size:.8125rem;color:#6b7280;">Rata-rata Nilai</div>
          <div style="font-size:1.5rem;font-weight:700;color:#0f172a;">{{ number_format($totalRata, 1) }}</div>
        </div>
      </div>
<div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm max-w-md">

  <!-- Header -->
  <div class="mb-4">
    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
      Bantuan Cepat
    </div>
    <h3 class="text-sm font-semibold text-gray-900 mt-1">
      Akses Halaman Penting
    </h3>
  </div>

  <!-- Actions -->
  <div class="space-y-2">

    <!-- Primary -->
    <a href="{{ route('siswa.hasil-seleksi') }}"
       class="flex items-center justify-between px-4 py-3 text-sm font-medium text-gray-100 bg-purple-600 rounded-lg hover:bg-purple-800 hover:text-gray-300 transition">
      <span>Lihat Hasil Seleksi</span>
      <span class="transition-transform group-hover:translate-x-1">→</span>
    </a>

    <!-- Secondary -->
    <a href="{{ route('profile.edit') }}"
       class="flex items-center justify-between px-4 py-3 text-sm font-medium text-gray-800 bg-white border border-gray-600 rounded-lg hover:bg-purple-50 hover:border-purple-200 hover:text-purple-700 transition">
      <span>Lihat Profil</span>
      <span>→</span>
    </a>

    <!-- Secondary -->
    <a href="{{ route('siswa.hasil-seleksi') }}"
       class="flex items-center justify-between px-4 py-3 text-sm font-medium text-gray-800 bg-white border border-gray-600 rounded-lg hover:bg-purple-50 hover:border-purple-200 hover:text-purple-700 transition">
      <span>Cek Flow Lulus SBM</span>
      <span>→</span>
    </a>

  </div>

</div>
    </div>
  </div>
</div>

<script>
setTimeout(()=>{
  document.querySelectorAll('.score-bar').forEach(b=>{
    const w=b.style.width;b.style.width='0';
    setTimeout(()=>{b.style.width=w;},50);
  });
},300);

// Alert Modal Functions
function showAlertModal() {
  const modal = document.getElementById('alertModal');
  if (modal) {
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }
}

function closeAlertModal() {
  const modal = document.getElementById('alertModal');
  if (modal) {
    modal.style.display = 'none';
    document.body.style.overflow = '';
  }
}

function scrollToAlert(index) {
  const modalBody = document.querySelector('.modal-body');
  const alertCards = document.querySelectorAll('.alert-modal-card');
  const dots = document.querySelectorAll('.modal-pagination-dot');
  
  if (alertCards[index] && modalBody) {
    alertCards[index].scrollIntoView({ behavior: 'smooth', block: 'start' });
    
    dots.forEach((dot, i) => {
      dot.classList.toggle('active', i === index);
    });
  }
}

// Auto-show modal on page load if there are announcements
// DISABLED: Announcements now shown as news cards
// window.addEventListener('DOMContentLoaded', () => {
//   const modal = document.getElementById('alertModal');
//   if (modal) {
//     setTimeout(() => {
//       showAlertModal();
//     }, 800);
//   }
  
  // Observe scroll position to update pagination dots
  const modalBody = document.querySelector('.modal-body');
  if (modalBody) {
    modalBody.addEventListener('scroll', () => {
      const alertCards = document.querySelectorAll('.alert-modal-card');
      const dots = document.querySelectorAll('.modal-pagination-dot');
      
      alertCards.forEach((card, index) => {
        const rect = card.getBoundingClientRect();
        const modalRect = modalBody.getBoundingClientRect();
        
        if (rect.top >= modalRect.top && rect.top < modalRect.top + 100) {
          dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
          });
        }
      });
    });
  }
});

// Close modal when clicking outside
document.addEventListener('click', (e) => {
  const modal = document.getElementById('alertModal');
  if (modal && e.target === modal) {
    closeAlertModal();
  }
});

// Close modal with Escape key
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    closeAlertModal();
  }
});
</script>
@endif
