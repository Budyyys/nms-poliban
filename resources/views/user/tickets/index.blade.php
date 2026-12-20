<!DOCTYPE html>
<html lang="id">
<head>
    <x-turnstile::script />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NMS-Poliban - Laporan Masalah</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>
<body class="ru-page">
    @include('partials.navbar')
    <div class="page-banner">
        <div class="container banner-content">
            <h1 class="banner-title">Laporan Masalah</h1>
            <p class="banner-sub">Lapor gangguan jaringan dan pantau kondisi fisik bangunan secara instan</p>
        </div>
    </div>
    <div class="toast-container" id="toastContainer"></div>
    @guest
        <section class="section">
            <div class="container">
                
                <div style="max-width: 480px; margin: 0 auto; text-align: center; padding: 60px 20px;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 16px; color: var(--danger, #e53e3e);">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <h3 style="font-weight: 700; margin-bottom: 8px;">Akses Ditolak</h3>
                    <p style="color: var(--text-muted, #6b7280); margin-bottom: 20px;">
                        Anda harus login terlebih dahulu untuk membuat atau melihat laporan gangguan.
                    </p>
                    <a href="{{ route('login') }}" class="btn-submit" style="display: inline-block; text-decoration: none; padding: 10px 24px;">
                        Login Sekarang
                    </a>
                </div>
            </div>
        </section>
    @endguest

    
    @auth
    @if(auth()->user()->role === 'user')
        <section class="section" style="padding-bottom: 20px;">
            <div class="container">
                <div class="section-header">
                    <span class="section-hint">Buat Laporan Baru</span>
                    <h2 class="section-title">Laporkan Gangguan</h2>
                    <p class="section-sub">Isi formulir berikut untuk melaporkan gangguan jaringan yang Anda alami</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 16px; list-style: disc;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('user.tickets.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
                    @csrf
                    <div>
                        <div class="form-group">
                            <label class="form-label">Jenis Laporan <span style="color: var(--danger, #e53e3e);">*</span></label>
                            <select name="jenis_laporan" id="jenisLaporanSelect" class="form-control" required>
                                <option value="" disabled selected>Pilih jenis laporan</option>
                                <option value="jaringan" {{ old('jenis_laporan') == 'jaringan' ? 'selected' : '' }}>Jaringan</option>
                                <option value="kondisi_fisik_bangunan" {{ old('jenis_laporan') == 'kondisi_fisik_bangunan' ? 'selected' : '' }}>Kondisi Fisik Bangunan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Lokasi Bangunan <span style="color: var(--danger, #e53e3e);">*</span></label>
                            <select name="building_id" id="buildingSelect" class="form-control" required>
                                <option value="" disabled selected>Pilih lokasi bangunan</option>
                                @php
                                    $buildingsBermasalah = $buildings->where('derived_status', 'bermasalah');
                                    $buildingsMati = $buildings->where('derived_status', 'mati');
                                @endphp
                                @if($buildingsBermasalah->count())
                                        @foreach ($buildingsBermasalah as $building)
                                            <option value="{{ $building->id }}" {{ old('building_id') == $building->id ? 'selected' : '' }}>
                                                {{ $building->nama_bangunan }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if($buildingsMati->count())
                                        @foreach ($buildingsMati as $building)
                                            <option value="{{ $building->id }}" {{ old('building_id') == $building->id ? 'selected' : '' }}>
                                                {{ $building->nama_bangunan }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if($buildings->isEmpty())
                                    <option value="" disabled>Tidak ada bangunan bermasalah saat ini</option>
                                @endif
                            </select>
                        </div>
                            <div class="form-group">
                                <label class="form-label">Perangkat <span style="color: var(--danger, #e53e3e);">*</span></label>
                                <select name="device_id" id="deviceSelect" class="form-control" required disabled>
                                    <option value="" disabled selected>Pilih gedung terlebih dahulu</option>
                                </select>
                            </div>
                            <script id="devicesByBuildingData" type="application/json">
                                {!! $devices->groupBy('building_id')->map(function ($group) {
                                    return $group->map(fn($d) => ['id' => $d->id, 'name' => $d->nama_device]);
                                })->toJson() !!}
                            </script>
                        <div class="form-group">
                            <label class="form-label">Foto Kondisi / Bukti</label>
                            <div class="upload-area" id="uploadArea">
                                <input type="file" name="attachment" id="attachmentInput" accept=".jpg,.jpeg,.png">
                                <svg class="upload-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                <div class="upload-text">Klik atau seret foto ke sini</div>
                                <div class="upload-hint">JPG, PNG - maks 2MB</div>
                                <div class="upload-filename" id="uploadFilename"></div>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column;">
                        <div class="form-group">
                            <label class="form-label">Lokasi Spesifik <span style="color: var(--danger, #e53e3e);">*</span></label>
                            <input type="text" name="location" class="form-control" placeholder="Masukkan lokasi lengkap (Contoh: Lab Komputer Lt. 2)" value="{{ old('location') }}" required>
                        </div>
                        <div class="form-group" style="flex: 1; display: flex; flex-direction: column;">
                            <label class="form-label">Deskripsi Masalah <span style="color: var(--danger, #e53e3e);">*</span></label>
                            <textarea name="description" class="form-control" style="flex: 1;" placeholder="Jelaskan secara detail gangguan yang anda alami" required>{{ old('description') }}</textarea>
                        </div>
                        <div style="text-align: right; margin-top: 16px;">
                            <x-turnstile::widget />
                            <button type="submit" class="btn-submit" style="width: auto;">Kirim Laporan</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-header" style="margin-bottom: 24px;">
                    <span class="section-hint">Riwayat Laporan</span>
                    <h2 class="section-title">Laporan Saya</h2>
                    <p class="section-sub">Pantau status laporan yang telah Anda kirimkan</p>
                </div>

                @php $currentStatus = $statusFilter ?? ''; @endphp
                <div class="controls-row">
                    <input type="text" class="search-box" id="issueSearchInput" value="{{ $search ?? '' }}" placeholder="Cari bangunan, perangkat, admin, atau teknisi... (tekan Enter)" onkeydown="handleSearchKeydown(event)">
                    <div class="filter-pills ticket-tabs">
                        <button type="button" class="ticket-tab {{ $currentStatus === '' ? 'active' : '' }}" data-status="" onclick="filterByStatus(this, '')">Semua</button>
                        <button type="button" class="ticket-tab {{ $currentStatus === 'open,assigned' ? 'active' : '' }}" data-status="open,assigned" onclick="filterByStatus(this, 'open,assigned')">Menunggu</button>
                        <button type="button" class="ticket-tab {{ $currentStatus === 'in_progress' ? 'active' : '' }}" data-status="in_progress" onclick="filterByStatus(this, 'in_progress')">Perbaikan</button>
                        <button type="button" class="ticket-tab {{ $currentStatus === 'waiting_approval' ? 'active' : '' }}" data-status="waiting_approval" onclick="filterByStatus(this, 'waiting_approval')">Ditinjau</button>
                        <button type="button" class="ticket-tab {{ $currentStatus === 'closed' ? 'active' : '' }}" data-status="closed" onclick="filterByStatus(this, 'closed')">Selesai</button>
                    </div>
                </div>

                <div class="issue-modal" id="issueDetailModal" style="display:none;">
                    <div class="issue-modal-content">
                        <button type="button" class="issue-modal-close" onclick="closeIssueDetailModal()">&times;</button>
                        <div id="issueDetailBody">
                            <p>Memuat...</p>
                        </div>
                    </div>
                </div>

                <div class="list-container" id="issueList">
                    @forelse ($tickets as $ticket)
                        @php
                            $statusMap = [
                                'open'             => ['text' => 'Baru',       'badge' => 'badge-baru',    'step' => 1, 'label' => 'Menunggu Tindakan',  'filterGroup' => 'baru'],
                                'assigned'         => ['text' => 'Ditugaskan', 'badge' => 'badge-baru',    'step' => 2, 'label' => 'Menunggu Tindakan',  'filterGroup' => 'baru'],
                                'in_progress'      => ['text' => 'Proses',     'badge' => 'badge-proses',  'step' => 3, 'label' => 'Sedang Ditangani',   'filterGroup' => 'proses'],
                                'waiting_approval' => ['text' => 'Ditinjau', 'badge' => 'badge-ditinjau', 'step' => 4, 'label' => 'Sedang Ditangani', 'filterGroup' => 'proses'],
                                'closed'           => ['text' => 'Selesai',    'badge' => 'badge-selesai', 'step' => 5, 'label' => 'Selesai Ditangani',  'filterGroup' => 'selesai'],
                                'rejected'         => ['text' => 'Ditolak',    'badge' => 'badge-ditolak', 'step' => 5, 'label' => 'Ditolak',            'filterGroup' => 'ditolak'],
                            ];
                            $s = $statusMap[$ticket->status] ?? ['text' => ucfirst($ticket->status), 'badge' => 'badge-baru', 'step' => 0, 'label' => '', 'filterGroup' => $ticket->status];
                        @endphp
                        <div class="issue-card" data-status="{{ $ticket->status }}"
                            style="cursor: pointer;" onclick="openIssueDetailModal({{ $ticket->id }})">
                            <div class="issue-header">
                                <div class="issue-title-wrap">
                                    <div class="issue-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="1" y1="1" x2="23" y2="23"></line>
                                            <path d="M16.72 11.06A10.94 10.94 0 0 1 19 12.55"></path>
                                            <path d="M5 12.55a10.94 10.94 0 0 1 5.17-2.39"></path>
                                            <path d="M10.71 5.05A16 16 0 0 1 22.58 9"></path>
                                            <path d="M1.42 9a15.91 15.91 0 0 1 4.7-2.88"></path>
                                            <path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path>
                                            <line x1="12" y1="20" x2="12.01" y2="20"></line>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="issue-title">
                                            {{ $ticket->device->nama_device ?? 'Perangkat tidak diketahui' }}
                                        </div>
                                        <div class="issue-meta">
                                            <div class="meta-item">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                                {{ $ticket->building->nama_bangunan ?? '-' }} — {{ $ticket->location }}
                                            </div>
                                            <div class="meta-item">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                                {{ $ticket->created_at->translatedFormat('d F Y, H.i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="{{ $s['badge'] }}">{{ $s['text'] }}</div>
                            </div>

                            <div class="status-tracker status-{{ $ticket->status }}">
                                <div class="tracker-bars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <div class="tracker-segment {{ $i <= $s['step'] ? 'active' : '' }}"></div>
                                    @endfor
                                </div>
                                <div class="tracker-label">{{ $s['label'] }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state" id="issueEmptyState">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            <p>Belum ada laporan yang Anda kirimkan.</p>
                        </div>
                    @endforelse
                </div>

                <div class="peta-pagination-wrap">
                    <div>Menampilkan {{ $tickets->firstItem() ?? 0 }}-{{ $tickets->lastItem() ?? 0 }} dari {{ $tickets->total() }} laporan</div>
                    <div class="table-pagination">
                        <button class="page-btn" {{ $tickets->onFirstPage() ? 'disabled' : '' }}
                            onclick="window.location='{{ $tickets->withQueryString()->previousPageUrl() }}'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="15 18 9 12 15 6"/>
                            </svg>
                        </button>
                        <span class="page-info">{{ $tickets->currentPage() }} dari {{ $tickets->lastPage() }}</span>
                        <button class="page-btn" {{ !$tickets->hasMorePages() ? 'disabled' : '' }}
                            onclick="window.location='{{ $tickets->withQueryString()->nextPageUrl() }}'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 18 15 12 9 6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>
        @else
        <section class="section">
            <div class="container">
                <div style="max-width: 480px; margin: 0 auto; text-align: center; padding: 60px 20px;">
                    <div style="width: 72px; height: 72px; margin: 0 auto 20px; background: rgba(11, 31, 58, 0.06); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--dash-navy, #0b1f3a)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    </div>
                    <h3 style="font-weight: 700; margin-bottom: 8px; color: var(--dash-navy, #0b1f3a);">Halaman Tidak Tersedia</h3>
                    <p style="color: var(--text-muted, #6b7280); margin-bottom: 24px; line-height: 1.6;">
                        Anda tidak memiliki akses untuk menggunakan fitur ini.
                    </p>
                    <a href="{{ url('/') }}" class="btn-submit" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 10px 24px; background: var(--dash-navy, #0b1f3a);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </section>
        @endif
    @endauth

    @include('partials.footer')
    
    @auth
    <script>
        // ── Sistem toast (pakai class .toast-container / .toast dari style.css) ──
        function showToast(type, title, message, duration = 4000) {
            const container = document.getElementById('toastContainer');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;

            const iconSvg = type === 'success'
                ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>'
                : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';

            toast.innerHTML = `
                <div class="toast-icon">${iconSvg}</div>
                <div class="toast-content">
                    <span class="toast-title">${title}</span>
                    <span class="toast-message">${message}</span>
                </div>
                <button type="button" class="toast-close" aria-label="Tutup">&times;</button>
                <div class="toast-progress" style="animation-duration: ${duration}ms;"></div>
            `;

            container.appendChild(toast);

            requestAnimationFrame(() => toast.classList.add('show'));

            const remove = () => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 280);
            };

            toast.querySelector('.toast-close').addEventListener('click', remove);
            setTimeout(remove, duration);
        }

        @if (session('success'))
            showToast('success', 'Berhasil', @json(session('success')));
        @endif

        @if (session('error'))
            showToast('error', 'Anda sudah melewati batas harian', @json(session('error')));
        @endif
        // ── Preview & Validasi Foto Upload (JPG/PNG saja, maks 2MB)
        const attachmentInput = document.getElementById('attachmentInput');
        const uploadFilename = document.getElementById('uploadFilename');

        const ALLOWED_PHOTO_TYPES = ['image/jpeg', 'image/png'];
        const MAX_PHOTO_SIZE_MB = 2;
        const MAX_PHOTO_SIZE = MAX_PHOTO_SIZE_MB * 1024 * 1024;

        function formatFileSize(bytes) {
            if (bytes >= 1024 * 1024) {
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }
            return (bytes / 1024).toFixed(0) + ' KB';
        }

        if (attachmentInput) {
            attachmentInput.addEventListener('change', function () {
                if (!this.files || this.files.length === 0) {
                    uploadFilename.textContent = '';
                    return;
                }
                const file = this.files[0];

                if (!ALLOWED_PHOTO_TYPES.includes(file.type)) {
                    showToast('error', 'Format Tidak Didukung', 'Foto harus berupa file JPG atau PNG.');
                    this.value = '';
                    uploadFilename.textContent = '';
                    return;
                }

                if (file.size > MAX_PHOTO_SIZE) {
                    showToast('error', 'Melebihi Batas', `Foto berukuran ${formatFileSize(file.size)}, maksimal ${MAX_PHOTO_SIZE_MB} MB.`);
                    this.value = '';
                    uploadFilename.textContent = '';
                    return;
                }

                uploadFilename.textContent = file.name;
            });
        }

        // ── Filter status & pencarian dilakukan SERVER-SIDE lewat query string,
        //    supaya pagination mengikuti jumlah hasil filter, bukan semua data ──
        function goToFilteredUrl(statusGroup, search) {
            const url = new URL(window.location.href);

            if (statusGroup) {
                url.searchParams.set('status', statusGroup);
            } else {
                url.searchParams.delete('status');
            }

            if (search) {
                url.searchParams.set('search', search);
            } else {
                url.searchParams.delete('search');
            }

            // Reset ke halaman 1 setiap kali filter/pencarian berubah
            url.searchParams.delete('page');

            window.location.href = url.toString();
        }

        // ── Filter berdasarkan status tab ──
        function filterByStatus(btn, statusGroup) {
            const searchInput = document.getElementById('issueSearchInput');
            const currentSearch = searchInput ? searchInput.value.trim() : '';
            goToFilteredUrl(statusGroup, currentSearch);
        }

        // ── Pencarian: hanya dijalankan saat menekan tombol Enter ──
        function handleSearchKeydown(event) {
            if (event.key !== 'Enter') return;
            event.preventDefault();

            const activeTab = document.querySelector('.ticket-tab.active');
            const statusGroup = activeTab ? activeTab.dataset.status : '';
            goToFilteredUrl(statusGroup, event.target.value.trim());
        }

        // ── Isi Dropdown Device secara Dinamis Berdasarkan Gedung yang Dipilih ──
        const buildingSelect = document.getElementById('buildingSelect');
        const deviceSelect = document.getElementById('deviceSelect');
        const devicesByBuildingEl = document.getElementById('devicesByBuildingData');

        if (buildingSelect && deviceSelect && devicesByBuildingEl) {
            const devicesByBuilding = JSON.parse(devicesByBuildingEl.textContent);
            const oldDeviceId = "{{ old('device_id') }}";

            function populateDeviceOptions() {
                const selectedBuilding = buildingSelect.value;
                deviceSelect.innerHTML = '';

                if (!selectedBuilding) {
                    deviceSelect.disabled = true;
                    const opt = document.createElement('option');
                    opt.value = '';
                    opt.disabled = true;
                    opt.selected = true;
                    opt.textContent = 'Pilih gedung terlebih dahulu';
                    deviceSelect.appendChild(opt);
                    return;
                }

                const devices = devicesByBuilding[selectedBuilding] || [];

                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.disabled = true;
                placeholder.selected = true;
                placeholder.textContent = devices.length ? 'Pilih Perangkat' : 'Tidak ada perangkat mati di gedung ini';
                deviceSelect.appendChild(placeholder);

                devices.forEach(device => {
                    const opt = document.createElement('option');
                    opt.value = device.id;
                    opt.textContent = device.name;
                    if (String(device.id) === oldDeviceId) opt.selected = true;
                    deviceSelect.appendChild(opt);
                });

                deviceSelect.disabled = devices.length === 0;
            }

            buildingSelect.addEventListener('change', populateDeviceOptions);

            // Jalankan sekali saat load, untuk kasus old('building_id') sudah terisi (validasi gagal sebelumnya)
            populateDeviceOptions();
        }

        function toggleIssueEmptyState(visibleCount) {
            let emptyState = document.getElementById('issueEmptyState');
            if (visibleCount === 0) {
                if (!emptyState) {
                    emptyState = document.createElement('div');
                    emptyState.className = 'empty-state';
                    emptyState.id = 'issueEmptyState';
                    emptyState.innerHTML = '<p>Tidak ada laporan yang cocok.</p>';
                    document.getElementById('issueList').appendChild(emptyState);
                }
                emptyState.style.display = '';
            } else if (emptyState) {
                emptyState.style.display = 'none';
            }
        }

        function openIssueDetailModal(ticketId) {
            const modal = document.getElementById('issueDetailModal');
            const body = document.getElementById('issueDetailBody');

            body.innerHTML = '<p>Memuat...</p>';
            modal.style.display = 'flex';

            fetch(`/laporan/${ticketId}`, {
                headers: { 'Accept': 'application/json' }
            })
                .then(response => {
                    if (!response.ok) throw new Error('Gagal memuat detail laporan');
                    return response.json();
                })
                .then(data => {
                    body.innerHTML = renderIssueDetail(data);
                })
                .catch(error => {
                    body.innerHTML = `<p>${error.message}</p>`;
                });
        }

        function closeIssueDetailModal() {
            document.getElementById('issueDetailModal').style.display = 'none';
        }

        const statusLabelMap = {
            'open':             'Baru',
            'assigned':         'Ditugaskan',
            'in_progress':      'Proses',
            'waiting_approval': 'Ditinjau',
            'closed':           'Selesai',
            'rejected':         'Ditolak',
        };

        function getStatusLabel(status) {
            return statusLabelMap[status] ?? (status ? status.charAt(0).toUpperCase() + status.slice(1) : '-');
        }

        const historyActionMap = {
            'open':               'Laporan Dibuat',
            'assigned':           'Teknisi Ditugaskan',
            'reassigned':         'Teknisi Ditugaskan/Diganti',
            'Perbaikan Dimulai':  'Perbaikan Dimulai',
            'Pekerjaan Selesai':  'Pekerjaan Selesai',
            'approved':           'Disetujui Admin',
            'rejected':           'Ditolak Admin',
            'closed':             'Tiket Ditutup',
        };

        function getHistoryLabel(action) {
            return historyActionMap[action] ?? action;
        }

        const historyNotesMap = {
            'open':               'Laporan dikirim.',
            'assigned':           'Ditugaskan oleh admin.',
            'reassigned':         'Ditugaskan oleh admin.',
            'Perbaikan Dimulai':  'Teknisi mulai bekerja.',
            'Pekerjaan Selesai':  'Menunggu persetujuan admin.',
            'approved':           'Disetujui admin.',
            'rejected':           'Ditolak admin.',
            'closed':             'Tiket ditutup.',
        };

        function getHistoryNotes(h) {
            return historyNotesMap[h.action] ?? h.notes;
        }

        // Format timestamp riwayat jadi "2 Juli 2026, 06.43" (samakan gaya dengan tanggal di kartu)
        function formatHistoryDate(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            if (isNaN(date)) return dateStr;

            const formatted = new Intl.DateTimeFormat('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
            }).format(date);

            // Intl 'id-ID' pakai pemisah "." untuk jam, samakan dengan format kartu
            return formatted.replace(/(\d+):(\d+)$/, '$1.$2');
        }

        // Action yang tidak perlu ditampilkan ke user publik (murni urusan internal admin/teknisi)
        const historyHiddenFromPublic = ['reassigned'];

        function renderIssueDetail(ticket) {
            let historyHtml = '<p>Belum ada riwayat.</p>';
            const visibleHistories = (ticket.histories || []).filter(
                h => !historyHiddenFromPublic.includes(h.action)
            );
            if (visibleHistories.length > 0) {
                historyHtml = '<ul class="issue-history-list">' +
                    visibleHistories.map(h => `
                        <li>
                            <strong>${getHistoryLabel(h.action)}</strong>
                            ${getHistoryNotes(h) ? `<div style="font-size:12px; color:var(--text-muted); margin: 2px 0;">${getHistoryNotes(h)}</div>` : ''}
                            <span>${formatHistoryDate(h.created_at)}</span>
                        </li>
                    `).join('') +
                    '</ul>';
            }

            // Path foto disimpan relatif (mis. "tickets/namafile.jpg"), perlu prefix /storage/
            const photoUrl = (path) => path ? `/storage/${path}` : null;

            // Foto laporan awal dari user
            const reportPhoto = photoUrl(ticket.attachment);

            // Foto dokumentasi pengerjaan teknisi (before/after)
            const workBefore = photoUrl(ticket.work?.before_photo);
            const workAfter = photoUrl(ticket.work?.after_photo);

            let photoHtml = '';
            if (reportPhoto || workBefore || workAfter) {
                photoHtml = `
                    <h4>Dokumentasi Foto</h4>
                    <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom: 8px;">
                        ${reportPhoto ? `
                            <div>
                                <div style="font-size:12px; color:var(--text-muted); margin-bottom:4px;">Foto Laporan Awal</div>
                                <img src="${reportPhoto}" width="160" style="border-radius:8px; display:block; object-fit:cover; aspect-ratio:1;">
                            </div>
                        ` : ''}
                        ${workBefore ? `
                            <div>
                                <div style="font-size:12px; color:var(--text-muted); margin-bottom:4px;">Sebelum Diperbaiki</div>
                                <img src="${workBefore}" width="160" style="border-radius:8px; display:block; object-fit:cover; aspect-ratio:1;">
                            </div>
                        ` : ''}
                        ${workAfter ? `
                            <div>
                                <div style="font-size:12px; color:var(--text-muted); margin-bottom:4px;">Sesudah Diperbaiki</div>
                                <img src="${workAfter}" width="160" style="border-radius:8px; display:block; object-fit:cover; aspect-ratio:1;">
                            </div>
                        ` : ''}
                    </div>
                `;
            }

            return `
                <h3>${ticket.ticket_number}</h3>
                <p>${ticket.description}</p>
                <p><strong>Lokasi:</strong> ${ticket.location} - ${ticket.building?.nama_bangunan ?? ''}</p>
                <p><strong>Perangkat:</strong> ${ticket.device?.nama_device ?? '-'}</p>
                <p><strong>Status:</strong> ${getStatusLabel(ticket.status)}</p>
                <p><strong>Teknisi:</strong> ${ticket.assignment?.technician?.name ?? 'Belum ditugaskan'}</p>
                <p><strong>Admin:</strong> ${ticket.assignment?.admin?.name ?? '-'}</p>
                ${ticket.work?.work_description ? `<p><strong>Catatan Pengerjaan:</strong> ${ticket.work.work_description}</p>` : ''}
                ${photoHtml}
                <h4>Riwayat</h4>
                ${historyHtml}
            `;
        }
    </script>
    @endauth
</body>
</html>