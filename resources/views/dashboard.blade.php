<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - NMS-Poliban</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>
<body>
<div class="app">
    @include('partials.sidebar')
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="main">
    @include('partials.topbar', ['title' => 'Dashboard'])
        <div class="dash-content">
            <div class="dash-stats-grid">
                <div class="dash-stat-card">
                    <div class="dash-stat-header">
                        <div class="dash-stat-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                        </div>
                        Bandwidth
                    </div>
                    <div class="dash-stat-value" id="statBandwidth">{{ number_format($bandwidth / 1000000, 2) }} Mbps</div>
                </div>
                <div class="dash-stat-card">
                    <div class="dash-stat-header">
                        <div class="dash-stat-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3v18"/><path d="M10 10l7-7 7 7"/><path d="M7 21V3"/><path d="M3 14l4 7 4-7"/></svg>
                        </div>
                        Traffic
                    </div>
                    <div class="dash-stat-value" id="statTraffic">{{ number_format($traffic / 1000000, 2) }} Mbps</div>
                </div>
                <div class="dash-stat-card">
                    <div class="dash-stat-header">
                        <div class="dash-stat-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                        </div>
                        Packet Loss
                    </div>
                    <div class="dash-stat-value" id="statPacketLoss">{{ $packetLoss }}%</div>
                </div>

                <div class="dash-stat-card">
                    <div class="dash-stat-header">
                        <div class="dash-stat-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </div>
                        Latency
                    </div>
                    <div class="dash-stat-value" id="statLatency">{{ $latency }} ms</div>
                </div>

                <div class="dash-stat-card">
                    <div class="dash-stat-header">
                        <div class="dash-stat-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                        Total User
                    </div>
                    <div class="dash-stat-value" id="statTotalUsers">{{ number_format($totalUsers) }}</div>
                </div>

            </div>

<div class="dash-grid-4-6">

    <div class="dash-panel">
        <div class="dash-panel-header">Log - Notifikasi</div>
        <div class="dash-panel-body" id="logNotifikasiBody">
            @forelse($logs as $log)
            <div class="dash-list-item">
                <div class="dash-list-left">
                    <div class="dash-dot"></div>
                    {{ $log['building'] }} - {{ $log['device'] }}
                </div>
                <div class="dash-list-right">
                    <span class="{{ $log['status'] === 'up' ? 'badge-outline-green' : 'badge-outline-red' }}">
                        {{ $log['status'] === 'up' ? 'Online' : 'Offline' }}
                    </span>
                    {{ $log['time'] }}
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:1.5rem;color:#94a3b8;font-size:0.82rem;">
                Tidak ada log hari ini
            </div>
            @endforelse
        </div>
    </div>

    <div class="dash-panel">
        <div class="dash-panel-header">Traffic Hari ini</div>
                    <div class="dash-panel-body" style="padding:20px;">
                        <canvas id="trafficChart" style="width:100%;height:240px;"></canvas>
                    </div>
                </div>

            </div>

            <div class="dash-grid-6-4">

                <div class="dash-panel">
                    <div class="dash-table-wrap">
                        <table class="dash-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Bangunan</th>
                                    <th>Perangkat</th>
                                <th>Status</th>
                                <th>Bandwidth</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($devices as $i => $device)
                            <tr>
                                <td>{{ str_pad($devices->firstItem() + $i, 2, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $device->building?->nama_bangunan ?? '-' }}</td>
                                <td>{{ $device->nama_device ?? $device->hostname ?? '-' }}</td>
                                <td>
                                    @if($device->status === 'up')
                                        <span class="badge-solid-green">Lancar</span>
                                    @else
                                        <span class="badge-solid-red">Mati</span>
                                    @endif
                                </td>
                                <td>
                                    @if($device->latestStatistic)
                                        {{ number_format($device->latestStatistic->download_bps / 1000000, 1) }} Mbps
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align:center;color:#94a3b8;padding:1.5rem;">Belum ada perangkat</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    </div>
                    <div class="table-pagination" style="padding: 0.85rem 1.25rem;">
                        <button class="page-btn" {{ $devices->onFirstPage() ? 'disabled' : '' }}
                            onclick="window.location='{{ $devices->withQueryString()->previousPageUrl() }}'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="15 18 9 12 15 6"/>
                            </svg>
                        </button>
                        <span class="page-info">{{ $devices->currentPage() }} dari {{ $devices->lastPage() }}</span>
                        <button class="page-btn" {{ !$devices->hasMorePages() ? 'disabled' : '' }}
                            onclick="window.location='{{ $devices->withQueryString()->nextPageUrl() }}'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="dash-panel">
                    <div class="dash-panel-header">Notifikasi</div>
                    <div class="dash-panel-body">
                    @forelse($publicReports as $report)
                    <div class="dash-list-item">
                        <div class="dash-list-left">
                        <div class="notif-icon-red">
                            <img src="{{ asset('images/svg/Notif_error.svg') }}" alt="Notif" width="16" height="16">
                        </div>
                            {{ $report->building?->nama_bangunan ?? '-' }} - {{ \Illuminate\Support\Str::limit($report->description, 40) }}
                        </div>
                        <div class="dash-list-right">
                            <span class="badge-outline-red">Laporan Baru</span>
                            {{ $report->created_at->format('H.i') }}
                        </div>
                    </div>
                    @empty
                    <div style="text-align:center;padding:1.5rem;color:#94a3b8;font-size:0.82rem;">
                        Tidak ada laporan hari ini
                    </div>
                    @endforelse
                    </div>
                </div>

            </div>

            <div class="dash-panel">
                <div class="dash-panel-header">Gedung dengan Laporan Tertinggi (30 Hari)</div>
                <div class="dash-panel-body" style="padding:20px;">
                    @if($topReportedBuildings->isNotEmpty())
                        <canvas id="topBuildingChart" style="width:100%;height:280px;"></canvas>
                    @else
                        <div style="text-align:center;padding:1.5rem;color:#94a3b8;font-size:0.82rem;">
                            Belum ada laporan dalam 30 hari terakhir
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sidebar toggle
    const sidebar   = document.querySelector('.sidebar');
    const overlay   = document.getElementById('sidebarOverlay');
    const hamburger = document.getElementById('hamburgerBtn');

    function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('show'); document.body.style.overflow = 'hidden'; }
    function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('show'); document.body.style.overflow = ''; }
    hamburger.addEventListener('click', () => { sidebar.classList.contains('open') ? closeSidebar() : openSidebar(); });
    overlay.addEventListener('click', closeSidebar);

    function setRealVh() {
    const vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--real-vh', `${vh}px`);
    }
    setRealVh();
    window.addEventListener('orientationchange', setRealVh);

    
    const trafficData = {!! json_encode($trafficChart) !!};
    const TOTAL_SLOTS = 288; // 24 jam x 12 slot per jam

    function slotToLabel(slot) {
        const h = Math.floor(slot / 12);
        const m = (slot % 12) * 5;
        return String(h).padStart(2, '0') + '.' + String(m).padStart(2, '0');
    }

    const download = Array(TOTAL_SLOTS).fill(null);
    const upload   = Array(TOTAL_SLOTS).fill(null);

    trafficData.forEach(row => {
        const s = parseInt(row.slot);
        download[s] = parseFloat((row.download / 1000000).toFixed(2));
        upload[s]   = parseFloat((row.upload   / 1000000).toFixed(2));
    });

    const chartLabels = Array.from({ length: TOTAL_SLOTS }, (_, i) => slotToLabel(i));

    // Untuk chart.js
    const ctx = document.getElementById('trafficChart').getContext('2d');
    const trafficChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: 'Download (Mbps)',
                    data: download,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,0.08)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    spanGaps: true
                },
                {
                    label: 'Upload (Mbps)',
                    data: upload,
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139,92,246,0.08)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    spanGaps: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: { font: { family: 'Inter', size: 11 }, boxWidth: 12, usePointStyle: true }
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y} Mbps`
                    }
                }
            },
            scales: {
                y: {
                    min: 0,
                    ticks: { stepSize: 100, font: { family: 'Inter', size: 11 }, color: '#64748b' },
                    grid: { color: '#e2e8f0' }
                },
                x: {
                    ticks: {
                        font: { family: 'Inter', size: 11, weight: 'bold' },
                        color: '#0f172a',
                        autoSkip: true,
                        maxTicksLimit: 10,
                        maxRotation: 0,
                        minRotation: 0,
                        callback: function (val, index) {
                            return index % 10 === 0 ? chartLabels[index] : undefined;
                        }
                    },
                    grid: { display: false }
                }
            }
        }
    });

    (function () {
        const POLL_INTERVAL_MS = 10000; // samakan dengan cache TTL di backend (10 detik)

        function formatMbps(bps) {
            return (bps / 1000000).toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' Mbps';
        }

        function updateRealtimeCards() {
            fetch('{{ route('dashboard.realtime-traffic') }}')
                .then(res => res.json())
                .then(res => {
                    if (!res.success) return;

                    document.getElementById('statBandwidth').textContent =
                        formatMbps(res.totals.bandwidth_bps);

                    document.getElementById('statTraffic').textContent =
                        formatMbps(res.totals.traffic_bps);
                })
                .catch(err => console.error('Gagal ambil data realtime traffic:', err));
        }

        updateRealtimeCards();
        setInterval(updateRealtimeCards, POLL_INTERVAL_MS);
    })();

    @if($topReportedBuildings->isNotEmpty())
        const topBuildingData = {!! json_encode($topReportedBuildings) !!};

        const topBuildingCtx = document.getElementById('topBuildingChart').getContext('2d');
        new Chart(topBuildingCtx, {
            type: 'bar',
            data: {
                labels: topBuildingData.map(b => b.name),
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: topBuildingData.map(b => b.total),
                    backgroundColor: '#0b1f3a',
                    borderRadius: 6,
                    maxBarThickness: 70
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ` ${ctx.parsed.y} laporan`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0,
                            font: { family: 'Inter', size: 11 },
                            color: '#64748b'
                        },
                        grid: { color: '#e2e8f0' }
                    },
                    x: {
                        ticks: {
                            font: { family: 'Inter', size: 12, weight: '600' },
                            color: '#0f172a'
                        },
                        grid: { display: false }
                    }
                }
            }
        });
    @endif
</script>
</body>
</html>