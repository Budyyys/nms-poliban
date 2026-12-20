    <footer class="footer">
        <div class="container">
            <div class="footer-top">
            <div class="logo-wrap footer-logo">
                <img src="{{ asset('images/Logo_Poliban.png') }}" alt="Logo Poliban" class="logo-icon">
                <div>
                    <div class="logo-text">NMS-POLIBAN</div>
                    <div class="logo-sub">Network Monitoring System - Politeknik Negeri Banjarmasin</div>
                </div>
            </div>
                <div class="footer-links">
                    <div class="fl-col">
                        <div class="fl-title">Link Cepat</div>
                            <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                            <a href="{{ url('/peta') }}" class="nav-link {{ request()->is('peta') ? 'active' : '' }}">Peta</a>
                            <a href="{{ url('/laporan') }}" class="nav-link {{ request()->is('laporan') ? 'active' : '' }}">Laporan</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div>©2026 Politeknik Negeri Banjarmasin - UPT TIK</div>
                <div>Terakhir Update : {{ now()->format('d-m-Y, H:i') }} WITA</div>
            </div>
        </div>
    </footer>