from pathlib import Path

content = r"""<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

*{box-sizing:border-box;margin:0;padding:0;}
:root{
--bg:#0A0A0F;--surface:#111118;--surface2:#18181F;--surface3:#1F1F28;
--border:rgba(255,255,255,0.07);--border2:rgba(255,255,255,0.12);
--text:#F2F1EE;--muted:#8E8D96;--accent:#7C6AF5;--accent2:#4FC5A8;
--amber:#E5A93A;--rose:#E5556A;
--font:'Plus Jakarta Sans',sans-serif;--serif:'DM Serif Display',serif;
}
body{background:var(--bg);color:var(--text);font-family:var(--font);min-height:100vh;}

.shell{max-width:1100px;margin:0 auto;padding:2rem 1.25rem;}

.hero{position:relative;overflow:hidden;border-radius:24px;background:var(--surface);border:1px solid var(--border);padding:2rem 2rem 1.75rem;margin-bottom:1.5rem;}
.hero-grid{display:grid;grid-template-columns:1fr auto;gap:1rem;align-items:start;}
.hero-tag{display:inline-flex;align-items:center;gap:6px;background:rgba(124,106,245,0.12);border:1px solid rgba(124,106,245,0.25);border-radius:999px;padding:4px 12px;font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);margin-bottom:1.25rem;}
.hero-dot{width:6px;height:6px;border-radius:50%;background:var(--accent);animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}
.hero h1{font-family:var(--serif);font-size:clamp(1.75rem,4vw,2.75rem);font-weight:400;line-height:1.2;color:var(--text);margin-bottom:.5rem;}
.hero h1 em{font-style:italic;color:var(--accent);}
.hero-sub{font-size:.875rem;color:var(--muted);max-width:480px;line-height:1.65;}
.hero-date{font-size:.75rem;color:var(--muted);margin-top:.75rem;letter-spacing:.04em;}
.stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;min-width:280px;}
@media(max-width:680px){.hero-grid{grid-template-columns:1fr;}.stats-grid{grid-template-columns:repeat(3,1fr);min-width:unset;}}
.stat-card{background:var(--surface2);border:1px solid var(--border);border-radius:16px;padding:1rem;transition:border-color .2s;}
.stat-card:hover{border-color:var(--border2);}
.stat-label{font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);margin-bottom:.5rem;}
.stat-val{font-size:1rem;font-weight:600;color:var(--text);}
.stat-val.lulus{color:var(--accent2);}
.stat-val.tidak{color:var(--rose);}

.hero::before{content:'';position:absolute;top:-80px;right:-80px;width:260px;height:260px;border-radius:50%;background:radial-gradient(circle,rgba(124,106,245,.15),transparent 70%);pointer-events:none;}

.main-grid{display:grid;grid-template-columns:1fr 360px;gap:1.5rem;}
@media(max-width:860px){.main-grid{grid-template-columns:1fr;}}

.profile-card{background:var(--surface);border:1px solid var(--border);border-radius:24px;overflow:hidden;}
.profile-banner{height:100px;background:linear-gradient(135deg,#1a1535,#0f2030);position:relative;display:flex;align-items:flex-end;padding:0 1.5rem;}
.profile-avatar{position:absolute;bottom:-36px;left:1.5rem;width:72px;height:72px;border-radius:18px;background:linear-gradient(135deg,var(--accent),#5049B0);border:3px solid var(--surface);display:flex;align-items:center;justify-content:center;font-family:var(--serif);font-size:1.75rem;color:#fff;}
.profile-body{padding:3rem 1.5rem 1.5rem;}
.profile-name{font-size:1.25rem;font-weight:700;color:var(--text);}
.profile-email{font-size:.8125rem;color:var(--muted);margin-top:.2rem;}
.badge{display:inline-flex;align-items:center;gap:5px;margin-top:.75rem;padding:4px 12px;border-radius:999px;font-size:.75rem;font-weight:600;}
.badge.lulus{background:rgba(79,197,168,.12);border:1px solid rgba(79,197,168,.25);color:var(--accent2);}
.badge.tidak{background:rgba(229,85,106,.12);border:1px solid rgba(229,85,106,.25);color:var(--rose);}
.profile-fields{display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-top:1.25rem;}
@media(max-width:640px){.profile-fields{grid-template-columns:1fr;}}
.field{background:var(--surface2);border:1px solid var(--border);border-radius:14px;padding:.875rem 1rem;}
.field-label{font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);margin-bottom:.35rem;}
.field-val{font-size:.875rem;font-weight:500;color:var(--text);}
.btn-primary{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;margin-top:1.25rem;padding:.875rem;background:var(--accent);border:none;border-radius:14px;color:#fff;font-family:var(--font);font-size:.875rem;font-weight:600;text-decoration:none;cursor:pointer;transition:background .2s,transform .15s;}
.btn-primary:hover{background:#6A58E0;transform:translateY(-1px);}

.flow-section{background:var(--surface);border:1px solid rgba(79,197,168,.2);border-radius:24px;padding:1.5rem;margin-top:1.5rem;}
.section-eyebrow{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.14em;color:var(--accent2);margin-bottom:.75rem;}
.section-title{font-size:1.125rem;font-weight:700;color:var(--text);margin-bottom:.25rem;}
.section-sub{font-size:.8125rem;color:var(--muted);margin-bottom:1.25rem;}
.steps{display:flex;flex-direction:column;gap:.75rem;}
.step{display:grid;grid-template-columns:40px 1fr;gap:.875rem;padding:1rem;background:var(--surface2);border:1px solid var(--border);border-radius:16px;transition:border-color .25s,transform .2s;}
.step:hover{border-color:var(--border2);transform:translateX(3px);}
.step-num{width:40px;height:40px;border-radius:12px;background:rgba(124,106,245,.15);border:1px solid rgba(124,106,245,.25);display:flex;align-items:center;justify-content:center;font-size:.875rem;font-weight:700;color:var(--accent);flex-shrink:0;}
.step-title{font-size:.9375rem;font-weight:600;color:var(--text);}
.step-desc{font-size:.8125rem;color:var(--muted);margin-top:.25rem;line-height:1.6;}
.step-cta{display:inline-flex;align-items:center;gap:5px;margin-top:.6rem;padding:5px 12px;background:rgba(124,106,245,.12);border:1px solid rgba(124,106,245,.25);border-radius:999px;font-size:.75rem;font-weight:600;color:var(--accent);text-decoration:none;transition:background .2s;}
.step-cta:hover{background:rgba(124,106,245,.2);}

.right-col{display:flex;flex-direction:column;gap:1.5rem;}

.score-card{background:var(--surface);border:1px solid var(--border);border-radius:24px;padding:1.5rem;}
.scores{display:flex;flex-direction:column;gap:.625rem;margin-top:1rem;}
.score-row{display:flex;align-items:center;gap:.75rem;}
@media(max-width:520px){.score-row{align-items:flex-start;flex-direction:column;}}
.score-name{font-size:.8125rem;color:var(--muted);min-width:160px;flex-shrink:0;}
.score-bar-wrap{flex:1;height:6px;background:var(--surface3);border-radius:99px;overflow:hidden;width:100%;}
.score-bar{height:100%;border-radius:99px;transition:width 1s ease;}
.score-num{font-size:.875rem;font-weight:700;color:var(--text);min-width:36px;text-align:right;}

.announce-card{background:var(--surface);border:1px solid var(--border);border-radius:24px;padding:1.5rem;}
.announce-preview{background:var(--surface2);border:1px solid var(--border);border-radius:14px;padding:1rem;margin-top:1rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;}
.announce-label{font-size:.8125rem;color:var(--muted);}
.announce-title{font-size:.9375rem;font-weight:600;color:var(--text);margin-top:.25rem;}
.btn-outline{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;margin-top:1rem;padding:.75rem;background:transparent;border:1px solid var(--border2);border-radius:14px;color:var(--text);font-family:var(--font);font-size:.875rem;font-weight:600;text-decoration:none;cursor:pointer;transition:background .2s,border-color .2s;}
.btn-outline:hover{background:var(--surface2);border-color:var(--border);}

.score-bar.animated{animation:growBar 1.2s ease forwards;}
@keyframes growBar{from{width:0!important}to{}}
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
@endphp

<div class="shell">
  <div class="hero">
    <div class="hero-grid">
      <div>
        <div class="hero-tag"><span class="hero-dot"></span>Dashboard Siswa SBM</div>
        <h1>Selamat datang, <em>{{ $peserta->nama }}</em></h1>
        <p class="hero-sub">Pantau status seleksi, nilai, dan langkah selanjutnya setelah lulus SBM, semuanya dalam satu tempat.</p>
        <div class="hero-date">{{ now()->format('l, d F Y') }}</div>
      </div>
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-label">Status</div>
          <div class="stat-val">Terdaftar</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Gelombang</div>
          <div class="stat-val">{{ $peserta->gelombang ?? '-' }}</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Status SBM</div>
          <div class="stat-val {{ $peserta->kelulusan === 'lulus' ? 'lulus' : 'tidak' }}">{{ $peserta->kelulusan === 'lulus' ? 'LULUS' : 'TIDAK LULUS' }}</div>
        </div>
      </div>
    </div>
  </div>

  <div class="main-grid">
    <div>
      <div class="profile-card">
        <div class="profile-banner"></div>
        <div class="profile-body">
          <div class="profile-avatar">{{ strtoupper(substr($peserta->nama, 0, 1)) }}</div>
          <div class="profile-name">{{ $peserta->nama }}</div>
          <div class="profile-email">{{ auth()->user()->email }}</div>
          <span class="badge {{ $peserta->kelulusan === 'lulus' ? 'lulus' : 'tidak' }}">{{ $peserta->kelulusan === 'lulus' ? 'Lulus Seleksi SBM' : 'Belum Lulus Seleksi SBM' }}</span>
          <div class="profile-fields">
            <div class="field"><div class="field-label">No Peserta</div><div class="field-val">{{ $peserta->no_peserta }}</div></div>
            <div class="field"><div class="field-label">Sekolah Asal</div><div class="field-val">{{ $peserta->sekolah_asal }}</div></div>
            <div class="field"><div class="field-label">Jurusan</div><div class="field-val">{{ $peserta->jurusan }}</div></div>
            <div class="field"><div class="field-label">Gelombang & Tahun</div><div class="field-val">Gelombang {{ $peserta->gelombang ?? '-' }} · {{ $peserta->tahun ?? '-' }}</div></div>
            <div class="field"><div class="field-label">NIS</div><div class="field-val">{{ $peserta->nis ?? '-' }}</div></div>
            <div class="field"><div class="field-label">Tempat, Tgl Lahir</div><div class="field-val">{{ $peserta->tempat_lahir && $peserta->tanggal_lahir ? $peserta->tempat_lahir . ', ' . \Carbon\Carbon::parse($peserta->tanggal_lahir)->format('d F Y') : '-' }}</div></div>
          </div>
          <a href="{{ route('siswa.hasil-seleksi') }}" class="btn-primary">Lihat Hasil Seleksi</a>
        </div>
      </div>

      @if($peserta->kelulusan === 'lulus')
      <div class="flow-section">
        <div class="section-eyebrow">Flow Lulus Seleksi SBM</div>
        <div class="section-title">Langkah Berikutnya Untuk Kamu</div>
        <div class="section-sub">Karena kamu dinyatakan lulus, ikuti alur berikut secara berurutan.</div>
        <div class="steps">
          @forelse($flowSteps as $step)
          <div class="step">
            <div class="step-num">{{ $step->urutan }}</div>
            <div>
              <div class="step-title">{{ $step->judul }}</div>
              <div class="step-desc">{{ $step->deskripsi }}</div>
              @if($step->cta_label && $step->cta_url)
              <a href="{{ $step->cta_url }}" target="_blank" rel="noopener" class="step-cta">{{ $step->cta_label }}</a>
              @endif
            </div>
          </div>
          @empty
          <div class="step">
            <div class="step-num">!</div>
            <div>
              <div class="step-title">Flow belum tersedia</div>
              <div class="step-desc">Admin belum menambahkan langkah lanjutan untuk siswa yang lulus seleksi SBM.</div>
              <a href="{{ route('siswa.hasil-seleksi') }}" class="step-cta">Lihat Hasil Seleksi</a>
            </div>
          </div>
          @endforelse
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
            <div class="score-bar-wrap"><div class="score-bar" style="width:{{ max(0, min(100, $nilaiUmum)) }}%;background:linear-gradient(90deg,#7C6AF5,#5049B0);"></div></div>
            <div class="score-num">{{ $nilaiUmum }}</div>
          </div>
          <div class="score-row">
            <div class="score-name">Pengetahuan Komputer</div>
            <div class="score-bar-wrap"><div class="score-bar" style="width:{{ max(0, min(100, $nilaiKomputer)) }}%;background:linear-gradient(90deg,#7C6AF5,#5049B0);"></div></div>
            <div class="score-num">{{ $nilaiKomputer }}</div>
          </div>
          <div class="score-row">
            <div class="score-name">Tes Logika</div>
            <div class="score-bar-wrap"><div class="score-bar" style="width:{{ max(0, min(100, $nilaiLogika)) }}%;background:linear-gradient(90deg,#7C6AF5,#5049B0);"></div></div>
            <div class="score-num">{{ $nilaiLogika }}</div>
          </div>
          <div class="score-row">
            <div class="score-name">Tes Gambar</div>
            <div class="score-bar-wrap"><div class="score-bar" style="width:{{ max(0, min(100, $nilaiGambar)) }}%;background:linear-gradient(90deg,#4FC5A8,#0F6E56);"></div></div>
            <div class="score-num">{{ $nilaiGambar }}</div>
          </div>
          <div class="score-row">
            <div class="score-name">Interview</div>
            <div class="score-bar-wrap"><div class="score-bar" style="width:{{ $nilaiInterview !== null ? max(0, min(100, $nilaiInterview)) : 0 }}%;background:linear-gradient(90deg,#E5A93A,#BA7517);"></div></div>
            <div class="score-num">{{ $peserta->interview ?: '-' }}</div>
          </div>
        </div>

        <div style="margin-top:1.25rem;padding:1rem;background:rgba(124,106,245,.08);border:1px solid rgba(124,106,245,.18);border-radius:14px;display:flex;justify-content:space-between;align-items:center;">
          <div style="font-size:.8125rem;color:var(--muted);">Rata-rata Nilai</div>
          <div style="font-size:1.5rem;font-family:var(--serif);color:var(--accent);">{{ number_format($totalRata, 1) }}</div>
        </div>
      </div>

      <div class="announce-card">
        <div class="section-eyebrow">Surat Pengumuman</div>
        <div class="section-title" style="font-size:1rem;">Dokumen Resmi</div>
        <p style="font-size:.8125rem;color:var(--muted);margin-top:.25rem;line-height:1.65;">Lihat dan cetak surat hasil seleksi untuk dokumentasi dan proses selanjutnya.</p>
        <div class="announce-preview">
          <div>
            <div class="announce-label">Akses Cepat</div>
            <div class="announce-title">Hasil Seleksi Bakat &amp; Minat</div>
          </div>
          <div style="width:40px;height:40px;border-radius:12px;background:rgba(229,169,58,.12);border:1px solid rgba(229,169,58,.25);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;">PDF</div>
        </div>
        <a href="{{ route('siswa.hasil-seleksi') }}" class="btn-outline">Lihat Surat</a>
      </div>

      <div class="score-card">
        <div class="section-eyebrow">Bantuan Cepat</div>
        <div class="section-title" style="font-size:1rem;">Akses Halaman Penting</div>
        <div style="display:flex;flex-direction:column;gap:.5rem;margin-top:1rem;">
          <a href="{{ route('siswa.hasil-seleksi') }}" class="btn-outline">Buka Hasil Seleksi</a>
          <a href="{{ route('profile.edit') }}" class="btn-outline">Lihat Profil</a>
          <a href="{{ route('siswa.hasil-seleksi') }}" class="btn-outline">Cek Flow Lulus SBM</a>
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
</script>
@endif
"""

Path("resources/views/livewire/siswa/dashboard.blade.php").write_text(content, encoding="utf-8")
