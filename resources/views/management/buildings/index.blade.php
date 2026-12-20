<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NMS-Poliban – Peta Jaringan</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css"/>
<link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>
  @if(session('success'))
    <script>
        window.__pendingToast = { type: 'success', title: 'Berhasil', message: {!! json_encode(session('success')) !!} };
    </script>
@endif

@if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                alert("Gagal menyimpan/mengubah data:\n{!! $errors->first() !!}");
            }, 500);
        });
    </script>
@endif

<div class="modal-overlay" id="modalOverlay">
  <form class="modal" id="buildingForm" action="{{ route('buildings.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="_method" value="" id="methodPut">
    <input type="hidden" name="latitude" id="fLat">
    <input type="hidden" name="longitude" id="fLng">
    <div class="modal-header">
      <span class="modal-title" id="modalTitle">Tambah Lokasi Bangunan</span>
      <button type="button" class="modal-close" id="modalClose">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="modal-coord">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 2a8 8 0 0 1 8 8c0 5.25-8 14-8 14S4 15.25 4 10a8 8 0 0 1 8-8z"/></svg>
      Koordinat: <span id="modalCoord">—</span>
    </div>

    <div class="form-field">
      <label class="form-label">Nama Gedung / Lokasi</label>
      <input type="text" class="form-input" id="fNama" name="nama_bangunan" placeholder="cth. Gedung A" required>
    </div>

    <div class="form-field">
      <label class="form-label">Deskripsi / Keterangan</label>
      <input type="text" class="form-input" id="fKeterangan" name="deskripsi" placeholder="Opsional">
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-cancel" id="btnCancel">Batal</button>
      <button type="button" class="btn-save" id="btnSubmitBuilding">Simpan Lokasi</button>
    </div>
  </form>
</div>

<div class="modal-overlay" id="confirmSaveOverlay">
  <div class="modal" id="confirmSaveModal" style="max-width:340px;">
    <div class="modal-header">
      <span class="modal-title">Konfirmasi Simpan</span>
    </div>
    <div style="padding: 2px 0 20px; font-size:0.85rem; color:#475569; line-height:1.55;">
      Periksa kembali data lokasi bangunan yang Anda masukkan. Lanjutkan menyimpan, atau batalkan untuk mengubah data terlebih dahulu.
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-cancel" id="confirmSaveCancel">Batal</button>
      <button type="button" class="btn-save" id="confirmSaveProceed">Ya, Simpan</button>
    </div>
  </div>
</div>

<div class="modal-overlay" id="confirmDeleteOverlay">
  <div class="modal" id="confirmDeleteModal" style="max-width:340px;">
    <div class="modal-header">
      <span class="modal-title">Hapus Lokasi Bangunan</span>
    </div>
    <div style="padding: 2px 0 20px; font-size:0.85rem; color:#475569; line-height:1.55;">
      Apakah Anda yakin ingin menghapus <strong id="confirmDeleteName">bangunan ini</strong>? Data yang terhapus tidak dapat dikembalikan.
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-cancel" id="confirmDeleteCancel">Batal</button>
      <button type="button" class="btn-save" id="confirmDeleteProceed" style="background:#ef4444;">Ya, Hapus</button>
    </div>
  </div>
</div>

<form id="deleteForm" method="POST" action="" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<div class="toast-container" id="toastContainer"></div>

<div class="bottom-sheet-overlay" id="bsOverlay"></div>
<div class="bottom-sheet" id="bottomSheet">
  <div class="bs-handle"></div>
  <div class="bs-header">
    <span class="bs-title" id="bsTitle">—</span>
    <button class="bs-close" id="bsClose">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
  </div>
  <div class="bs-body" id="bsBody"></div>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app">
  @include('partials.sidebar')
  <div class="main">
    @include('partials.topbar', ['title' => 'Peta Jaringan']) 
    <div class="peta-body">
      <div class="panel" id="panel">
        <div class="panel-handle" id="panelHandle"></div>
        <div class="panel-search">
          <div class="search-wrap">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" class="search-input" id="searchInput" placeholder="Cari gedung...">
          </div>
          <button class="btn-filter-panel" id="filterBtn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
          </button>
        </div>
        <div class="filter-bar" id="filterBar">
          <span class="filter-chip active" data-filter="all">Semua</span>
          <span class="filter-chip" data-filter="hidup">Aktif</span>
          <span class="filter-chip" data-filter="mati">Mati</span>
        </div>
        <div class="building-list" id="buildingList"></div>
        <div class="panel-pagination">
          <span class="pg-info" id="pgInfo">0 gedung</span>
          <div class="pg-btns" id="pgBtns"></div>
        </div>
      </div>

      <div class="map-wrap" style="position:relative">
        <div id="map"></div>

        <div class="loc-search-wrap">
          <div class="loc-search-box">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" class="loc-search-input" id="locSearchInput" placeholder="Cari lokasi di peta..." autocomplete="off">
            <button class="loc-search-clear" id="locSearchClear">
              <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
              </svg>
            </button>
          </div>
          <div class="loc-results" id="locResults"></div>
        </div>

        <div class="map-hint" id="mapHint">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 2a8 8 0 0 1 8 8c0 5.25-8 14-8 14S4 15.25 4 10a8 8 0 0 1 8-8z"/></svg>
          Klik di peta untuk menambah lokasi Bangunan
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>

let buildings = [
    @foreach($buildings as $b)
    {
        id: {{ $b->id }},
        kode: {!! json_encode($b->kode_bangunan) !!}, 
        name: {!! json_encode($b->nama_bangunan) !!},
        hidup: {{ $b->devices->where('status', 'up')->count() }},
        mati: {{ $b->devices->where('status', 'down')->count() }},
        lat: {{ (float) ($b->latitude ?? 0) }},
        lng: {{ (float) ($b->longitude ?? 0) }},
        issues: {!! $b->deskripsi ? json_encode([$b->deskripsi]) : '[]' !!},
        devices: {!! json_encode($b->devices->map(function ($d) {
            return [
                'id'        => $d->id,
                'nama'      => $d->nama_device,
                'hostname'  => $d->hostname,
                'ip'        => $d->ip_address,
                'interface' => $d->interface,
                'status'    => $d->status,
            ];
        })->values()) !!}
    },
    @endforeach
];

let nextId = buildings.length > 0 ? Math.max(...buildings.map(b => b.id)) + 1 : 1;
let selectedId = null;
let pendingLatLng = null;
const markerMap = {};

const initLat = buildings.length 
    ? buildings.reduce((s, b) => s + b.lat, 0) / buildings.length 
    : -3.4400;
const initLng = buildings.length 
    ? buildings.reduce((s, b) => s + b.lng, 0) / buildings.length 
    : 114.8510;

const map = L.map('map', { center: [initLat, initLng], zoom: 17, zoomControl: false, attributionControl: false });
L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager_nolabels/{z}/{x}/{y}{r}.png', {
  attribution: '© OpenStreetMap © CARTO',
  maxZoom: 20,
}).addTo(map);

function wifiSVG() {
  return `<svg class="wm-icon" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/>
  </svg>`;
}

function dotColor(b) {
  const total = b.hidup + b.mati;
  if (total === 0) return 'gray'; // FIX: bangunan tanpa device -> dot netral, bukan hijau/merah
  if (b.mati > 0) return 'red';
  return 'green';
}
function statusClass(b) {
  const total = b.hidup + b.mati;
  if (total === 0) return ''; // FIX: bangunan tanpa device -> tanpa warna border (netral)
  if (b.mati > 0) return 'status-mati';
  return 'status-ok';
}

// ── DAFTAR DEVICE PER BANGUNAN ───────────────────────────────
function deviceStatusBadge(status) {
  const isUp = status === 'up';
  return `<span style="font-size:0.62rem;font-weight:700;padding:2px 7px;border-radius:5px;background:${isUp ? '#dcfce7' : '#fee2e2'};color:${isUp ? '#16a34a' : '#dc2626'};white-space:nowrap;">${isUp ? 'UP' : 'DOWN'}</span>`;
}

function renderDeviceListHTML(devices) {
  if (!devices || !devices.length) {
    return `<div style="text-align:center;color:#94a3b8;font-size:0.72rem;padding:12px 0;">Belum ada device terhubung</div>`;
  }
  return devices.map(d => `
    <div style="display:flex;align-items:center;gap:8px;padding:7px 2px;border-bottom:1px solid #f1f5f9;">
      <span class="tag-dot ${d.status === 'up' ? 'green' : 'red'}" style="flex-shrink:0;"></span>
      <div style="flex:1;min-width:0;">
        <div style="font-size:0.78rem;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${d.nama || d.hostname || 'Tanpa Nama'}</div>
        <div style="font-size:0.68rem;color:#94a3b8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${d.ip || d.hostname || '-'}</div>
      </div>
      ${deviceStatusBadge(d.status)}
    </div>`).join('');
}

function makeDeviceSectionHTML(b, idPrefix) {
  const total = (b.devices || []).length;
  const listId = `${idPrefix}-${b.id}`;
  return `
    <div class="pop-divider"></div>
    <div class="pop-devices-toggle" onclick="toggleDeviceList(this)" style="display:flex;align-items:center;justify-content:space-between;cursor:pointer;padding:9px 0;font-size:0.78rem;font-weight:700;color:#0b1f3a;">
      <span>Daftar Device (${total})</span>
      <svg class="pdt-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="transition:transform .2s;flex-shrink:0;"><polyline points="6 9 12 15 18 9"/></svg>
    </div>
    <div class="pop-devices-list" id="${listId}" style="display:none;max-height:180px;overflow-y:auto;">
      ${renderDeviceListHTML(b.devices)}
    </div>`;
}

function toggleDeviceList(el) {
  const list = el.nextElementSibling;
  const chevron = el.querySelector('.pdt-chevron');
  const isOpen = list.style.display === 'block';
  list.style.display = isOpen ? 'none' : 'block';
  if (chevron) chevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
}

function makeIcon(b) {
  const total = b.hidup + b.mati ;
  const html  = `<div class="wm-wrap"><div class="wm ${statusClass(b)}">${wifiSVG()}<span>${b.hidup}/${total}</span><div class="wm-dot ${dotColor(b)}"></div></div></div>`;
  return L.divIcon({ html, className:'', iconAnchor:[40, 42], popupAnchor:[0, -44] });
}

function makePopup(b) {
  const total = b.hidup + b.mati ;
  const issueHTML = b.issues.length ? `<div class="pop-divider"></div>
       <div class="pop-issue-section">
         <div class="pop-issue-heading">
           <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
           Kerusakan Terdeteksi (${b.issues.length})
         </div>
         <div class="pop-issue-list">
           ${b.issues.map((issue, idx) => `<div class="pop-issue-item"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><span>${idx + 1}. ${issue}</span></div>`).join('')}
         </div>
       </div>` : '';

  return `<div class="pop">
    <div class="pop-head"><span class="pop-title">${b.name}</span></div>
    <div class="pop-row"><span>Total AP</span><span>${total}</span></div>
    <div class="pop-row"><span>AP Aktif</span><span style="color:#22c55e;font-weight:700">${b.hidup}</span></div>
    <div class="pop-row"><span>AP Mati</span><span style="color:#ef4444;font-weight:700">${b.mati}</span></div>
    ${(b.hidup || b.mati) ? `<div class="pop-tags">
      ${b.hidup ? `<span class="pop-tag green"><span class="tag-dot green"></span>Hidup ${b.hidup}</span>` : ''}
      ${b.mati  ? `<span class="pop-tag red"><span class="tag-dot red"></span>Mati ${b.mati}</span>`    : ''}
    </div>` : ''}
    ${issueHTML}
    ${makeDeviceSectionHTML(b, 'pop-dev')}
    <div style="display:flex; gap:8px; margin-top:15px; border-top:1px solid #f1f5f9; padding-top:12px;">
      <button onclick="editBuilding(${b.id})" style="flex:1; padding:7px; background:#3b82f6; color:#fff; border:none; border-radius:6px; font-weight:700; cursor:pointer; font-family:'Plus Jakarta Sans',sans-serif; font-size:0.75rem;">Edit</button>
      <button onclick="deleteBuilding(${b.id})" style="flex:1; padding:7px; background:#ef4444; color:#fff; border:none; border-radius:6px; font-weight:700; cursor:pointer; font-family:'Plus Jakarta Sans',sans-serif; font-size:0.75rem;">Hapus</button>
    </div>
  </div>`;
}

function showDesktopPopup(b, marker) {
  const popup = L.popup({ maxWidth: 300 })
    .setLatLng(marker.getLatLng())
    .setContent(makePopup(b));
  map.openPopup(popup); // otomatis menutup popup lain yang sedang terbuka
}

function addMarker(b) {
  if (markerMap[b.id]) { map.removeLayer(markerMap[b.id]); }
  const m = L.marker([b.lat, b.lng], { icon: makeIcon(b) }).addTo(map);

  m.on('click', function(e) {

    L.DomEvent.stopPropagation(e);

    console.log('[CEK] Marker diklik ->', b.name, '| isMobile:', isMobile());

    if (isMobile()) {
      map.closePopup(); openBottomSheet(b);
    } else {
      showDesktopPopup(b, m);
      console.log('[CEK] Popup detail dibuka untuk:', b.name);
    }
  });
  markerMap[b.id] = m;
}

buildings.forEach(b => addMarker(b));

map.on('click', function(e) {
    console.log('[CEK] Peta diklik pada koordinat:', e.latlng);

    document.getElementById('modalCoord').textContent = `${e.latlng.lat.toFixed(6)}, ${e.latlng.lng.toFixed(6)}`;
    document.getElementById('fLat').value = e.latlng.lat;
    document.getElementById('fLng').value = e.latlng.lng;
    document.getElementById('fNama').value = '';
    document.getElementById('fKeterangan').value = '';

    const form = document.getElementById('buildingForm');
    form.action = "{{ route('buildings.store') }}";
    document.getElementById('methodPut').value = '';
    document.getElementById('methodPut').disabled = true; // pastikan terkirim sebagai POST murni
    document.getElementById('modalTitle').textContent = 'Tambah Lokasi Bangunan';
    document.getElementById('modalOverlay').classList.add('open');

    console.log('[CEK] Modal "Tambah Lokasi Bangunan" dibuka.');
});

function closeModal() { 
    document.getElementById('modalOverlay').classList.remove('open');
    console.log('[CEK] Modal form ditutup.');
}
document.getElementById('modalClose').addEventListener('click', closeModal);
document.getElementById('btnCancel').addEventListener('click', closeModal);
document.getElementById('modalOverlay').addEventListener('click', e => { 
    if(e.target === e.currentTarget) closeModal(); 
});

// ── Konfirmasi Simpan (batal / lanjutkan) sebelum form dikirim ──────
const confirmSaveOverlay = document.getElementById('confirmSaveOverlay');
const buildingFormEl     = document.getElementById('buildingForm');

document.getElementById('btnSubmitBuilding').addEventListener('click', () => {
  if (!buildingFormEl.checkValidity()) {
    buildingFormEl.reportValidity(); // munculkan validasi bawaan browser (field required, pattern CIDR, dll)
    return;
  }
  confirmSaveOverlay.classList.add('open');
  console.log('[CEK] Konfirmasi simpan dibuka.');
});

document.getElementById('confirmSaveCancel').addEventListener('click', () => {
  confirmSaveOverlay.classList.remove('open');
  console.log('[CEK] Simpan dibatalkan, kembali ke form.');
});

document.getElementById('confirmSaveProceed').addEventListener('click', () => {
  confirmSaveOverlay.classList.remove('open');
  buildingFormEl.submit();
});

confirmSaveOverlay.addEventListener('click', e => {
  if (e.target === e.currentTarget) confirmSaveOverlay.classList.remove('open');
});

let activeFilter = 'all';
let searchQuery  = '';
let currentPage  = 1;
const PER_PAGE   = 4;

function getFiltered() {
  return buildings.filter(b => {
    const ms = b.name.toLowerCase().includes(searchQuery.toLowerCase());
    const mf = activeFilter === 'all'   ? true
             : activeFilter === 'hidup' ? b.hidup > 0
             : activeFilter === 'mati'  ? b.mati  > 0 
              : true;
    return ms && mf;
  });
}

function renderPagination(total, totalPages) {
  const pgInfo = document.getElementById('pgInfo');
  const pgBtns = document.getElementById('pgBtns');
  pgInfo.textContent = `${total} gedung • hal. ${currentPage}/${totalPages || 1}`;

  let html = `<button class="pg-btn" id="pgPrev" ${currentPage <= 1 ? 'disabled' : ''}><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg></button>`;
  const pages = [];
  if (totalPages <= 3) { for (let i = 1; i <= totalPages; i++) pages.push(i); } 
  else if (currentPage === 1) { pages.push(1, 2, 3); } 
  else if (currentPage === totalPages) { pages.push(totalPages - 2, totalPages - 1, totalPages); } 
  else { pages.push(currentPage - 1, currentPage, currentPage + 1); }

  pages.forEach(p => { html += `<button class="pg-btn${p === currentPage ? ' active' : ''}" data-page="${p}">${p}</button>`; });
  html += `<button class="pg-btn" id="pgNext" ${currentPage >= totalPages ? 'disabled' : ''}><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></button>`;
  
  pgBtns.innerHTML = html;

  document.getElementById('pgPrev')?.addEventListener('click', () => { currentPage--; renderList(); });
  document.getElementById('pgNext')?.addEventListener('click', () => { currentPage++; renderList(); });
  pgBtns.querySelectorAll('[data-page]').forEach(btn => {
    btn.addEventListener('click', () => { currentPage = +btn.dataset.page; renderList(); });
  });
}

function renderList() {
  const list      = document.getElementById('buildingList');
  const filtered  = getFiltered();
  const totalPages = Math.ceil(filtered.length / PER_PAGE);

  if (currentPage > totalPages && totalPages > 0) currentPage = 1;
  const start = (currentPage - 1) * PER_PAGE;
  const slice = filtered.slice(start, start + PER_PAGE);

  list.innerHTML = slice.map(b => {
    const total    = b.hidup + b.mati;
    const hasIssue = b.issues.length > 0;
    return `<div class="building-card${selectedId===b.id?' selected':''}" data-id="${b.id}">
      <div class="building-card-top">
        <span class="building-name">${b.name}</span>
        <span class="building-count">${b.hidup}/${total}</span>
      </div>
      <div class="building-tags">
        ${b.hidup ? `<span class="tag"><span class="tag-dot green"></span>Hidup ${String(b.hidup).padStart(2,'0')}</span>` : ''}
        ${b.mati  ? `<span class="tag"><span class="tag-dot red"></span>Mati ${String(b.mati).padStart(2,'0')}</span>` : ''}
        ${hasIssue   ? `<span class="tag" style="border-color:#fca5a5;color:#dc2626;background:#fee2e2">⚠ ${b.issues.length} Kerusakan</span>` : ''}
      </div>
    </div>`;
  }).join('') || `<div style="text-align:center;padding:2rem;color:var(--gray-400);font-size:.82rem;">Tidak ada gedung ditemukan</div>`;

  renderPagination(filtered.length, totalPages);

  list.querySelectorAll('.building-card').forEach(card => {
    card.addEventListener('click', () => {
      const id = +card.dataset.id;
      const b  = buildings.find(x => x.id === id);
      selectedId = id;
      renderList();
      if (isMobile()) closePanel(); // tutup panel biar peta + marker kelihatan
      map.flyTo([b.lat, b.lng], 18, { duration: 1 });
      setTimeout(() => {
         if(isMobile()) openBottomSheet(b);
         else showDesktopPopup(b, markerMap[id]);
      }, 900);
    });
  });
}

document.getElementById('searchInput').addEventListener('input', function() { searchQuery = this.value; currentPage = 1; renderList(); });
document.getElementById('filterBtn').addEventListener('click', function() { document.getElementById('filterBar').classList.toggle('open'); this.classList.toggle('active'); });
document.querySelectorAll('.filter-chip').forEach(chip => {
  chip.addEventListener('click', function() {
    document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
    this.classList.add('active');
    activeFilter = this.dataset.filter;
    currentPage = 1; renderList();
  });
});
renderList();

const locInput   = document.getElementById('locSearchInput');
const locResults = document.getElementById('locResults');
const locClear   = document.getElementById('locSearchClear');
let locTimer     = null;
let locMarker    = null;

function showLocResults(html) { locResults.innerHTML = html; locResults.classList.add('show'); }
function hideLocResults() { locResults.classList.remove('show'); }

async function searchLocation(query) {
  showLocResults(`<div class="loc-spinner">Mencari lokasi...</div>`);
  try {
    const res  = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=6&countrycodes=id`, { headers: { 'Accept-Language': 'id' } });
    const data = await res.json();
    if (!data.length) { showLocResults(`<div class="loc-result-empty">Lokasi tidak ditemukan</div>`); return; }

    const html = data.map((item, i) => `
      <div class="loc-result-item" data-lat="${item.lat}" data-lng="${item.lon}" data-name="${item.display_name.split(',')[0]}">
        <div class="loc-result-icon"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 2a8 8 0 0 1 8 8c0 5.25-8 14-8 14S4 15.25 4 10a8 8 0 0 1 8-8z"/></svg></div>
        <div>
          <div class="loc-result-name">${item.display_name.split(',').slice(0,2).join(', ')}</div>
          <div class="loc-result-coord">${parseFloat(item.lat).toFixed(5)}, ${parseFloat(item.lon).toFixed(5)}</div>
        </div>
      </div>`).join('');

    showLocResults(html);

    locResults.querySelectorAll('.loc-result-item').forEach(item => {
      item.addEventListener('click', () => {
        const lat  = parseFloat(item.dataset.lat);
        const lng  = parseFloat(item.dataset.lng);
        const name = item.dataset.name;
        locInput.value = name; locClear.classList.add('show'); hideLocResults();
        if (locMarker) map.removeLayer(locMarker);
        locMarker = L.marker([lat, lng], {
          icon: L.divIcon({ html: `<div style="background:#0b1f3a;color:#fff;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 10px rgba(0,0,0,.3);border:2px solid #fff;font-size:14px;">📍</div>`, className: '', iconAnchor: [14, 28] })
        }).addTo(map).bindPopup(`<b>${name}</b>`, { offset: [0, -28] }).openPopup();
        map.flyTo([lat, lng], 17, { duration: 1.2 });
      });
    });
  } catch (err) { showLocResults(`<div class="loc-result-empty">Gagal mencari lokasi</div>`); }
}

locInput.addEventListener('input', function() {
  const q = this.value.trim();
  locClear.classList.toggle('show', q.length > 0);
  clearTimeout(locTimer);
  if (q.length < 3) { hideLocResults(); return; }
  locTimer = setTimeout(() => searchLocation(q), 500);
});
locClear.addEventListener('click', () => { locInput.value = ''; locClear.classList.remove('show'); hideLocResults(); if (locMarker) { map.removeLayer(locMarker); locMarker = null; } locInput.focus(); });
document.addEventListener('click', e => { if (!e.target.closest('.loc-search-wrap')) hideLocResults(); });
document.querySelector('.loc-search-wrap').addEventListener('click', e => e.stopPropagation());

const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarOverlay');
const hamburger = document.getElementById('hamburgerBtn');

function openSB() {
  sidebar.classList.add('open');
  overlay.classList.add('show');
  document.body.style.overflow = 'hidden';
  if (isMobile()) panelEl.classList.add('panel-hidden');
}
function closeSB() {
  sidebar.classList.remove('open');
  overlay.classList.remove('show');
  document.body.style.overflow = '';
  if (isMobile()) panelEl.classList.remove('panel-hidden');
  console.log('[CEK] Sidebar DITUTUP.');
}
hamburger.addEventListener('click', () => sidebar.classList.contains('open') ? closeSB() : openSB());
overlay.addEventListener('click', closeSB);

// ── Fix tinggi sidebar mobile (terkunci ke ukuran terkecil viewport) ──
function setRealVh() {
  const vh = window.innerHeight * 0.01;
  document.documentElement.style.setProperty('--real-vh', `${vh}px`);
}
setRealVh();
window.addEventListener('resize', setRealVh);
window.addEventListener('orientationchange', setRealVh);

setTimeout(() => map.invalidateSize({ pan: false }), 300);

const panelEl = document.getElementById('panel');

function isPanelOpen() { return !panelEl.classList.contains('panel-collapsed'); }
function openPanel()  { panelEl.classList.remove('panel-collapsed'); }
function closePanel() { panelEl.classList.add('panel-collapsed'); }

panelEl.addEventListener('click', (e) => {
  if (!isMobile()) return;

  if (!isPanelOpen()) { openPanel(); return; }
  if (e.target.closest('.panel-handle') || e.target.closest('.panel-search')) {
    if (e.target.closest('#searchInput') || e.target.closest('.btn-filter-panel')) return;
    closePanel();
  }
});

map.on('click', () => { if (isMobile()) closePanel(); });

const bsOverlay   = document.getElementById('bsOverlay');
const bottomSheet = document.getElementById('bottomSheet');
const bsClose     = document.getElementById('bsClose');

function isMobile() { return window.innerWidth <= 768; }

function openBottomSheet(b) {
  const total = b.hidup + b.mati ;
  document.getElementById('bsTitle').textContent = b.name;
  const issueHTML = b.issues.length ? `
    <div class="bs-issue-section">
      <div class="bs-issue-heading"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> Kerusakan Terdeteksi (${b.issues.length})</div>
      <div class="bs-issue-list">${b.issues.map((issue, i) => `<div class="bs-issue-item"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg><span>${i+1}. ${issue}</span></div>`).join('')}</div>
    </div>` : '';

  document.getElementById('bsBody').innerHTML = `
    ${issueHTML}
    ${makeDeviceSectionHTML(b, 'bs-dev')}
    
    <div style="display:flex; gap:8px; margin-top:15px; border-top:1px solid #f1f5f9; padding-top:15px;">
      <button onclick="editBuilding(${b.id})" style="flex:1; padding:10px; background:#3b82f6; color:#fff; border:none; border-radius:8px; font-weight:700; cursor:pointer; font-family:'Plus Jakarta Sans',sans-serif; font-size:0.85rem;">Edit Lokasi</button>
      <button onclick="deleteBuilding(${b.id})" style="flex:1; padding:10px; background:#ef4444; color:#fff; border:none; border-radius:8px; font-weight:700; cursor:pointer; font-family:'Plus Jakarta Sans',sans-serif; font-size:0.85rem;">Hapus Lokasi</button>
    </div>`;

  bsOverlay.classList.add('open');
  requestAnimationFrame(() => bottomSheet.classList.add('open'));
}

function closeBottomSheet() { bottomSheet.classList.remove('open'); bsOverlay.classList.remove('open'); }
bsClose.addEventListener('click', closeBottomSheet);
bsOverlay.addEventListener('click', closeBottomSheet);

let bsTouchY = 0;
bottomSheet.addEventListener('touchstart', e => { bsTouchY = e.touches[0].clientY; }, { passive: true });
bottomSheet.addEventListener('touchend', e => { if (e.changedTouches[0].clientY - bsTouchY > 60) closeBottomSheet(); }, { passive: true });

function editBuilding(id) {
    const b = buildings.find(x => x.id === id);
    if(!b) return;

    // Masukkan data ke dalam Form Edit
    document.getElementById('fNama').value = b.name;
    document.getElementById('fLat').value = b.lat;
    document.getElementById('fLng').value = b.lng;
    document.getElementById('fKeterangan').value = b.issues.length ? b.issues[0] : '';
    document.getElementById('modalCoord').textContent = `${b.lat.toFixed(6)}, ${b.lng.toFixed(6)}`;

    // Setel ulang konfigurasi Form untuk metode Update menggunakan Route Name Laravel
    const form = document.getElementById('buildingForm');
    
    // Helper route() Laravel merender URL dasar, lalu replace() memasukkan ID secara dinamis
    let updateUrl = "{{ route('buildings.update', ':id') }}";
    form.action = updateUrl.replace(':id', id); 
    
    document.getElementById('methodPut').value = 'PUT'; // Deklarasi method spoofing PUT untuk Laravel
    document.getElementById('methodPut').disabled = false;
    document.getElementById('modalTitle').textContent = 'Edit Lokasi Bangunan';

    // Tutup popup Leaflet aktif & buka modal form
    map.closePopup();
    if(isMobile()) closeBottomSheet();
    document.getElementById('modalOverlay').classList.add('open');
}

let pendingDeleteId = null;
const confirmDeleteOverlay = document.getElementById('confirmDeleteOverlay');

function deleteBuilding(id) {
    const b = buildings.find(x => x.id === id);
    pendingDeleteId = id;
    document.getElementById('confirmDeleteName').textContent = b ? b.name : 'bangunan ini';

    map.closePopup();
    if (isMobile()) closeBottomSheet();

    confirmDeleteOverlay.classList.add('open');
    console.log('[CEK] Konfirmasi hapus dibuka untuk id:', id);
}

document.getElementById('confirmDeleteCancel').addEventListener('click', () => {
    confirmDeleteOverlay.classList.remove('open');
    pendingDeleteId = null;
    console.log('[CEK] Hapus dibatalkan.');
});

document.getElementById('confirmDeleteProceed').addEventListener('click', () => {
    if (pendingDeleteId === null) return;
    const form = document.getElementById('deleteForm');

    let deleteUrl = "{{ route('buildings.destroy', ':id') }}";
    form.action = deleteUrl.replace(':id', pendingDeleteId);

    confirmDeleteOverlay.classList.remove('open');
    form.submit();
});

confirmDeleteOverlay.addEventListener('click', e => {
    if (e.target === e.currentTarget) {
        confirmDeleteOverlay.classList.remove('open');
        pendingDeleteId = null;
    }
});

function autoFlyToDensestCluster() {
    if (buildings.length === 0) return;

    const RADIUS_KM = 0.5; // radius 500 meter — sesuaikan jika perlu

    function distKm(a, b) {
        const R = 6371;
        const dLat = (b.lat - a.lat) * Math.PI / 180;
        const dLng = (b.lng - a.lng) * Math.PI / 180;
        const s = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(a.lat * Math.PI/180) * Math.cos(b.lat * Math.PI/180) *
                  Math.sin(dLng/2) * Math.sin(dLng/2);
        return R * 2 * Math.atan2(Math.sqrt(s), Math.sqrt(1 - s));
    }

    let bestBuilding  = buildings[0];
    let bestCount     = 0;
    let bestCenterLat = buildings[0].lat;
    let bestCenterLng = buildings[0].lng;

    buildings.forEach(b => {
        const neighbors = buildings.filter(other => distKm(b, other) <= RADIUS_KM);
        if (neighbors.length > bestCount) {
            bestCount = neighbors.length;
            bestCenterLat = neighbors.reduce((sum, n) => sum + n.lat, 0) / neighbors.length;
            bestCenterLng = neighbors.reduce((sum, n) => sum + n.lng, 0) / neighbors.length;
            bestBuilding  = b;
        }
    });

    map.flyTo([bestCenterLat, bestCenterLng], 18, { duration: 1.8 });
    console.log(`Auto-fly ke cluster dengan ${bestCount} gedung terdekat`);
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

if (window.__pendingToast) {
  showToast(window.__pendingToast.type, window.__pendingToast.title, window.__pendingToast.message);
}

</script>
</body>
</html>