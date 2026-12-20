<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil - NMS-Poliban</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>
<body>
<div class="app">
    @include('partials.sidebar')
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button class="hamburger" id="hamburgerBtn">
                    <img src="{{ asset('images/svg/Hamburger.svg') }}" alt="" class="hamburger-icon">
                </button>
                <span class="topbar-title">Pengaturan Profil</span>
            </div>
            <div class="topbar-user">
                <div class="topbar-user-info">
                    <div class="topbar-user-name">{{ auth()->user()?->name ?? 'Guest' }}</div>
                    <div class="topbar-user-email">{{ auth()->user()?->email ?? '-' }}</div>
                </div>
                <div class="topbar-avatar">
                    @if(auth()->user()?->avatar)
                        <img src="{{ str_starts_with(auth()->user()->avatar, 'http') ? auth()->user()->avatar : asset('storage/' . auth()->user()->avatar) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">
                    @else
                        {{ auth()->user() ? strtoupper(substr(trim(auth()->user()->name), 0, 2)) : '??' }}
                    @endif
                </div>
            </div>
        </header>

        <div class="dash-content">

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm" style="display:flex;flex-direction:column;gap:24px;">
                @csrf
                <input type="hidden" name="remove_avatar" id="removeAvatarInput" value="0">

                <div class="settings-grid-2">

                    {{-- ── PANEL: FOTO PROFIL ── --}}
                    <div class="dash-panel">
                        <div class="dash-panel-header">Foto Profil</div>
                        <div class="settings-panel-body">
                            <div class="settings-photo-wrap">
                                <div class="settings-avatar-preview" id="avatarPreview">
                                    @if(auth()->user()?->avatar)
                                        <img src="{{ str_starts_with(auth()->user()->avatar, 'http') ? auth()->user()->avatar : asset('storage/' . auth()->user()->avatar) }}" alt="Foto Profil" id="avatarPreviewImg">
                                    @else
                                        <span id="avatarPreviewInitial">{{ auth()->user() ? strtoupper(substr(trim(auth()->user()->name), 0, 2)) : '??' }}</span>
                                    @endif
                                </div>

                                <div class="settings-photo-actions">
                                    <div class="settings-photo-btn-row">
                                        <label class="btn-upload-photo">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                            Pilih Foto
                                            <input type="file" name="avatar" id="avatarInput" accept="image/png, image/jpeg, image/jpg">
                                        </label>

                                        @if(auth()->user()?->avatar)
                                        <button type="button" class="btn-remove-photo" id="btnRemovePhoto">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                                            Hapus Foto
                                        </button>
                                        @endif
                                    </div>
                                    <div class="settings-photo-hint" id="photoHint">Format JPG/PNG, maksimal 2MB. Foto baru tersimpan setelah klik "Simpan Perubahan" di bawah.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── PANEL: INFORMASI AKUN ── --}}
                    <div class="dash-panel">
                        <div class="dash-panel-header">Informasi Akun</div>
                        <div class="settings-panel-body">
                            <div class="form-field">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-input" value="{{ old('name', auth()->user()?->name) }}" required>
                                @error('name')
                                    <div style="color:var(--danger);font-size:0.72rem;margin-top:4px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-field" style="margin-bottom:0;">
                                <label class="form-label">Email</label>
                                <div class="settings-readonly-field">{{ auth()->user()?->email }}</div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- ── PANEL: UBAH PASSWORD (opsional) ── --}}
                <div class="dash-panel">
                    <div class="dash-panel-header">Ubah Password</div>
                    <div class="settings-panel-body">
                        <p class="settings-section-desc">Kosongkan bagian ini kalau tidak ingin mengubah password.</p>

                        <div class="settings-grid-2">
                            <div class="form-field">
                                <label class="form-label">Password Baru</label>
                                <div class="input-wrap">
                                    <input type="password" id="newPassword" name="password" class="form-input" minlength="8" autocomplete="new-password">
                                    <button class="eye-btn" type="button" id="toggleNewPwd" aria-label="Toggle password visibility">
                                        <img id="eyeIconNewPwd" src="{{ asset('images/svg/Visibility_off.svg') }}" width="20" height="20" alt="Ikon Mata">
                                    </button>
                                </div>
                                @error('password')
                                    <div style="color:var(--danger);font-size:0.72rem;margin-top:4px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-field">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <div class="input-wrap">
                                    <input type="password" id="newPasswordConfirm" name="password_confirmation" class="form-input" minlength="8" autocomplete="new-password">
                                    <button class="eye-btn" type="button" id="toggleNewPwdConfirm" aria-label="Toggle password visibility">
                                        <img id="eyeIconNewPwdConfirm" src="{{ asset('images/svg/Visibility_off.svg') }}" width="20" height="20" alt="Ikon Mata">
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn-save" id="btnOpenSaveModal" style="width:100%;padding:13px;">Simpan Perubahan</button>
            </form>

            {{-- ── PANEL: AKUN GOOGLE (terpisah, beda route) ── --}}
            <div class="dash-panel">
                <div class="dash-panel-header">Akun Google</div>
                <div class="settings-panel-body">

                    @if(auth()->user()?->google_id)
                        <p class="settings-section-desc">Akun kamu sudah terhubung dengan Google. Kamu bisa masuk memakai email/password atau tombol Google.</p>

                        <div class="settings-google-status">
                            <div class="settings-google-left">
                                <div class="settings-google-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24"><path fill="#4285F4" d="M23.52 12.27c0-.85-.08-1.67-.22-2.45H12v4.63h6.47c-.28 1.5-1.13 2.77-2.4 3.62v3h3.88c2.27-2.09 3.57-5.17 3.57-8.8z"/><path fill="#34A853" d="M12 24c3.24 0 5.96-1.07 7.95-2.9l-3.88-3c-1.08.72-2.45 1.15-4.07 1.15-3.13 0-5.78-2.11-6.73-4.96H1.27v3.1C3.25 21.3 7.31 24 12 24z"/><path fill="#FBBC05" d="M5.27 14.29c-.24-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29v-3.1H1.27A11.96 11.96 0 0 0 0 12c0 1.93.46 3.76 1.27 5.39l4-3.1z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.7 1.27 6.61l4 3.1c.95-2.85 3.6-4.96 6.73-4.96z"/></svg>
                                </div>
                                <div class="settings-google-info">
                                    <div class="settings-google-name">
                                        Terhubung <span class="badge-connected">Aktif</span>
                                    </div>
                                    <div class="settings-google-email">{{ auth()->user()->email }}</div>
                                </div>
                            </div>

                            {{-- Tombol putuskan sebaiknya hanya tampil kalau user masih punya password,
                                 supaya user tidak terkunci dari akunnya sendiri --}}
                            @if(auth()->user()->password)
                                <button type="button" class="btn-disconnect" id="btnDisconnectGoogle">Putuskan Akun</button>
                            @endif
                        </div>

                        @unless(auth()->user()->password)
                            <div class="settings-photo-hint" style="margin-top:10px;">
                                Kamu login pakai Google dan belum punya password. Isi bagian "Ubah Password" di atas dulu sebelum bisa memutuskan akun Google.
                            </div>
                        @endunless

                        <form action="{{ route('profile.google.disconnect') }}" method="POST" id="disconnectGoogleForm" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    @else
                        <p class="settings-section-desc">Hubungkan akun Google supaya kamu bisa login lebih cepat tanpa mengetik password.</p>
                        <a href="{{ route('profile.google.connect') }}" class="btn-google">
                            <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M23.52 12.27c0-.85-.08-1.67-.22-2.45H12v4.63h6.47c-.28 1.5-1.13 2.77-2.4 3.62v3h3.88c2.27-2.09 3.57-5.17 3.57-8.8z"/><path fill="#34A853" d="M12 24c3.24 0 5.96-1.07 7.95-2.9l-3.88-3c-1.08.72-2.45 1.15-4.07 1.15-3.13 0-5.78-2.11-6.73-4.96H1.27v3.1C3.25 21.3 7.31 24 12 24z"/><path fill="#FBBC05" d="M5.27 14.29c-.24-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29v-3.1H1.27A11.96 11.96 0 0 0 0 12c0 1.93.46 3.76 1.27 5.39l4-3.1z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.7 1.27 6.61l4 3.1c.95-2.85 3.6-4.96 6.73-4.96z"/></svg>
                            Hubungkan dengan Google
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ── MODAL: KONFIRMASI PUTUSKAN AKUN GOOGLE ── --}}
<div class="modal-overlay" id="disconnectModalOverlay">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Putuskan Akun Google?</div>
            <button class="modal-close" id="closeDisconnectModal" type="button">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <p style="font-size:0.85rem;color:var(--gray-500);line-height:1.6;margin-bottom:0.5rem;">
            Kamu tidak akan bisa login pakai tombol Google lagi setelah ini. Kamu tetap bisa login memakai email dan password.
        </p>
        <div class="modal-footer">
            <button class="btn-cancel" type="button" id="cancelDisconnectModal">Batal</button>
            <button class="btn-save" type="button" id="confirmDisconnectModal" style="background:var(--danger);">Ya, Putuskan</button>
        </div>
    </div>
</div>

{{-- ── MODAL: KONFIRMASI HAPUS FOTO ── --}}
<div class="modal-overlay" id="removePhotoModalOverlay">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Hapus Foto Profil?</div>
            <button class="modal-close" id="closeRemovePhotoModal" type="button">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <p style="font-size:0.85rem;color:var(--gray-500);line-height:1.6;margin-bottom:0.5rem;">
            Foto akan diganti dengan inisial nama setelah kamu klik "Simpan Perubahan".
        </p>
        <div class="modal-footer">
            <button class="btn-cancel" type="button" id="cancelRemovePhotoModal">Batal</button>
            <button class="btn-save" type="button" id="confirmRemovePhotoModal" style="background:var(--danger);">Ya, Hapus</button>
        </div>
    </div>
</div>
<div class="modal-overlay" id="saveProfileModalOverlay">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Simpan Perubahan?</div>
            <button class="modal-close" id="closeSaveProfileModal" type="button">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <p style="font-size:0.85rem;color:var(--gray-500);line-height:1.6;margin-bottom:0.5rem;" id="saveProfileModalText">
            Pastikan data yang kamu masukkan sudah benar sebelum disimpan.
        </p>
        <div class="modal-footer">
            <button class="btn-cancel" type="button" id="cancelSaveProfileModal">Batal</button>
            <button class="btn-save" type="button" id="confirmSaveProfileModal">Ya, Simpan</button>
        </div>
    </div>
</div>

{{-- ── TOAST CONTAINER ── --}}
<div class="toast-container" id="toastContainer"></div>


<script>
// ── Sidebar Toggle Logic (sama seperti dashboard) ──
const sidebar        = document.querySelector('.sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const hamburger       = document.getElementById('hamburgerBtn');

function openSidebar()  { sidebar.classList.add('open');    sidebarOverlay.classList.add('show');    document.body.style.overflow = 'hidden'; }
function closeSidebar() { sidebar.classList.remove('open'); sidebarOverlay.classList.remove('show'); document.body.style.overflow = ''; }

hamburger?.addEventListener('click', () => sidebar.classList.contains('open') ? closeSidebar() : openSidebar());
sidebarOverlay?.addEventListener('click', closeSidebar);

// ── Toast Helper ──
function showToast(type, title, message) {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;

    const iconSuccess = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
    const iconError   = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';

    toast.innerHTML = `
        <div class="toast-icon">${type === 'success' ? iconSuccess : iconError}</div>
        <div class="toast-content">
            <span class="toast-title">${title}</span>
            <span class="toast-message">${message}</span>
        </div>
        <button class="toast-close" type="button">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="toast-progress"></div>
    `;

    container.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add('show'));

    const remove = () => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 280);
    };
    toast.querySelector('.toast-close').addEventListener('click', remove);
    setTimeout(remove, 4000);
}

// Tampilkan toast dari flash session Laravel (session('success') / session('error'))
@if(session('success'))
    showToast('success', 'Berhasil', @json(session('success')));
@endif
@if(session('error'))
    showToast('error', 'Gagal', @json(session('error')));
@endif
@if($errors->any())
    showToast('error', 'Gagal', @json($errors->first()));
@endif

// ── Preview Foto saat dipilih (tidak langsung submit, nunggu tombol Simpan) ──
const avatarInput   = document.getElementById('avatarInput');
const avatarPreview = document.getElementById('avatarPreview');
const removeAvatarInput = document.getElementById('removeAvatarInput');

avatarInput?.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        showToast('error', 'Gagal', 'Ukuran file maksimal 2MB.');
        this.value = '';
        return;
    }

    // Kalau user pilih foto baru, batalkan niat hapus foto (kalau sebelumnya diklik)
    removeAvatarInput.value = '0';

    const reader = new FileReader();
    reader.onload = e => {
        avatarPreview.innerHTML = `<img src="${e.target.result}" alt="Foto Profil">`;
    };
    reader.readAsDataURL(file);
});

// ── Modal: Hapus Foto ──
const removePhotoModalOverlay = document.getElementById('removePhotoModalOverlay');
const btnRemovePhoto           = document.getElementById('btnRemovePhoto');

btnRemovePhoto?.addEventListener('click', () => removePhotoModalOverlay.classList.add('open'));
document.getElementById('closeRemovePhotoModal')?.addEventListener('click', () => removePhotoModalOverlay.classList.remove('open'));
document.getElementById('cancelRemovePhotoModal')?.addEventListener('click', () => removePhotoModalOverlay.classList.remove('open'));
document.getElementById('confirmRemovePhotoModal')?.addEventListener('click', () => {
    removeAvatarInput.value = '1';
    avatarInput.value = '';
    avatarPreview.innerHTML = `<span>{{ auth()->user() ? strtoupper(substr(trim(auth()->user()->name), 0, 2)) : '??' }}</span>`;
    removePhotoModalOverlay.classList.remove('open');
    showToast('success', 'Ditandai', 'Foto akan dihapus setelah kamu klik "Simpan Perubahan".');
});

// ── Modal: Putuskan Akun Google (route terpisah, langsung submit) ──
const disconnectModalOverlay = document.getElementById('disconnectModalOverlay');
const btnDisconnectGoogle     = document.getElementById('btnDisconnectGoogle');

btnDisconnectGoogle?.addEventListener('click', () => disconnectModalOverlay.classList.add('open'));
document.getElementById('closeDisconnectModal')?.addEventListener('click', () => disconnectModalOverlay.classList.remove('open'));
document.getElementById('cancelDisconnectModal')?.addEventListener('click', () => disconnectModalOverlay.classList.remove('open'));
document.getElementById('confirmDisconnectModal')?.addEventListener('click', () => {
    document.getElementById('disconnectGoogleForm').submit();
});

// ── Toggle Lihat/Sembunyikan Password ──
// ── Toggle Lihat/Sembunyikan Password (sama seperti halaman Login) ──
function setupPasswordToggle(inputId, toggleBtnId, eyeIconId) {
    const input = document.getElementById(inputId);
    const toggleBtn = document.getElementById(toggleBtnId);
    const eyeIcon = document.getElementById(eyeIconId);
    if (!input || !toggleBtn || !eyeIcon) return;

    const eyeOpen = "{{ asset('images/svg/Visibility.svg') }}";
    const eyeOff  = "{{ asset('images/svg/Visibility_off.svg') }}";

    toggleBtn.addEventListener('click', () => {
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        eyeIcon.src = isHidden ? eyeOpen : eyeOff;
    });
}

setupPasswordToggle('newPassword', 'toggleNewPwd', 'eyeIconNewPwd');
setupPasswordToggle('newPasswordConfirm', 'toggleNewPwdConfirm', 'eyeIconNewPwdConfirm');


const profileForm             = document.getElementById('profileForm');
const btnOpenSaveModal        = document.getElementById('btnOpenSaveModal');
const saveProfileModalOverlay = document.getElementById('saveProfileModalOverlay');
const saveProfileModalText    = document.getElementById('saveProfileModalText');

// Simpan nilai awal nama saat halaman dimuat, untuk perbandingan nanti
const originalName = profileForm.querySelector('input[name="name"]').value.trim();

btnOpenSaveModal?.addEventListener('click', () => {
    const nameInput = profileForm.querySelector('input[name="name"]');
    const pwd     = document.getElementById('newPassword');
    const pwdConf = document.getElementById('newPasswordConfirm');

    // Validasi dasar
    if (!nameInput.value.trim()) {
        showToast('error', 'Gagal', 'Nama lengkap wajib diisi.');
        nameInput.focus();
        return;
    }

    if (pwd.value || pwdConf.value) {
        if (pwd.value.length < 8) {
            showToast('error', 'Gagal', 'Password baru minimal 8 karakter.');
            pwd.focus();
            return;
        }
        if (pwd.value !== pwdConf.value) {
            showToast('error', 'Gagal', 'Konfirmasi password tidak cocok.');
            pwdConf.focus();
            return;
        }
    }

    // ── Deteksi apakah benar-benar ada perubahan ──
    const nameChanged      = nameInput.value.trim() !== originalName;
    const passwordChanged  = pwd.value.length > 0;
    const avatarFileChosen = avatarInput.files.length > 0;
    const avatarMarkedRemove = removeAvatarInput.value === '1';

    const hasChanges = nameChanged || passwordChanged || avatarFileChosen || avatarMarkedRemove;

    if (!hasChanges) {
        showToast('error', 'Tidak Ada Perubahan', 'Kamu belum mengubah data apa pun.');
        return;
    }

    // Sesuaikan teks modal
    saveProfileModalText.textContent = passwordChanged
        ? 'Perubahan profil dan password baru akan disimpan. Lanjutkan?'
        : 'Pastikan data yang kamu masukkan sudah benar sebelum disimpan.';

    saveProfileModalOverlay.classList.add('open');
});

document.getElementById('closeSaveProfileModal')?.addEventListener('click', () => saveProfileModalOverlay.classList.remove('open'));
document.getElementById('cancelSaveProfileModal')?.addEventListener('click', () => saveProfileModalOverlay.classList.remove('open'));
document.getElementById('confirmSaveProfileModal')?.addEventListener('click', () => {
    profileForm.submit();
});
</script>
</body>
</html>