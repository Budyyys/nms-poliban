
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NMS-Poliban – Network Monitoring System</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="icon" type="image/png" href="{{ asset('images/Logo_Poliban.png') }}">
</head>

<body class="home-page">
  @include('partials.navbar')
<div class="mobile-menu" id="mobileMenu">
  <div class="mobile-menu-header">
    <a class="nav-brand" href="#">
      <div class="nav-logo"><div class="nav-logo-ph"></div></div>
      <div class="nav-brand-text">
        <div class="nav-brand-name">NMS-POLIBAN</div>
        <div class="nav-brand-sub">Network Monitoring System</div>
      </div>
    </a>
    <button class="mobile-menu-close" id="menuClose">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
  </div>
  <div class="mobile-nav-links">
    <a class="mobile-nav-link active" href="#beranda" onclick="closeMobileMenu()">Beranda</a>
    <a class="mobile-nav-link" href="#peta" onclick="closeMobileMenu()">Peta</a>
    <a class="mobile-nav-link" href="#laporan" onclick="closeMobileMenu()">Laporan</a>
  </div>
</div>

<!-- Section Utama -->
<section class="hero" id="beranda">
  <div class="hero-bg">
    <img src="{{ asset('images/poliban3.jpg') }}" alt="Background Poliban" class="hero-bg-img">
  </div>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Kerja Lancar dengan<br>Koneksi Terpantau.</h1>
    <p>Cek performa jaringan di seluruh area Politeknik. Temukan titik akses terbaik untuk produktivitasmu hari ini.</p>
    <div class="hero-btns">
      <a class="btn-hero-primary" href="{{ url('/peta') }}">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        Cek Lokasi
      </a>
      
      <a class="btn-hero-secondary" href="{{ url('/laporan') }}">
        Keluhan
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
    </div>
  </div>
</section>

<!-- Section Status -->
<div class="stats-bar">
  <div class="stats-bar-inner">
    <div class="stat-block">
      <div class="stat-block-val {{ $internetStatus === 'Down' ? 'down' : '' }}" id="internetStatus">{{ $internetStatus }}</div>
      <div class="stat-block-label">Internet Status</div>
    </div>
    <div class="stat-block">
      <div class="stat-block-val" id="latencyStatus">{{ $latencyStatus }}ms</div>
      <div class="stat-block-label">Latency Status</div>
    </div>
    <div class="stat-block">
      <div class="stat-block-val" id="activeUsers">{{ $activeUsers }}</div>
      <div class="stat-block-label">Pengguna Aktif</div>
    </div>
    <div class="stat-block-desc">
      Informasi ini menyajikan parameter operasional utama dalam satu informasi. Jika ada masalah terkait Jaringan sekitar, Bisa Laporkan <a href="#laporan">disini</a>
    </div>
  </div>
</div>

<!-- Section Informasi Devices beserta total -->
<section class="section-status" id="peta">
  <div class="section-inner reveal">
    <div class="section-eyebrow">Kondisi Jaringan</div>
    <h2 class="section-title">Status Jaringan Kampus Saat Ini</h2>
    <p class="section-sub">Ringkasan performa seluruh titik jaringan secara real-time.</p>

    <div class="status-cards">
      <div class="status-card total">
        <div class="status-card-num" id="totalAP">{{ $totalAP }}</div>
        <div class="status-card-label">Total Perangkat</div>
        <div class="status-card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12.55a11 11 0 0 1 14.08 0"/>
            <path d="M1.42 9a16 16 0 0 1 21.16 0"/>
            <path d="M8.53 16.11a6 6 0 0 1 6.95 0"/>
            <line x1="12" y1="20" x2="12.01" y2="20"/>
          </svg>
        </div>
      </div>
      <div class="status-card online">
        <div class="status-card-num" id="onlineAP">{{ $onlineAP }}</div>
        <div class="status-card-label">Online</div>
        <div class="status-card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12.55a11 11 0 0 1 14.08 0"/>
            <path d="M1.42 9a16 16 0 0 1 21.16 0"/>
            <path d="M8.53 16.11a6 6 0 0 1 6.95 0"/>
            <line x1="12" y1="20" x2="12.01" y2="20"/>
          </svg>
        </div>
      </div>
      <div class="status-card offline">
        <div class="status-card-num" id="offlineAP">{{ $offlineAP }}</div>
        <div class="status-card-label">Offline</div>
        <div class="status-card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="1" y1="1" x2="23" y2="23"/>
            <path d="M16.72 11.06A10.94 10.94 0 0 1 19 12.55"/>
            <path d="M5 12.55a10.94 10.94 0 0 1 5.17-2.39"/>
            <path d="M10.71 5.05A16 16 0 0 1 22.56 9"/>
            <path d="M1.42 9a15.91 15.91 0 0 1 4.7-2.88"/>
            <path d="M8.53 16.11a6 6 0 0 1 6.95 0"/>
            <line x1="12" y1="20" x2="12.01" y2="20"/>
          </svg>
        </div>
      </div>
    </div>
  </div>
</section>

    <!-- Section Informasi Sistem -->
    <section class="section-feature">
      <div class="feature-grid">
        <div class="feature-cards-stack reveal" id="featureStack">

          <div class="feat-card" data-card="1">
            <div class="feat-card-title">
              <div class="feat-card-icon-wrap" style="background:#10b981">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><rect x="7" y="12" width="3" height="6"/><rect x="12" y="8" width="3" height="10"/><rect x="17" y="5" width="3" height="13"/></svg>
              </div>
              Statistik Trafik
            </div>
            <div class="feat-card-desc">
              <strong>Penjelasan :</strong><br>
              Lihat penggunaan bandwidth harian dan identifikasi titik dengan beban tertinggi.
            </div>
            <div class="feat-card-watermark">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M3 3v18h18"/><rect x="7" y="12" width="3" height="6"/><rect x="12" y="8" width="3" height="10"/><rect x="17" y="5" width="3" height="13"/></svg>
            </div>
          </div>

          <div class="feat-card" data-card="2">
            <div class="feat-card-title">
              <div class="feat-card-icon-wrap" style="background:#eab308">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
              </div>
              Alert Gangguan
            </div>
            <div class="feat-card-desc">
              <strong>Penjelasan :</strong><br>
              Sistem mendeteksi dan mencatat gangguan secara otomatis serta menampilkan notifikasi real-time.
            </div>
            <div class="feat-card-watermark">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
            </div>
          </div>

          <div class="feat-card" data-card="3">
            <div class="feat-card-title">
              <div class="feat-card-icon-wrap" style="background:#ef4444">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>
              </div>
              Live Status Jaringan
            </div>
            <div class="feat-card-desc">
              <strong>Penjelasan :</strong><br>
              Pantau kondisi setiap tempat secara langsung. Status diperbarui otomatis tanpa perlu refresh.
            </div>
            <div class="feat-card-watermark">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/></svg>
            </div>
          </div>

          <div class="feat-card" data-card="4">
            <div class="feat-card-title">
              <div class="feat-card-icon-wrap" style="background:#ec4899">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              </div>
              Laporkan Keluhan
            </div>
            <div class="feat-card-desc">
              <strong>Penjelasan :</strong><br>
              Sampaikan gangguan jaringan yang Anda alami dan pantau status penanganannya.
            </div>
            <div class="feat-card-watermark">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            </div>
          </div>

        </div>

        <div class="feature-text reveal">
          <div class="eyebrow">Kemampuan Sistem</div>
          <h2>Semua yang Kamu Butuhkan</h2>
          <p>Dari pemantauan live hingga melaporkan tersedia dalam satu Platform</p>
        </div>
      </div>
    </section>

<!-- Section Log  -->
<section class="section-alert" id="laporan">
  <div class="alert-inner reveal">
    <div class="alert-header">
      <div class="eyebrow">Kemampuan Sistem</div>
      <h2>Alert &amp; Gangguan Terbaru</h2>
      <p>Log gangguan yang terdeteksi sistem.</p>
    </div>
    <div class="alert-list" id="alertList"></div>
    <div class="alert-footer">
      <span class="alert-count" id="alertCount">Menampilkan 1-5 dari 45 Log</span>
      <div class="alert-pagination">
        <button class="pg-btn" id="pgPrev" disabled>
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <span class="pg-info" id="pgInfo">1 dari 123</span>
        <button class="pg-btn" id="pgNext">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
      </div>
    </div>
  </div>
</section>

@include('partials.footer')

<script>
const alerts = @json($devicesJson === null ? [] : json_decode($devicesJson));

const PER_PAGE = 5;
let alertPage  = 1;

function renderAlerts() {
  const list = document.getElementById('alertList');
  if (!list) return; // Pengaman agar tidak galat jika elemen tidak ada

  if (!alerts.length) {
    list.innerHTML = `
      <div style="text-align:center; color: var(--gray-400); padding: 32px 0;">
        Belum ada log gangguan hari ini.
      </div>`;
    
    const countEl = document.getElementById('alertCount');
    if (countEl) countEl.textContent = 'Menampilkan 0 dari 0 Log';
    
    const infoEl = document.getElementById('pgInfo');
    if (infoEl) infoEl.textContent = '0 dari 0';
    
    const prevBtn = document.getElementById('pgPrev');
    if (prevBtn) prevBtn.disabled = true;
    
    const nextBtn = document.getElementById('pgNext');
    if (nextBtn) nextBtn.disabled = true;
    
    return;
  }

  const total = Math.ceil(alerts.length / PER_PAGE);
  const start = (alertPage - 1) * PER_PAGE;
  const slice = alerts.slice(start, start + PER_PAGE);

  list.innerHTML = slice.map(a => `
    <div class="alert-item">
      <div class="alert-item-left">
        <span class="alert-dot ${a.status}"></span>
        <span class="alert-name">${a.name}</span>
      </div>
      <span class="alert-badge ${a.status}">${a.status === 'online' ? 'Online' : 'Offline'}</span>
    </div>`).join('');

  const end = Math.min(start + PER_PAGE, alerts.length);
  document.getElementById('alertCount').textContent = `Menampilkan ${start+1}-${end} dari ${alerts.length} Log`;
  document.getElementById('pgInfo').textContent     = `${alertPage} dari ${total}`;
  document.getElementById('pgPrev').disabled        = alertPage <= 1;
  document.getElementById('pgNext').disabled        = alertPage >= total;
}

const btnPrev = document.getElementById('pgPrev');
if (btnPrev) btnPrev.addEventListener('click', () => { alertPage--; renderAlerts(); });

const btnNext = document.getElementById('pgNext');
if (btnNext) btnNext.addEventListener('click', () => { alertPage++; renderAlerts(); });

renderAlerts();

// ── FOOTER TIMESTAMP (Diperbaiki Validasi Elemennya) ──────────
function updateTimestamp() {
  const now = new Date();
  const dd  = String(now.getDate()).padStart(2,'0');
  const mm  = String(now.getMonth()+1).padStart(2,'0');
  const yy  = now.getFullYear();
  const hh  = String(now.getHours()).padStart(2,'0');
  const min = String(now.getMinutes()).padStart(2,'0');
  
  const footerUpdate = document.getElementById('footerUpdate');
  // Sistem hanya akan mengubah teks JIKA elemen footerUpdate benar-benar ada
  if (footerUpdate) {
    footerUpdate.textContent = `Terakhir Update: ${dd}-${mm}-${yy}, ${hh}:${min} WITA`;
  }
}
updateTimestamp();
setInterval(updateTimestamp, 60000);

// ── SCROLL REVEAL ────────────────────────────────────────────
const reveals = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
}, { threshold: 0.12 });
reveals.forEach(el => observer.observe(el));

// ── ACTIVE NAV ON SCROLL ────────────────────────────────────
const sections = document.querySelectorAll('section[id], #laporan');
window.addEventListener('scroll', () => {
  let cur = '';
  sections.forEach(s => { if (window.scrollY >= s.offsetTop - 80) cur = s.id; });
  document.querySelectorAll('.nav-link').forEach(l => {
    l.classList.toggle('active', l.getAttribute('href') === '#'+cur);
  });
});

// ── FEATURE CARD STACK (Animasi dan Drag) ───────────────────
(function () {
  const stack = document.getElementById('featureStack');
  if (!stack) return;
  const cards = Array.from(stack.querySelectorAll('.feat-card'));
  if (!cards.length) return;

  const basePoses = cards.map((_, i) => ({
    rot: (Math.random() * 10 - 5) + (i % 2 === 0 ? -3 : 3),
    tx: Math.random() * 16 - 8,
    ty: Math.random() * 12 - 6
  }));

  let order = cards.map((_, i) => i);

  function layout(animate) {
    order.forEach((cardIdx, pos) => {
      const card = cards[cardIdx];
      const pose = basePoses[cardIdx];
      card.style.transition = animate
        ? 'transform .45s cubic-bezier(.2,.8,.2,1), opacity .3s'
        : 'none';
      card.style.zIndex = cards.length - pos;
      card.style.opacity = 1;
      const drift = pos * 5;
      card.style.transform =
        `translate(${pose.tx + (pos > 0 ? pos * 3 : 0)}px, ${pose.ty + drift}px) rotate(${pose.rot + (pos > 0 ? pos * 2.5 : 0)}deg)`;
      card.style.cursor = pos === 0 ? 'grab' : 'default';
      card.style.pointerEvents = pos === 0 ? 'auto' : 'none';
    });
  }
  
  // Memicu rendering awal, lalu menjalankan animasi penempatan kartu
  layout(false);
  setTimeout(() => layout(true), 150);

  let dragging = null, startX = 0, startY = 0;

  function onPointerDown(e) {
    const topCard = cards[order[0]];
    // Memastikan klik tidak merespons jika bukan pada kartu teratas
    if (e.target.closest('.feat-card') !== topCard) return;
    
    dragging = topCard;
    dragging.classList.add('dragging');
    dragging.style.cursor = 'grabbing';
    startX = e.clientX;
    startY = e.clientY;
    dragging.style.transition = 'none';
    
    // Perbaikan Mutlak: Menugaskan Pointer Capture langsung ke elemen sasaran (e.target)
    if (e.target.setPointerCapture) {
        e.target.setPointerCapture(e.pointerId);
    }
  }

  function onPointerMove(e) {
    if (!dragging) return;
    const dx = e.clientX - startX;
    const dy = e.clientY - startY;
    const pose = basePoses[order[0]];
    const rot = pose.rot + dx * 0.06;
    dragging.style.transform = `translate(${pose.tx + dx}px, ${pose.ty + dy}px) rotate(${rot}deg)`;
  }

  function onPointerUp(e) {
    if (!dragging) return;
    const dx = e.clientX - startX;
    const dy = e.clientY - startY;
    const dist = Math.hypot(dx, dy);
    dragging.classList.remove('dragging');

    if (dist > 90) {
      const flingX = dx * 2.2;
      const flingY = dy * 2.2;
      const pose = basePoses[order[0]];
      const rot = pose.rot + dx * 0.06;
      dragging.style.transition = 'transform .4s ease-in, opacity .4s ease-in';
      dragging.style.transform = `translate(${pose.tx + flingX}px, ${pose.ty + flingY}px) rotate(${rot * 1.4}deg)`;
      dragging.style.opacity = '0';
      const takenIdx = order.shift();
      setTimeout(() => {
        order.push(takenIdx);
        layout(true);
      }, 380);
    } else {
      layout(true);
    }
    dragging = null;
  }

  cards.forEach(c => c.addEventListener('pointerdown', onPointerDown));
  window.addEventListener('pointermove', onPointerMove);
  window.addEventListener('pointerup', onPointerUp);
})();
</script>
</body>
</html>
