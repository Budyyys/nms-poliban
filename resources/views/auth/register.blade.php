<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NMS-Poliban – Daftar</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">  <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>

<body class="sign-up-page">

<div class="page">
  <div class="left">
    <div style="position:relative; z-index:10;">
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

    </div>

    <div class="dots" id="dots">
      <div class="dot active" data-i="0"></div>
      <div class="dot" data-i="1"></div>
      <div class="dot" data-i="2"></div>
    </div>
  </div>
  <div class="right">
    <div class="right-header">
      <h1>Selamat Datang di NMS-Poliban</h1>
      <p>Lengkapi data di bawah ini untuk bergabung dengan platform NMS-Poliban.</p>
    </div>
    
        <form action="{{ route('google.register') }}" method="GET" style="display: inline;">
            <button class="btn-google" type="submit">
                <img src="{{ asset('images/svg/google-icon-logo-svgrepo-com.svg') }}" width="20" height="20" alt="Ikon Google">
                Daftar dengan Google
            </button>
        </form>

    <div class="divider">Atau daftar dengan</div>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="field">
            <label for="name">Username</label>
            <div class="input-wrap">
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                    placeholder="Masukkan username anda" autocomplete="name" required>
            </div>
            @error('username')
                <span style="color: #e3342f; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
            </div>

            <div class="field">
            <label for="email">Email</label>
            <div class="input-wrap">
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    placeholder="Masukkan alamat email anda" autocomplete="email" required>
            </div>
            @error('email')
                <span style="color: #e3342f; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
            </div>

            <div class="field">
            <label for="password">Kata Sandi</label>
            <div class="input-wrap">
                <input type="password" id="password" name="password"
                    placeholder="Masukkan kata sandi anda" autocomplete="new-password" required>
                <button class="eye-btn" type="button" id="togglePwd" aria-label="Toggle password visibility">
                    <img id="eyeIcon" src="{{ asset('images/svg/Visibility_off.svg') }}" width="20" height="20" alt="Ikon Mata">
                </button>
            </div>
            @error('password')
                <span style="color: #e3342f; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
            </div>

    <button class="btn-submit" type="submit">Daftar</button>
</form>

    <p class="register-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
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
</script>

</body>
</html>