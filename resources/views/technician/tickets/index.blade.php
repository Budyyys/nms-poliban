<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tiket - Teknisi NMS-Poliban</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="app">
        @include('partials.sidebar')
        <div class="main">
            @include('partials.topbar', ['title' => 'Daftar Tiket'])
            <div class="content" style="background: var(--white); min-height: 100%;">

                {{-- Flash session dipindahkan menjadi toast, lihat toast-container di bawah --}}
                @if (session('success'))
                    <div id="flashSuccess" data-toast-message="{{ session('success') }}" style="display:none;"></div>
                @endif
                @if (session('error'))
                    <div id="flashError" data-toast-message="{{ session('error') }}" style="display:none;"></div>
                @endif

                <div class="tk-stats-grid tk-stats-scroll" style="margin-bottom: 10px;">
                    <div class="tk-stat-card">
                        <div class="tk-stat-header">
                            <div class="tk-stat-icon tk-icon-blue">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                            </div>
                            Total Tiket
                        </div>
                        <div class="tk-stat-value">{{ str_pad($stats['total'] ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="tk-stat-card">
                        <div class="tk-stat-header">
                            <div class="tk-stat-icon tk-icon-yellow">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            </div>
                            Menunggu
                        </div>
                        <div class="tk-stat-value">{{ str_pad($stats['waiting'] ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="tk-stat-card">
                        <div class="tk-stat-header">
                            <div class="tk-stat-icon tk-icon-purple">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                            </div>
                            Perbaikan
                        </div>
                        <div class="tk-stat-value">{{ str_pad($stats['in_progress'] ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="tk-stat-card">
                    <div class="tk-stat-header">
                        <div class="tk-stat-icon tk-icon-orange">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"></path><rect x="9" y="3" width="6" height="4" rx="1" ry="1"></rect><path d="m9 14 2 2 4-4"></path></svg>
                        </div>
                            Ditinjau
                        </div>
                        <div class="tk-stat-value">{{ str_pad($stats['waiting_approval'] ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="tk-stat-card">
                        <div class="tk-stat-header">
                            <div class="tk-stat-icon tk-icon-green">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            </div>
                            Selesai
                        </div>
                        <div class="tk-stat-value">{{ str_pad($stats['closed'] ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>

                <div class="ticket-controls">
                    <div class="ticket-tabs">
                        <button type="button" class="ticket-tab active" data-status="" onclick="filterByStatus(this, '')">Semua</button>
                        <button type="button" class="ticket-tab" data-status="open,assigned" onclick="filterByStatus(this, 'open,assigned')">Menunggu</button>
                        <button type="button" class="ticket-tab" data-status="in_progress" onclick="filterByStatus(this, 'in_progress')">Perbaikan</button>
                        <button type="button" class="ticket-tab" data-status="waiting_approval" onclick="filterByStatus(this, 'waiting_approval')">Ditinjau</button>
                        <button type="button" class="ticket-tab" data-status="closed" onclick="filterByStatus(this, 'closed')">Selesai</button>
                    </div>
                    <div class="ticket-actions">
                        <div class="search-container">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" class="search-input-pill" id="ticketSearchInput" placeholder="Cari tiket..." oninput="searchTickets(this.value)">
                        </div>
                    </div>
                </div>

                @php
                    $ticketsWithPriority = $tickets->getCollection()->map(function ($ticket) {
                        $labels = [
                            3 => ['Prioritas', 'tk-priority-urgent'],
                            2 => ['Tinggi',    'tk-priority-high'],
                            1 => ['Sedang',    'tk-priority-medium'],
                            0 => ['Rendah',    'tk-priority-low'],
                        ];

                        [$priority, $priorityClass] = $labels[$ticket->priority_weight ?? 0] ?? $labels[0];

                        $daysLate = 0;
                        if ($ticket->assignment && $ticket->assignment->assigned_at) {
                            // Dihitung sejak laporan resmi jadi TIKET (di-assign ke teknisi),
                            // dibulatkan ke atas (ceil) per 24 jam.
                            $hoursElapsed = \Carbon\Carbon::parse($ticket->assignment->assigned_at)->diffInHours(now());
                            $daysElapsed  = (int) ceil($hoursElapsed / 24);
                            $daysLate     = max(0, $daysElapsed - 3);
                        }

                        $ticket->computed_priority = $priority;
                        $ticket->computed_priority_class = $priorityClass;
                        $ticket->computed_days_late = $daysLate;
                        return $ticket;
                    });
                @endphp

                <div class="ticket-list" id="ticketList">
                    @forelse ($ticketsWithPriority as $ticket)
                    <div class="ticket-card tk-item" data-status="{{ $ticket->status }}" data-search="{{ strtolower($ticket->description.' '.$ticket->location.' '.($ticket->building->nama_bangunan ?? '')) }}">
                        <div class="ticket-info">
                            <div class="ticket-title-row">
                                <h3 class="ticket-title">{{ $ticket->ticket_number }}</h3>

                                @if($ticket->computed_days_late > 0)
                                    <span class="ticket-late-badge">Telat {{ $ticket->computed_days_late }} hari</span>
                                @endif

                                @if(in_array($ticket->status, ['open', 'assigned']))
                                    <span class="ticket-status ts-menunggu">Menunggu</span>
                                @elseif($ticket->status === 'in_progress')
                                    <span class="ticket-status ts-perbaikan">Perbaikan</span>
                                @elseif($ticket->status === 'waiting_approval')
                                    <span class="ticket-status ts-ditinjau">Ditinjau</span>
                                @else
                                    <span class="ticket-status ts-selesai">Selesai</span>
                                @endif
                            </div>
                            <div class="ticket-meta">
                                <span class="ticket-badge {{ $ticket->computed_priority_class }}">{{ $ticket->computed_priority }}</span>
                                <span class="ticket-badge">{{ $ticket->building->nama_bangunan ?? 'Gedung -' }}</span>
                                <span class="ticket-badge">{{ $ticket->created_at->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>

                        <div class="ticket-actions-btn" style="display:flex; gap:12px; align-items:center;">
                            @if (in_array($ticket->status, ['open', 'assigned']))
                                <form action="{{ route('technician.tickets.start', $ticket->id) }}" method="POST" style="margin: 0;" class="ticket-start-form">
                                    @csrf
                                    <button type="button" class="btn-action-tech" onclick="openStartConfirmModal(this.closest('form'))">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                                        Mulai Perbaikan
                                    </button>
                                </form>
                            @elseif ($ticket->status === 'in_progress')
                                <button type="button" class="btn-action-tech btn-action-upload" onclick="openFinishModal({{ $ticket->id }})">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                    Upload Bukti
                                </button>
                                @if (!$ticket->replacementRequest)
                                <button type="button" class="btn-selengkapnya" onclick="openReplacementModal({{ $ticket->id }})">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"></polyline><polyline points="23 20 23 14 17 14"></polyline><path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"></path></svg>
                                    Ajukan Pergantian
                                </button>
                                @else
                                    @php
                                        $rr = $ticket->replacementRequest;
                                        $rrLabels = [
                                            'pending'   => 'Menunggu Persetujuan',
                                            'approved'  => 'Disetujui, Siap Diganti',
                                            'rejected'  => 'Pergantian Ditolak',
                                            'completed' => 'Perangkat Sudah Diganti',
                                        ];
                                        $rrClass = [
                                            'pending'   => 'ts-menunggu',
                                            'approved'  => 'ts-perbaikan',
                                            'rejected'  => 'ts-ditinjau',
                                            'completed' => 'ts-selesai',
                                        ];
                                    @endphp
                                    <span class="ticket-status {{ $rrClass[$rr->status] ?? '' }}">{{ $rrLabels[$rr->status] ?? $rr->status }}</span>

                                    @if ($rr->status === 'pending')
                                    <form action="{{ route('technician.replacement-requests.destroy', $rr->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Batalkan permohonan pergantian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-selengkapnya" style="color: var(--danger); border-color: #fecaca;">Batalkan</button>
                                    </form>
                                    @elseif ($rr->status === 'approved')
                                    <button type="button"
                                        class="btn-action-tech"
                                        onclick="openDeviceReplacementModal(
                                            {{ $rr->id }},
                                            {{ $ticket->id }},
                                            '{{ addslashes($ticket->device->nama_device ?? '-') }}',
                                            '{{ addslashes($ticket->device->hostname ?? '') }}',
                                            '{{ addslashes($ticket->device->ip_address ?? '') }}',
                                            '{{ addslashes($ticket->device->mac_address ?? '') }}',
                                            '{{ addslashes($ticket->device->interface ?? '') }}'
                                        )">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"></polyline><polyline points="23 20 23 14 17 14"></polyline><path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"></path></svg>
                                        Pergantian Perangkat
                                    </button>
                                    @endif
                                @endif
                            @endif

                            <button type="button" class="btn-selengkapnya" onclick="openDetailModal({{ $ticket->id }})">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                Selengkapnya
                            </button>
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 40px 0; color: var(--gray-400);" id="ticketEmptyState">
                        Tidak ada tiket yang ditugaskan ke Anda saat ini.
                    </div>
                    @endforelse
                </div>

                <div class="table-pagination" style="border-top: none; padding-right: 0;">
                    @if ($tickets->onFirstPage())
                        <button class="page-btn" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg></button>
                    @else
                        <a href="{{ $tickets->previousPageUrl() }}" class="page-btn"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg></a>
                    @endif

                    <span class="page-info">{{ $tickets->currentPage() }} dari {{ $tickets->lastPage() }}</span>

                    @if ($tickets->hasMorePages())
                        <a href="{{ $tickets->nextPageUrl() }}" class="page-btn"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></a>
                    @else
                        <button class="page-btn" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></button>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <div class="modal-overlay" id="ticketDetailModal">
        <div class="modal" style="max-width: 600px; padding: 0; overflow: hidden;">
            <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
                <h3 class="modal-title" style="font-size: 18px;">Detail Laporan Tiket</h3>
                <button class="modal-close" onclick="closeDetailModal()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div id="ticketDetailBody" style="padding: 24px; max-height: 65vh; overflow-y: auto;">
                <p style="text-align: center; color: var(--gray-400);">Memuat data tiket...</p>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="ticketFinishModal">
        <div class="modal" style="max-width: 450px;">
            <div class="modal-header" style="margin-bottom: 20px;">
                <h3 class="modal-title" style="font-size: 18px;">Upload Bukti Perbaikan</h3>
                <button class="modal-close" onclick="closeFinishModal()"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
            </div>
            <form id="ticketFinishForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-upload-group">
                    <label for="work_description">Catatan / Deskripsi Pekerjaan</label>
                    <textarea name="work_description" id="work_description" placeholder="Jelaskan perbaikan yang telah dilakukan..." required></textarea>
                </div>
                <div class="form-upload-group">
                    <label for="before_photo">Foto Kondisi Sebelum (Wajib)</label>
                    <input type="file" name="before_photo" id="before_photo" accept="camera/*,image/jpeg,image/png" required>
                    <small style="color: var(--gray-400); font-size: 12px;">Format JPG/PNG. Ambil dari kamera atau pilih dari galeri.</small>
                </div>
                <div class="form-upload-group">
                    <label for="after_photo">Foto Kondisi Sesudah (Wajib)</label>
                    <input type="file" name="after_photo" id="after_photo" accept="camera/*,image/jpeg,image/png" required>
                    <small style="color: var(--gray-400); font-size: 12px;">Format JPG/PNG. Ambil dari kamera atau pilih dari galeri.</small>
                </div>
                <button type="submit" class="btn-action-tech" style="width: 100%; justify-content: center; padding: 12px; margin-top: 8px;">
                    Kirim & Selesaikan Tiket
                </button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="ticketReplacementModal">
        <div class="modal" style="max-width: 450px;">
            <div class="modal-header" style="margin-bottom: 20px;">
                <h3 class="modal-title" style="font-size: 18px;">Ajukan Pergantian Perangkat</h3>
                <button class="modal-close" onclick="closeReplacementModal()"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
            </div>
            <form id="ticketReplacementForm" method="POST">
                @csrf
                <div class="form-upload-group">
                    <label for="reason_category">Kategori Alasan</label>
                    <select name="reason_category" id="reason_category" required>
                        <option value="">Pilih alasan...</option>
                        <option value="Rusak permanen">Rusak permanen</option>
                        <option value="Tidak terdeteksi jaringan">Tidak terdeteksi jaringan</option>
                        <option value="Umur alat habis">Umur alat habis</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-upload-group">
                    <label for="reason_detail">Catatan Tambahan</label>
                    <textarea name="reason_detail" id="reason_detail" placeholder="Jelaskan kondisi kerusakan perangkat..." required></textarea>
                </div>
                <input type="hidden" name="reason" id="reason_combined">
                <button type="submit" class="btn-action-tech" style="width: 100%; justify-content: center; padding: 12px; margin-top: 8px;">
                    Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>

    {{-- Modal: Pergantian Perangkat (setelah disetujui Kepala UPA) --}}
    <div class="modal-overlay" id="ticketDeviceReplacementModal">
        <div class="modal" style="max-width: 480px;">
            <div class="modal-header" style="margin-bottom: 20px;">
                <h3 class="modal-title" style="font-size: 18px;">Pergantian Perangkat</h3>
                <button class="modal-close" onclick="closeDeviceReplacementModal()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <form id="ticketDeviceReplacementForm" method="POST">
                @csrf

                <div style="background: var(--gray-50, #f8fafc); border-radius: 8px; padding: 12px 14px; margin-bottom: 16px; font-size: 13px; color: var(--gray-500); line-height: 1.6;">
                    <strong id="drOldDeviceName" style="color: var(--dash-navy, #0f172a); display:block; margin-bottom:4px;">-</strong>
                    Hostname lama: <span id="drOldHostname">-</span><br>
                    IP lama: <span id="drOldIp">-</span><br>
                    MAC lama: <span id="drOldMac">-</span><br>
                    Interface lama: <span id="drOldInterface">-</span>
                    <div style="margin-top:6px; font-size:11px; color: var(--gray-400);">Hostname &amp; IP baru diambil otomatis dari DHCP Lease MikroTik berdasarkan MAC Address baru.</div>
                </div>

                <div class="form-upload-group">
                    <label for="mac_address">MAC Address Baru</label>
                    <input type="text" name="mac_address" id="mac_address" placeholder="Contoh: AA:BB:CC:DD:EE:FF" required>
                </div>
                <div class="form-upload-group">
                    <label for="interface">Interface Baru</label>
                    <select name="interface" id="interface" required>
                        <option value="">Pilih interface...</option>
                        @foreach ($interfaces ?? [] as $iface)
                            <option value="{{ $iface }}">{{ $iface }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-action-tech" style="width: 100%; justify-content: center; padding: 12px; margin-top: 8px;">
                    Simpan Pergantian
                </button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="ticketReplacementConfirmModal">
        <div class="modal" style="max-width: 400px;">
            <div class="modal-header" style="margin-bottom: 12px; border: none; padding: 0;">
                <h3 class="modal-title" style="font-size: 17px;">Ajukan Pergantian Ini?</h3>
            </div>
            <p style="font-size: 14px; color: var(--gray-500); line-height: 1.6; margin-bottom: 20px;">
                Pengajuan akan dikirim ke Kepala UPA untuk ditinjau. Perangkat baru hanya bisa dipasang setelah pengajuan disetujui.
            </p>
            <div style="display:flex; gap:12px;">
                <button type="button" class="btn-selengkapnya" style="flex:1; justify-content:center;" onclick="closeReplacementConfirmModal()">Batalkan</button>
                <button type="button" class="btn-action-tech" style="flex:1; justify-content:center;" onclick="confirmReplacementSubmit()">Tetap Lanjutkan</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="ticketConfirmModal">
        <div class="modal" style="max-width: 400px;">
            <div class="modal-header" style="margin-bottom: 12px; border: none; padding: 0;">
                <h3 class="modal-title" style="font-size: 17px;">Selesaikan Tiket Ini?</h3>
            </div>
            <p style="font-size: 14px; color: var(--gray-500); line-height: 1.6; margin-bottom: 20px;">
                Pastikan catatan pekerjaan dan foto bukti sudah benar. Setelah dikirim, tiket akan berstatus <strong>Ditinjau</strong> oleh admin dan tidak dapat diubah kembali.
            </p>
            <div style="display:flex; gap:12px;">
                <button type="button" class="btn-selengkapnya" style="flex:1; justify-content:center;" onclick="closeConfirmModal()">Batalkan</button>
                <button type="button" class="btn-action-tech" style="flex:1; justify-content:center;" onclick="confirmFinishSubmit()">Tetap Lanjutkan</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="ticketStartConfirmModal">
        <div class="modal" style="max-width: 400px;">
            <div class="modal-header" style="margin-bottom: 12px; border: none; padding: 0;">
                <h3 class="modal-title" style="font-size: 17px;">Mulai Perbaikan Tiket Ini?</h3>
            </div>
            <p style="font-size: 14px; color: var(--gray-500); line-height: 1.6; margin-bottom: 20px;">
                Tiket akan berpindah ke status <strong>Perbaikan</strong> dan tercatat sebagai sedang Anda kerjakan.
            </p>
            <div style="display:flex; gap:12px;">
                <button type="button" class="btn-selengkapnya" style="flex:1; justify-content:center;" onclick="closeStartConfirmModal()">Batalkan</button>
                <button type="button" class="btn-action-tech" style="flex:1; justify-content:center;" onclick="confirmStartSubmit()">Tetap Lanjutkan</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="imagePreviewModal" style="display: none; z-index: 9999; background: rgba(11, 21, 38, 0.85); align-items: center; justify-content: center; backdrop-filter: blur(4px);">
        <div style="position: relative; max-width: 90%; max-height: 90%;">
            <button onclick="closeImageModal()" style="position: absolute; top: -40px; right: 0; background: none; border: none; color: var(--white); font-size: 36px; cursor: pointer; line-height: 1; transition: opacity 0.2s;">&times;</button>
            <img id="previewImageSrc" src="" alt="Pratinjau Besar" style="max-width: 100vw; max-height: 85vh; object-fit: contain; border-radius: 8px; box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
        </div>
    </div>

    {{-- Toast container --}}
    <div class="toast-container" id="toastContainer"></div>

<script>
    // ── Sidebar Toggle Mobile ──
    const sidebar   = document.querySelector('.sidebar');
    const overlay   = document.getElementById('sidebarOverlay');
    const hamburger = document.getElementById('hamburgerBtn');

    function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('show'); document.body.style.overflow = 'hidden'; }
    function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('show'); document.body.style.overflow = ''; }
    hamburger.addEventListener('click', () => { sidebar.classList.contains('open') ? closeSidebar() : openSidebar(); });
    overlay.addEventListener('click', closeSidebar);

    // ── Fix tinggi sidebar mobile (terkunci ke ukuran terkecil viewport) ──
    function setRealVh() {
    const vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--real-vh', `${vh}px`);
    }
    setRealVh();
    window.addEventListener('orientationchange', setRealVh);

    const STATUS_LABELS = {
        assigned:         'Menunggu',
        in_progress:      'Perbaikan',
        waiting_approval: 'Ditinjau',
        closed:           'Selesai'
    };
    function getStatusLabel(status) {
        return STATUS_LABELS[status] ?? status;
    }

    // ── Filter Tab & Pencarian
    function filterByStatus(btn, statusCsv) {
        document.querySelectorAll('.ticket-tab').forEach(tab => tab.classList.remove('active'));
        btn.classList.add('active');

        const statuses = statusCsv ? statusCsv.split(',') : [];
        const items = document.querySelectorAll('#ticketList .tk-item');
        let visibleCount = 0;

        items.forEach(item => {
            const matches = statuses.length === 0 || statuses.includes(item.dataset.status);
            item.style.display = matches ? '' : 'none';
            if (matches) visibleCount++;
        });
        toggleEmptyState(visibleCount);
    }

    function searchTickets(query) {
        const lowerQuery = query.trim().toLowerCase();
        const activeTab = document.querySelector('.ticket-tab.active');
        const statusCsv = activeTab ? activeTab.dataset.status : '';
        const statuses = statusCsv ? statusCsv.split(',') : [];
        const items = document.querySelectorAll('#ticketList .tk-item');
        let visibleCount = 0;

        items.forEach(item => {
            const matchesStatus = statuses.length === 0 || statuses.includes(item.dataset.status);
            const matchesSearch = lowerQuery === '' || item.dataset.search.includes(lowerQuery);
            const visible = matchesStatus && matchesSearch;
            item.style.display = visible ? '' : 'none';
            if (visible) visibleCount++;
        });
        toggleEmptyState(visibleCount);
    }

    function toggleEmptyState(visibleCount) {
        let emptyState = document.getElementById('ticketEmptyState');
        if (visibleCount === 0) {
            if (!emptyState) {
                emptyState = document.createElement('div');
                emptyState.id = 'ticketEmptyState';
                emptyState.style = 'text-align: center; padding: 40px 0; color: var(--gray-400);';
                emptyState.textContent = 'Tidak ada tiket yang cocok.';
                document.getElementById('ticketList').appendChild(emptyState);
            }
            emptyState.style.display = '';
        } else if (emptyState) {
            emptyState.style.display = 'none';
        }
    }

    // Modal Preview Gambar
    function openImageModal(imgSrc) {
        const modal = document.getElementById('imagePreviewModal');
        const img = document.getElementById('previewImageSrc');
        if (modal && img) { img.src = imgSrc; modal.style.display = 'flex'; }
    }
    function closeImageModal() {
        const modal = document.getElementById('imagePreviewModal');
        if (modal) { modal.style.display = 'none'; document.getElementById('previewImageSrc').src = ''; }
    }

    // Modal Detail Tiket
    function openDetailModal(ticketId) {
        const modal = document.getElementById('ticketDetailModal');
        const body = document.getElementById('ticketDetailBody');

        body.innerHTML = '<p style="text-align: center; color: var(--gray-400); padding: 40px 0;">Memuat data tiket...</p>';
        modal.classList.add('open'); 
        modal.style.display = 'flex';

        fetch(`/technician/tickets/${ticketId}`, { headers: { 'Accept': 'application/json' } })
            .then(response => {
                if (!response.ok) throw new Error('Gagal memuat detail tiket');
                return response.json();
            })
            .then(data => { body.innerHTML = renderTicketDetail(data); })
            .catch(error => { body.innerHTML = `<p style="color: var(--danger); text-align: center; padding: 20px;">${error.message}</p>`; });
    }

    function closeDetailModal() {
        document.getElementById('ticketDetailModal').style.display = 'none';
    }

    function renderTicketDetail(ticket) {
        let historyHtml = '<p style="font-size: 13px; color: var(--gray-500); padding-left: 14px;">Belum ada pergerakan riwayat.</p>';
        if (ticket.histories && ticket.histories.length > 0) {
            historyHtml = '<div class="timeline">' +
                ticket.histories.map(h => `
                <div class="timeline-item">
                    <div class="timeline-date">${h.created_at ?? ''}</div>
                    <div class="timeline-title">${(h.action || '').toUpperCase()}</div>
                    <div class="timeline-note">${h.notes ?? 'Tidak ada catatan'}</div>
                </div>`).join('') + '</div>';
        }

        // Pengaman URL Foto Publik
        let attachmentUrl = ticket.attachment;
        if (attachmentUrl && !attachmentUrl.startsWith('http') && !attachmentUrl.includes('storage')) {
            attachmentUrl = '/storage/' + attachmentUrl;
        }

        const imgKendalaHtml = attachmentUrl 
            ? `<div style="margin-top: 16px; border-top: 1px dashed var(--gray-200); padding-top: 16px;">
                 <span style="font-size: 11px; font-weight: 700; color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Bukti Laporan Awal (Publik)</span>
                 <img src="${attachmentUrl}" alt="Bukti Kendala" onclick="openImageModal('${attachmentUrl}')" style="width: 100%; border-radius: 8px; border: 1px solid var(--gray-200); cursor: zoom-in; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
               </div>` 
            : '';

        // Pengaman URL Foto Pengerjaan Teknisi
        let workHtml = '';
        if (ticket.work || ticket.before_photo || ticket.after_photo) {
            let bPhoto = ticket.work ? ticket.work.before_photo : ticket.before_photo;
            let aPhoto = ticket.work ? ticket.work.after_photo : ticket.after_photo;
            let wDesc  = ticket.work ? ticket.work.work_description : ticket.work_description;

            if (bPhoto && !bPhoto.startsWith('http') && !bPhoto.includes('storage')) bPhoto = '/storage/' + bPhoto;
            if (aPhoto && !aPhoto.startsWith('http') && !aPhoto.includes('storage')) aPhoto = '/storage/' + aPhoto;

            workHtml = `
                <div style="margin-top: 16px; border-top: 1px dashed var(--gray-200); padding-top: 16px;">
                    <span style="font-size: 11px; font-weight: 700; color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Hasil Pekerjaan Teknisi</span>
                    <p style="font-size: 14px; color: var(--gray-700); margin-bottom: 12px; line-height: 1.5;">
                        <strong>Catatan:</strong><br>${wDesc ?? 'Tidak ada catatan.'}
                    </p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        ${bPhoto ? `
                        <div>
                            <div style="font-size: 12px; font-weight: 600; text-align: center; margin-bottom: 6px; color: var(--dash-navy);">Sebelum</div>
                            <img src="${bPhoto}" alt="Sebelum" onclick="openImageModal('${bPhoto}')" style="width: 100%; border-radius: 8px; border: 1px solid var(--gray-200); aspect-ratio: 4/3; object-fit: cover; background: var(--white); cursor: zoom-in;">
                        </div>` : '<div><div style="font-size: 12px; text-align: center; color: var(--gray-400);">Tidak ada foto sebelum</div></div>'}
                        ${aPhoto ? `
                        <div>
                            <div style="font-size: 12px; font-weight: 600; text-align: center; margin-bottom: 6px; color: var(--dash-navy);">Sesudah</div>
                            <img src="${aPhoto}" alt="Sesudah" onclick="openImageModal('${aPhoto}')" style="width: 100%; border-radius: 8px; border: 1px solid var(--gray-200); aspect-ratio: 4/3; object-fit: cover; background: var(--white); cursor: zoom-in;">
                        </div>` : ''}
                    </div>
                </div>
            `;
        }

        return `
            <div class="detail-grid">
                <div class="detail-group"><span class="detail-label">Nomor Tiket</span><span class="detail-value">${ticket.ticket_number ?? '-'}</span></div>
                <div class="detail-group"><span class="detail-label">Status</span><span class="detail-value" style="color: var(--blue);">${getStatusLabel(ticket.status)}</span></div>
                <div class="detail-group"><span class="detail-label">Lokasi Detail</span><span class="detail-value">${ticket.location ?? '-'} (${ticket.building?.nama_bangunan ?? ticket.building ?? '-'})</span></div>
                <div class="detail-group"><span class="detail-label">Perangkat & Pelapor</span><span class="detail-value">${ticket.device?.nama_device ?? ticket.device ?? '-'} — <span style="font-weight: 500; color: var(--gray-500);">${ticket.user?.name ?? ticket.user ?? '-'}</span></span></div>
            </div>
            <div class="detail-heading"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg> Dokumentasi Masalah & Perbaikan</div>
            <div class="detail-desc">
                <p style="font-size: 14px; color: var(--black); line-height: 1.6; margin-bottom: 0;">${ticket.description}</p>
                ${imgKendalaHtml}
                ${workHtml}
            </div>
            <div class="detail-heading" style="margin-top: 32px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> Riwayat Perjalanan Tiket</div>
            ${historyHtml}
        `;
    }

    // Modal Upload Bukti Perbaikan
    const ticketFinishForm = document.getElementById('ticketFinishForm');

    function openFinishModal(ticketId) {
        const form = document.getElementById('ticketFinishForm');
        form.reset();
        form.action = `/technician/tickets/${ticketId}/finish`;
        document.getElementById('ticketFinishModal').style.display = 'flex';
    }
    function closeFinishModal() {
        document.getElementById('ticketFinishModal').style.display = 'none';
    }

    // ── Modal Ajukan Pergantian Perangkat
    const ticketReplacementForm = document.getElementById('ticketReplacementForm');

    function openReplacementModal(ticketId) {
        ticketReplacementForm.reset();
        ticketReplacementForm.action = `/technician/tickets/${ticketId}/replacement-request`;
        document.getElementById('ticketReplacementModal').style.display = 'flex';
    }
    function closeReplacementModal() {
        document.getElementById('ticketReplacementModal').style.display = 'none';
    }

    ticketReplacementForm.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!ticketReplacementForm.reportValidity()) return;
        document.getElementById('ticketReplacementConfirmModal').style.display = 'flex';
    });

    function closeReplacementConfirmModal() {
        document.getElementById('ticketReplacementConfirmModal').style.display = 'none';
    }

    function confirmReplacementSubmit() {
        const category = document.getElementById('reason_category').value;
        const detail = document.getElementById('reason_detail').value.trim();
        document.getElementById('reason_combined').value = detail ? `${category} - ${detail}` : category;

        closeReplacementConfirmModal();
        closeReplacementModal();
        ticketReplacementForm.submit();
    }

    // ── Modal Pergantian Perangkat (setelah disetujui Kepala UPA)
    const ticketDeviceReplacementForm = document.getElementById('ticketDeviceReplacementForm');

    function openDeviceReplacementModal(replacementRequestId, ticketId, deviceName, oldHostname, oldIp, oldMac, oldInterface) {
        ticketDeviceReplacementForm.reset();
        ticketDeviceReplacementForm.action = `/technician/replacement-requests/${replacementRequestId}/replace`;

        document.getElementById('drOldDeviceName').textContent = deviceName || '-';
        document.getElementById('drOldHostname').textContent = oldHostname || '-';
        document.getElementById('drOldIp').textContent = oldIp || '-';
        document.getElementById('drOldMac').textContent = oldMac || '-';
        document.getElementById('drOldInterface').textContent = oldInterface || '-';

        document.getElementById('ticketDeviceReplacementModal').style.display = 'flex';
    }
    function closeDeviceReplacementModal() {
        document.getElementById('ticketDeviceReplacementModal').style.display = 'none';
    }

    // ── Pop-up Konfirmasi Mulai Perbaikan
    let pendingStartForm = null;

    function openStartConfirmModal(form) {
        pendingStartForm = form;
        document.getElementById('ticketStartConfirmModal').style.display = 'flex';
    }
    function closeStartConfirmModal() {
        document.getElementById('ticketStartConfirmModal').style.display = 'none';
        pendingStartForm = null;
    }
    function confirmStartSubmit() {
        if (pendingStartForm) pendingStartForm.submit();
        closeStartConfirmModal();
    }

    // ── Pop-up Konfirmasi Selesaikan Tiket
    ticketFinishForm.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!ticketFinishForm.reportValidity()) return;
        document.getElementById('ticketConfirmModal').style.display = 'flex';
    });

    function closeConfirmModal() {
        document.getElementById('ticketConfirmModal').style.display = 'none';
    }

    function confirmFinishSubmit() {
        closeConfirmModal();
        closeFinishModal();
        ticketFinishForm.submit();
    }

    // ── Validasi & Toast Foto Bukti (JPG/PNG saja, maks 2MB) ──
    const ALLOWED_PHOTO_TYPES = ['image/jpeg', 'image/png'];
    const MAX_PHOTO_SIZE_MB   = 2;
    const MAX_PHOTO_SIZE      = MAX_PHOTO_SIZE_MB * 1024 * 1024; 

    function formatFileSize(bytes) {
        if (bytes >= 1024 * 1024) {
            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        }
        return (bytes / 1024).toFixed(0) + ' KB';
    }

    function validatePhotoInput(inputEl, label) {
        inputEl.addEventListener('change', function () {
            if (!this.files || this.files.length === 0) return;
            const file = this.files[0];

            // Validasi tipe file
            if (!ALLOWED_PHOTO_TYPES.includes(file.type)) {
                showToast('error', 'Format Tidak Didukung', `${label} harus berupa file JPG atau PNG.`);
                this.value = '';
                return;
            }

            // Validasi ukuran file
            if (file.size > MAX_PHOTO_SIZE) {
                showToast('error', 'Ukuran Terlalu Besar', `${label} berukuran ${formatFileSize(file.size)}, maksimal ${MAX_PHOTO_SIZE_MB} MB.`);
                this.value = '';
                return;
            }

            showToast('success', 'Foto Ditambahkan', `${label} (${formatFileSize(file.size)}) berhasil ditambahkan.`);
        });
    }

    validatePhotoInput(document.getElementById('before_photo'), 'Foto kondisi sebelum');
    validatePhotoInput(document.getElementById('after_photo'), 'Foto kondisi sesudah');

    // ── Toast Notification ──
    function showToast(type, title, message) {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;

        const icon = type === 'success'
            ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>'
            : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';

        toast.innerHTML = `
            <div class="toast-icon">${icon}</div>
            <div class="toast-content">
                <span class="toast-title">${title}</span>
                <span class="toast-message">${message}</span>
            </div>
            <button type="button" class="toast-close" onclick="this.parentElement.remove()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            <div class="toast-progress"></div>
        `;

        container.appendChild(toast);
        requestAnimationFrame(() => toast.classList.add('show'));

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }

    // ── Tampilkan Toast dari Berhasil Menyelesaikan Pekerjaan / Error
    document.addEventListener('DOMContentLoaded', () => {
        const flashSuccess = document.getElementById('flashSuccess');
        const flashError   = document.getElementById('flashError');
        if (flashSuccess) showToast('success', 'Berhasil', flashSuccess.dataset.toastMessage);
        if (flashError)   showToast('error', 'Gagal', flashError.dataset.toastMessage);
    });
</script>

</body>
</html>