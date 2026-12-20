<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>NMS-Poliban – Tinjauan Tiket</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
  <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>
  <body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="toast-container" id="toastContainer"></div>
    <div class="app">

      @include('partials.sidebar')

      <div class="main">
        @include('partials.topbar', ['title' => 'Tinjauan Tiket'])

        <div class="content" style="background: var(--white);">

            <div class="tk-stats-grid" style="margin-bottom: 16px;">
                <div class="tk-stat-card">
                    <div class="tk-stat-header">
                        <div class="tk-stat-icon tk-icon-blue">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                        </div>
                        Antrian tindakan
                    </div>
                    <div class="tk-stat-value">{{ str_pad($totalTiket, 2, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div class="tk-stat-card">
                    <div class="tk-stat-header">
                       <div class="tk-stat-icon tk-icon-orange">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"></path><rect x="9" y="3" width="6" height="4" rx="1" ry="1"></rect><path d="m9 14 2 2 4-4"></path></svg>
                        </div>
                        Perlu Persetujuan
                    </div>
                    <div class="tk-stat-value">{{ str_pad($totalPerluPersetujuan, 2, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div class="tk-stat-card">
                    <div class="tk-stat-header">
                       <div class="tk-stat-icon tk-icon-red">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                        </div>
                        Tiket terlambat
                    </div>
                    <div class="tk-stat-value">{{ str_pad($totalTerlambat, 2, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>

            <div class="ticket-controls">
                <div class="ticket-tabs">
                    <a href="{{ route('head-network.tickets.index', array_filter(['search' => request('search')])) }}"
                       class="ticket-tab {{ !request('status') || request('status') === 'semua' ? 'active' : '' }}">Semua</a>
                    <a href="{{ route('head-network.tickets.index', array_filter(['search' => request('search'), 'status' => 'ditinjau'])) }}"
                       class="ticket-tab {{ request('status') === 'ditinjau' ? 'active' : '' }}">Ditinjau</a>
                    <a href="{{ route('head-network.tickets.index', array_filter(['search' => request('search'), 'status' => 'terlambat'])) }}"
                       class="ticket-tab {{ request('status') === 'terlambat' ? 'active' : '' }}">Terlambat</a>
                </div>
                <form method="GET" action="{{ route('head-network.tickets.index') }}" class="search-container">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="search" class="search-input-pill" placeholder="Cari nomor tiket" value="{{ request('search') }}">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                </form>
            </div>

            <div class="ticket-list">
                @forelse ($tickets as $ticket)
                <div class="ticket-card">
                    <div class="ticket-info">
                        <div class="ticket-title-row">
                            <h3 class="ticket-title">{{ $ticket->ticket_number }}</h3>

                            @if($ticket->is_overdue)
                                <span class="ticket-status" style="background:#fcebeb;color:#a32d2d;">Lewat Estimasi</span>
                            @elseif($ticket->status === 'waiting_approval')
                                <span class="ticket-status ts-ditinjau">Ditinjau</span>
                            @else
                                <span class="ticket-status" style="background:var(--gray-100, #f1f1f1);color:var(--gray-500);">
                                    {{ $ticket->status === 'assigned' ? 'Ditugaskan' : 'Perbaikan' }}
                                </span>
                            @endif
                        </div>
                        <div class="ticket-meta">
                            <span class="ticket-badge">{{ $ticket->device->nama_device ?? 'Device -' }}</span>
                            <span class="ticket-badge">{{ $ticket->building->nama_bangunan ?? 'Gedung -' }}</span>
                            <span class="ticket-badge">{{ $ticket->created_at->translatedFormat('d F Y') }}</span>
                            @if($ticket->is_overdue)
                                <span class="ticket-badge" style="background:#fcebeb;color:#a32d2d;">
                                    lewat {{ $ticket->overdue }} hari
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="ticket-actions-btn">
                        @if($ticket->is_overdue)
                            @if($ticket->escalation)
                                <span style="font-size:13px;color:var(--gray-500);align-self:center;">Sudah dieskalasi</span>
                            @else
                                <button type="button" class="btn-selengkapnya btn-eskalasi-outside" onclick="openEskalasiModal({{ $ticket->id }})">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                    Buat Eskalasi
                                </button>
                            @endif
                        @elseif($ticket->status === 'waiting_approval')
                            <button type="button" class="btn-selengkapnya btn-approve-outside" onclick="terimaHasil({{ $ticket->id }}, this)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                Terima Hasil
                            </button>
                            <button type="button" class="btn-selengkapnya btn-revisi-outside" onclick="openRevisiModal({{ $ticket->id }})">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>
                                Minta Revisi
                            </button>
                        @endif
                        <button type="button" class="btn-selengkapnya" onclick="openDetailModal({{ $ticket->id }})">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            Selengkapnya
                        </button>
                    </div>
                </div>
                @empty
                    <div style="text-align: center; padding: 40px 0; color: var(--gray-400);">
                        Tidak ada tiket saat ini.
                    </div>
                @endforelse
            </div>

            <div class="table-pagination" style="border-top: none; padding-right: 0;">
                @if ($tickets->onFirstPage())
                    <button class="page-btn" disabled>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                @else
                    <a href="{{ $tickets->previousPageUrl() }}" class="page-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    </a>
                @endif

                <span class="page-info">{{ $tickets->currentPage() }} dari {{ $tickets->lastPage() }}</span>

                @if ($tickets->hasMorePages())
                    <a href="{{ $tickets->nextPageUrl() }}" class="page-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                @else
                    <button class="page-btn" disabled>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                @endif
            </div>

            {{-- Modal Detail --}}
            <div class="modal-overlay" id="detailModal">
                <div class="modal" style="max-width: 600px; padding: 0; overflow: hidden;">
                    <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
                        <h3 class="modal-title" style="font-size: 18px;">Detail Tiket</h3>
                        <button class="modal-close" onclick="closeDetailModal()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>
                    <div id="detailModalBody" style="padding: 24px; max-height: 65vh; overflow-y: auto;">
                        <p style="text-align: center; color: var(--gray-400);">Memuat data tiket...</p>
                    </div>
                </div>
            </div>

            {{-- Modal Minta Revisi / Buat Eskalasi (satu komponen, dipakai bergantian) --}}
            <div class="modal-overlay" id="reasonModal">
                <div class="modal" style="max-width: 480px; padding: 0; overflow: hidden;">
                    <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
                        <h3 class="modal-title" id="reasonModalTitle" style="font-size: 18px;">Minta Revisi</h3>
                        <button class="modal-close" onclick="closeReasonModal()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>
                    <form id="reasonForm" onsubmit="submitReasonForm(event)">
                        <div style="padding: 24px;">
                            <div class="form-field">
                                <label class="form-label" id="reasonFieldLabel">Catatan Revisi</label>
                                <textarea name="reason_text" id="reasonText" class="form-select" style="height: 100px; resize: vertical;" required maxlength="500"></textarea>
                            </div>
                        </div>
                        <div style="padding: 16px 24px; border-top: 1px solid var(--gray-200); display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" class="tk-btn-outline" onclick="closeReasonModal()">Batal</button>
                            <button type="submit" class="tk-btn-primary" id="submitReasonBtn">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="modal-overlay" id="imagePreviewModal" style="display: none; z-index: 9999; background: rgba(11, 21, 38, 0.85); align-items: center; justify-content: center; backdrop-filter: blur(4px);">
                <div style="position: relative; max-width: 90%; max-height: 90%;">
                    <button onclick="closeImageModal()" style="position: absolute; top: -40px; right: 0; background: none; border: none; color: var(--white); font-size: 36px; cursor: pointer; line-height: 1;">&times;</button>
                    <img id="previewImageSrc" src="" alt="Pratinjau Besar" style="max-width: 100vw; max-height: 85vh; object-fit: contain; border-radius: 8px; box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // ── Route Map (di-generate dari Laravel route(), aman dari perubahan prefix) ──
    const routes = {
        ticketShow:       "{{ route('head-network.tickets.show', ':id') }}",
        ticketApprove:    "{{ route('head-network.tickets.approve', ':id') }}",
        ticketRevision:   "{{ route('head-network.tickets.revision', ':id') }}",
        escalationReport: "{{ route('head-network.escalations.report', ':id') }}",
    };

    function resolveRoute(template, id) {
        return template.replace(':id', id);
    }

    // ── Toast Notification ──────────────────────────────────────
    function showToast(type, title, message) {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;

        const iconSVG = type === 'success'
            ? `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`
            : `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`;

        toast.innerHTML = `
            <div class="toast-icon">${iconSVG}</div>
            <div class="toast-content">
              <span class="toast-title">${title}</span>
              <span class="toast-message">${message}</span>
            </div>
            <button type="button" class="toast-close">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <div class="toast-progress"></div>`;

        container.appendChild(toast);
        requestAnimationFrame(() => toast.classList.add('show'));

        const remove = () => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        };

        const timer = setTimeout(remove, 4000);
        toast.querySelector('.toast-close').addEventListener('click', () => { clearTimeout(timer); remove(); });
    }

    // Toast "sukses" perlu bertahan melewati location.reload(), jadi dititip di sessionStorage
    function queueToastAfterReload(type, title, message) {
        sessionStorage.setItem('pendingToast', JSON.stringify({ type, title, message }));
    }

    // Tampilkan toast tertunda (kalau ada) begitu halaman ini selesai dimuat ulang
    (function showPendingToastIfAny() {
        const raw = sessionStorage.getItem('pendingToast');
        if (!raw) return;
        sessionStorage.removeItem('pendingToast');
        try {
            const { type, title, message } = JSON.parse(raw);
            showToast(type, title, message);
        } catch (e) { /* abaikan kalau datanya rusak */ }
    })();

    // ── Helper: baca pesan error dari response JSON, fallback ke pesan default ──
    async function parseErrorMessage(response, fallbackMessage) {
        try {
            const data = await response.json();
            return data?.message || fallbackMessage;
        } catch (e) {
            return fallbackMessage;
        }
    }

    const sidebar   = document.querySelector('.sidebar');
    const overlay   = document.getElementById('sidebarOverlay');
    const hamburger = document.getElementById('hamburgerBtn');

    hamburger?.addEventListener('click', () => {
        sidebar.classList.contains('open')
            ? (sidebar.classList.remove('open'), overlay.classList.remove('show'))
            : (sidebar.classList.add('open'), overlay.classList.add('show'));
    });
    overlay?.addEventListener('click', () => { sidebar.classList.remove('open'); overlay.classList.remove('show'); });

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    const STATUS_LABELS = {
        waiting_approval: 'Ditinjau',
        assigned:         'Ditugaskan',
        in_progress:      'Perbaikan',
        closed:           'Selesai'
    };
    function getStatusLabel(status) { return STATUS_LABELS[status] ?? status; }

    const HISTORY_ACTION_LABELS = {
        open:              'Laporan Dibuat',
        assigned:          'Teknisi Ditugaskan',
        reassigned:        'Teknisi Ditugaskan/Diganti',
        revision:          'Dikembalikan untuk Revisi',
        approved:          'Disetujui Kepala Divisi',
        escalation:        'Laporan Eskalasi Dibuat',
        closed:            'Tiket Ditutup',
    };
    function getHistoryActionLabel(action) { return HISTORY_ACTION_LABELS[action] ?? action; }

    function formatHistoryDate(dateStr) {
        if (!dateStr) return '';
        const date = new Date(dateStr);
        if (isNaN(date)) return dateStr;
        const datePart = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }).format(date);
        const timePart = new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit' }).format(date).replace(':', '.');
        return `${datePart} pukul ${timePart}`;
    }

    // ---------- Modal Detail ----------
    function openDetailModal(ticketId) {
        const modal = document.getElementById('detailModal');
        const body  = document.getElementById('detailModalBody');
        body.innerHTML = '<p style="text-align:center;color:var(--gray-400);padding:40px 0;">Memuat data tiket...</p>';
        modal.classList.add('open');

        fetch(resolveRoute(routes.ticketShow, ticketId), { headers: { 'Accept': 'application/json' } })
            .then(async r => {
                if (!r.ok) throw new Error(await parseErrorMessage(r, 'Gagal memuat detail tiket'));
                return r.json();
            })
            .then(data => { body.innerHTML = renderTicketDetail(data); })
            .catch(err => {
                body.innerHTML = `<p style="color:var(--danger);text-align:center;padding:20px;">${err.message}</p>`;
                showToast('error', 'Gagal', err.message);
            });
    }
    function closeDetailModal() { document.getElementById('detailModal').classList.remove('open'); }

    function renderTicketDetail(ticket) {
        let historyHtml = '<p style="font-size:13px;color:var(--gray-500);padding-left:14px;">Belum ada pergerakan riwayat.</p>';
        if (ticket.histories?.length > 0) {
            historyHtml = '<div class="timeline">' + ticket.histories.map(h => `
                <div class="timeline-item">
                    <div class="timeline-title">${getHistoryActionLabel(h.action)}</div>
                    <div class="timeline-note">${h.notes ?? 'Tidak ada catatan'}</div>
                    <div class="timeline-date">${formatHistoryDate(h.created_at)}</div>
                </div>
            `).join('') + '</div>';
        }

        const workHtml = ticket.work_description
            ? `<div style="margin-top:16px;border-top:1px dashed var(--gray-200);padding-top:16px;">
                <span style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;">Hasil Pekerjaan Teknisi</span>
                <p style="font-size:14px;color:var(--gray-700);margin-top:8px;line-height:1.5;">${ticket.work_description}</p>
               </div>`
            : '';

        return `
            <div class="detail-grid">
                <div class="detail-group"><span class="detail-label">Nomor Tiket</span><span class="detail-value">${ticket.ticket_number ?? '-'}</span></div>
                <div class="detail-group"><span class="detail-label">Status</span><span class="detail-value" style="color:var(--blue);">${getStatusLabel(ticket.status)}</span></div>
                <div class="detail-group"><span class="detail-label">Lokasi</span><span class="detail-value">${ticket.location ?? '-'} (${ticket.building ?? '-'})</span></div>
                <div class="detail-group"><span class="detail-label">Perangkat & Pelapor</span><span class="detail-value">${ticket.device ?? '-'} — ${ticket.user ?? '-'}</span></div>
                <div class="detail-group"><span class="detail-label">Teknisi</span><span class="detail-value">${ticket.technician ?? 'Belum ditugaskan'}</span></div>
            </div>
            <div class="detail-heading">Deskripsi</div>
            <div class="detail-desc">
                <p style="font-size:14px;line-height:1.6;">${ticket.description}</p>
                ${workHtml}
            </div>
            <div class="detail-heading" style="margin-top:32px;">Riwayat Perjalanan Tiket</div>
            ${historyHtml}
        `;
    }

    // ---------- Terima Hasil ----------
    function terimaHasil(ticketId, btnEl) {
        const originalHtml = btnEl.innerHTML;
        btnEl.style.minWidth = btnEl.offsetWidth + 'px';
        btnEl.disabled = true;
        btnEl.innerHTML = '<span class="btn-spinner"></span>';

        fetch(resolveRoute(routes.ticketApprove, ticketId), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
            .then(async r => {
                if (!r.ok) throw new Error(await parseErrorMessage(r, 'Gagal menyetujui pekerjaan. Coba lagi.'));
                return r.json();
            })
            .then(() => {
                queueToastAfterReload('success', 'Berhasil', 'Pekerjaan teknisi telah disetujui.');
                location.reload();
            })
            .catch(err => {
                showToast('error', 'Gagal', err.message);
                btnEl.disabled = false; btnEl.innerHTML = originalHtml; btnEl.style.minWidth = '';
            });
    }

    // ---------- Modal alasan (Minta Revisi / Buat Eskalasi) ----------
    let reasonTarget = null; // { url, field }

    function openRevisiModal(ticketId) {
        reasonTarget = { url: resolveRoute(routes.ticketRevision, ticketId), field: 'notes' };
        document.getElementById('reasonModalTitle').textContent = 'Minta Revisi';
        document.getElementById('reasonFieldLabel').textContent = 'Catatan Revisi';
        document.getElementById('reasonText').value = '';
        document.getElementById('reasonModal').classList.add('open');
    }

    function openEskalasiModal(ticketId) {
        reasonTarget = { url: resolveRoute(routes.escalationReport, ticketId), field: 'reason' };
        document.getElementById('reasonModalTitle').textContent = 'Buat Laporan Eskalasi';
        document.getElementById('reasonFieldLabel').textContent = 'Alasan Eskalasi';
        document.getElementById('reasonText').value = '';
        document.getElementById('reasonModal').classList.add('open');
    }

    function closeReasonModal() {
        document.getElementById('reasonModal').classList.remove('open');
        reasonTarget = null;
    }

    function submitReasonForm(event) {
        event.preventDefault();
        if (!reasonTarget) return;

        const btn  = document.getElementById('submitReasonBtn');
        const text = document.getElementById('reasonText').value;
        btn.disabled = true;
        btn.textContent = 'Memproses...';

        const successMessage = reasonTarget.field === 'reason'
            ? 'Laporan eskalasi berhasil dibuat.'
            : 'Tiket dikembalikan ke teknisi untuk revisi.';

        fetch(reasonTarget.url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ [reasonTarget.field]: text })
        })
            .then(async r => {
                if (!r.ok) throw new Error(await parseErrorMessage(r, 'Gagal mengirim. Periksa catatan lalu coba lagi.'));
                return r.json();
            })
            .then(() => {
                closeReasonModal();
                queueToastAfterReload('success', 'Berhasil', successMessage);
                location.reload();
            })
            .catch(err => {
                showToast('error', 'Gagal', err.message);
                btn.disabled = false; btn.textContent = 'Kirim';
            });
    }

    // ---------- Preview gambar ----------
    function openImageModal(src) {
        document.getElementById('previewImageSrc').src = src;
        document.getElementById('imagePreviewModal').style.display = 'flex';
    }
    function closeImageModal() {
        document.getElementById('imagePreviewModal').style.display = 'none';
        document.getElementById('previewImageSrc').src = '';
    }
</script>
  </body>
</html>