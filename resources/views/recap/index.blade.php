<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NMS-Poliban – Recap Laporan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .recap-body {
            padding: 24px;
            height: calc(100vh - 56px);
            overflow-y: auto;
            box-sizing: border-box;
            font-family: 'Inter';
            background-color: var(--gray-50);
        }

        .recap-toolbar {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .recap-toolbar-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 16px;
            font-family: 'Inter';
        }

        .recap-toolbar-row {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: flex-end;
        }

        .recap-field { flex: 1 1 220px; }
        .recap-field.small { flex: 0 1 160px; }

        .recap-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.03em;
            margin-bottom: 8px;
            font-family: 'Inter';
        }

        .recap-select {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--gray-200);
            border-radius: 8px;
            font-size: 0.85rem;
            font-family: 'Inter';
            color: var(--black);
            background: var(--white);
            outline: none;
            transition: border-color 0.2s;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
        }

        .recap-select:focus {
            border-color: var(--dash-navy);
        }

        .recap-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            font-family: 'Inter';
            white-space: nowrap;
            transition: background 0.2s, transform 0.15s;
        }

        .recap-btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none !important; }

        .recap-btn-primary  { background: var(--dash-navy); color: var(--white); }
        .recap-btn-pdf      { background: var(--white); color: var(--danger); border: 1.5px solid var(--danger); }
        .recap-btn-excel    { background: var(--green); color: var(--white); }

        .recap-btn-primary:hover:not(:disabled) { background: var(--navy); transform: translateY(-1px); }
        .recap-btn-pdf:hover:not(:disabled)     { background: var(--danger-bg); transform: translateY(-1px); }
        .recap-btn-excel:hover:not(:disabled)   { background: #16a34a; transform: translateY(-1px); }

        .recap-preview-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            overflow: hidden;
        }

        #recap-placeholder {
            min-height: 55vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-400);
            font-size: 0.85rem;
            text-align: center;
            padding: 40px;
            flex-direction: column;
            gap: 12px;
            font-family: 'Inter';
        }

        /* Tabel polos read-only, dibangun dari headings/rows hasil generate() */
        #recap-table-wrap {
            display: none;
            overflow-x: auto;
            padding: 20px;
        }

        #recap-table-meta {
            font-size: 0.8rem;
            color: var(--gray-500);
            margin-bottom: 14px;
            font-family: 'Inter';
        }

        .recap-table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'Inter';
            font-size: 0.85rem;
        }

        .recap-table th,
        .recap-table td {
            border: 1px solid var(--gray-200);
            padding: 10px 12px;
            text-align: left;
            white-space: nowrap;
        }

        .recap-table thead th {
            background: var(--gray-50);
            font-weight: 700;
            color: var(--black);
        }

        .recap-table tbody tr:nth-child(even) { background: var(--gray-50); }

        .recap-table-empty {
            text-align: center;
            color: var(--gray-400);
            padding: 30px !important;
            white-space: normal !important;
        }

        /* ── Modal Preview PDF ── */
        .pdf-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .pdf-modal-overlay.show { display: flex; }

        .pdf-modal-box {
            background: var(--white);
            border-radius: 12px;
            width: min(820px, 100%);
            height: min(88vh, 1000px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .pdf-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid var(--gray-200);
            font-family: 'Inter';
        }

        .pdf-modal-title { font-weight: 700; font-size: 0.9rem; color: var(--black); }

        .pdf-modal-close {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--gray-500);
            font-size: 1.1rem;
            line-height: 1;
            padding: 4px;
        }

        .pdf-modal-close:hover { color: var(--black); }

        .pdf-modal-body { flex: 1; position: relative; background: var(--gray-100); }

        #pdf-modal-frame {
            width: 100%;
            height: 100%;
            border: none;
            display: none;
        }

        .pdf-modal-loading {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            color: var(--gray-500);
            font-family: 'Inter';
        }

        .pdf-modal-footer {
            padding: 12px 18px;
            border-top: 1px solid var(--gray-200);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* ── Responsive Mobile: Recap Laporan ── */
        @media (max-width: 768px) {
            .recap-body { padding: 16px; }
            .recap-toolbar { padding: 16px; }
            .recap-toolbar-row {
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
            }
            .recap-field,
            .recap-field.small { flex: 1 1 100%; width: 100%; }
            .pdf-modal-box { height: 92vh; border-radius: 8px; }
        }

        @media (max-width: 420px) {
            .recap-btn-primary { padding: 12px; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app">
  @include('partials.sidebar')
  <div class="main">
    @include('partials.topbar', ['title' => 'Recap Laporan'])

    <div class="recap-body">

      <div class="recap-toolbar">
        <div class="recap-toolbar-title">Recap Data Monitoring Jaringan Kampus</div>

        <form id="form-recap" class="recap-toolbar-row">
          @csrf
          <div class="recap-field">
            <label class="recap-label">Jenis Recap</label>
            <select name="type" id="select-type" class="recap-select" required>
              <option value="" disabled selected>-- Pilih jenis recap --</option>
              @foreach ($types as $key => $meta)
                <option value="{{ $key }}">{{ $meta['label'] }}</option>
              @endforeach
            </select>
          </div>

          <div class="recap-field small">
            <label class="recap-label">Periode</label>
            <select name="period" id="select-period" class="recap-select" required>
              <option value="1">1 Bulan Terakhir</option>
              <option value="3">3 Bulan Terakhir</option>
              <option value="6">6 Bulan Terakhir</option>
            </select>
          </div>

          <div class="recap-field small">
            <button type="submit" id="btn-generate" class="recap-btn recap-btn-primary" style="width:100%;">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <circle cx="11" cy="15" r="2.5"/>
                <line x1="12.8" y1="16.8" x2="14.5" y2="18.5"/>
              </svg>
              <span>Tampilkan</span>
            </button>
          </div>

          <div class="recap-field small" style="display:flex; gap:8px;">
            <button type="button" id="btn-preview-pdf" class="recap-btn recap-btn-pdf" style="flex:1;" disabled>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
              </svg>
              Preview PDF
            </button>
            <button type="button" id="btn-export-excel" class="recap-btn recap-btn-excel" style="flex:1;" disabled>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
              </svg>
              Excel
            </button>
          </div>
        </form>
      </div>

      <div class="recap-preview-card">
        <div id="recap-placeholder">
          <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          <div>Pilih jenis recap &amp; periode di atas, lalu klik <b style="color: var(--black);">"Tampilkan"</b><br>untuk melihat data.</div>
        </div>
        <!-- Data hasil generate ditampilkan sebagai tabel polos. Format surat
             resmi (kop, judul, ttd) tetap dipakai khusus saat export PDF/Excel. -->
        <div id="recap-table-wrap">
          <div id="recap-table-meta"></div>
          <table class="recap-table" id="recap-table"></table>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Modal Preview PDF -->
<div class="pdf-modal-overlay" id="pdf-modal-overlay">
  <div class="pdf-modal-box">
    <div class="pdf-modal-header">
      <div class="pdf-modal-title">Preview PDF</div>
      <button type="button" class="pdf-modal-close" id="pdf-modal-close" aria-label="Tutup">&times;</button>
    </div>
    <div class="pdf-modal-body">
      <div class="pdf-modal-loading" id="pdf-modal-loading">Memuat preview...</div>
      <iframe id="pdf-modal-frame" title="Preview PDF"></iframe>
    </div>
    <div class="pdf-modal-footer">
      <button type="button" class="recap-btn recap-btn-pdf" id="btn-close-preview">Tutup</button>
      <button type="button" class="recap-btn recap-btn-primary" id="btn-download-pdf">Download PDF</button>
    </div>
  </div>
</div>

<form id="form-export-pdf" action="{{ route('recap.export.pdf') }}" method="POST" style="display:none;">
    @csrf
</form>

<form id="form-export-excel" action="{{ route('recap.export.excel') }}" method="POST" style="display:none;">
    @csrf
</form>

<script>
const sidebar   = document.getElementById('sidebar');
const overlay   = document.getElementById('sidebarOverlay');
const hamburger = document.getElementById('hamburgerBtn');

function openSB() {
  sidebar?.classList.add('open');
  overlay?.classList.add('show');
  document.body.style.overflow = 'hidden';
}
function closeSB() {
  sidebar?.classList.remove('open');
  overlay?.classList.remove('show');
  document.body.style.overflow = '';
}
hamburger?.addEventListener('click', () => sidebar.classList.contains('open') ? closeSB() : openSB());
overlay?.addEventListener('click', closeSB);
</script>

<script>
    const placeholder   = document.getElementById('recap-placeholder');
    const tableWrap     = document.getElementById('recap-table-wrap');
    const tableMeta     = document.getElementById('recap-table-meta');
    const tableEl       = document.getElementById('recap-table');
    const btnGenerate   = document.getElementById('btn-generate');
    const btnPreviewPdf = document.getElementById('btn-preview-pdf');
    const btnExportXlsx = document.getElementById('btn-export-excel');

    function escapeHtml(value) {
        return String(value ?? '-').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }

    function renderTable(label, headings, rows) {
        tableMeta.textContent = label + ' — ' + rows.length + ' baris data';

        let thead = '<thead><tr>' + headings.map(h => `<th>${escapeHtml(h)}</th>`).join('') + '</tr></thead>';

        let tbody;
        if (!rows.length) {
            tbody = `<tbody><tr><td class="recap-table-empty" colspan="${headings.length}">Tidak ada data pada periode ini.</td></tr></tbody>`;
        } else {
            tbody = '<tbody>' + rows.map(row =>
                '<tr>' + row.map(cell => `<td>${escapeHtml(cell)}</td>`).join('') + '</tr>'
            ).join('') + '</tbody>';
        }

        tableEl.innerHTML = thead + tbody;
    }

    document.getElementById('form-recap').addEventListener('submit', async (e) => {
        e.preventDefault();

        const type   = document.getElementById('select-type').value;
        const period = document.getElementById('select-period').value;
        if (!type) return;

        btnGenerate.disabled = true;
        btnGenerate.textContent = 'Memuat Data...';

        try {
            const res = await fetch("{{ route('recap.generate') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ type, period })
            });

            if (!res.ok) throw new Error('Gagal generate recap');

            const data = await res.json();

            // Tampilkan data sebagai tabel polos. Format surat resmi baru
            // dipakai belakangan, khusus saat preview/export PDF & Excel.
            placeholder.style.display = 'none';
            tableWrap.style.display = 'block';
            renderTable(data.label, data.headings, data.rows);

            btnPreviewPdf.disabled = false;
            btnExportXlsx.disabled = false;
        } catch (err) {
            alert('Terjadi kesalahan koneksi saat memuat data rekapitulasi.');
            console.error(err);
        } finally {
            btnGenerate.disabled = false;
            btnGenerate.textContent = 'Tampilkan';
        }
    });

    // ── Modal Preview PDF ──
    const pdfOverlay  = document.getElementById('pdf-modal-overlay');
    const pdfFrame    = document.getElementById('pdf-modal-frame');
    const pdfLoading  = document.getElementById('pdf-modal-loading');

    function openPdfModal() {
        pdfOverlay.classList.add('show');
        pdfFrame.style.display = 'none';
        pdfLoading.style.display = 'flex';
        // cache-bust supaya selalu ambil preview terbaru dari session draft
        pdfFrame.src = "{{ route('recap.preview.pdf') }}?t=" + Date.now();
    }

    function closePdfModal() {
        pdfOverlay.classList.remove('show');
        pdfFrame.src = '';
    }

    pdfFrame.addEventListener('load', () => {
        pdfLoading.style.display = 'none';
        pdfFrame.style.display = 'block';
    });

    btnPreviewPdf.addEventListener('click', openPdfModal);
    document.getElementById('pdf-modal-close').addEventListener('click', closePdfModal);
    document.getElementById('btn-close-preview').addEventListener('click', closePdfModal);
    pdfOverlay.addEventListener('click', (e) => { if (e.target === pdfOverlay) closePdfModal(); });

    document.getElementById('btn-download-pdf').addEventListener('click', () => {
        document.getElementById('form-export-pdf').submit();
    });

    document.getElementById('btn-export-excel').addEventListener('click', () => {
        document.getElementById('form-export-excel').submit();
    });
</script>
</body>
</html>