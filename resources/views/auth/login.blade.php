<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NMS-Poliban – Masuk</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">    <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
    
    </head>
<body>

<div id="toast-container" class="toast-container"></div>

<div class="page">

    <div class="left">
        <div class="logo" style="position:relative;z-index:10;">
            <img class="logo" src="{{ asset('images/Logo_Poliban.png') }}" alt="Logo NMS-Poliban">
        </div>

        <div class="slides-wrap">
            <div class="slide active" id="slide-0">
                <div class="slide-icons">
                    <img class="slide-photo slide-photo--1" src="{{ asset('images/poliban3.jpg') }}" alt="">
                </div>
                <h2>Manajemen<br>Fasilitas &amp;<br><em>Operasional</em></h2>
                <p>Pantau Status Jaringan pada bangunan dan Laporan Gangguan Pengguna secara real-time.</p>
            </div>

            <div class="slide" id="slide-1">
                <div class="slide-icons">
                    <img class="slide-photo slide-photo--2" src="{{ asset('images/Poliban.jpg') }}" alt="Slide Photo">
                </div>
                <h2>Laporan<br>Gangguan<br><em>Terstruktur</em></h2>
                <p>Analisis data insiden secara mendalam dengan visualisasi grafik dan tren gangguan harian.</p>
            </div>

            <div class="slide" id="slide-2">
                <div class="slide-icons">
                    <img class="slide-photo slide-photo--3" src="{{ asset('images/Poliban2.jpeg') }}" alt="Slide Photo">
                </div>
                <h2>Kelola Aset<br>&amp; Inventaris<br><em>Digital</em></h2>
                <p>Catat dan lacak setiap aset fasilitas kampus dengan sistem inventaris terintegrasi.</p>
            </div>
        </div><div class="dots" id="dots">
            <div class="dot active" data-i="0"></div>
            <div class="dot" data-i="1"></div>
            <div class="dot" data-i="2"></div>
        </div>
    </div>

    <div class="right">
        <div class="right-header">
            <h1>Selamat Datang Kembali di NMS-Poliban</h1>
            <p>Masuk untuk mengakses platform NMS-Poliban.</p>
        </div>

        <form action="{{ route('google.login') }}" method="GET" style="display: inline;">
            <button class="btn-google" type="submit">
                <img src="{{ asset('images/svg/google-icon-logo-svgrepo-com.svg') }}" width="20" height="20" alt="Ikon Google">
                Masuk dengan Google
            </button>
        </form>

    <div class="divider">Atau Masuk dengan</div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan alamat email anda" autocomplete="email" required>
                    </div>
                    @error('email')
                        <span class="error-message" style="color: #e3342f; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi anda" autocomplete="current-password" required>
                        <button class="eye-btn" type="button" id="togglePwd" aria-label="Toggle password visibility">
                            <img id="eyeIcon" src="{{ asset('images/svg/Visibility_off.svg') }}" width="20" height="20" alt="Ikon Mata">
                        </button>
                    </div>
                    @error('password')
                        <span class="error-message" style="color: #e3342f; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                    
                    <div class="field-footer" style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                        <label class="remember-wrap" style="font-size: 0.875rem;">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            Ingat Saya
                        </label>
                        
                        <a href="{{ route('password.request') }}">Lupa Password</a>
                    </div>
                </div>

                <button class="btn-submit" type="submit">Masuk</button>
            </form>

        <p class="register-link">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>

</div>

<script>
    const slides = document.querySelectorAll('.slide');
    const dots   = document.querySelectorAll('.dot');
    let current  = 0;
    let timer;

    function goTo(n) {
        slides[current].classList.remove('active');
        slides[current].classList.add('exit');
        const prev = current;
        setTimeout(() => slides[prev].classList.remove('exit'), 700);

        dots[current].classList.remove('active');
        current = (n + slides.length) % slides.length;
        slides[current].classList.add('active');
        dots[current].classList.add('active');
    }

    function startTimer() {
        clearInterval(timer);
        timer = setInterval(() => goTo(current + 1), 4500);
    }

    dots.forEach(d => d.addEventListener('click', () => {
        goTo(+d.dataset.i);
        startTimer();
    }));

    startTimer();

        const pwd       = document.getElementById('password');
        const toggleBtn = document.getElementById('togglePwd');
        const eyeIcon   = document.getElementById('eyeIcon');

        const eyeOpen = '/images/svg/Visibility.svg'; 
        const eyeOff  = '/images/svg/Visibility_off.svg';

        toggleBtn.addEventListener('click', () => {
    
             const isText = pwd.type === 'text'; 
    
            pwd.type = isText ? 'password' : 'text';
            eyeIcon.src = isText ? eyeOff : eyeOpen; 
        });

    function showToast(type, title, message) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        const iconSvg = type === 'success'
            ? `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`
            : `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>`;
        const closeId = 'tc-' + Date.now();
        toast.innerHTML = `
            <div class="toast-icon">${iconSvg}</div>
            <div class="toast-content">
                <span class="toast-title">${title}</span>
                <span class="toast-message">${message}</span>
            </div>
            <button class="toast-close" id="${closeId}" aria-label="Tutup">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            <div class="toast-progress"></div>
        `;
        container.appendChild(toast);
        requestAnimationFrame(() => requestAnimationFrame(() => toast.classList.add('show')));
        function dismiss() {
            toast.classList.remove('show');
            toast.addEventListener('transitionend', () => toast.remove(), { once: true });
        }
        document.getElementById(closeId).addEventListener('click', dismiss);
        setTimeout(dismiss, type === 'error' ? 6000 : 4000);
    }
    document.addEventListener('DOMContentLoaded', function () {

    @if (session('success'))
        showToast('success', 'Berhasil', {!! json_encode(session('success')) !!});
    @endif

});
    </script>
</body>
</html>