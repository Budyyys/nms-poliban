<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NMS-Poliban – Daftar Laporan</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app">

  @include('partials.sidebar')

  <div class="main">

    @include('partials.topbar', ['title' => 'Daftar Laporan'])
    
    <div class="content" style="background: var(--white); min-height: 100%;">

      @if (session('success'))
          <div style="padding: 12px 16px; background: #dcfce7; border: 1px solid #bbf7d0; color: #15803d; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 600;">{{ session('success') }}</div>
      @endif
      @if (session('error'))
          <div style="padding: 12px 16px; background: #fee2e2; border: 1px solid #fecaca; color: #dc2626; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 600;">{{ session('error') }}</div>
      @endif

      {{-- ── Kartu Statistik Laporan ── --}}
      <div class="tk-stats-grid" style="margin-bottom: 20px;">
        <div class="tk-stat-card">
          <div class="tk-stat-header">
            <span class="tk-stat-icon tk-icon-blue">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
            </span>
            Total Laporan
          </div>
          <div class="tk-stat-value">{{ str_pad($stats['total'], 2, '0', STR_PAD_LEFT) }}</div>
        </div>

        <div class="tk-stat-card">
          <div class="tk-stat-header">
            <span class="tk-stat-icon tk-icon-green">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </span>
            Laporan Disetujui
          </div>
          <div class="tk-stat-value">{{ str_pad($stats['disetujui'], 2, '0', STR_PAD_LEFT) }}</div>
        </div>

        <div class="tk-stat-card">
          <div class="tk-stat-header">
            <span class="tk-stat-icon tk-icon-red">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </span>
            Laporan Ditolak
          </div>
          <div class="tk-stat-value">{{ str_pad($stats['ditolak'], 2, '0', STR_PAD_LEFT) }}</div>
        </div>
      </div>

      {{-- ── Tab Filter + Pencarian ── --}}
      <div class="ticket-controls">
        <div class="ticket-tabs">
          <a href="{{ route('reports.index', array_filter(['filter' => 'semua', 'search' => request('search')])) }}"
             class="ticket-tab {{ $filter === 'semua' ? 'active' : '' }}">Semua</a>
          <a href="{{ route('reports.index', array_filter(['filter' => 'diterima', 'search' => request('search')])) }}"
             class="ticket-tab {{ $filter === 'diterima' ? 'active' : '' }}">Diterima</a>
          <a href="{{ route('reports.index', array_filter(['filter' => 'ditolak', 'search' => request('search')])) }}"
             class="ticket-tab {{ $filter === 'ditolak' ? 'active' : '' }}">Ditolak</a>
        </div>

        <div class="ticket-actions">
          <form method="GET" action="{{ route('reports.index') }}" class="report-search-form" style="margin: 0;">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <div class="search-container">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              <input type="text" name="search" class="search-input-pill" placeholder="Cari..." value="{{ request('search') }}">
            </div>
          </form>
        </div>
      </div>

      <div class="ticket-list" id="reportListContainer">
        @forelse ($reports as $report)
          <div class="ticket-card">
            <div class="ticket-info">
              <div class="ticket-title-row" style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                <h3 class="ticket-title">{{ $report->ticket_number ?? '#' . $report->id }}</h3>

                @if ($report->status !== 'open')
                  @if ($report->status === 'rejected')
                    <span class="ticket-status ts-ditinjau" style="background:#fee2e2; color:#dc2626; white-space: nowrap;">DITOLAK</span>
                  @else
                    <span class="ticket-status ts-selesai" style="white-space: nowrap;">DISETUJUI</span>
                  @endif
                @endif
              </div>

              <div class="ticket-meta" style="margin-top: 4px;">
                <span class="ticket-badge">{{ $report->building->nama_bangunan ?? $report->building->name ?? 'Gedung -' }}</span>
                <span class="ticket-badge">{{ $report->created_at->translatedFormat('d F Y') }}</span>
              </div>
            </div>

            @if ($report->status === 'open')
              <div class="ticket-actions-btn">
                <button type="button" class="btn-selengkapnya" onclick="openReportDetailModal({{ $report->id }})">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  Selengkapnya
                </button>

                <button type="button" class="btn-action-green" onclick="openAssignModal({{ $report->id }})">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                  Jadikan Tiket
                </button>

                <button type="button" class="btn-action-red" onclick="openRejectModal({{ $report->id }})">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                  Tolak
                </button>
              </div>
            @else
              <div class="ticket-actions-btn">
                <button type="button" class="btn-selengkapnya" onclick="openReportDetailModal({{ $report->id }})">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  Selengkapnya
                </button>
              </div>
            @endif
          </div>
        @empty
          <div style="text-align: center; padding: 40px 0; color: var(--gray-400);">
            @if ($filter === 'diterima')
              Belum ada laporan yang disetujui.
            @elseif ($filter === 'ditolak')
              Belum ada laporan yang ditolak.
            @else
              Tidak ada laporan baru saat ini.
            @endif
          </div>
        @endforelse
      </div>

      @if ($reports->total() > 0)
      <div class="table-pagination" style="border-top: none; padding-right: 0;">
        @if ($reports->onFirstPage())
          <button class="page-btn" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg></button>
        @else
          <a href="{{ $reports->previousPageUrl() }}" class="page-btn"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg></a>
        @endif

        <span class="page-info">{{ $reports->currentPage() }} dari {{ $reports->lastPage() }}</span>

        @if ($reports->hasMorePages())
          <a href="{{ $reports->nextPageUrl() }}" class="page-btn"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></a>
        @else
          <button class="page-btn" disabled><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></button>
        @endif
      </div>
      @endif

    </div>
  </div>
</div>

<div class="modal-overlay" id="assignModal">
  <div class="modal" style="max-width: 450px;">
    <button type="button" class="modal-close" style="position: absolute; right: 24px; top: 24px;" onclick="closeAssignModal()">&times;</button>
    <form id="assignForm" method="POST">
      @csrf
      <h3 style="font-family: 'Inter'; font-size: 18px; margin-bottom: 8px; color: var(--black);">Jadikan Tiket</h3>
      <p style="color: var(--gray-500); font-size: 14px; margin-bottom: 20px;">
        Laporan ini akan diverifikasi dan diteruskan sebagai tiket. Silakan pilih teknisi yang akan bertugas.
      </p>

      <div style="margin-bottom: 20px; text-align: left;">
        <label for="technician_id" style="display: block; font-weight: 600; font-size: 13px; color: var(--black); margin-bottom: 8px;">
          Tugaskan ke Teknisi <span style="color: var(--red);">*</span>
        </label>
        <select name="technician_id" id="technician_id" required style="width: 100%; padding: 10px 14px; border: 1px solid var(--gray-300); border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 14px; outline: none; background: var(--white); cursor: pointer;">
          <option value="" disabled selected>-- Pilih Teknisi --</option>
          @if (isset($technicians) && $technicians->count() > 0)
              @foreach ($technicians as $tech)
                  <option value="{{ $tech->id }}">{{ $tech->name }}</option>
              @endforeach
          @else
              <option value="" disabled>Data teknisi tidak ditemukan</option>
          @endif
        </select>
      </div>

      <div style="margin-bottom: 20px; text-align: left;">
        <label for="deadline" style="display: block; font-weight: 600; font-size: 13px; color: var(--black); margin-bottom: 8px;">
          Deadline Pengerjaan <span style="color: var(--red);">*</span>
        </label>
        <input type="datetime-local" name="deadline" id="deadline" required min="{{ now()->format('Y-m-d\TH:i') }}" style="width: 100%; padding: 10px 14px; border: 1px solid var(--gray-300); border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 14px; outline: none; background: var(--white); cursor: pointer;">
      </div>

      <button type="submit" class="btn-action-green" style="width:100%; justify-content:center; padding: 12px; border-radius: 6px;">
        Ya, Jadikan Tiket
      </button>
    </form>
  </div>
</div>

<div class="modal-overlay" id="rejectModal">
  <div class="modal" style="max-width: 450px;">
    <button type="button" class="modal-close" style="position: absolute; right: 24px; top: 24px;" onclick="closeRejectModal()">&times;</button>
    <form id="rejectForm" method="POST">
      @csrf
      <h3 style="font-family: 'Inter'; font-size: 18px; margin-bottom: 8px; color: #ef4444;">Tolak Laporan</h3>
      <p style="color: var(--gray-500); font-size: 14px; margin-bottom: 20px;">
        Laporan ini akan ditolak dan tidak diproses lebih lanjut. Apakah Anda yakin ingin melanjutkan?
      </p>

      <button type="submit" class="btn-action-red" style="width:100%; justify-content:center; padding: 12px; border-radius: 8px; background: #fef2f2;">
        Ya, Tolak Laporan
      </button>
    </form>
  </div>
</div>

<div class="modal-overlay" id="reportDetailModal">
  <div class="modal" style="max-width: 600px; padding: 0; overflow: hidden;">
    <div class="modal-header" style="background: var(--white); padding: 20px 24px; margin: 0; border-bottom: 1px solid var(--gray-200);">
      <h3 class="modal-title" style="font-size: 18px;">Detail Laporan</h3>
      <button class="modal-close" onclick="closeReportDetailModal()">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>
    <div id="reportDetailBody" style="padding: 24px; max-height: 65vh; overflow-y: auto;">
      <p style="text-align: center; color: var(--gray-400);">Memuat data laporan...</p>
    </div>
  </div>
</div>

<div class="modal-overlay" id="imagePreviewModal" style="display: none; z-index: 9999; background: rgba(11, 21, 38, 0.85); align-items: center; justify-content: center; backdrop-filter: blur(4px);">
  <div style="position: relative; max-width: 90%; max-height: 90%;">
    <button onclick="closeImageModal()" style="position: absolute; top: -40px; right: 0; background: none; border: none; color: var(--white); font-size: 36px; cursor: pointer; line-height: 1; transition: opacity 0.2s;">&times;</button>
    <img id="previewImageSrc" src="" alt="Pratinjau Besar" style="max-width: 100vw; max-height: 85vh; object-fit: contain; border-radius: 8px; box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
  </div>
</div>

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
    window.addEventListener('orientationchange', setRealVh)

    // ── Mapping label status, disamakan dengan halaman Manajemen Tiket ──
    const STATUS_LABELS = {
        open:             'Menunggu',
        assigned:         'Menunggu',
        in_progress:      'Perbaikan',
        waiting_approval: 'Ditinjau',
        closed:           'Selesai',
        rejected:         'Ditolak'
    };
    function getStatusLabel(status) {
        return STATUS_LABELS[status] ?? status;
    }

    // ── Mapping label & catatan riwayat pergerakan, biar enak dibaca ──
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


  // ── MODAL KONFIRMASI ──
  function openAssignModal(reportId) {
    document.getElementById('assignForm').action = `/reports/${reportId}/assign`;
    document.getElementById('assignModal').style.display = 'flex';
  }
  function closeAssignModal() {
    document.getElementById('assignModal').style.display = 'none';
  }

  function openRejectModal(reportId) {
    document.getElementById('rejectForm').action = `/reports/${reportId}/reject`;
    document.getElementById('rejectModal').style.display = 'flex';
  }
  function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
  }


  // ── SCRIPT LIGHTBOX FOTO ──
  function openImageModal(imgSrc) {
    const modal = document.getElementById('imagePreviewModal');
    const img = document.getElementById('previewImageSrc');
    if (modal && img) { img.src = imgSrc; modal.style.display = 'flex'; }
  }
  function closeImageModal() {
    const modal = document.getElementById('imagePreviewModal');
    if (modal) { modal.style.display = 'none'; document.getElementById('previewImageSrc').src = ''; }
  }


  // ── SCRIPT FETCH MODAL DETAIL ──
  function openReportDetailModal(reportId) {
    const modal = document.getElementById('reportDetailModal');
    const body = document.getElementById('reportDetailBody');

    body.innerHTML = '<p style="text-align: center; color: var(--gray-400); padding: 40px 0;">Memuat data laporan...</p>';
    modal.style.display = 'flex';

    fetch(`/reports/${reportId}`, {
      headers: { 'Accept': 'application/json' }
    })
      .then(response => {
        if (!response.ok) throw new Error('Gagal memuat detail laporan');
        return response.json();
      })
      .then(data => {
        body.innerHTML = renderReportDetail(data);
      })
      .catch(error => {
        body.innerHTML = `<p style="color: var(--danger); text-align: center; padding: 20px;">${error.message}</p>`;
      });
  }

  function closeReportDetailModal() {
    document.getElementById('reportDetailModal').style.display = 'none';
  }

  // ── Merender UI HTML untuk Modal Detail Laporan ──
  function renderReportDetail(report) {
    let historyHtml = '<p style="font-size: 13px; color: var(--gray-500); padding-left: 14px;">Belum ada pergerakan riwayat.</p>';
    
    if (report.histories && report.histories.length > 0) {
      historyHtml = '<div class="timeline">' +
        report.histories.map(h => `
          <div class="timeline-item">
            <div class="timeline-title">${getHistoryActionLabel(h.action)}</div>
            <div class="timeline-note">${getHistoryNotes(h)}</div>
            <div class="timeline-date">${formatHistoryDate(h.created_at)}</div>
          </div>
        `).join('') +
        '</div>';
    }

    let attachmentUrl = report.attachment;
    
    // Logika Pengaman Path Foto Publik
    if (attachmentUrl && !attachmentUrl.startsWith('http') && !attachmentUrl.includes('storage')) {
        attachmentUrl = '/storage/' + attachmentUrl;
    }

    const imgKendalaHtml = attachmentUrl 
        ? `<div style="margin-top: 16px; border-top: 1px dashed var(--gray-200); padding-top: 16px;">
             <span style="font-size: 11px; font-weight: 700; color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Bukti Laporan (Publik)</span>
             <img src="${attachmentUrl}" alt="Bukti Kendala" onclick="openImageModal('${attachmentUrl}')" style="width: 100%; border-radius: 8px; border: 1px solid var(--gray-200); cursor: zoom-in; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
           </div>` 
        : '';

    return `
      <div class="detail-grid">
          <div class="detail-group">
              <span class="detail-label">Nomor Laporan</span>
              <span class="detail-value">${report.ticket_number ?? '-'}</span>
          </div>
          <div class="detail-group">
              <span class="detail-label">Status saat ini</span>
              <span class="detail-value" style="color: var(--blue);">${getStatusLabel(report.status)}</span>
          </div>
          <div class="detail-group">
              <span class="detail-label">Lokasi Detail</span>
              <span class="detail-value">${report.location ?? '-'} (${report.building?.nama_bangunan ?? report.building?.name ?? '-'})</span>
          </div>
          <div class="detail-group">
              <span class="detail-label">Perangkat & Pelapor</span>
              <span class="detail-value">${report.device?.nama_device ?? report.device?.name ?? '-'} — <span style="font-weight: 500; color: var(--gray-500);">${report.user?.name ?? '-'}</span></span>
          </div>
      </div>

      <div class="detail-heading">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
          Deskripsi Laporan
      </div>
      <div class="detail-desc">
          <p style="font-size: 14px; color: var(--black); line-height: 1.6; margin-bottom: 0;">${report.description}</p>
          ${imgKendalaHtml}
      </div>

      <div class="detail-heading" style="margin-top: 32px;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          Riwayat Pergerakan
      </div>
      ${historyHtml}
    `;
  }
</script>
</body>
</html>