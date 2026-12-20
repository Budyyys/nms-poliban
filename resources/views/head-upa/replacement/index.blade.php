<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>NMS-Poliban – Pergantian Perangkat & Eskalasi</title>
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
        @include('partials.topbar', ['title' => 'Permohonan'])

        <div class="content" style="background: var(--white);">

            {{-- ============================================================ --}}
            {{-- STATISTIK (permohonan + eskalasi tetap ditampilkan sebagai info) --}}
            {{-- ============================================================ --}}

            <div class="tk-stats-grid" style="margin-bottom: 16px;">
                <div class="tk-stat-card">
                    <div class="tk-stat-header">
                        <div class="tk-stat-icon tk-icon-orange">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </div>
                        Menunggu
                    </div>
                    <div class="tk-stat-value">{{ str_pad($totalMenunggu ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div class="tk-stat-card">
                    <div class="tk-stat-header">
                       <div class="tk-stat-icon tk-icon-green">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        </div>
                        Disetujui / Selesai
                    </div>
                    <div class="tk-stat-value">{{ str_pad($totalSelesai ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div class="tk-stat-card">
                    <div class="tk-stat-header">
                       <div class="tk-stat-icon tk-icon-red">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </div>
                        Ditolak
                    </div>
                    <div class="tk-stat-value">{{ str_pad($totalDitolak ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>

            {{-- Tabs & Search (filter status permohonan; eskalasi ikut tampil apa adanya di list gabungan) --}}
            <div class="ticket-controls">
                <div class="ticket-tabs">
                    <a href="{{ route('head-upa.replacement.index') }}"
                       class="ticket-tab {{ !request('status') ? 'active' : '' }}">Semua</a>
                    <a href="{{ route('head-upa.replacement.index', ['status' => 'pending']) }}"
                       class="ticket-tab {{ request('status') === 'pending' ? 'active' : '' }}">Menunggu</a>
                    <a href="{{ route('head-upa.replacement.index', ['status' => 'approved']) }}"
                       class="ticket-tab {{ request('status') === 'approved' ? 'active' : '' }}">Disetujui</a>
                    <a href="{{ route('head-upa.replacement.index', ['status' => 'rejected']) }}"
                       class="ticket-tab {{ request('status') === 'rejected' ? 'active' : '' }}">Ditolak</a>
                </div>
            </div>

            {{-- ============================================================ --}}
            {{-- LIST GABUNGAN: PERMOHONAN PERGANTIAN + ESKALASI TIKET          --}}
            {{--
                 Controller wajib mengirim $items sebagai SATU paginator hasil
                 gabungan replacement request + escalation, masing-masing item
                 punya atribut tambahan `type` = 'replacement' | 'escalation'.
                 Lihat contoh controller di bawah komentar penutup file ini.
            --}}
            {{-- ============================================================ --}}

            <div class="ticket-list">
                @forelse ($items as $item)
                <div class="ticket-card">
                    <div class="ticket-info">
                        <div class="ticket-title-row">
                            <h3 class="ticket-title">{{ $item->ticket->ticket_number ?? '-' }}</h3>

                            {{-- Badge tipe item --}}
                            @if($item->type === 'escalation')
                                <span class="ticket-status" style="background:#eef1fd;color:#3d4ea3;">Eskalasi</span>
                            @else
                                <span class="ticket-status" style="background:#eef1fd;color:#3d4ea3;">Pergantian</span>
                            @endif

                            {{-- Badge status --}}
                            @if($item->type === 'replacement')
                                @if($item->status === 'pending')
                                    <span class="ticket-status" style="background:#fdf3e0;color:#a3712d;">Menunggu</span>
                                @elseif($item->status === 'approved')
                                    <span class="ticket-status" style="background:#e5f6ec;color:#1e7d4f;">Disetujui</span>
                                @else
                                    <span class="ticket-status" style="background:#fcebeb;color:#a32d2d;">Ditolak</span>
                                @endif
                            @else
                                @if($item->status === 'sent')
                                    <span class="ticket-status" style="background:#fdf3e0;color:#a3712d;">Menunggu Ditinjau</span>
                                @elseif($item->status === 'reviewed')
                                    <span class="ticket-status" style="background:#e6f0fb;color:#2d5da3;">Sudah Ditinjau</span>
                                @else
                                    <span class="ticket-status" style="background:#e5f6ec;color:#1e7d4f;">Ditindaklanjuti</span>
                                @endif
                            @endif
                        </div>

                        <div class="ticket-meta">
                            <span class="ticket-badge">{{ $item->device->nama_device ?? $item->ticket->device->nama_device ?? 'Perangkat -' }}</span>
                            <span class="ticket-badge">{{ $item->device->building->nama_bangunan ?? $item->ticket->building->nama_bangunan ?? 'Gedung -' }}</span>

                            @if($item->type === 'replacement')
                                <span class="ticket-badge">Diajukan oleh {{ $item->requester->name ?? '-' }}</span>
                                <span class="ticket-badge">{{ $item->created_at?->translatedFormat('d F Y') ?? '-' }}</span>
                            @else
                                <span class="ticket-badge">Dilaporkan oleh {{ $item->reporter->name ?? '-' }}</span>
                                <span class="ticket-badge">Terlambat {{ $item->overdue_days ?? 0 }} hari</span>
                                <span class="ticket-badge">{{ $item->reported_at?->translatedFormat('d F Y') ?? '-' }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="ticket-actions-btn">
                        @if($item->type === 'replacement' && $item->status === 'pending')
                            <button type="button" class="btn-selengkapnya btn-approve-outside" onclick="approveRequest({{ $item->id }}, this)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                Setujui
                            </button>
                            <button type="button" class="btn-selengkapnya btn-revisi-outside" onclick="openRejectModal({{ $item->id }})">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                Tolak
                            </button>
                        @elseif($item->type === 'escalation' && $item->status === 'sent')
                            <button type="button" class="btn-selengkapnya btn-approve-outside" onclick="reviewEscalation({{ $item->id }}, this)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                Tandai Ditinjau
                            </button>
                        @elseif($item->type === 'escalation' && $item->status === 'reviewed')
                            <button type="button" class="btn-selengkapnya btn-approve-outside" onclick="openFollowUpModal({{ $item->id }})">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                Tindak Lanjuti
                            </button>
                        @endif

                        @if($item->type === 'escalation')
                            <button type="button" class="btn-selengkapnya" onclick="openEscalationDetail({{ $item->id }})">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                Selengkapnya
                            </button>
                        @else
                            <button type="button" class="btn-selengkapnya" onclick="openDetailModal({{ $item->id }})">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                Selengkapnya
                            </button>
                        @endif
                    </div>
                </div>
                @empty
                    <div style="text-align: center; padding: 40px 0; color: var(--gray-400);">
                        Tidak ada permohonan pergantian perangkat maupun eskalasi tiket saat ini.
                    </div>
                @endforelse
            </div>

            <div class="table-pagination" style="border-top: none; padding-right: 0;">
                @if ($items->onFirstPage())
                    <button class="page-btn" disabled>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                @else
                    <a href="{{ $items->previousPageUrl() }}" class="page-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    </a>
                @endif

                <span class="page-info">{{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>

                @if ($items->hasMorePages())
                    <a href="{{ $items->nextPageUrl() }}" class="page-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                @else
                    <button class="page-btn" disabled>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                @endif
            </div>

            {{-- ============================================================ --}}
            {{-- MODALS                                                        --}}
            {{-- ============================================================ --}}

            {{-- Modal Detail Permohonan --}}
            <div class="modal-overlay" id="detailModal">
                <div class="modal" style="max-width: 600px; padding: 0; overflow: hidden;">
                    <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
                        <h3 class="modal-title" style="font-size: 18px;">Detail Permohonan</h3>
                        <button class="modal-close" onclick="closeDetailModal()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>
                    <div id="detailModalBody" style="padding: 24px; max-height: 65vh; overflow-y: auto;">
                        <p style="text-align: center; color: var(--gray-400);">Memuat data permohonan...</p>
                    </div>
                </div>
            </div>

            {{-- Modal Tolak Permohonan --}}
            <div class="modal-overlay" id="reasonModal">
                <div class="modal" style="max-width: 480px; padding: 0; overflow: hidden;">
                    <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
                        <h3 class="modal-title" style="font-size: 18px;">Tolak Permohonan</h3>
                        <button class="modal-close" onclick="closeReasonModal()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>
                    <form id="reasonForm" onsubmit="submitRejectForm(event)">
                        <div style="padding: 24px;">
                            <div class="form-field">
                                <label class="form-label">Alasan Penolakan</label>
                                <textarea name="approval_notes" id="reasonText" class="form-select" style="height: 100px; resize: vertical;" required maxlength="1000"></textarea>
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

            {{-- Modal Detail Eskalasi --}}
            <div class="modal-overlay" id="escalationDetailModal">
                <div class="modal" style="max-width: 600px; padding: 0; overflow: hidden;">
                    <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
                        <h3 class="modal-title" style="font-size: 18px;">Detail Eskalasi</h3>
                        <button class="modal-close" onclick="closeEscalationDetail()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>
                    <div id="escalationDetailModalBody" style="padding: 24px; max-height: 65vh; overflow-y: auto;">
                        <p style="text-align: center; color: var(--gray-400);">Memuat data eskalasi...</p>
                    </div>
                </div>
            </div>

            {{-- Modal Tindak Lanjuti Eskalasi --}}
            <div class="modal-overlay" id="followUpModal">
                <div class="modal" style="max-width: 480px; padding: 0; overflow: hidden;">
                    <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
                        <h3 class="modal-title" style="font-size: 18px;">Tindak Lanjuti Eskalasi</h3>
                        <button class="modal-close" onclick="closeFollowUpModal()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>
                    <form id="followUpForm" onsubmit="submitFollowUpForm(event)">
                        <div style="padding: 24px;">
                            <div class="form-field">
                                <label class="form-label">Catatan Tindak Lanjut</label>
                                <textarea name="followup_notes" id="followUpText" class="form-select" style="height: 100px; resize: vertical;" required maxlength="1000" placeholder="Mis. teknisi dialihkan, tiket diprioritaskan, dsb."></textarea>
                            </div>
                        </div>
                        <div style="padding: 16px 24px; border-top: 1px solid var(--gray-200); display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" class="tk-btn-outline" onclick="closeFollowUpModal()">Batal</button>
                            <button type="submit" class="tk-btn-primary" id="submitFollowUpBtn">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // ── Route Map ──
    const routes = {
        requestShow:        "{{ route('head-upa.replacement.show', ':id') }}",
        requestApprove:     "{{ route('head-upa.replacement.approve', ':id') }}",
        requestReject:      "{{ route('head-upa.replacement.reject', ':id') }}",
        escalationShow:     "{{ route('head-upa.escalations.show', ':id') }}",
        escalationReview:   "{{ route('head-upa.escalations.review', ':id') }}",
        escalationFollowUp: "{{ route('head-upa.escalations.follow-up', ':id') }}",
    };
    function resolveRoute(template, id) { return template.replace(':id', id); }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    // ── Toast (dipakai bersama) ──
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
        const remove = () => { toast.classList.remove('show'); setTimeout(() => toast.remove(), 300); };
        const timer = setTimeout(remove, 4000);
        toast.querySelector('.toast-close').addEventListener('click', () => { clearTimeout(timer); remove(); });
    }

    function queueToastAfterReload(type, title, message) {
        sessionStorage.setItem('pendingToast', JSON.stringify({ type, title, message }));
    }
    (function showPendingToastIfAny() {
        const raw = sessionStorage.getItem('pendingToast');
        if (!raw) return;
        sessionStorage.removeItem('pendingToast');
        try { const { type, title, message } = JSON.parse(raw); showToast(type, title, message); } catch (e) {}
    })();

    async function parseErrorMessage(response, fallbackMessage) {
        try { const data = await response.json(); return data?.message || fallbackMessage; }
        catch (e) { return fallbackMessage; }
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

    const HISTORY_ACTION_LABELS = {
        open:                   'Laporan Dibuat',
        assigned:               'Teknisi Ditugaskan',
        reassigned:             'Teknisi Ditugaskan/Diganti',
        escalation:             'Laporan Eskalasi Dibuat',
        escalation_reviewed:    'Eskalasi Ditinjau Kepala UPA TIK',
        escalation_followed_up: 'Eskalasi Ditindaklanjuti Kepala UPA TIK',
        replacement_requested:  'Permohonan Pergantian Diajukan',
        replacement_approved:   'Permohonan Pergantian Disetujui',
        replacement_rejected:   'Permohonan Pergantian Ditolak',
        closed:                 'Tiket Ditutup',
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

    // ─────────────────────────────────────────────
    // PERMOHONAN PERGANTIAN PERANGKAT
    // ─────────────────────────────────────────────

    function openDetailModal(requestId) {
        const modal = document.getElementById('detailModal');
        const body  = document.getElementById('detailModalBody');
        body.innerHTML = '<p style="text-align:center;color:var(--gray-400);padding:40px 0;">Memuat data permohonan...</p>';
        modal.classList.add('open');

        fetch(resolveRoute(routes.requestShow, requestId), { headers: { 'Accept': 'application/json' } })
            .then(async r => {
                if (!r.ok) throw new Error(await parseErrorMessage(r, 'Gagal memuat detail permohonan'));
                return r.json();
            })
            .then(data => { body.innerHTML = renderRequestDetail(data); })
            .catch(err => {
                body.innerHTML = `<p style="color:var(--danger);text-align:center;padding:20px;">${err.message}</p>`;
                showToast('error', 'Gagal', err.message);
            });
    }
    function closeDetailModal() { document.getElementById('detailModal').classList.remove('open'); }

    function renderRequestDetail(data) {
        let historyHtml = '<p style="font-size:13px;color:var(--gray-500);padding-left:14px;">Belum ada pergerakan riwayat.</p>';
        if (data.histories?.length > 0) {
            historyHtml = '<div class="timeline">' + data.histories.map(h => `
                <div class="timeline-item">
                    <div class="timeline-title">${getHistoryActionLabel(h.action)}</div>
                    <div class="timeline-note">${h.notes ?? 'Tidak ada catatan'}</div>
                    <div class="timeline-date">${formatHistoryDate(h.created_at)}</div>
                </div>
            `).join('') + '</div>';
        }

        const rejectNoteHtml = data.approval_notes
            ? `<div style="margin-top:16px;border-top:1px dashed var(--gray-200);padding-top:16px;">
                <span style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;">Catatan Persetujuan/Penolakan</span>
                <p style="font-size:14px;color:var(--gray-700);margin-top:8px;line-height:1.5;">${data.approval_notes}</p>
               </div>`
            : '';

        return `
            <div class="detail-grid">
                <div class="detail-group"><span class="detail-label">Nomor Tiket</span><span class="detail-value">${data.ticket_number ?? '-'}</span></div>
                <div class="detail-group"><span class="detail-label">Status</span><span class="detail-value" style="color:var(--blue);">${data.status ?? '-'}</span></div>
                <div class="detail-group"><span class="detail-label">Perangkat</span><span class="detail-value">${data.device ?? '-'} (${data.building ?? '-'})</span></div>
                <div class="detail-group"><span class="detail-label">Diajukan Oleh</span><span class="detail-value">${data.requester ?? '-'}</span></div>
            </div>
            <div class="detail-heading">Alasan Permohonan</div>
            <div class="detail-desc">
                <p style="font-size:14px;line-height:1.6;">${data.reason ?? '-'}</p>
                ${rejectNoteHtml}
            </div>
            <div class="detail-heading" style="margin-top:32px;">Riwayat Perjalanan Tiket</div>
            ${historyHtml}
        `;
    }

    function approveRequest(requestId, btnEl) {
        const originalHtml = btnEl.innerHTML;
        btnEl.style.minWidth = btnEl.offsetWidth + 'px';
        btnEl.disabled = true;
        btnEl.innerHTML = '<span class="btn-spinner"></span>';

        fetch(resolveRoute(routes.requestApprove, requestId), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
            .then(async r => {
                if (!r.ok) throw new Error(await parseErrorMessage(r, 'Gagal menyetujui permohonan. Coba lagi.'));
                return r.json();
            })
            .then(() => {
                queueToastAfterReload('success', 'Berhasil', 'Permohonan pergantian perangkat telah disetujui.');
                location.reload();
            })
            .catch(err => {
                showToast('error', 'Gagal', err.message);
                btnEl.disabled = false; btnEl.innerHTML = originalHtml; btnEl.style.minWidth = '';
            });
    }

    let rejectTargetId = null;

    function openRejectModal(requestId) {
        rejectTargetId = requestId;
        document.getElementById('reasonText').value = '';
        document.getElementById('reasonModal').classList.add('open');
    }
    function closeReasonModal() {
        document.getElementById('reasonModal').classList.remove('open');
        rejectTargetId = null;
    }

    function submitRejectForm(event) {
        event.preventDefault();
        if (!rejectTargetId) return;

        const btn  = document.getElementById('submitReasonBtn');
        const text = document.getElementById('reasonText').value;
        btn.disabled = true;
        btn.textContent = 'Memproses...';

        fetch(resolveRoute(routes.requestReject, rejectTargetId), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ approval_notes: text })
        })
            .then(async r => {
                if (!r.ok) throw new Error(await parseErrorMessage(r, 'Gagal mengirim. Periksa catatan lalu coba lagi.'));
                return r.json();
            })
            .then(() => {
                closeReasonModal();
                queueToastAfterReload('success', 'Berhasil', 'Permohonan pergantian perangkat telah ditolak.');
                location.reload();
            })
            .catch(err => {
                showToast('error', 'Gagal', err.message);
                btn.disabled = false; btn.textContent = 'Kirim';
            });
    }

    function openImageModal(src) {
        document.getElementById('previewImageSrc').src = src;
        document.getElementById('imagePreviewModal').style.display = 'flex';
    }
    function closeImageModal() {
        document.getElementById('imagePreviewModal').style.display = 'none';
        document.getElementById('previewImageSrc').src = '';
    }

    // ─────────────────────────────────────────────
    // ESKALASI TIKET
    // ─────────────────────────────────────────────

    function openEscalationDetail(escalationId) {
        const modal = document.getElementById('escalationDetailModal');
        const body  = document.getElementById('escalationDetailModalBody');
        body.innerHTML = '<p style="text-align:center;color:var(--gray-400);padding:40px 0;">Memuat data eskalasi...</p>';
        modal.classList.add('open');

        fetch(resolveRoute(routes.escalationShow, escalationId), { headers: { 'Accept': 'application/json' } })
            .then(async r => {
                if (!r.ok) throw new Error(await parseErrorMessage(r, 'Gagal memuat detail eskalasi'));
                return r.json();
            })
            .then(data => { body.innerHTML = renderEscalationDetail(data); })
            .catch(err => {
                body.innerHTML = `<p style="color:var(--danger);text-align:center;padding:20px;">${err.message}</p>`;
                showToast('error', 'Gagal', err.message);
            });
    }
    function closeEscalationDetail() { document.getElementById('escalationDetailModal').classList.remove('open'); }

    function renderEscalationDetail(data) {
        let historyHtml = '<p style="font-size:13px;color:var(--gray-500);padding-left:14px;">Belum ada pergerakan riwayat.</p>';
        if (data.histories?.length > 0) {
            historyHtml = '<div class="timeline">' + data.histories.map(h => `
                <div class="timeline-item">
                    <div class="timeline-title">${getHistoryActionLabel(h.action)}</div>
                    <div class="timeline-note">${h.notes ?? 'Tidak ada catatan'}</div>
                    <div class="timeline-date">${formatHistoryDate(h.created_at)}</div>
                </div>
            `).join('') + '</div>';
        }

        return `
            <div class="detail-grid">
                <div class="detail-group"><span class="detail-label">Nomor Tiket</span><span class="detail-value">${data.ticket_number ?? '-'}</span></div>
                <div class="detail-group"><span class="detail-label">Status</span><span class="detail-value" style="color:var(--blue);">${data.status ?? '-'}</span></div>
                <div class="detail-group"><span class="detail-label">Perangkat</span><span class="detail-value">${data.device ?? '-'} (${data.building ?? '-'})</span></div>
                <div class="detail-group"><span class="detail-label">Dilaporkan Oleh</span><span class="detail-value">${data.reported_by ?? '-'}</span></div>
                <div class="detail-group"><span class="detail-label">Terlambat</span><span class="detail-value">${data.overdue_days ?? 0} hari</span></div>
                <div class="detail-group"><span class="detail-label">Tanggal Laporan</span><span class="detail-value">${data.reported_at ?? '-'}</span></div>
            </div>
            <div class="detail-heading">Alasan Eskalasi</div>
            <div class="detail-desc">
                <p style="font-size:14px;line-height:1.6;">${data.reason ?? '-'}</p>
            </div>
            <div class="detail-heading" style="margin-top:32px;">Riwayat Perjalanan Tiket</div>
            ${historyHtml}
        `;
    }

    function reviewEscalation(escalationId, btnEl) {
        const originalHtml = btnEl.innerHTML;
        btnEl.style.minWidth = btnEl.offsetWidth + 'px';
        btnEl.disabled = true;
        btnEl.innerHTML = '<span class="btn-spinner"></span>';

        fetch(resolveRoute(routes.escalationReview, escalationId), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
            .then(async r => {
                if (!r.ok) throw new Error(await parseErrorMessage(r, 'Gagal menandai eskalasi. Coba lagi.'));
                return r.json();
            })
            .then(() => {
                queueToastAfterReload('success', 'Berhasil', 'Eskalasi ditandai sudah ditinjau.');
                location.reload();
            })
            .catch(err => {
                showToast('error', 'Gagal', err.message);
                btnEl.disabled = false; btnEl.innerHTML = originalHtml; btnEl.style.minWidth = '';
            });
    }

    let followUpTargetId = null;

    function openFollowUpModal(escalationId) {
        followUpTargetId = escalationId;
        document.getElementById('followUpText').value = '';
        document.getElementById('followUpModal').classList.add('open');
    }
    function closeFollowUpModal() {
        document.getElementById('followUpModal').classList.remove('open');
        followUpTargetId = null;
    }

    function submitFollowUpForm(event) {
        event.preventDefault();
        if (!followUpTargetId) return;

        const btn  = document.getElementById('submitFollowUpBtn');
        const text = document.getElementById('followUpText').value;
        btn.disabled = true;
        btn.textContent = 'Memproses...';

        fetch(resolveRoute(routes.escalationFollowUp, followUpTargetId), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ followup_notes: text })
        })
            .then(async r => {
                if (!r.ok) throw new Error(await parseErrorMessage(r, 'Gagal mengirim. Periksa catatan lalu coba lagi.'));
                return r.json();
            })
            .then(() => {
                closeFollowUpModal();
                queueToastAfterReload('success', 'Berhasil', 'Eskalasi berhasil ditindaklanjuti.');
                location.reload();
            })
            .catch(err => {
                showToast('error', 'Gagal', err.message);
                btn.disabled = false; btn.textContent = 'Kirim';
            });
    }
</script>
  </body>
</html>