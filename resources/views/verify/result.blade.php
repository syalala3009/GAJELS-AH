<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verifikasi Surat</title>

<style>
body {
  font-family: Arial, sans-serif;
  background: #f5f5f5;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  margin: 0;
}

.card {
  width: 100%;
  max-width: 420px;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 10px;
}

.header {
  padding: 20px;
  border-bottom: 1px solid #eee;
}

.header {
  padding: 20px;
  border-bottom: 1px solid #eee;
  background: #f3f4f6;
}

.header-inner {
  display: flex;
  align-items: center;
  gap: 15px;
}

.logo {
  width: 60px;
  height: 60px;
  object-fit: contain;
}

.header-text h1 {
  font-size: 20px;
  margin: 0;
  color: #dc2626; /* merah */
  font-weight: bold;
}

.header-text p {
  font-size: 13px;
  margin: 2px 0 0;
  color: #dc2626;
}

.header img {
  width: 50px;
  margin-bottom: 10px;
}

.header h1 {
  font-size: 16px;
  margin: 0;
}

.header p {
  font-size: 12px;
  color: #777;
  margin-top: 4px;
}

.content {
  padding: 20px;
  text-align: center;
}

.status {
  font-weight: bold;
  margin-bottom: 5px;
}

.status.valid { color: green; }
.status.invalid { color: red; }

.message {
  font-size: 14px;
  color: #555;
  margin-bottom: 20px;
}

.data {
  text-align: left;
  border: 1px solid #eee;
  border-radius: 8px;
}

.row {
  display: flex;
  justify-content: space-between;
  padding: 10px;
  border-bottom: 1px solid #eee;
  font-size: 14px;
}

.row:last-child {
  border-bottom: none;
}

.label {
  color: #777;
}

.value {
  font-weight: bold;
}

.footer {
  text-align: center;
  padding: 15px;
  border-top: 1px solid #eee;
}

.footer a {
  text-decoration: none;
  font-size: 14px;
  color: #000;
}

.btn {
  display: inline-block;
  padding: 10px 16px;
  font-size: 14px;
  font-weight: 600;
  color: #374151;
  background: #f3f4f6;
  border: 1px solid #000;
  border-radius: 6px;
  text-decoration: none;
  transition: all 0.2s ease;
}

.btn:hover {
  background: #ede9fe; /* purple light */
  color: #6d28d9;
  border-color: #ddd;
}
</style>
</head>

<body>

<div class="card">

  <div class="header">
  <div class="header-inner">
    <img src="{{ asset('logo/logoTM.png') }}" class="logo">

    <div class="header-text">
      <h1>SMK TUNAS MEDIA</h1>
      <p>School of Technology and Business</p>
    </div>
  </div>
</div>

  <div class="content">

    <div class="status {{ $status }}">
      @if($status === 'valid')
        ✓ Surat Valid
      @else
        ✗ Tidak Valid
      @endif
    </div>

    <div class="message">{{ $message }}</div>

    @if(isset($peserta) && $status === 'valid')
    <div class="data">

      <div class="row">
        <span class="label">Nama</span>
        <span class="value">{{ $peserta->nama }}</span>
      </div>

      <div class="row">
        <span class="label">No Peserta</span>
        <span class="value">{{ $peserta->no_peserta }}</span>
      </div>

      <div class="row">
        <span class="label">Sekolah asal</span>
        <span class="value">{{ $peserta->sekolah_asal }}</span>
      </div>

      <div class="row">
        <span class="label">Jurusan</span>
        <span class="value">{{ $peserta->jurusan }}</span>
      </div>

      <div class="row">
        <span class="label">Gelombang</span>
        <span class="value">{{ $peserta->gelombang ?? '-' }}</span>
      </div>

      <div class="row">
        <span class="label">Status</span>
        <span class="value" style="color:green;">LULUS</span>
      </div>

    </div>
    @endif

  </div>

  <div class="footer">
  <a href="{{ url('/') }}" class="btn">
    Kembali ke Beranda
  </a>
</div>

</div>

</body>
</html>