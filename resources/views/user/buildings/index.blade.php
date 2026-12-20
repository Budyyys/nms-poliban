<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NMS-Poliban - Peta Kampus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>
<body class="home-page">

    @include('partials.navbar')

    <div class="page-banner">
        <div class="container banner-content">
            <h1 class="banner-title">Peta Kampus</h1>
            <p class="banner-sub">Pusat pantauan status koneksi dan kondisi perangkat di seluruh zona Kampus</p>
        </div>
    </div>

    <div class="peta-map-container">
        <div id="peta-map"></div>
        <div class="peta-map-legend">
            <div class="peta-legend-item"><div class="wm-dot yellow"></div> Bermasalah</div>
            <div class="peta-legend-item"><div class="wm-dot green"></div> Lancar</div>
            <div class="peta-legend-item"><div class="wm-dot red"></div> Mati</div>
        </div>
    </div>

    <div class="peta-stats-wrapper">
        <div class="peta-stats-container">
            <div class="peta-stats-grid">
                <div class="peta-stat-card">
                    <div class="peta-stat-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
                    </div>
                    <div class="peta-stat-info">
                        <span class="peta-stat-label">Access Point</span>
                        <span class="peta-stat-val">{{ $stats['ap_active'] ?? 0 }}/{{ $stats['ap_total'] ?? 0 }}</span>
                    </div>
                </div>
                <div class="peta-stat-card">
                    <div class="peta-stat-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div class="peta-stat-info">
                        <span class="peta-stat-label">Pengguna Aktif</span>
                        <span class="peta-stat-val">{{ number_format($stats['active_users'] ?? 0) }}</span>
                    </div>
                </div>
                <div class="peta-stat-card">
                    <div class="peta-stat-icon">
                        <span class="material-symbols-outlined" style="font-size: 22px;">bigtop_updates</span>
                    </div>
                    <div class="peta-stat-info">
                        <span class="peta-stat-label">Internet Status</span>
                        <span class="peta-stat-val" style="color: {{ ($stats['internet_status'] ?? 'Up') == 'Down' ? 'var(--danger)' : 'var(--black)' }}">{{ $stats['internet_status'] ?? 'Up' }}</span>
                    </div>
                </div>
                <div class="peta-stat-card">
                    <div class="peta-stat-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="peta-stat-info">
                        <span class="peta-stat-label">Latency Status</span>
                        <span class="peta-stat-val">{{ $stats['avg_latency'] ?? 0 }}ms</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section" style="padding-top: 40px;">
        <div class="container">
            <div class="peta-section-header">
                <span class="peta-section-hint">Status Bangunan</span>
                <h2 class="peta-section-title">Pantau Internet di Semua Gedung</h2>
                <p class="peta-section-sub">Lihat status koneksi, kecepatan, dan kendala jaringan secara langsung dari satu layar.</p>
            </div>

            <form method="GET" action="{{ url()->current() }}" class="peta-controls-row">
                <div class="peta-search-wrap">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="peta-search-input" placeholder="Cari gedung...">
                </div>
                <div class="peta-filter-pills">
                    <button type="submit" name="status" value="" class="peta-pill {{ !request('status') ? 'active' : '' }}">Semua</button>
                    <button type="submit" name="status" value="lancar" class="peta-pill {{ request('status') == 'lancar' ? 'active' : '' }}">Online</button>
                    <button type="submit" name="status" value="bermasalah" class="peta-pill {{ request('status') == 'bermasalah' ? 'active' : '' }}">Offline</button>
                </div>
            </form>

            <div class="peta-list-container">
                @forelse ($buildings as $building)
                    @php
                        $statusStr = strtolower($building->status ?? 'lancar');
                        $dotClass = $statusStr === 'lancar' ? 'green' : ($statusStr === 'bermasalah' ? 'yellow' : 'red');
                        $badgeClass = $statusStr === 'lancar' ? 'badge-outline-green' : 'badge-outline-red';
                    @endphp
                    <div class="peta-list-item">
                        <div class="peta-list-left">
                            <div class="wm-dot {{ $dotClass }}" style="margin-top: 8px;"></div>
                            <div>
                                <div class="peta-list-title-row">
                                    <span class="peta-list-title">{{ $building->nama_bangunan ?? $building->name }}</span>
                                    <span class="{{ $badgeClass }}"><span class="wm-dot {{ $dotClass }}" style="display:inline-block; margin-right:4px;"></span> {{ ucfirst($statusStr) }}</span>
                                    <span class="peta-list-time">Update: {{ $building->updated_at?->format('H.i') ?? '-' }}</span>
                                </div>
                                <div class="peta-list-sub" title="{{ $building->device_names }}">
                                    Perangkat: {{ $building->device_names }}
                                </div>
                            </div>
                        </div>
                        <div class="peta-list-right">
                            <div class="peta-prog-row">
                                <span class="peta-prog-label">Latency</span>
                                <div class="peta-prog-bg"><div class="peta-prog-fill" style="width: {{ min(($building->latency ?? 0), 100) }}%; background: var(--dash-navy);"></div></div>
                                <span class="peta-prog-val">{{ $building->latency ?? 0 }} ms</span>
                            </div>
                            <div class="peta-prog-row">
                                <span class="peta-prog-label">Download</span>
                                <div class="peta-prog-bg"><div class="peta-prog-fill" style="width: {{ min(($building->download_speed ?? 0), 100) }}%; background: var(--blue-light);"></div></div>
                                <span class="peta-prog-val">{{ $building->download_speed ?? 0 }} Mbps</span>
                            </div>
                            <div class="peta-prog-row">
                                <span class="peta-prog-label">Upload</span>
                                <div class="peta-prog-bg"><div class="peta-prog-fill" style="width: {{ min(($building->upload_speed ?? 0), 100) }}%; background: #8b5cf6;"></div></div>
                                <span class="peta-prog-val">{{ $building->upload_speed ?? 0 }} Mbps</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 40px; color: var(--gray-400); font-family:'Inter';">Belum ada data gedung yang ditemukan.</div>
                @endforelse
            </div>

            <div class="peta-pagination-wrap">
                <div>Menampilkan {{ $buildings->firstItem() ?? 0 }}-{{ $buildings->lastItem() ?? 0 }} dari {{ $buildings->total() }} Gedung</div>
                <div class="table-pagination">
                    <button class="page-btn" {{ $buildings->onFirstPage() ? 'disabled' : '' }}
                        onclick="window.location='{{ $buildings->withQueryString()->previousPageUrl() }}'">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"/>
                        </svg>
                    </button>
                    <span class="page-info">{{ $buildings->currentPage() }} dari {{ $buildings->lastPage() }}</span>
                    <button class="page-btn" {{ !$buildings->hasMorePages() ? 'disabled' : '' }}
                        onclick="window.location='{{ $buildings->withQueryString()->nextPageUrl() }}'">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 0;">
        <div class="container">
            <div class="peta-section-header" style="margin-bottom: 24px;">
                <span class="peta-section-hint"> Statistik Jaringan Terpusat</span>
                <h2 class="peta-section-title">Analitik Penggunaan Data</h2>
                <p class="peta-section-sub">Tinjau ringkasan konsumsi bandwidth harian, mingguan, dan bulanan dalam satu platform.</p>
            </div>

            <form method="GET" action="{{ url()->current() }}" class="peta-filter-pills" style="margin-bottom: 24px;">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <button type="submit" name="period" value="today" class="peta-pill {{ request('period', 'today') == 'today' ? 'active' : '' }}">Hari ini</button>
                <button type="submit" name="period" value="7d" class="peta-pill {{ request('period') == '7d' ? 'active' : '' }}">7 Hari</button>
                <button type="submit" name="period" value="30d" class="peta-pill {{ request('period') == '30d' ? 'active' : '' }}">30 Hari</button>
            </form>

            <div style="position: relative; height: 250px; width: 100%; margin-bottom: 32px;">
                <canvas id="barChart"></canvas>
            </div>

            <div class="peta-summary-grid">
                <div class="peta-summary-card">
                    <div class="peta-sum-title">Total Download</div>
                    <div class="peta-sum-val" style="color: var(--blue-light);">{{ $summary['total_download'] ?? 0 }} Mbps</div>
                    <div class="peta-sum-sub">Semua lokasi hari ini</div>
                </div>
                <div class="peta-summary-card">
                    <div class="peta-sum-title">Total Upload</div>
                    <div class="peta-sum-val" style="color: #8b5cf6;">{{ $summary['total_upload'] ?? 0 }} Mbps</div>
                    <div class="peta-sum-sub">Semua lokasi hari ini</div>
                </div>
                <div class="peta-summary-card">
                    <div class="peta-sum-title">Lokasi Tertinggi</div>
                    <div class="peta-sum-val" style="color: var(--black);">{{ $summary['top_location'] ?? '-' }}</div>
                    <div class="peta-sum-sub">{{ $summary['top_speed'] ?? 0 }} Mbps Download</div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // ─── 1. KONFIGURASI LEAFLET MAP (DARK THEME) ───
        const map = L.map('peta-map', { zoomControl: false });

        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            maxZoom: 20
        }).addTo(map);

        function createCustomMarker(name, status) {
            let dotClass = status === 'lancar' ? 'green' : (status === 'bermasalah' ? 'yellow' : 'red');
            return L.divIcon({
                className: 'custom-leaflet-icon',
                html: `<div class="wm"><div class="wm-dot ${dotClass}"></div> ${name}</div>`,
                iconSize: [null, null],
                iconAnchor: [40, 15]
            });
        }

        const mapData = [
            @foreach($allBuildings as $b)
                @if($b->latitude && $b->longitude)
                {
                    name: "{{ $b->nama_bangunan ?? $b->name }}",
                    coords: [{{ $b->latitude }}, {{ $b->longitude }}],
                    status: "{{ strtolower($b->status ?? 'lancar') }}"
                },
                @endif
            @endforeach
        ];

        const markers = [];
        mapData.forEach(data => {
            const m = L.marker(data.coords, { icon: createCustomMarker(data.name, data.status) }).addTo(map);
            markers.push(m);
        });

        if (markers.length > 0) {
            const group = L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.25));
        } else {
            map.setView([-3.2956, 114.5847], 15);
        }

        // ─── 2. KONFIGURASI CHART.JS ───
        const ctx = document.getElementById('barChart').getContext('2d');
        const chartLabels       = {!! json_encode($chartBuildings->pluck('nama_bangunan')) !!};
        const chartDownloadData = {!! json_encode($chartBuildings->pluck('download_speed')) !!};
        const chartUploadData   = {!! json_encode($chartBuildings->pluck('upload_speed')) !!};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [
                    { label: 'Download', data: chartDownloadData, backgroundColor: '#3b82f6', borderRadius: 4 },
                    { label: 'Upload',   data: chartUploadData,   backgroundColor: '#8b5cf6', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true, font: { family: 'Inter' } } }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { family: 'Inter' } } },
                    y: { beginAtZero: true, max: 100, border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { stepSize: 25, font: { family: 'Inter' } } }
                }
            }
        });
    </script>
</body>
</html>