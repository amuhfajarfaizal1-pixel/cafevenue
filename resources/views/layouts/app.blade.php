<!doctype html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#08070F" id="themeColorMeta">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="description" content="CafeVenue — Platform multi-cafe untuk booking venue bazar, gathering, seminar, dan event komunitas.">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'CafeVenue — Booking Venue Cafe untuk Bazar & Event')</title>
  <link rel="manifest" href="/manifest.webmanifest">
  <link rel="icon" href="/icons/icon-192.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="/icons/icon-192.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,700;1,800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/cafevenue.css?v=3">
  <script>
    (function () {
      var theme = 'dark';
      try { if (localStorage.getItem('cv_theme') === 'light') theme = 'light'; } catch (e) {}
      document.documentElement.setAttribute('data-theme', theme);
      document.documentElement.classList.add('js');
    })();
  </script>
</head>
<body>
{{-- ===== Sprite ikon (inline, tanpa dependensi eksternal) ===== --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></symbol>
    <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6z"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.4c2 .8 3.5 2.6 3.5 5.6"/></symbol>
    <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
    <symbol id="i-star" viewBox="0 0 24 24"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/></symbol>
    <symbol id="i-arrow-ur" viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></symbol>
    <symbol id="i-arrow-r" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></symbol>
    <symbol id="i-moon" viewBox="0 0 24 24"><path d="M20 14.5A8 8 0 0 1 9.5 4 8 8 0 1 0 20 14.5z"/></symbol>
    <symbol id="i-bell" viewBox="0 0 24 24"><path d="M6 16v-5a6 6 0 1 1 12 0v5l1.5 2h-15z"/><path d="M10 21h4"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></symbol>
    <symbol id="i-store" viewBox="0 0 24 24"><path d="M4 9l1.5-5h13L20 9"/><path d="M4 9v11h16V9"/><path d="M4 9a2.7 2.7 0 0 0 5.3 0 2.7 2.7 0 0 0 5.4 0A2.7 2.7 0 0 0 20 9"/><path d="M10 20v-5h4v5"/></symbol>
    <symbol id="i-wallet" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="14" rx="3"/><path d="M3 10h18"/><circle cx="16.5" cy="15" r="1"/></symbol>
    <symbol id="i-chat" viewBox="0 0 24 24"><path d="M4 5h16v11H9l-5 4z"/></symbol>
    <symbol id="i-file" viewBox="0 0 24 24"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h6"/></symbol>
    <symbol id="i-layers" viewBox="0 0 24 24"><path d="m12 3-9 5 9 5 9-5z"/><path d="m3 13 9 5 9-5"/></symbol>
    <symbol id="i-sparkle" viewBox="0 0 24 24"><path d="m12 3 2 5.5L19.5 10 14 12l-2 5.5L10 12l-5.5-2L10 8.5z"/><path d="M19 16v4M17 18h4"/></symbol>
    <symbol id="i-play" viewBox="0 0 24 24"><path d="M7 4.5v15L19 12z"/></symbol>
    <symbol id="i-trophy" viewBox="0 0 24 24"><path d="M8 4h8v5a4 4 0 0 1-8 0z"/><path d="M8 6H5a3 3 0 0 0 3 4M16 6h3a3 3 0 0 1-3 4M12 13v4M8.5 20h7"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="i-send" viewBox="0 0 24 24"><path d="M21 3 10 14M21 3l-7 18-4-7-7-4z"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></symbol>
    <symbol id="i-gauge" viewBox="0 0 24 24"><path d="M4 18a9 9 0 1 1 16 0"/><path d="m12 14 4-5"/></symbol>
  </defs>
</svg>

@php($user = auth()->user())
<header class="site-hd">
  <div class="wrap">
    <div class="top-bar">
      <a href="{{ route('landing') }}" class="logo" aria-label="CafeVenue — beranda">
        <i class="mk {{ $user?->isCafeOwner() ? 'cafe' : ($user?->isAdmin() ? 'adm' : '') }}">CV</i>
        <span>
          CafeVenue
          <small>Venue Cafe untuk Event</small>
        </span>
        @if($user)
          <span class="bd {{ $user->isAdmin() ? 'info' : ($user->isCafeOwner() ? 'warn' : 'ok') }}">{{ $user->roleLabel() }}</span>
        @endif
      </a>

      <nav class="nav-links" id="mainNav" aria-label="Menu utama">
        @guest
          <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">Beranda</a>
          <a href="{{ route('venues.index') }}" class="{{ request()->routeIs('venues.*') ? 'active' : '' }}">Cari Venue</a>
          <a href="{{ route('landing') }}#cara">Cara Kerja</a>
          <a href="{{ route('cafe.login') }}" class="{{ request()->routeIs('cafe.login', 'cafe.register') ? 'active' : '' }}">Mitra Cafe</a>
          <a href="{{ route('landing') }}#faq">FAQ</a>
          <a href="{{ route('login') }}" class="only-m">Masuk Penyelenggara</a>
          <a href="{{ route('register') }}" class="only-m">Daftar Akun</a>
        @else
          <a href="{{ route($user->dashboardRouteName()) }}">Dashboard</a>
          @if($user->isOrganizer())
            <a href="{{ route('venues.index') }}" class="{{ request()->routeIs('venues.*') ? 'active' : '' }}">Cari Venue</a>
          @endif
          <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">Beranda</a>
          <form method="POST" action="{{ route('logout') }}" class="only-m">@csrf<button type="submit" class="mnav-out">Keluar</button></form>
        @endguest
      </nav>

      <div class="hd-actions">
        <button type="button" id="pwaInstallBtn" class="btn sm s" style="display:none">Pasang Aplikasi</button>

        <button type="button" id="themeToggle" class="ib theme-toggle" aria-label="Ganti tema" title="Ganti tema">
          <svg class="i i-sun"><use href="#i-sun"/></svg>
          <svg class="i i-moon"><use href="#i-moon"/></svg>
        </button>

        @auth
          @php($unread = $user->unreadNotificationsCount())
          <div class="notif-wrap">
            <button type="button" id="notifBtn" class="ib" aria-label="Notifikasi">
              <svg class="i"><use href="#i-bell"/></svg>
              @if($unread > 0)
                <span class="cnt">{{ $unread }}</span>
              @endif
            </button>
            <div id="notifPop" class="notif-pop">
              <div class="between">
                <b>Notifikasi</b>
                @if($unread > 0)
                  <form method="POST" action="{{ route('notifications.read') }}">
                    @csrf
                    <button class="btn sm s" type="submit">Tandai dibaca</button>
                  </form>
                @endif
              </div>
              @forelse($user->appNotifications()->take(6)->get() as $notif)
                <div style="padding:10px 12px;border-radius:14px;background:{{ $notif->is_read ? 'var(--mb)' : 'var(--inb)' }}">
                  <div style="font-weight:700;font-size:13px">{{ $notif->title }}</div>
                  <div class="mu" style="font-size:12px">{{ $notif->message }}</div>
                </div>
              @empty
                <p class="mu">Belum ada notifikasi.</p>
              @endforelse
            </div>
          </div>

          <form method="POST" action="{{ route('logout') }}" class="hide-m">
            @csrf
            <button type="submit" class="btn sm s">Keluar ({{ \Illuminate\Support\Str::words($user->name, 1, '') }})</button>
          </form>
        @else
          <a href="{{ route('login') }}" class="btn sm s hide-m">Masuk</a>
          <a href="{{ route('register') }}" class="btn sm hide-m">Mulai Booking <svg class="i"><use href="#i-arrow-r"/></svg></a>
        @endauth

        <button type="button" id="menuBtn" class="ib menu-btn" aria-label="Buka menu" aria-controls="mainNav" aria-expanded="false">
          <svg class="i"><use href="#i-menu"/></svg>
        </button>
      </div>
    </div>

    @auth
      @if($user->isOrganizer())
        <div class="subnav">
          <a href="{{ route('organizer.dashboard') }}" class="{{ request()->routeIs('organizer.dashboard') ? 'active' : '' }}">Ringkasan</a>
          <a href="{{ route('organizer.venues') }}" class="{{ request()->routeIs('organizer.venues', 'venues.*') ? 'active' : '' }}">Cari Venue</a>
          <a href="{{ route('organizer.bookings') }}" class="{{ request()->routeIs('organizer.bookings') ? 'active' : '' }}">Booking Saya</a>
          <a href="{{ route('organizer.templates') }}" class="{{ request()->routeIs('organizer.templates') ? 'active' : '' }}">Templat Proposal</a>
        </div>
      @elseif($user->isCafeOwner())
        <div class="subnav">
          <a href="{{ route('cafe.dashboard') }}" class="{{ request()->routeIs('cafe.dashboard') ? 'active' : '' }}">Ringkasan Mitra</a>
          <a href="{{ route('cafe.bookings') }}" class="{{ request()->routeIs('cafe.bookings') ? 'active' : '' }}">Permintaan & DP</a>
          <a href="{{ route('cafe.cafes') }}" class="{{ request()->routeIs('cafe.cafes') ? 'active' : '' }}">Cabang, Area & Menu</a>
          <a href="{{ route('cafe.calendar') }}" class="{{ request()->routeIs('cafe.calendar') ? 'active' : '' }}">Kalender & Blokir</a>
          <a href="{{ route('cafe.messages') }}" class="{{ request()->routeIs('cafe.messages') ? 'active' : '' }}">Pesan Masuk</a>
        </div>
      @elseif($user->isAdmin())
        <div class="subnav">
          <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Monitoring</a>
          <a href="{{ route('admin.cafes') }}" class="{{ request()->routeIs('admin.cafes') ? 'active' : '' }}">Verifikasi Cafe</a>
          <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">Akun</a>
          <a href="{{ route('admin.masters') }}" class="{{ request()->routeIs('admin.masters') ? 'active' : '' }}">Data Master</a>
          <a href="{{ route('admin.templates') }}" class="{{ request()->routeIs('admin.templates') ? 'active' : '' }}">Templat</a>
          <a href="{{ route('admin.reviews') }}" class="{{ request()->routeIs('admin.reviews') ? 'active' : '' }}">Moderasi Ulasan</a>
          <a href="{{ route('admin.bookings') }}" class="{{ request()->routeIs('admin.bookings') ? 'active' : '' }}">Transaksi</a>
          <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">Laporan</a>
          <a href="{{ route('admin.audit-logs') }}" class="{{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}">Audit Log</a>
        </div>
      @endif
    @endauth
  </div>
</header>

<main class="@yield('main_class', 'wrap page-main')">
  @if(session('toast_success'))
    <div class="wrap" style="padding-top:16px">
      <div class="alert ok" role="status">{{ session('toast_success') }}</div>
    </div>
  @endif
  @if(session('toast_error'))
    <div class="wrap" style="padding-top:16px">
      <div class="alert bad" role="alert">{{ session('toast_error') }}</div>
    </div>
  @endif
  @if($errors->any())
    <div class="wrap" style="padding-top:16px">
      <div class="alert bad" role="alert">
        <strong>Periksa kembali input Anda:</strong>
        <ul style="margin:6px 0 0 18px">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  @endif

  @yield('content')
</main>

<footer class="ft">
  <div class="wrap">
    <div class="ft-grid">
      <div class="ft-brand">
        <a href="{{ route('landing') }}" class="logo"><i class="mk">CV</i><span style="color:var(--ink)">CafeVenue</span></a>
        <p>{{ config('cafevenue.tagline') }}. Cari cafe, cek jadwal, ajukan booking, dan pantau DP dalam satu tempat.</p>
      </div>
      <div>
        <h4>Platform</h4>
        <a href="{{ route('venues.index') }}">Cari Venue</a>
        <a href="{{ route('landing') }}#cara">Cara Kerja</a>
        <a href="{{ route('landing') }}#faq">Pertanyaan Umum</a>
      </div>
      <div>
        <h4>Portal</h4>
        <a href="{{ route('login') }}">Penyelenggara</a>
        <a href="{{ route('cafe.login') }}">Mitra Cafe</a>
        <a href="{{ route('admin.login') }}">Administrator</a>
      </div>
      <div>
        <h4>Proyek</h4>
        <span class="plain">Rekayasa Perangkat Lunak</span>
        <span class="plain">Kelompok 2 · D-4 TKJ</span>
        <span class="plain">Politeknik Negeri Ujung Pandang</span>
      </div>
    </div>
    <div class="ft-bot">
      <span>© {{ date('Y') }} CafeVenue. Sistem Informasi Booking Venue Cafe untuk Kegiatan Bazar & Event.</span>
      <span>Pembayaran DP &amp; refund dilakukan manual; sistem mencatat bukti dan status.</span>
    </div>
  </div>
</footer>

<script>
  (function () {
    var root = document.documentElement;
    var meta = document.getElementById('themeColorMeta');
    var btn = document.getElementById('themeToggle');
    function sync() {
      var dark = root.getAttribute('data-theme') !== 'light';
      if (meta) meta.setAttribute('content', dark ? '#08070F' : '#F6F3FF');
      if (btn) btn.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
    }
    sync();
    if (btn) btn.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('cv_theme', next); } catch (e) {}
      sync();
    });

    // Menu mobile
    var menuBtn = document.getElementById('menuBtn');
    var nav = document.getElementById('mainNav');
    if (menuBtn && nav) {
      menuBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        var open = nav.classList.toggle('open');
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      document.addEventListener('click', function (e) {
        if (!nav.contains(e.target)) { nav.classList.remove('open'); menuBtn.setAttribute('aria-expanded', 'false'); }
      });
      nav.addEventListener('click', function (e) { if (e.target.tagName === 'A') nav.classList.remove('open'); });
    }

    // Notifikasi
    var nb = document.getElementById('notifBtn'), np = document.getElementById('notifPop');
    if (nb && np) {
      nb.addEventListener('click', function (e) { e.stopPropagation(); np.classList.toggle('open'); });
      document.addEventListener('click', function (e) { if (!np.contains(e.target) && !nb.contains(e.target)) np.classList.remove('open'); });
    }

    // Animasi muncul saat scroll
    var items = document.querySelectorAll('.rv');
    if ('IntersectionObserver' in window && items.length) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
      }, { threshold: .12 });
      items.forEach(function (el) { io.observe(el); });
    } else {
      items.forEach(function (el) { el.classList.add('in'); });
    }

    // PWA
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function () { navigator.serviceWorker.register('/sw.js').catch(function () {}); });
    }
    var deferredPrompt, installBtn = document.getElementById('pwaInstallBtn');
    window.addEventListener('beforeinstallprompt', function (e) {
      e.preventDefault(); deferredPrompt = e;
      if (installBtn) {
        installBtn.style.display = 'inline-flex';
        installBtn.addEventListener('click', async function () {
          installBtn.style.display = 'none';
          deferredPrompt.prompt();
          await deferredPrompt.userChoice;
          deferredPrompt = null;
        }, { once: true });
      }
    });
  })();
</script>
@stack('scripts')
</body>
</html>
