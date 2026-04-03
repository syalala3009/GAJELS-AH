<div>
    <x-admin-layout>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap');

            .dash-root {
                font-family: 'DM Sans', sans-serif;
                background: #F8F8F6;
                min-height: 100vh;
                color: #1A1A1A;
            }

            .dash-inner {
                max-width: 1280px;
                margin: 0 auto;
                padding: 40px 32px;
            }

            .dash-header {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                margin-bottom: 48px;
                gap: 24px;
                flex-wrap: wrap;
            }

            .dash-title {
                font-size: 26px;
                font-weight: 600;
                letter-spacing: -0.5px;
                color: #0F0F0F;
                margin: 0;
                line-height: 1;
            }

            .dash-subtitle {
                font-size: 13px;
                color: #9A9A9A;
                margin-top: 6px;
                font-weight: 400;
            }

            .dash-filters { display: flex; gap: 10px; }

            .dash-select {
                font-family: 'DM Sans', sans-serif;
                font-size: 13px;
                font-weight: 500;
                color: #1A1A1A;
                background: #FFFFFF;
                border: 1px solid #E5E5E5;
                border-radius: 8px;
                padding: 9px 36px 9px 14px;
                appearance: none;
                cursor: pointer;
                outline: none;
                transition: border-color 0.15s;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23999' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 12px center;
            }

            .dash-select:focus { border-color: #9333EA; }

            /* Stats */
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 16px;
                margin-bottom: 32px;
            }

            .stat-card {
                background: #FFFFFF;
                border: 1px solid #EBEBEB;
                border-radius: 12px;
                padding: 24px;
                transition: border-color 0.15s, box-shadow 0.15s;
            }

            .stat-card:hover {
                border-color: #D0D0D0;
                box-shadow: 0 4px 16px rgba(0,0,0,0.05);
            }

            .stat-card.accent {
                background: #9333EA;
                border-color: #9333EA;
            }

            .stat-label {
                font-size: 11px;
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: #9A9A9A;
                margin-bottom: 12px;
            }

            .stat-card.accent .stat-label { color: rgba(255, 255, 255, 0.85); }

            .stat-value {
                font-size: 32px;
                font-weight: 600;
                letter-spacing: -1px;
                color: #0F0F0F;
                line-height: 1;
                font-family: 'DM Mono', monospace;
            }

            .stat-card.accent .stat-value { color: #FFFFFF; }

            .stat-meta { margin-top: 16px; font-size: 12px; color: #ABABAB; }

            .stat-bar {
                margin-top: 14px;
                height: 3px;
                background: #F0F0F0;
                border-radius: 99px;
                overflow: hidden;
            }

            .stat-bar-fill {
                height: 100%;
                border-radius: 99px;
                transition: width 0.6s ease;
            }

            .bar-green { background: #22C55E; }
            .bar-red { background: #EF4444; }

            .stat-pct {
                font-size: 11px;
                font-family: 'DM Mono', monospace;
                margin-top: 6px;
            }

            .pct-green { color: #16A34A; }
            .pct-red { color: #DC2626; }

            /* Charts */
            .charts-row {
                display: grid;
                gap: 16px;
                margin-bottom: 16px;
            }

            .charts-row-2 { grid-template-columns: 1fr 1fr; }
            .charts-row-3 { grid-template-columns: 2fr 1fr; margin-bottom: 32px; }

            .chart-card {
                background: #FFFFFF;
                border: 1px solid #EBEBEB;
                border-radius: 12px;
                padding: 24px;
            }

            .card-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 24px;
            }

            .card-title {
                font-size: 14px;
                font-weight: 600;
                color: #0F0F0F;
                letter-spacing: -0.2px;
            }

            .card-badge {
                font-size: 11px;
                font-family: 'DM Mono', monospace;
                color: #9A9A9A;
                background: #F5F5F5;
                padding: 4px 10px;
                border-radius: 99px;
            }

            .donut-wrap {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 200px;
            }

            .donut-center {
                position: absolute;
                text-align: center;
                pointer-events: none;
            }

            .donut-pct {
                font-size: 28px;
                font-weight: 600;
                font-family: 'DM Mono', monospace;
                color: #0F0F0F;
                line-height: 1;
            }

            .donut-lbl {
                font-size: 10px;
                color: #9A9A9A;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                margin-top: 4px;
            }

            /* Table */
            .table-card {
                background: #FFFFFF;
                border: 1px solid #EBEBEB;
                border-radius: 12px;
                padding: 24px;
            }

            table { width: 100%; border-collapse: collapse; }

            th {
                font-size: 10px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: #B0B0B0;
                padding: 0 12px 12px;
                text-align: left;
                border-bottom: 1px solid #F0F0F0;
            }

            th.center { text-align: center; }

            td {
                font-size: 13px;
                color: #333;
                padding: 12px;
                border-bottom: 1px solid #F8F8F8;
            }

            tr:last-child td { border-bottom: none; }
            tr:hover td { background: #FAFAFA; }

            .td-mono { font-family: 'DM Mono', monospace; font-size: 12px; color: #999; }
            .td-name { font-weight: 500; color: #0F0F0F; }

            .badge {
                display: inline-flex;
                align-items: center;
                font-size: 11px;
                font-weight: 600;
                padding: 3px 10px;
                border-radius: 99px;
            }

            .badge-lulus { background: #F0FDF4; color: #15803D; }
            .badge-tidak { background: #FEF2F2; color: #B91C1C; }

            .gel-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 24px;
                height: 24px;
                font-size: 11px;
                font-family: 'DM Mono', monospace;
                font-weight: 500;
                background: #F5F5F5;
                color: #666;
                border-radius: 6px;
            }

            .empty-state { text-align: center; padding: 40px 0; color: #C0C0C0; font-size: 13px; }

            @media (max-width: 1024px) {
                .stats-grid { grid-template-columns: repeat(2, 1fr); }
                .charts-row-2, .charts-row-3 { grid-template-columns: 1fr; }
            }

            @media (max-width: 640px) {
                .dash-inner { padding: 24px 16px; }
                .stats-grid { grid-template-columns: 1fr; }
                .dash-header { flex-direction: column; align-items: flex-start; }
            }
        </style>

        <div class="dash-root">
            <div class="dash-inner">

                <!-- Header -->
                <div class="dash-header">
                    <div>
                        <h1 class="dash-title">Dashboard Admin</h1>
                        <p class="dash-subtitle">Statistik &amp; Analisis Peserta Seleksi Bakat &amp; Minat</p>
                    </div>
                    <div class="dash-filters">
                        <select wire:model.live="tahun" class="dash-select">
                            @foreach($years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                        <select wire:model.live="gelombang" class="dash-select">
                            <option value="">Semua Gelombang</option>
                            <option value="1">Gelombang 1</option>
                            <option value="2">Gelombang 2</option>
                            <option value="3">Gelombang 3</option>
                            <option value="4">Gelombang 4</option>
                        </select>
                    </div>
                </div>

                <!-- Pengaturan Tahun Ajaran -->
                <div class="chart-card" style="margin-bottom: 32px;">
                    <div class="card-header">
                        <span class="card-title">Pengaturan Tahun Ajaran</span>
                        <span class="card-badge">welcome page</span>
                    </div>
                    <form wire:submit.prevent="updateTahunAjaran" style="display: flex; gap: 12px; align-items: flex-start;">
                        <div style="flex: 1; max-width: 300px;">
                            <input 
                                type="text" 
                                wire:model="tahunAjaran" 
                                placeholder="2025/2026"
                                class="dash-select"
                                style="width: 100%; padding: 10px 14px;"
                            />
                            @error('tahunAjaran')
                                <div style="color: #DC2626; font-size: 11px; margin-top: 6px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <button 
                            type="submit"
                            style="
                                font-family: 'DM Sans', sans-serif;
                                font-size: 13px;
                                font-weight: 600;
                                color: #FFFFFF;
                                background: #9333EA;
                                border: none;
                                border-radius: 8px;
                                padding: 10px 24px;
                                cursor: pointer;
                                transition: background 0.15s;
                            "
                            onmouseover="this.style.background='#7C3AED'"
                            onmouseout="this.style.background='#9333EA'"
                        >
                            Ubah
                        </button>
                    </form>
                    <div style="margin-top: 12px; font-size: 12px; color: #9A9A9A;">
                        Tahun ajaran saat ini: <span style="font-family: 'DM Mono', monospace; color: #0F0F0F; font-weight: 600;">{{ $tahunAjaran }}</span>
                    </div>
                </div>

                <div class="chart-card" style="margin-bottom: 32px;">
                    <div class="card-header">
                        <span class="card-title">Flow Lulus Seleksi SBM</span>
                        <span class="card-badge">{{ $flowKelulusanAktif }}/{{ $totalFlowKelulusan }} aktif</span>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 14px; align-items: center; justify-content: space-between;">
                        <div style="font-size: 13px; color: #6B7280; max-width: 620px; line-height: 1.7;">
                            Kelola langkah lanjutan yang akan dilihat siswa setelah dinyatakan lulus seleksi SBM, seperti registrasi ulang, pengumpulan berkas, hingga jadwal masuk.
                        </div>
                        <a
                            href="{{ route('admin.flow-kelulusan.index') }}"
                            wire:navigate
                            style="
                                display: inline-flex;
                                align-items: center;
                                justify-content: center;
                                padding: 10px 18px;
                                border-radius: 8px;
                                background: #111827;
                                color: #FFFFFF;
                                text-decoration: none;
                                font-size: 13px;
                                font-weight: 600;
                                white-space: nowrap;
                            "
                        >
                            Kelola Flow SBM
                        </a>
                    </div>
                </div>

                <!-- Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-label">Total Peserta</div>
                        <div class="stat-value">{{ number_format($totalPeserta) }}</div>
                        <div class="stat-meta">Tahun {{ $tahun }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Peserta Lulus</div>
                        <div class="stat-value">{{ number_format($totalLulus) }}</div>
                        <div class="stat-bar">
                            <div class="stat-bar-fill bar-green" style="width: {{ $persentaseLulus }}%"></div>
                        </div>
                        <div class="stat-pct pct-green">{{ $persentaseLulus }}% dari total</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Tidak Lulus</div>
                        <div class="stat-value">{{ number_format($totalTidakLulus) }}</div>
                        <div class="stat-bar">
                            <div class="stat-bar-fill bar-red" style="width: {{ 100 - $persentaseLulus }}%"></div>
                        </div>
                        <div class="stat-pct pct-red">{{ 100 - $persentaseLulus }}% dari total</div>
                    </div>
                    <div class="stat-card accent">
                        <div class="stat-label">Tingkat Kelulusan</div>
                        <div class="stat-value">{{ $persentaseLulus }}%</div>
                        <div class="stat-meta">Tahun {{ $tahun }}</div>
                    </div>
                </div>

                <!-- Charts Row 1: Bar + Grouped Bar -->
                <div class="charts-row charts-row-2">
                    <div class="chart-card">
                        <div class="card-header">
                            <span class="card-title">Peserta per Gelombang</span>
                            <span class="card-badge">{{ $pesertaPerGelombang->sum('total') }} total</span>
                        </div>
                        <canvas id="gelombangChart" style="max-height: 240px;"></canvas>
                    </div>

                    <div class="chart-card">
                        <div class="card-header">
                            <span class="card-title">Status Kelulusan per Gelombang</span>
                            <span class="card-badge">grouped</span>
                        </div>
                        <canvas id="kelulusanChart" style="max-height: 240px;"></canvas>
                    </div>
                </div>

                <!-- Charts Row 2: Line + Donut -->
                <div class="charts-row charts-row-3">
                    <div class="chart-card">
                        <div class="card-header">
                            <span class="card-title">Statistik Pendaftaran Tahun Ini</span>
                            <span class="card-badge">{{ $tahun }}</span>
                        </div>
                        <canvas id="trenChart" style="max-height: 220px;"></canvas>
                    </div>

                    <div class="chart-card">
                        <div class="card-header">
                            <span class="card-title">Distribusi Kelulusan</span>
                            <span class="card-badge">donut</span>
                        </div>
                        <div class="donut-wrap">
                            <canvas id="donutChart"></canvas>
                            <div class="donut-center">
                                <div class="donut-pct">{{ $persentaseLulus }}%</div>
                                <div class="donut-lbl">Lulus</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Peserta Terbaru -->
                <div class="table-card">
                    <div class="card-header">
                        <span class="card-title">Peserta Terbaru</span>
                    </div>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>No Peserta</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th class="center">Gel.</th>
                                    <th class="center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pesertaTerbaru as $peserta)
                                    <tr>
                                        <td class="td-mono">{{ $peserta->no_peserta }}</td>
                                        <td class="td-name">{{ $peserta->nama }}</td>
                                        <td style="color: #777;">{{ Str::limit($peserta->jurusan, 36) }}</td>
                                        <td style="text-align: center;">
                                            <span class="gel-badge">{{ $peserta->gelombang }}</span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge {{ $peserta->kelulusan === 'lulus' ? 'badge-lulus' : 'badge-tidak' }}">
                                                {{ $peserta->kelulusan === 'lulus' ? 'Lulus' : 'Tidak' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">Belum ada data peserta</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script>
            let gelombangChart, kelulusanChart, trenChart, donutChart;

            const tooltip = {
                backgroundColor: '#0F0F0F',
                padding: 12,
                titleFont: { size: 12, weight: '600', family: 'DM Sans' },
                bodyFont: { size: 12, family: 'DM Mono' },
                cornerRadius: 8,
                borderWidth: 0,
            };

            const baseScales = {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, font: { size: 11, family: 'DM Mono' }, color: '#BCBCBC' },
                    grid: { color: '#F5F5F5', drawBorder: false }
                },
                x: {
                    ticks: { font: { size: 11, family: 'DM Sans' }, color: '#BCBCBC' },
                    grid: { display: false }
                }
            };

            function initCharts() {

                // 1) Bar: Peserta per Gelombang
                const c1 = document.getElementById('gelombangChart');
                if (c1) {
                    if (gelombangChart) gelombangChart.destroy();
                    gelombangChart = new Chart(c1, {
                        type: 'bar',
                        data: {
                            labels: @json($pesertaPerGelombang->pluck('gelombang')->map(fn($g) => 'Gel. ' . $g)),
                            datasets: [{
                                label: 'Peserta',
                                data: @json($pesertaPerGelombang->pluck('total')),
                                backgroundColor: '#9333EA',
                                borderRadius: 6,
                                borderSkipped: false,
                                barThickness: 32,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: { legend: { display: false }, tooltip },
                            scales: baseScales
                        }
                    });
                }

                // 2) Grouped Bar: Kelulusan per Gelombang
                const c2 = document.getElementById('kelulusanChart');
                if (c2) {
                    if (kelulusanChart) kelulusanChart.destroy();
                    const kd = @json($kelulusanPerGelombang);
                    const labels = Object.keys(kd).map(g => 'Gel. ' + g);
                    const lulus = Object.values(kd).map(i => i.find(x => x.kelulusan === 'lulus')?.total || 0);
                    const tidak = Object.values(kd).map(i => i.find(x => x.kelulusan === 'tidak_lulus')?.total || 0);

                    kelulusanChart = new Chart(c2, {
                        type: 'bar',
                        data: {
                            labels,
                            datasets: [
                                { label: 'Lulus', data: lulus, backgroundColor: '#22C55E', borderRadius: 6, borderSkipped: false, barThickness: 20 },
                                { label: 'Tidak Lulus', data: tidak, backgroundColor: '#EF4444', borderRadius: 6, borderSkipped: false, barThickness: 20 }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top',
                                    align: 'end',
                                    labels: {
                                        font: { size: 11, family: 'DM Sans', weight: '500' },
                                        color: '#9A9A9A',
                                        usePointStyle: true,
                                        pointStyle: 'circle',
                                        padding: 16,
                                        boxWidth: 6,
                                        boxHeight: 6,
                                    }
                                },
                                tooltip
                            },
                            scales: baseScales
                        }
                    });
                }

                // 3) Line: Tren per Bulan
                const c3 = document.getElementById('trenChart');
                if (c3) {
                    if (trenChart) trenChart.destroy();
                    const monthLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                    const trenData = @json($trenPerBulan ?? []);
                    const dataPoints = monthLabels.map((_, i) => trenData[i + 1] ?? 0);

                    trenChart = new Chart(c3, {
                        type: 'line',
                        data: {
                            labels: monthLabels,
                            datasets: [{
                                label: 'Pendaftar',
                                data: dataPoints,
                                borderColor: '#9333EA',
                                borderWidth: 3,
                                pointBackgroundColor: '#9333EA',
                                pointBorderColor: '#FFFFFF',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                pointHoverRadius: 7,
                                tension: 0.4,
                                fill: true,
                                backgroundColor: function(ctx) {
                                    const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 220);
                                    g.addColorStop(0, 'rgba(147,51,234,0.1)');
                                    g.addColorStop(1, 'rgba(147,51,234,0)');
                                    return g;
                                },
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: { legend: { display: false }, tooltip },
                            scales: baseScales
                        }
                    });
                }

                // 4) Donut: Distribusi Kelulusan
                const c4 = document.getElementById('donutChart');
                if (c4) {
                    if (donutChart) donutChart.destroy();
                    donutChart = new Chart(c4, {
                        type: 'doughnut',
                        data: {
                            labels: ['Lulus', 'Tidak Lulus'],
                            datasets: [{
                                data: [{{ $totalLulus }}, {{ $totalTidakLulus }}],
                                backgroundColor: ['#10B981', '#EF4444'],
                                borderWidth: 0,
                                hoverOffset: 4,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '74%',
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'bottom',
                                    labels: {
                                        font: { size: 11, family: 'DM Sans', weight: '500' },
                                        color: '#9A9A9A',
                                        usePointStyle: true,
                                        pointStyle: 'circle',
                                        padding: 16,
                                        boxWidth: 6,
                                    }
                                },
                                tooltip: { ...tooltip, callbacks: {
                                    label: (ctx) => ` ${ctx.label}: ${ctx.raw} peserta`
                                }}
                            }
                        }
                    });
                }
            }

            document.addEventListener('DOMContentLoaded', initCharts);
            document.addEventListener('livewire:navigated', initCharts);
            window.addEventListener('chartUpdated', () => setTimeout(initCharts, 100));

            // Toast notification
            window.addEventListener('notify', event => {
                const { type, message } = event.detail[0];
                const toast = document.createElement('div');
                toast.style.cssText = `
                    position: fixed;
                    top: 24px;
                    right: 24px;
                    background: ${type === 'success' ? '#10B981' : '#EF4444'};
                    color: white;
                    padding: 16px 24px;
                    border-radius: 8px;
                    font-family: 'DM Sans', sans-serif;
                    font-size: 14px;
                    font-weight: 500;
                    box-shadow: 0 4px 16px rgba(0,0,0,0.2);
                    z-index: 9999;
                    animation: slideIn 0.3s ease;
                `;
                toast.textContent = message;
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.style.animation = 'slideOut 0.3s ease';
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            });

            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(400px); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(400px); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        </script>
    </x-admin-layout>
</div>
