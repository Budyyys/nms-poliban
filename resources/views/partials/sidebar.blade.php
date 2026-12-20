<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="logo" style="position:relative;z-index:10;">
        <img class="logo" src="{{ asset('images/Logo_Poliban.png') }}" alt="Logo NMS-Poliban">
    </div>
    <div class="brand-text">
      <div class="brand-name">NMS-Poliban</div>
      <div class="brand-sub">Network Monitoring System</div>
    </div>
  </div>

  <nav class="sidebar-nav">
        @if(Auth::check() && in_array(Auth::user()->role, ['superadmin', 'admin', 'technician', 'head-upa', 'head-network']))
          <a href="{{ url('/dashboard') }}" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/Dashboard.svg') }}" alt="" class="nav-icon">Beranda
          </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->role, ['head-upa']))
          <a href="{{ url('head-upa/replacement') }}" class="nav-item {{ request()->is('head-upa/replacement*') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/PengadaanBaru.svg') }}" alt="" class="nav-icon">Permohonan
          </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->role, ['admin']))
          <a href="{{ url('/buildings') }}" class="nav-item {{ request()->is('buildings') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/Buildings.svg') }}" alt="" class="nav-icon">Peta Jaringan
          </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->role, ['technician']))
          <a href="{{ url('/technician/buildings') }}" class="nav-item {{ request()->is('technician/buildings*') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/Buildings.svg') }}" alt="" class="nav-icon">Peta Jaringan
          </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->role, ['superadmin']))
          <a href="{{ url('/users') }}" class="nav-item {{ request()->is('users') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/Users.svg') }}" alt="" class="nav-icon">Manajemen Pengguna
          </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->role, ['admin']))
          <a href="{{ url('/devices') }}" class="nav-item {{ request()->is('devices') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/Devices.svg') }}" alt="" class="nav-icon">Manajemen Perangkat
          </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->role, ['admin']))
          <a href="{{ url('/reports') }}" class="nav-item {{ request()->is('reports') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/Inbox.svg') }}" alt="" class="nav-icon">Laporan
          </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->role, ['admin']))
          <a href="{{ url('/tickets') }}" class="nav-item {{ request()->is('tickets') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/Kanban.svg') }}" alt="" class="nav-icon">Manajemen Tiket
          </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->role, ['admin']))
          <a href="{{ url('/recap') }}" class="nav-item {{ request()->is('recap') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/Recap.svg') }}" alt="" class="nav-icon">Rekap
          </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->role, ['technician']))
          <a href="{{ url('/technician/tickets') }}" class="nav-item {{ request()->is('technician/tickets*') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/Kanban.svg') }}" alt="" class="nav-icon">Daftar Tiket
          </a>
        @endif

        @if(Auth::check() && in_array(Auth::user()->role, ['head-network']))
          <a href="{{ url('/headnetwork/tickets') }}" class="nav-item {{ request()->is('headnetwork/tickets*') ? 'active' : '' }}">
            <img src="{{ asset('images/svg/Kanban.svg') }}" alt="" class="nav-icon">Tinjauan Tiket
          </a>
        @endif
  </nav>

  <div class="sidebar-footer">
    <a class="nav-item" href="{{ route('profile.edit') }}">
        <img src="{{ asset('images/svg/Settings.svg') }}" alt="" class="nav-icon">
        Pengaturan
    </a>
    <a class="nav-item" href="#" id="btnLogoutTrigger">
        <img src="{{ asset('images/svg/Logout.svg') }}" alt="" class="nav-icon">
        Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
  </div>
</aside>

<div class="modal-overlay" id="confirmLogoutOverlay">
  <div class="modal" id="confirmLogoutModal" style="max-width:340px;">
    <div class="modal-header">
      <span class="modal-title">Konfirmasi Keluar</span>
    </div>
    <div style="padding: 2px 0 20px; font-size:0.85rem; color:#475569; line-height:1.55;">
      Apakah Anda yakin ingin keluar dari akun ini? Anda perlu login kembali untuk mengakses sistem.
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-cancel" id="confirmLogoutCancel">Batal</button>
      <button type="button" class="btn-save" id="confirmLogoutProceed" style="background:#ef4444;">Ya, Keluar</button>
    </div>
  </div>
</div>

<script>
(function () {
  const trigger  = document.getElementById('btnLogoutTrigger');
  const overlay  = document.getElementById('confirmLogoutOverlay');
  const btnCancel  = document.getElementById('confirmLogoutCancel');
  const btnProceed = document.getElementById('confirmLogoutProceed');
  const logoutForm = document.getElementById('logout-form');

  if (!trigger || !overlay) return;

  trigger.addEventListener('click', function (e) {
    e.preventDefault();
    overlay.classList.add('open');
  });

  btnCancel.addEventListener('click', function () {
    overlay.classList.remove('open');
  });

  btnProceed.addEventListener('click', function () {
    logoutForm.submit();
  });

  // Klik di luar box modal (di area overlay gelap) -> batal, sama seperti modal lain
  overlay.addEventListener('click', function (e) {
    if (e.target === e.currentTarget) overlay.classList.remove('open');
  });
})();
</script>