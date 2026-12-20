<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NMS-Poliban – Perangkat</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>
<body> 

<div class="toast-container" id="toastContainer"></div> 
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app">
  @include('partials.sidebar')
  <div class="main">

    <div class="modal-overlay" id="modalConfirmOverlay" style="z-index: 9999;">
        <div class="modal" style="max-width: 380px; text-align: center; padding: 2rem 1.5rem;">
            <div style="color: var(--yellow); margin-bottom: 1rem;">
                <svg width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <h3 style="font-family: 'Inter'; font-size: 1.15rem; font-weight: 800; color: var(--black); margin-bottom: 0.5rem;">Konfirmasi Simpan</h3>
            <p style="font-size: 0.85rem; color: var(--gray-500); margin-bottom: 1.5rem; line-height: 1.5;">Apakah Anda yakin data yang dimasukkan sudah benar? Data akan disimpan ke dalam sistem.</p>
            <div style="display: flex; gap: 10px; justify-content: center;">
                <button type="button" class="btn-cancel" onclick="closeConfirmModal()" style="flex: 1;">Batal</button>
                <button type="button" class="btn-save" id="btnConfirmProceed" style="flex: 1;">Ya, Simpan</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modalTypeOverlay">
        <div class="modal">
            <div class="modal-header">
                <span class="modal-title">Tambah Tipe Perangkat</span>
                <button type="button" class="modal-close" id="modalTypeClose">✕</button>
            </div>
            <form id="formAddType" action="{{ route('device-types.store') }}" method="POST">
                @csrf
                <div class="form-field">
                    <label class="form-label">Nama Tipe Perangkat</label>
                    <input type="text" name="nama" class="form-input" placeholder="Contoh: Router, Switch, Access Point" required>
                </div>
                <div class="form-field">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-input" rows="4"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" id="btnTypeCancel">Batal</button>
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="modalOverlay">
        <div class="modal">
            <div class="modal-header">
                <span class="modal-title">Tambah Perangkat</span>
                <button type="button" class="modal-close" id="modalClose">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <form id="formAddDevice" action="{{ route('devices.store') }}" method="POST">
                @csrf
                <div class="form-field">
                    <label class="form-label">Nama Device <span style="color:var(--gray-400); font-weight:400;">(Opsional)</span></label>
                    <input type="text" class="form-input" name="nama_device" value="{{ old('nama_device') }}" placeholder="Kosongkan untuk pakai hostname">
                </div>
                <div class="form-field">
                    <label class="form-label">MAC Address</label>
                    <input type="text" class="form-input" name="mac_address" value="{{ old('mac_address') }}" placeholder="cth. 02:8A:C3:55:E1:90" required>
                </div>
                <div class="form-field">
                    <label class="form-label">Interface</label>
                    <select class="form-input" name="interface" required>
                        <option value="" disabled selected>Pilih Interface</option>
                        @foreach($interfaces as $interface)
                            <option value="{{ $interface }}" {{ old('interface') == $interface ? 'selected' : '' }}>
                                {{ $interface }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label class="form-label">Tipe Perangkat</label>
                    <select class="form-input" name="device_type_id" required>
                        <option value="" disabled selected>Pilih Tipe</option>
                        @foreach($deviceTypes as $type)
                            <option value="{{ $type->id }}" {{ old('device_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label class="form-label">Lokasi Bangunan</label>
                    <select class="form-input" name="building_id" required>
                        <option value="" disabled selected>Pilih Gedung</option>
                        @foreach($buildings as $building)
                            <option value="{{ $building->id }}" {{ old('building_id') == $building->id ? 'selected' : '' }}>
                                {{ $building->nama_bangunan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" id="btnCancel">Batal</button>
                    <button type="submit" class="btn-save">Tambah Perangkat</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="modalEditTypeOverlay">
        <div class="modal">
            <div class="modal-header">
                <span class="modal-title">Edit Tipe Perangkat</span>
                <button type="button" class="modal-close" onclick="closeEditTypeModal()">✕</button>
            </div>
            <form id="formEditType" method="POST">
                @csrf
                @method('PUT')
                <div class="form-field">
                    <label class="form-label">Nama Tipe</label>
                    <input type="text" name="nama" id="editTypeName" class="form-input" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEditTypeModal()">Batal</button>
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="modalEditDeviceOverlay">
        <div class="modal">
            <div class="modal-header">
                <span class="modal-title">Edit Perangkat</span>
                <button type="button" class="modal-close" onclick="closeEditDeviceModal()">✕</button>
            </div>
            <form id="formEditDevice" method="POST">
                @csrf
                @method('PUT')
                <div class="form-field">
                    <label class="form-label">Nama Device</label>
                    <input type="text" name="nama_device" id="editDeviceName" class="form-input" required>
                </div>
                <div class="form-field">
                    <label class="form-label">IP Address</label>
                    <input type="text" name="ip_address" id="editDeviceIp" class="form-input" placeholder="cth. 192.168.1.10">
                </div>
                <div class="form-field">
                    <label class="form-label">Interface</label>
                    <select class="form-input" name="interface" id="editDeviceInterface" required>
                        <option value="" disabled selected>Pilih Interface</option>
                        @foreach($interfaces as $interface)
                            <option value="{{ $interface }}">{{ $interface }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEditDeviceModal()">Batal</button>
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.topbar', ['title' => 'Manajemen Perangkat'])

    <div class="content">
      
            <div class="tk-stats-grid tk-stats-grid-3 tk-stats-scroll" style="margin-bottom: 24px;">
                <div class="tk-stat-card">
                    <div class="tk-stat-header">
                        <div class="tk-stat-icon tk-icon-blue">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="7" rx="1.5"/>
                                <rect x="2" y="14" width="20" height="7" rx="1.5"/>
                                <line x1="6.5" y1="6.5" x2="6.51" y2="6.5"/>
                                <line x1="6.5" y1="17.5" x2="6.51" y2="17.5"/>
                            </svg>
                        </div>
                        Perangkat
                    </div>
                    <div class="tk-stat-value">{{ $devices->count() }}</div>
                </div>

                <div class="tk-stat-card">
                    <div class="tk-stat-header">
                        <div class="tk-stat-icon tk-icon-green">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12.5a11 11 0 0 1 14 0"/>
                                <path d="M8.5 16a6 6 0 0 1 7 0"/>
                                <line x1="12" y1="19.5" x2="12.01" y2="19.5"/>
                            </svg>
                        </div>
                        Online
                    </div>
                    <div class="tk-stat-value">{{ $devices->where('status', 'up')->count() }}</div>
                </div>

                <div class="tk-stat-card">
                    <div class="tk-stat-header">
                        <div class="tk-stat-icon tk-icon-red">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12.5a11 11 0 0 1 14 0"/>
                                <path d="M8.5 16a6 6 0 0 1 7 0"/>
                                <line x1="12" y1="19.5" x2="12.01" y2="19.5"/>
                                <line x1="2" y1="2" x2="22" y2="22"/>
                            </svg>
                        </div>
                        Offline
                    </div>
                    <div class="tk-stat-value">{{ $devices->where('status', 'down')->count() }}</div>
                </div>
            </div>

        <div class="card">
            <div class="device-controls">
                <div class="d-tabs">
                    <a href="{{ route('devices.index', ['tab' => 'device']) }}" class="d-tab {{ request('tab', 'device') == 'device' ? 'active' : '' }}" style="text-decoration:none;">Perangkat</a>
                    <a href="{{ route('devices.index', ['tab' => 'device-type']) }}" class="d-tab {{ request('tab') == 'device-type' ? 'active' : '' }}" style="text-decoration:none;">Tipe Perangkat</a>
                </div>

                <div class="card-actions" style="display:flex; align-items:center; gap:12px;">
                    <div class="search-wrap" style="width:250px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="text" class="search-input" placeholder="Cari" style="width:100%;">
                    </div>

                    @if(request('tab') == 'device-type')
                        <button class="btn-tambah btn-tambah-type btn-tambah-pill" onclick="document.getElementById('modalTypeOverlay').classList.add('open')">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            <span>Tambah Tipe</span>
                        </button>
                    @else
                        <button class="btn-tambah btn-tambah-device btn-tambah-pill" onclick="document.getElementById('modalOverlay').classList.add('open')">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            <span>Tambah Perangkat</span>
                        </button>
                    @endif
                </div>
            </div>

            @if(request('tab','device') == 'device')
            <div class="table-wrap">
                <table class="table-device" style="width:100%; min-width:100%;">
                    <thead>
                        <tr>
                            <th style="width:50px;">No</th>
                            <th>Nama</th>
                            <th class="col-ip">IP Address</th>
                            <th class="col-mac">MAC Address</th>
                            <th>Interface</th>
                            <th>Tipe</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th style="width:100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="deviceTableBody">
                        @forelse($devices as $index => $device)
                            <tr>
                                <td style="font-weight:600; color:var(--black);">
                                    {{ str_pad($devices->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td style="font-weight:600; color:var(--black);">
                                    {{ $device->nama_device }}
                                </td>
                                <td class="col-ip">{{ $device->ip_address ?? '—' }}</td>
                                <td class="col-mac">{{ $device->mac_address ?? '—' }}</td>
                                <td>{{ $device->interface ?? '—' }}</td>
                                <td>
                                    <span class="badge-outline">
                                        {{ $device->deviceType->nama ?? '—' }}
                                    </span>
                                </td>
                                <td style="font-weight:600; color:var(--black);">
                                    {{ $device->building->nama_bangunan ?? '—' }}
                                </td>
                                <td>
                                    <span class="badge-status {{ $device->status === 'up' ? 'status-online' : 'status-offline' }}">
                                        {{ $device->status === 'up' ? 'Online' : 'Offline' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-action-group">
                                        <form action="{{ route('devices.destroy', $device->id) }}" method="POST" onsubmit="return confirm('Hapus perangkat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" title="Hapus">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                    <path d="M10 2v6M14 11v6"/>
                                                </svg>
                                            </button>
                                        </form>
                                            <button class="btn-edit" title="Edit" onclick="openEditDevice({{ $device->id }}, {{ Js::from($device->nama_device) }}, {{ Js::from($device->ip_address) }}, {{ Js::from($device->interface) }})">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align:center; padding:2rem; color:var(--gray-400);">
                                    Tidak ada perangkat ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="table-pagination">
                <button class="page-btn" {{ $devices->onFirstPage() ? 'disabled' : '' }} onclick="window.location='{{ $devices->previousPageUrl() }}'">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                </button>
                <span class="page-info">{{ $devices->currentPage() }} dari {{ $devices->lastPage() }}</span>
                <button class="page-btn" {{ $devices->hasMorePages() ? '' : 'disabled' }} onclick="window.location='{{ $devices->nextPageUrl() }}'">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </button>
            </div>
            @endif

            @if(request('tab') == 'device-type')
            <div class="table-wrap">
                <table class="table-device">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tipe</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deviceTypesPaginated as $index => $type)
                            <tr>
                                <td>
                                    {{ str_pad($deviceTypesPaginated->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td>{{ $type->nama }}</td>
                                <td>{{ $type->deskripsi }}</td>
                                <td>
                                    <div class="btn-action-group">
                                            <button class="btn-edit" title="Edit" onclick="openEditType({{ $type->id }}, {{ Js::from($type->nama) }})">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                        </button>
                                        <form action="{{ route('device-types.destroy', $type->id) }}" method="POST" onsubmit="return confirm('Hapus tipe perangkat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" title="Hapus">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                                    <path d="M10 2v6M14 11v6"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center;padding:20px;">
                                    Tidak ada data tipe perangkat
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="table-pagination">
                <button class="page-btn" {{ $deviceTypesPaginated->onFirstPage() ? 'disabled' : '' }} onclick="window.location='{{ $deviceTypesPaginated->previousPageUrl() }}'">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                </button>
                <span class="page-info">{{ $deviceTypesPaginated->currentPage() }} dari {{ $deviceTypesPaginated->lastPage() }}</span>
                <button class="page-btn" {{ $deviceTypesPaginated->hasMorePages() ? '' : 'disabled' }} onclick="window.location='{{ $deviceTypesPaginated->nextPageUrl() }}'">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </button>
            </div>
            @endif
        </div> 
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
window.addEventListener('orientationchange', setRealVh);

// ── Modal Tambah Type Device ──────────────────────────
const modalTypeOverlay = document.getElementById('modalTypeOverlay');

function openTypeModal()  { modalTypeOverlay?.classList.add('open'); }
function closeTypeModal() { modalTypeOverlay?.classList.remove('open'); }

document.querySelector('.btn-tambah-type')?.addEventListener('click', openTypeModal);
document.getElementById('modalTypeClose')?.addEventListener('click', closeTypeModal);
document.getElementById('btnTypeCancel')?.addEventListener('click', closeTypeModal);
modalTypeOverlay?.addEventListener('click', e => { if (e.target === e.currentTarget) closeTypeModal(); });

// ── Modal Tambah Device ───────────────────────────────
const modalOverlay = document.getElementById('modalOverlay');

function openModal()  { modalOverlay?.classList.add('open'); }
function closeModal() { modalOverlay?.classList.remove('open'); }

document.querySelector('.btn-tambah-device')?.addEventListener('click', openModal);
document.getElementById('modalClose')?.addEventListener('click', closeModal);
document.getElementById('btnCancel')?.addEventListener('click', closeModal);
modalOverlay?.addEventListener('click', e => { if (e.target === e.currentTarget) closeModal(); });

// ── Modal Edit Device ─────────────────────────────────
const modalEditDeviceOverlay = document.getElementById('modalEditDeviceOverlay');

function openEditDevice(id, nama, ip, interfaceVal) {
    if (!modalEditDeviceOverlay) return;
    
    // Set nilai form berdasarkan data yang dikirim tombol
    document.getElementById('editDeviceName').value = nama;
    document.getElementById('editDeviceIp').value = ip || ''; 
    
    const interfaceSelect = document.getElementById('editDeviceInterface');
    if (interfaceSelect) {
        interfaceSelect.value = interfaceVal || '';
    }

    document.getElementById('formEditDevice').action = '/devices/' + id;
    modalEditDeviceOverlay.classList.add('open');
}

function closeEditDeviceModal() { modalEditDeviceOverlay?.classList.remove('open'); }
modalEditDeviceOverlay?.addEventListener('click', e => { if (e.target === e.currentTarget) closeEditDeviceModal(); });

// ── Modal Edit Tipe Perangkat ─────────────────────────
const modalEditTypeOverlay = document.getElementById('modalEditTypeOverlay');

function openEditType(id, nama) {
    if (!modalEditTypeOverlay) return;
    document.getElementById('editTypeName').value = nama;
    document.getElementById('formEditType').action = '/device-types/' + id;
    modalEditTypeOverlay.classList.add('open');
}

function closeEditTypeModal() { modalEditTypeOverlay?.classList.remove('open'); }
modalEditTypeOverlay?.addEventListener('click', e => { if (e.target === e.currentTarget) closeEditTypeModal(); });

// ── Search Filter ─────────────────────────────────────
document.querySelector('.search-input')?.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#deviceTableBody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});

@if(session('error') || $errors->any())
    openModal();
@endif

// ── Tangkap Sesi Laravel ke JavaScript ───────────────────────
@if(session('success'))
    window.__pendingToast = {
        type: 'success',
        title: 'Berhasil',
        message: '{!! addslashes(session("success")) !!}'
    };
@elseif(session('error'))
    window.__pendingToast = {
        type: 'error',
        title: 'Gagal',
        message: '{!! addslashes(session("error")) !!}'
    };
@endif

// ── Toast Notification System ───────────────────────────────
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

// Eksekusi otomatis jika ada sesi peladen yang tertangkap
if (window.__pendingToast) {
    showToast(window.__pendingToast.type, window.__pendingToast.title, window.__pendingToast.message);
}

// ── Sistem Pop-up Konfirmasi Global ──────────────────────────
const modalConfirmOverlay = document.getElementById('modalConfirmOverlay');
let pendingFormToSubmit = null;

function openConfirmModal(formElement) {
    pendingFormToSubmit = formElement;
    // Buka modal konfirmasi (berada di atas modal form berkat z-index: 9999)
    modalConfirmOverlay.classList.add('open');
}

function closeConfirmModal() {
    pendingFormToSubmit = null;
    modalConfirmOverlay.classList.remove('open');
}

// Eksekusi pengiriman form jika disetujui
document.getElementById('btnConfirmProceed')?.addEventListener('click', function() {
    if (pendingFormToSubmit) {
        // Kunci tombol untuk mencegah klik ganda (double-submit)
        this.textContent = 'Menyimpan...';
        this.disabled = true;
        this.style.opacity = '0.7';
        
        // Kirim (submit) form secara programatis
        pendingFormToSubmit.submit(); 
    }
});

// Tutup modal jika area luar (overlay) diklik
modalConfirmOverlay?.addEventListener('click', e => {
    if (e.target === e.currentTarget) closeConfirmModal();
});

// Mendaftarkan event listener ke seluruh 4 form
const formsToConfirm = ['formAddType', 'formAddDevice', 'formEditType', 'formEditDevice'];

formsToConfirm.forEach(formId => {
    const formEl = document.getElementById(formId);
    if (formEl) {
        formEl.addEventListener('submit', function(e) {
            // Mencegah form terkirim langsung saat tombol "Simpan" pertama diklik
            e.preventDefault(); 
            openConfirmModal(this); 
        });
    }
});
</script>
</body>
</html>