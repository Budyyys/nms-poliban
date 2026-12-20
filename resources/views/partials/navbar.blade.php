<nav class="public-navbar">
    <div class="container nav-container">
        <a href="{{ url('/') }}" class="nav-brand">
            <img src="{{ asset('images/Logo_Poliban.png') }}" alt="Logo Poliban" class="brand-img" onerror="this.style.display='none'">
            <div class="brand-text">
                <div class="brand-title">NMS-POLIBAN</div>
                <div class="brand-subtitle">Network Monitoring Sistem - Politeknik Negeri Banjarmasin</div>
            </div>
        </a>

        <div class="nav-menu" id="navMenu">
            <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
            <a href="{{ url('/peta') }}" class="nav-link {{ request()->is('peta') ? 'active' : '' }}">Peta</a>
            <a href="{{ url('/laporan') }}" class="nav-link {{ request()->is('laporan') ? 'active' : '' }}">Laporan</a>

            @auth
                <div class="nav-account" id="navAccount">
                    @if (Auth::user()->avatar)
                        <button type="button" class="btn-login-icon" id="navAccountTrigger" style="padding: 0; overflow: hidden;">
                            <img src="{{ str_starts_with(Auth::user()->avatar, 'http') ? Auth::user()->avatar : asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                        </button>
                    @else
                        <button type="button" class="btn-login-icon" id="navAccountTrigger">
                            {{ strtoupper(substr(trim(Auth::user()->name), 0, 2)) }}
                        </button>
                    @endif

                    <div class="nav-account-dropdown" id="navAccountDropdown">
                        <div class="nav-account-info">
                            <p class="nav-account-name">{{ Auth::user()->name }}</p>
                            <p class="nav-account-role">{{ ucfirst(Auth::user()->role ?? '') }}</p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="nav-account-logout">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ url('/login') }}" class="btn-login-icon" title="Masuk">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </a>
            @endauth
        </div>

        <button class="hamburger-btn" id="navHamburgerBtn" aria-label="Open menu">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>
    </div>
</nav>

<!-- Panel menu mobile (muncul saat hamburger di-klik) -->
<div class="mobile-menu" id="navMobileMenu">
    <div class="mobile-menu-header">
        <a class="nav-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/Logo_Poliban.png') }}" alt="Logo Poliban" class="brand-img" onerror="this.style.display='none'">
            <div class="brand-text">
                <div class="brand-title">NMS-POLIBAN</div>
                <div class="brand-subtitle">Network Monitoring Sistem</div>
            </div>
        </a>
        <button class="mobile-menu-close" id="navMenuClose">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
    <div class="mobile-nav-links">
        <a class="mobile-nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
        <a class="mobile-nav-link {{ request()->is('peta') ? 'active' : '' }}" href="{{ url('/peta') }}">Peta</a>
        <a class="mobile-nav-link {{ request()->is('laporan') ? 'active' : '' }}" href="{{ url('/laporan') }}">Laporan</a>

        @auth
            <a class="mobile-nav-link">
                {{ Auth::user()->name }}
            </a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="mobile-nav-link mobile-nav-logout">
                    Keluar
                </button>
            </form>
        @else
            <a class="mobile-nav-link" href="{{ url('/login') }}">Masuk</a>
        @endauth
    </div>
</div>

<script>
    (function () {
        const hamburger = document.getElementById('navHamburgerBtn');
        const mobileMenu = document.getElementById('navMobileMenu');
        const closeBtn = document.getElementById('navMenuClose');

        if (!hamburger || !mobileMenu) return;

        function openMenu() {
            mobileMenu.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeMenu() {
            mobileMenu.classList.remove('open');
            document.body.style.overflow = '';
        }

        hamburger.addEventListener('click', openMenu);
        closeBtn?.addEventListener('click', closeMenu);
        mobileMenu.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', closeMenu);
        });
    })();

    (function () {
        const trigger = document.getElementById('navAccountTrigger');
        const dropdown = document.getElementById('navAccountDropdown');
        const account = document.getElementById('navAccount');

        if (!trigger || !dropdown || !account) return;

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('open');
        });

        document.addEventListener('click', (e) => {
            if (!account.contains(e.target)) {
                dropdown.classList.remove('open');
            }
        });
    })();
</script>