<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>NMS-Poliban – Manajemen Tiket</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">  
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
  <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>
  <body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="app">

      @include('partials.sidebar')

      <div class="main">
        @include('partials.topbar', ['title' => 'Manajemen Tiket'])

        <div class="content" style="background: var(--white);">

          <div class="tk-stats-grid tk-stats-scroll" style="margin-bottom: 10px;">
              <div class="tk-stat-card">
                  <div class="tk-stat-header">
                      <div class="tk-stat-icon tk-icon-blue">
                          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                      </div>
                      Total Tiket
                  </div>
                  <div class="tk-stat-value">{{ str_pad($totalTiket, 2, '0', STR_PAD_LEFT) }}</div>
              </div>
              <div class="tk-stat-card">
                  <div class="tk-stat-header">
                      <div class="tk-stat-icon tk-icon-yellow">
                          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                      </div>
                      Menunggu
                  </div>
                  <div class="tk-stat-value">{{ str_pad($totalMenunggu, 2, '0', STR_PAD_LEFT) }}</div>
              </div>
              <div class="tk-stat-card">
                  <div class="tk-stat-header">
                      <div class="tk-stat-icon tk-icon-purple">
                          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                      </div>
                      Perbaikan
                  </div>
                  <div class="tk-stat-value">{{ str_pad($totalPerbaikan, 2, '0', STR_PAD_LEFT) }}</div>
              </div>
              <div class="tk-stat-card">
                  <div class="tk-stat-header">
                      <div class="tk-stat-icon tk-icon-orange">
                          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"></path><rect x="9" y="3" width="6" height="4" rx="1" ry="1"></rect><path d="m9 14 2 2 4-4"></path></svg>
                      </div>
                      Ditinjau
                  </div>
                  <div class="tk-stat-value">{{ str_pad($totalDitinjau ?? 0, 2, '0', STR_PAD_LEFT) }}</div>
              </div>
              <div class="tk-stat-card">
                  <div class="tk-stat-header">
                      <div class="tk-stat-icon tk-icon-green">
                          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                      </div>
                      Selesai
                  </div>
                  <div class="tk-stat-value">{{ str_pad($totalSelesai, 2, '0', STR_PAD_LEFT) }}</div>
              </div>
          </div>

          <div class="ticket-controls">
              <div class="ticket-tabs">
                  <a href="{{ route('tickets.index', array_filter(['search' => request('search')])) }}"
                    class="ticket-tab {{ !request('status') || request('status') === 'semua' ? 'active' : '' }}">Semua</a>
                  <a href="{{ route('tickets.index', array_filter(['search' => request('search'), 'status' => 'menunggu'])) }}"
                    class="ticket-tab {{ request('status') === 'menunggu' ? 'active' : '' }}">Menunggu</a>
                  <a href="{{ route('tickets.index', array_filter(['search' => request('search'), 'status' => 'perbaikan'])) }}"
                    class="ticket-tab {{ request('status') === 'perbaikan' ? 'active' : '' }}">Perbaikan</a>
                  <a href="{{ route('tickets.index', array_filter(['search' => request('search'), 'status' => 'ditinjau'])) }}"
                    class="ticket-tab {{ request('status') === 'ditinjau' ? 'active' : '' }}">Ditinjau</a>
                  <a href="{{ route('tickets.index', array_filter(['search' => request('search'), 'status' => 'selesai'])) }}"
                    class="ticket-tab {{ request('status') === 'selesai' ? 'active' : '' }}">Selesai</a>
              </div>
              <div class="ticket-actions">
                  <form method="GET" action="{{ route('tickets.index') }}" class="search-container">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                      <input type="text" name="search" class="search-input-pill" placeholder="Cari tiket..." value="{{ request('search') }}">
                      @if(request('status'))
                          <input type="hidden" name="status" value="{{ request('status') }}">
                      @endif
                  </form>
                  <button class="btn-tambah-outline" onclick="openAddTicketModal()">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                          <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                      </svg>
                      <span>Tambah</span>
                  </button>
              </div>
          </div>

                @php
                    $ticketsWithPriority = $tickets->getCollection()->map(function ($ticket) {
                        $priority = 'Rendah';
                        $priorityClass = 'tk-priority-low';
                        $priorityWeight = 0;
                        $daysLate = 0;

                        if ($ticket->assignment && $ticket->assignment->assigned_at) {
                            $hoursElapsed = \Carbon\Carbon::parse($ticket->assignment->assigned_at)->diffInHours(now());
                            $daysElapsed  = (int) ceil($hoursElapsed / 24);
                            $daysLate     = max(0, $daysElapsed - 3); // keterlambatan dari estimasi 3 hari

                            if ($ticket->escalation) {
                                // Sudah dieskalasi Kepala Jaringan -> selalu paling atas.
                                $priority = 'Prioritas';
                                $priorityClass = 'tk-priority-urgent';
                                $priorityWeight = 3;
                            } elseif ($daysElapsed > 3) {
                                // Lewat 3 hari tanpa eskalasi -> otomatis Tinggi.
                                $priority = 'Tinggi';
                                $priorityClass = 'tk-priority-high';
                                $priorityWeight = 2;
                            } elseif ($daysElapsed >= 1) {
                                $priority = 'Sedang';
                                $priorityClass = 'tk-priority-medium';
                                $priorityWeight = 1;
                            }
                        }

                        $ticket->computed_priority = $priority;
                        $ticket->computed_priority_class = $priorityClass;
                        $ticket->computed_priority_weight = $priorityWeight;
                        $ticket->computed_days_late = $daysLate;
                        return $ticket;
                    });
                    $ticketsWithPriority = $ticketsWithPriority->sortByDesc('computed_priority_weight')->values();
                @endphp

          <div class="ticket-list">
              @forelse ($ticketsWithPriority as $ticket)
              <div class="ticket-card">
                  <div class="ticket-info">
                        <div class="ticket-title-row">
                            <h3 class="ticket-title">{{ $ticket->ticket_number }}</h3>

                            @if($ticket->computed_days_late > 0)
                                <span class="ticket-late-badge">Telat {{ $ticket->computed_days_late }} hari</span>
                            @endif

                            @if($ticket->status == 'open' || $ticket->status == 'assigned')
                                <span class="ticket-status ts-menunggu">Menunggu</span>
                            @elseif($ticket->status == 'in_progress')
                                <span class="ticket-status ts-perbaikan">Perbaikan</span>
                            @elseif($ticket->status == 'waiting_approval')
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

                  <div class="ticket-actions-btn">
                      @if($ticket->status === 'waiting_approval')
                          <button type="button" class="btn-selengkapnya btn-approve-outside" onclick="approveWork({{ $ticket->id }}, this)">
                              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                              Approve
                          </button>
                      @endif

                      @if(in_array($ticket->status, ['assigned', 'in_progress']))
                          <button type="button" class="btn-selengkapnya btn-reassign-outside"
                                  data-ticket-id="{{ $ticket->id }}"
                                  data-technician-id="{{ optional($ticket->assignment)->technician_id }}"
                                  data-technician-name="{{ $ticket->assignment->technician->name ?? '' }}"
                                  onclick="openReassignModal(this)">
                              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                  <path d="M23 4v6h-6"></path>
                                  <path d="M1 20v-6h6"></path>
                                  <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                              </svg>
                              Ganti Teknisi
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

          <div class="modal-overlay" id="detailModal">
            <div class="modal" style="max-width: 600px; padding: 0; overflow: hidden;">

              <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
                <h3 class="modal-title" style="font-size: 18px;">Detail Laporan Tiket</h3>
                <button class="modal-close" onclick="closeDetailModal()">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
              </div>

              <div id="detailModalBody" style="padding: 24px; max-height: 65vh; overflow-y: auto;">
                  <p style="text-align: center; color: var(--gray-400);">Memuat data tiket...</p>
              </div>

            </div>
          </div>

          <div class="modal-overlay" id="addTicketModal">
            <div class="modal" style="max-width: 560px; padding: 0; overflow: hidden;">

              <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
                <h3 class="modal-title" style="font-size: 18px;">Tambah Tiket dari Laporan</h3>
                <button class="modal-close" onclick="closeAddTicketModal()">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
              </div>

              <form id="addTicketForm" onsubmit="submitAddTicket(event)">
                <div style="padding: 24px;">

                  <div class="form-field">
                    <label class="form-label">Pilih Laporan (Tiket status: Open)</label>
                    <select name="ticket_id" id="openTicketSelect" class="form-select" required>
                      <option value="" disabled selected>-- Pilih laporan --</option>
                      @foreach($openTickets ?? [] as $open)
                        <option value="{{ $open->id }}">
                          {{ Str::limit($open->description, 45) }} — {{ $open->building->nama_bangunan ?? 'Gedung -' }} ({{ $open->created_at->translatedFormat('d F Y') }})
                        </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="form-field" style="margin-top: 14px;">
                    <label class="form-label">Assign Teknisi</label>
                    <select name="technician_id" id="technicianSelect" class="form-select" required>
                      <option value="" disabled selected>-- Pilih teknisi --</option>
                      @foreach($technicians as $tech)
                        <option value="{{ $tech->id }}" {{ $tech->is_quota_full ? 'disabled' : '' }}>
                          {{ $tech->name }} ({{ $tech->today_ticket_count }}/{{ $tech->daily_quota }}){{ $tech->is_quota_full ? ' — Kuota Penuh' : '' }}
                        </option>
                      @endforeach
                    </select>
                    <p style="font-size:12px;color:var(--gray-500);margin-top:6px;">Angka dalam kurung menunjukkan jumlah tiket yang sudah ditangani teknisi hari ini.</p>
                  </div>

                </div>

                <div style="padding: 16px 24px; border-top: 1px solid var(--gray-200); display: flex; justify-content: flex-end; gap: 10px;">
                  <button type="button" class="tk-btn-outline" onclick="closeAddTicketModal()">Batal</button>
                  <button type="submit" class="tk-btn-primary" id="submitAddTicketBtn">Buat Tiket</button>
                </div>
              </form>

            </div>
          </div>

          <div class="modal-overlay" id="reassignModal">
            <div class="modal" style="max-width: 480px; padding: 0; overflow: hidden;">

              <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
                <h3 class="modal-title" style="font-size: 18px;">Ganti Teknisi</h3>
                <button class="modal-close" onclick="closeReassignModal()">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
              </div>

              <form id="reassignForm" onsubmit="submitReassignTicket(event)">
                <div style="padding: 24px;">
                  <input type="hidden" id="reassignTicketId" name="ticket_id">

                  <div class="form-field">
                    <label class="form-label">Pilih Teknisi Baru</label>
                    <select name="technician_id" id="reassignTechnicianSelect" class="form-select" required>
                      <option value="" disabled selected>-- Pilih teknisi --</option>
                      @foreach($technicians as $tech)
                        <option value="{{ $tech->id }}" {{ $tech->is_quota_full ? 'disabled' : '' }}>
                          {{ $tech->name }} ({{ $tech->today_ticket_count }}/{{ $tech->daily_quota }}){{ $tech->is_quota_full ? ' — Kuota Penuh' : '' }}
                        </option>
                      @endforeach
                    </select>
                    <p id="reassignCurrentTech" style="font-size:12px;color:var(--gray-500);margin-top:6px;"></p>
                    <p id="reassignStatusNote" style="font-size:12px;color:var(--gray-500);margin-top:4px;"></p>
                  </div>
                </div>

                <div style="padding: 16px 24px; border-top: 1px solid var(--gray-200); display: flex; justify-content: flex-end; gap: 10px;">
                  <button type="button" class="tk-btn-outline" onclick="closeReassignModal()">Batal</button>
                  <button type="submit" class="tk-btn-primary" id="submitReassignBtn">Ganti Teknisi</button>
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

        const STATUS_LABELS = {
            open:             'Menunggu',
            assigned:         'Menunggu',
            in_progress:      'Perbaikan',
            waiting_approval: 'Ditinjau',
            closed:           'Selesai'
        };
        function getStatusLabel(status) {
            return STATUS_LABELS[status] ?? status;
        }

        const HISTORY_ACTION_LABELS = {
            'open':               'Laporan Dibuat',
            'assigned':           'Teknisi Ditugaskan',
            'reassigned':         'Teknisi Ditugaskan/Diganti',
            'Perbaikan Dimulai':  'Perbaikan Dimulai',
            'Pekerjaan Selesai':  'Pekerjaan Selesai',
            'approved':           'Disetujui Admin',
            'rejected':           'Ditolak Admin',
            'closed':             'Tiket Ditutup',
        };
        const HISTORY_NOTES_LABELS = {
            'open':               'Laporan dikirim.',
            'assigned':           'Ditugaskan oleh admin.',
            'reassigned':         'Ditugaskan ulang oleh admin.',
            'Perbaikan Dimulai':  'Teknisi mulai bekerja.',
            'Pekerjaan Selesai':  'Menunggu persetujuan admin.',
            'approved':           'Disetujui admin.',
            'rejected':           'Ditolak admin.',
            'closed':             'Tiket ditutup.',
        };
        function getHistoryActionLabel(action) {
            return HISTORY_ACTION_LABELS[action] ?? action;
        }
        function getHistoryNotes(h) {
            return HISTORY_NOTES_LABELS[h.action] ?? (h.notes ?? 'Tidak ada catatan');
        }

        // Format timestamp riwayat jadi "12 Juli 2026 pukul 07.03"
        function formatHistoryDate(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            if (isNaN(date)) return dateStr;

            const datePart = new Intl.DateTimeFormat('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric',
            }).format(date);

            const timePart = new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
            }).format(date).replace(':', '.');

            return `${datePart} pukul ${timePart}`;
        }

        function openDetailModal(ticketId) {
            const modal = document.getElementById('detailModal');
            const body  = document.getElementById('detailModalBody');
            body.innerHTML = '<p style="text-align:center;color:var(--gray-400);padding:40px 0;">Memuat data tiket...</p>';
            modal.classList.add('open');

            fetch(`/tickets/${ticketId}`, { headers: { 'Accept': 'application/json' } })
                .then(response => { if (!response.ok) throw new Error('Gagal memuat detail laporan'); return response.json(); })
                .then(data => { body.innerHTML = renderReportDetail(data); })
                .catch(error => { body.innerHTML = `<p style="color:var(--danger);text-align:center;padding:20px;">${error.message}</p>`; });
        }

        function closeDetailModal() { document.getElementById('detailModal').classList.remove('open'); }

        function approveWork(ticketId, btnEl) {
            const btn = btnEl;
            const originalHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.style.minWidth = btn.offsetWidth + 'px';
                btn.disabled = true;
                btn.innerHTML = '<span class="btn-spinner"></span>';
            }
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            fetch(`/tickets/${ticketId}/approve`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
                .then(response => { if (!response.ok) throw new Error('Gagal menyetujui pekerjaan. Coba lagi.'); return response.json(); })
                .then(() => { closeDetailModal(); location.reload(); })
                .catch(error => {
                    alert(error.message);
                    if (btn) { btn.disabled = false; btn.innerHTML = originalHtml; btn.style.minWidth = ''; }
                });
        }

        function renderReportDetail(ticket) {
            let historyHtml = '<p style="font-size:13px;color:var(--gray-500);padding-left:14px;">Belum ada pergerakan riwayat.</p>';
            if (ticket.histories && ticket.histories.length > 0) {
                historyHtml = '<div class="timeline">' +
                    ticket.histories.map(h => `
                        <div class="timeline-item">
                            <div class="timeline-title">${getHistoryActionLabel(h.action)}</div>
                            <div class="timeline-note">${getHistoryNotes(h)}</div>
                            <div class="timeline-date">${formatHistoryDate(h.created_at)}</div>
                        </div>
                    `).join('') + '</div>';
            }

            const imgKendalaHtml = ticket.attachment
                ? `<div style="margin-top:16px;border-top:1px dashed var(--gray-200);padding-top:16px;">
                    <span style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:8px;">Bukti Laporan Awal (Publik)</span>
                    <img src="${ticket.attachment}" alt="Bukti Kendala" onclick="openImageModal('${ticket.attachment}')" style="width:100%;border-radius:8px;border:1px solid var(--gray-200);cursor:zoom-in;">
                  </div>`
                : '';

            let workHtml = '';
            if (ticket.work_description || ticket.before_photo || ticket.after_photo) {
                const beforeImgHtml = ticket.before_photo
                    ? `<img src="${ticket.before_photo}" alt="Sebelum" onclick="openImageModal('${ticket.before_photo}')" style="width:100%;border-radius:8px;border:1px solid var(--gray-200);aspect-ratio:4/3;object-fit:cover;cursor:zoom-in;">`
                    : `<div style="width:100%;aspect-ratio:4/3;border-radius:8px;border:1px dashed var(--gray-300);display:flex;align-items:center;justify-content:center;font-size:12px;color:var(--gray-400);">Belum ada foto</div>`;

                const afterImgHtml = ticket.after_photo
                    ? `<img src="${ticket.after_photo}" alt="Sesudah" onclick="openImageModal('${ticket.after_photo}')" style="width:100%;border-radius:8px;border:1px solid var(--gray-200);aspect-ratio:4/3;object-fit:cover;cursor:zoom-in;">`
                    : `<div style="width:100%;aspect-ratio:4/3;border-radius:8px;border:1px dashed var(--gray-300);display:flex;align-items:center;justify-content:center;font-size:12px;color:var(--gray-400);">Belum ada foto</div>`;

                workHtml = `
                    <div style="margin-top:16px;border-top:1px dashed var(--gray-200);padding-top:16px;">
                        <span style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:8px;">Hasil Pekerjaan Teknisi</span>
                        <p style="font-size:14px;color:var(--gray-700);margin-bottom:12px;line-height:1.5;">
                            <strong>Catatan Teknisi:</strong><br>${ticket.work_description ?? 'Tidak ada catatan yang dilampirkan.'}
                        </p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div><div style="font-size:12px;font-weight:600;text-align:center;margin-bottom:6px;color:var(--dash-navy);">Kondisi Sebelum</div>${beforeImgHtml}</div>
                            <div><div style="font-size:12px;font-weight:600;text-align:center;margin-bottom:6px;color:var(--dash-navy);">Kondisi Sesudah</div>${afterImgHtml}</div>
                        </div>
                    </div>
                `;
            }

            const technicianHtml = ticket.technician
                ? `<div class="detail-group"><span class="detail-label">Teknisi Ditugaskan</span><span class="detail-value">${ticket.technician}</span></div>`
                : `<div class="detail-group"><span class="detail-label">Teknisi Ditugaskan</span><span class="detail-value" style="color:var(--gray-400);">Belum ditugaskan</span></div>`;

            return `
                <div class="detail-grid">
                    <div class="detail-group"><span class="detail-label">Nomor Tiket</span><span class="detail-value">${ticket.ticket_number ?? '-'}</span></div>
                    <div class="detail-group"><span class="detail-label">Status</span><span class="detail-value" style="color:var(--blue);">${getStatusLabel(ticket.status)}</span></div>
                    <div class="detail-group"><span class="detail-label">Lokasi Detail</span><span class="detail-value">${ticket.location ?? '-'} (${ticket.building ?? '-'})</span></div>
                    <div class="detail-group"><span class="detail-label">Perangkat & Pelapor</span><span class="detail-value">${ticket.device ?? '-'} — <span style="font-weight:500;color:var(--gray-500);">${ticket.user ?? '-'}</span></span></div>
                    ${technicianHtml}
                </div>
                <div class="detail-heading">Dokumentasi Masalah & Perbaikan</div>
                <div class="detail-desc">
                    <p style="font-size:14px;color:var(--black);line-height:1.6;margin-bottom:0;">${ticket.description}</p>
                    ${imgKendalaHtml}
                    ${workHtml}
                </div>
                <div class="detail-heading" style="margin-top:32px;">Riwayat Perjalanan Tiket</div>
                ${historyHtml}
            `;
        }

        function openAddTicketModal() { document.getElementById('addTicketModal').classList.add('open'); }
        function closeAddTicketModal() {
            document.getElementById('addTicketModal').classList.remove('open');
            document.getElementById('addTicketForm').reset();
        }

        function submitAddTicket(event) {
            event.preventDefault();
            const ticketId     = document.getElementById('openTicketSelect').value;
            const technicianId = document.getElementById('technicianSelect').value;
            const btn          = document.getElementById('submitAddTicketBtn');
            btn.disabled        = true;
            btn.textContent     = 'Memproses...';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            fetch(`/tickets/${ticketId}/assign`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ technician_id: technicianId })
            })
                .then(response => { if (!response.ok) throw new Error('Gagal membuat tiket. Coba lagi.'); return response.json(); })
                .then(() => { closeAddTicketModal(); location.reload(); })
                .catch(error => { alert(error.message); btn.disabled = false; btn.textContent = 'Buat Tiket'; });
        }

        // Ganti Teknisi: dipakai untuk tiket yang sudah punya assignment
        // (status 'assigned' atau 'in_progress'). Kalau statusnya 'in_progress',
        // backend otomatis mengembalikan status ke 'assigned' (Menunggu),
        // jadi kita tampilkan catatan itu di modal supaya admin tidak kaget.
        function openReassignModal(btnEl) {
            const ticketId        = btnEl.dataset.ticketId;
            const currentTechId   = btnEl.dataset.technicianId;
            const currentTechName = btnEl.dataset.technicianName;
            const ticketStatus    = btnEl.closest('.ticket-card')?.querySelector('.ticket-status')?.textContent?.trim();

            document.getElementById('reassignTicketId').value = ticketId;

            const select = document.getElementById('reassignTechnicianSelect');

            // Opsi teknisi yang SEDANG pegang tiket ini mungkin tampil disabled
            // ('Kuota Penuh') karena hitungan kuota di server menyertakan tiket
            // ini sendiri. Backend mengecualikan tiket ini saat validasi, jadi
            // di UI kita re-enable opsi tsb supaya admin tetap bisa memilihnya
            // lagi (misalnya kalau cuma mau batal ganti).
            if (currentTechId) {
                const currentOption = select.querySelector(`option[value="${currentTechId}"]`);
                if (currentOption) currentOption.disabled = false;
            }

            select.value = currentTechId || '';

            const info = document.getElementById('reassignCurrentTech');
            info.textContent = currentTechName ? `Teknisi saat ini: ${currentTechName}` : 'Belum ada teknisi ditugaskan.';

            const statusNote = document.getElementById('reassignStatusNote');
            statusNote.textContent = (ticketStatus === 'Perbaikan')
                ? 'Catatan: status tiket akan dikembalikan ke "Menunggu" karena teknisi diganti.'
                : '';

            document.getElementById('reassignModal').classList.add('open');
        }

        function closeReassignModal() {
            document.getElementById('reassignModal').classList.remove('open');
            document.getElementById('reassignForm').reset();
            document.getElementById('reassignCurrentTech').textContent = '';
            document.getElementById('reassignStatusNote').textContent = '';
        }

        function submitReassignTicket(event) {
            event.preventDefault();
            const ticketId     = document.getElementById('reassignTicketId').value;
            const technicianId = document.getElementById('reassignTechnicianSelect').value;
            const btn          = document.getElementById('submitReassignBtn');
            const originalText = btn.textContent;
            btn.disabled    = true;
            btn.textContent = 'Memproses...';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            fetch(`/tickets/${ticketId}/assign`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ technician_id: technicianId })
            })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(data => { throw new Error(data.message || 'Gagal mengganti teknisi. Coba lagi.'); });
                    }
                    return response.json();
                })
                .then(() => { closeReassignModal(); location.reload(); })
                .catch(error => {
                    alert(error.message);
                    btn.disabled = false;
                    btn.textContent = originalText;
                });
        }

        function openImageModal(imgSrc) {
            const modal = document.getElementById('imagePreviewModal');
            const img = document.getElementById('previewImageSrc');
            if (modal && img) { img.src = imgSrc; modal.style.display = 'flex'; }
        }
        function closeImageModal() {
            const modal = document.getElementById('imagePreviewModal');
            if (modal) { modal.style.display = 'none'; document.getElementById('previewImageSrc').src = ''; }
        }
    </script>
  </body>
</html>