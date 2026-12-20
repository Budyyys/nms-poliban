<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NMS-Poliban – Manajemen User</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

@if(session('success'))
  <script>
    window.__pendingToast = { type: 'success', title: 'Berhasil', message: {!! json_encode(session('success')) !!} };
  </script>
@endif

<div class="toast-container" id="toastContainer"></div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app">
@include('partials.sidebar')
  <div class="main">
    <div class="modal-overlay" id="modalOverlay">
    <div class="modal">
        <div class="modal-header">
        <span class="modal-title">Tambah User Baru</span>
        <button type="button" class="modal-close" id="modalClose">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>
        </div>
        <form id="addUserForm" action="{{ route('users.store') }}" method="POST">
        @csrf

        @if($errors->any())
            <div style="background:#fee2e2; color:#dc2626; padding:10px 12px; border-radius:8px; font-size:0.8rem; margin-bottom:12px;">
            {{ $errors->first() }}
            </div>
        @endif
        <div class="form-field">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-input" name="name" value="{{ old('name') }}"
                placeholder="cth. Budi Santoso" required>
        </div>
        <div class="form-field">
            <label class="form-label">Email</label>
            <input type="email" class="form-input" name="email" value="{{ old('email') }}"
                placeholder="cth. budi@poliban.ac.id" required>
        </div>
        <div class="form-field">
        <label class="form-label">Password</label>
        <div style="position:relative;">
            <input type="password" class="form-input" name="password" id="password"
                placeholder="Minimal 8 karakter" required style="padding-right:40px;">
            <button type="button" id="togglePwd" style="
                position:absolute; right:10px; top:50%; transform:translateY(-50%);
                background:none; border:none; cursor:pointer;
                display:flex; align-items:center; padding:0;">
            <img src="{{ asset('images/svg/Visibility_off.svg') }}" id="eyeIcon" width="16" height="16">
            </button>
        </div>
        </div>

        <div class="form-field">
            <label class="form-label">Role</label>
            {{-- FIX: setiap opsi teknisi sekarang punya value unik sesuai string role
                 yang benar-benar disimpan di database (lihat $roleClass di bawah).
                 Sebelumnya ketiganya pakai value="technician" sehingga "Kepala UPA TIK"
                 dan "Kepala Divisi Jaringan" tidak pernah tersimpan sesuai pilihan. --}}
            <select class="form-input" name="role" required>
            <option value="" disabled selected>Pilih Role</option>
            <option value="superadmin"    {{ old('role') === 'superadmin'    ? 'selected' : '' }}>Sysadmin</option>
            <option value="admin"         {{ old('role') === 'admin'        ? 'selected' : '' }}>Admin</option>
            <option value="head-upa"      {{ old('role') === 'head-upa'     ? 'selected' : '' }}>Kepala UPA TIK</option>
            <option value="head-network"  {{ old('role') === 'head-network' ? 'selected' : '' }}>Kepala Divisi Jaringan</option>
            <option value="technician"    {{ old('role') === 'technician'   ? 'selected' : '' }}>Teknisi</option>
            <option value="user"          {{ old('role') === 'user'         ? 'selected' : '' }}>Publik</option>
            </select>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" id="btnCancel">Batal</button>
            <button type="button" class="btn-save" id="btnSubmitAddUser">Simpan User</button>
        </div>
        </form>
    </div>
    </div>

        <div class="modal-overlay" id="modalEditOverlay">
    <div class="modal">
        <div class="modal-header">
        <span class="modal-title">Edit Role User</span>
        <button type="button" class="modal-close" id="modalEditClose">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>
        </div>

        <form id="editForm" action="" method="POST">
        @csrf
        @method('PUT')

        <div style="background:#f8fafc; border-radius:8px; padding:12px; margin-bottom:16px;">
            <div style="font-size:0.75rem; color:var(--gray-400); margin-bottom:2px;">User</div>
            <div style="font-size:0.875rem; font-weight:600; color:var(--gray-700)" id="editUserName">—</div>
            <div style="font-size:0.75rem; color:var(--gray-400)" id="editUserEmail">—</div>
        </div>

        <div class="form-field">
            <label class="form-label">Role</label>
            {{-- FIX: value setiap opsi dibedakan agar cocok dengan role asli user
                 dan agar openEditModal() bisa men-set select ke opsi yang tepat. --}}
            <select class="form-input" name="role" id="editRole" required>
            <option value="superadmin">Sysadmin</option>
            <option value="admin">Admin</option>
            <option value="head-upa">Kepala UPA TIK</option>
            <option value="head-network">Kepala Divisi Jaringan</option>
            <option value="technician">Teknisi</option>
            <option value="user">Publik</option>
            </select>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" id="btnEditCancel">Batal</button>
            <button type="button" class="btn-save" id="btnSubmitEditUser">Simpan Perubahan</button>
        </div>
        </form>
    </div>
    </div>

    <div class="modal-overlay" id="confirmUserOverlay">
      <div class="modal" style="max-width:340px;">
        <div class="modal-header">
          <span class="modal-title" id="confirmUserTitle">Konfirmasi</span>
        </div>
        <div style="padding: 2px 0 20px; font-size:0.85rem; color:#475569; line-height:1.55;" id="confirmUserMessage">
          Periksa kembali data yang Anda masukkan sebelum disimpan.
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-cancel" id="confirmUserCancel">Batal</button>
          <button type="button" class="btn-save" id="confirmUserProceed">Ya, Lanjutkan</button>
        </div>
      </div>
    </div>

    @include('partials.topbar', ['title' => 'Manajemen User'])
    <div class="content">
      <div class="card manage-user-card">

        <div class="card-header">
          <span class="card-title">Data User</span>
          <div class="card-actions">
            <div class="search-wrap">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
              </svg>
             <input type="text" class="search-input" placeholder="Cari" id="searchInput"
                name="search"
                value="{{ request('search') }}">
            </div>
                <div style="position:relative;" id="filterWrap">
                <button class="btn-filter" id="filterBtn">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                    </svg>
                    Filter {{ request('role') ? '(1)' : '' }}
                </button>

                <div id="filterDropdown" style="
                    display:none; position:absolute; top:calc(100% + 6px); right:0;
                    background:#fff; border:1px solid #e2e8f0; border-radius:10px;
                    box-shadow:0 4px 20px rgba(0,0,0,0.08); padding:8px; z-index:100;
                    min-width:160px;">
                    <a href="?search={{ urlencode(request('search')) }}" class="filter-option {{ !request('role') ? 'active' : '' }}">
                    Semua Role
                    </a>
                    @foreach(['superadmin' => 'Sysadmin', 'admin' => 'Admin', 'head-upa' => 'Kepala UPA TIK', 'head-network' => 'Kepala Divisi Jaringan', 'technician' => 'Teknisi', 'user' => 'Publik'] as $value => $label)
                    <a href="?role={{ $value }}&search={{ urlencode(request('search')) }}"
                        class="filter-option {{ request('role') === $value ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                </div>
                </div>
            <button class="btn-tambah">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
              </svg>
              <span>Tambah</span>
            </button>
          </div>
        </div>

        <div class="table-wrap">
          <table id="userTable" class="table-users">
            <thead>
              <tr>
                <th><input type="checkbox" class="cb" id="checkAll"></th>
                <th>Email / Nama Pengguna</th>
                <th>Role</th>
                <th>Tnggl Pembuatan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="tableBody">
        @php
            $avatarColors = ['#3b82f6','#8b5cf6','#10b981','#f59e0b','#ef4444','#06b6d4'];
            $roleClass = [
                'superadmin'    => 'badge-superadmin',
                'admin'         => 'badge-admin',
                'head-upa'      => 'badge-kepala-upa-tik',
                'head-network'  => 'badge-divisi-jaringan',
                'technician'    => 'badge-teknisi',
                'user'          => 'badge-publik',
            ];
            // Label tampilan untuk role (enum di DB pakai key singkat, ini untuk teks yang dilihat user)
            $roleLabel = [
                'superadmin'    => 'Sysadmin',
                'admin'         => 'Admin',
                'head-upa'      => 'Kepala UPA TIK',
                'head-network'  => 'Kepala Divisi Jaringan',
                'technician'    => 'Teknisi',
                'user'          => 'Publik',
            ];
        @endphp

  @forelse($users as $user)
    <tr>
      <td><input type="checkbox" class="cb row-cb" value="{{ $user->id }}"></td>
      <td>
        <div class="user-cell">
          <div class="user-avatar" style="background:{{ $avatarColors[$user->id % count($avatarColors)] }}; overflow:hidden; padding:0;">
            @if($user->avatar)
              <img src="{{ str_starts_with($user->avatar, 'http') ? $user->avatar : asset('storage/' . $user->avatar) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">
            @else
              {{ strtoupper(substr($user->email, 0, 2)) }}
            @endif
          </div>
          <span class="user-email">{{ $user->email }}</span>
        </div>
      </td>
      <td>
        <span class="badge {{ $roleClass[$user->role] ?? 'badge-publik' }}">
          {{ $roleLabel[$user->role] ?? $user->role }}
        </span>
      </td>
      <td style="color:var(--gray-500)">
        {{ $user->created_at->format('M d, Y') }}
      </td>
        <td>
        <div style="display:flex; gap:6px;">
            {{-- Tombol Edit --}}
            <button class="btn-edit" title="Edit User"
            onclick="openEditModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}', '{{ $user->role }}')">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
            </button>

            {{-- Tombol Hapus — sekarang pakai modal konfirmasi custom, bukan confirm() bawaan browser --}}
            <form action="{{ route('users.destroy', $user->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="button" class="btn-delete" title="Hapus User"
                onclick="openConfirmUser(this.closest('form'), 'Hapus User', 'Apakah Anda yakin ingin menghapus user &quot;{{ $user->email }}&quot;? Tindakan ini tidak dapat dibatalkan.', 'Ya, Hapus', true)">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                <path d="M10 11v6M14 11v6"/>
                <path d="M9 6V4h6v2"/>
                </svg>
            </button>
            </form>
        </div>
        </td>
    </tr>
  @empty
    <tr>
      <td colspan="5" style="text-align:center; padding:2rem; color:var(--gray-400)">
        Tidak ada user ditemukan
      </td>
    </tr>
  @endforelse
</tbody>
          </table>
        </div>

        <div class="table-pagination" style="padding: 0.85rem 1.25rem;">
        <button class="page-btn" {{ $users->onFirstPage() ? 'disabled' : '' }}
            onclick="window.location='{{ $users->withQueryString()->previousPageUrl() }}'">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
            </svg>
        </button>
        <span class="page-info">{{ $users->currentPage() }} dari {{ $users->lastPage() }}</span>
        <button class="page-btn" {{ !$users->hasMorePages() ? 'disabled' : '' }}
            onclick="window.location='{{ $users->withQueryString()->nextPageUrl() }}'">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"/>
            </svg>
        </button>
        </div>

      </div>
    </div>
  </div>
</div>

<script>

  // Check All
document.getElementById('checkAll').addEventListener('change', function() {
    document.querySelectorAll('.row-cb').forEach(cb => cb.checked = this.checked);
});

// FIX: Search sekarang mempertahankan parameter lain di URL (mis. role) dan reset ke halaman 1.
// Sebelumnya window.location='?search='+value menghapus filter role yang sedang aktif.
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(this._timer);
    const q = this.value;
    this._timer = setTimeout(() => {
        const url = new URL(window.location.href);
        if (q) { url.searchParams.set('search', q); } else { url.searchParams.delete('search'); }
        url.searchParams.delete('page'); // reset paginasi ke halaman 1 saat pencarian berubah
        window.location = url.toString();
    }, 400);
});

// Sidebar Toggle
const sidebar   = document.querySelector('.sidebar');
const overlay   = document.getElementById('sidebarOverlay');
const hamburger = document.getElementById('hamburgerBtn');

function openSidebar()  { sidebar.classList.add('open');    overlay.classList.add('show');    document.body.style.overflow = 'hidden'; }
function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('show'); document.body.style.overflow = ''; }

hamburger.addEventListener('click', () => sidebar.classList.contains('open') ? closeSidebar() : openSidebar());
overlay.addEventListener('click', closeSidebar);

const modalOverlay = document.getElementById('modalOverlay');

function openModal()  { modalOverlay.classList.add('open'); }
function closeModal() { modalOverlay.classList.remove('open'); }

document.querySelector('.btn-tambah').addEventListener('click', openModal);
document.getElementById('modalClose').addEventListener('click', closeModal);
document.getElementById('btnCancel').addEventListener('click', closeModal);
modalOverlay.addEventListener('click', e => {
    if (e.target === e.currentTarget) closeModal();
});

const modalEditOverlay = document.getElementById('modalEditOverlay');

function openEditModal(id, name, email, role) {
    // Isi info user
    document.getElementById('editUserName').textContent  = name;
    document.getElementById('editUserEmail').textContent = email;

    // Set role yang aktif di select
    document.getElementById('editRole').value = role;

    // Set action form ke route update
    document.getElementById('editForm').action = `/users/${id}`;

    modalEditOverlay.classList.add('open');
}

function closeEditModal() { modalEditOverlay.classList.remove('open'); }

document.getElementById('modalEditClose').addEventListener('click', closeEditModal);
document.getElementById('btnEditCancel').addEventListener('click', closeEditModal);
modalEditOverlay.addEventListener('click', e => {
    if (e.target === e.currentTarget) closeEditModal();
});

const confirmUserOverlay  = document.getElementById('confirmUserOverlay');
const confirmUserTitle    = document.getElementById('confirmUserTitle');
const confirmUserMessage  = document.getElementById('confirmUserMessage');
const confirmUserProceedBtn = document.getElementById('confirmUserProceed');
const addUserForm         = document.getElementById('addUserForm');
const editUserFormEl      = document.getElementById('editForm');
let pendingUserForm       = null;

function openConfirmUser(form, title, message, proceedLabel = 'Ya, Lanjutkan', danger = false) {
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    pendingUserForm = form;
    confirmUserTitle.textContent   = title;
    confirmUserMessage.textContent = message;
    confirmUserProceedBtn.textContent = proceedLabel;
    confirmUserProceedBtn.style.background = danger ? '#ef4444' : '';
    confirmUserOverlay.classList.add('open');
}

document.getElementById('btnSubmitAddUser').addEventListener('click', () => {
    openConfirmUser(addUserForm, 'Konfirmasi Tambah User', 'Pastikan data user baru yang Anda masukkan sudah benar sebelum disimpan.', 'Ya, Simpan');
});

document.getElementById('btnSubmitEditUser').addEventListener('click', () => {
    openConfirmUser(editUserFormEl, 'Konfirmasi Perubahan Role', 'Role user ini akan diubah. Lanjutkan menyimpan perubahan?', 'Ya, Simpan');
});

document.getElementById('confirmUserCancel').addEventListener('click', () => {
    confirmUserOverlay.classList.remove('open');
    pendingUserForm = null;
});

document.getElementById('confirmUserProceed').addEventListener('click', () => {
    if (pendingUserForm) pendingUserForm.submit();
    confirmUserOverlay.classList.remove('open');
});

confirmUserOverlay.addEventListener('click', e => {
    if (e.target === e.currentTarget) {
        confirmUserOverlay.classList.remove('open');
        pendingUserForm = null;
    }
});

const filterBtn      = document.getElementById('filterBtn');
const filterDropdown = document.getElementById('filterDropdown');

filterBtn.addEventListener('click', e => {
    e.stopPropagation();
    filterDropdown.style.display = filterDropdown.style.display === 'block' ? 'none' : 'block';
});

// Tutup dropdown jika klik di luar
document.addEventListener('click', e => {
    if (!filterWrap.contains(e.target)) {
        filterDropdown.style.display = 'none';
    }
});

// Toggle show/hide password
const pwd       = document.getElementById('password');
const toggleBtn = document.getElementById('togglePwd');
const eyeIcon   = document.getElementById('eyeIcon');

if (pwd && toggleBtn && eyeIcon) {
    toggleBtn.addEventListener('click', function() {
        const willBeVisible = pwd.type === 'password';
        pwd.type = willBeVisible ? 'text' : 'password';
        eyeIcon.src = willBeVisible
            ? "{{ asset('images/svg/Visibility.svg') }}"
            : "{{ asset('images/svg/Visibility_off.svg') }}";
    });
}

@if($errors->any())
    openModal();
@endif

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

// Tampilkan toast sukses jika ada pesan dari session('success') (tambah / edit / hapus user)
if (window.__pendingToast) {
  showToast(window.__pendingToast.type, window.__pendingToast.title, window.__pendingToast.message);
}

</script>
</body>
</html>