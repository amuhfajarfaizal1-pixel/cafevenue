@extends('layouts.app')
@section('title', 'CafeVenue — Temukan dan Booking Venue Cafe untuk Event Kamu')
@section('main_class', 'lp')

@section('content')
@php
  $spot = config('cafevenue.spotlight');
  $first = now()->startOfMonth();
  $lead = ($first->dayOfWeekIso - 1);
  $busy = [4, 5, 11, 18, 19, 25];
  $picked = 14;
@endphp

{{-- ============================== HERO ============================== --}}
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="avail"><i class="dot"></i> Terbuka untuk booking event kampus & komunitas</span>
      <h1>Temukan Venue Cafe yang <span class="grad-text">Bikin Event Kamu Hidup</span></h1>
      <p class="hero-lead">Bandingkan cafe, cek kalender ketersediaan, ajukan booking, lalu pantau pembayaran DP — semua dalam satu platform untuk bazar, seminar, gathering, dan acara komunitas.</p>
      <div class="hero-cta">
        <a href="{{ route('venues.index') }}" class="btn big">Cari Venue <svg class="i"><use href="#i-arrow-r"/></svg></a>
        <a href="#cara" class="btn big s"><span class="play"><svg class="i"><use href="#i-play"/></svg></span> Lihat Cara Kerja</a>
      </div>
      <div class="hero-stats">
        <div class="hs"><svg class="i"><use href="#i-store"/></svg><div><b>{{ $stats['cafes'] }}</b><span>Cafe terverifikasi</span></div></div>
        <div class="hs"><svg class="i"><use href="#i-layers"/></svg><div><b>{{ $stats['areas'] }}</b><span>Area venue aktif</span></div></div>
        <div class="hs"><svg class="i"><use href="#i-trophy"/></svg><div><b>{{ $stats['bookings'] }}</b><span>Booking terkonfirmasi</span></div></div>
      </div>
    </div>

    <div class="stage" aria-hidden="true">
      <div class="orb"></div>
      <div class="ring"></div>
      <div class="ring r2"></div>

      <div class="chipcard c1">
        <span class="ico"><svg class="i"><use href="#i-sparkle"/></svg></span>
        <span>{{ $spot['title'] }}<small>{{ $spot['subtitle'] }}</small></span>
        <span class="arr"><svg class="i"><use href="#i-arrow-ur"/></svg></span>
      </div>

      <div class="mock">
        <div class="mock-bar"><i></i><i></i><i></i><span>cafevenue.id/venues</span></div>
        <div class="mock-body">
          <div class="mock-head">
            <div><b>Rooftop Garden</b><small>Kapasitas 80 orang · Tamalanrea</small></div>
            <span class="bd ok">Tersedia</span>
          </div>
          <div class="mock-cal">
            @foreach(['S','S','R','K','J','S','M'] as $h)<i class="h">{{ $h }}</i>@endforeach
            @for($k = 0; $k < $lead; $k++)<i style="background:none"></i>@endfor
            @for($d = 1; $d <= 28; $d++)
              <i class="{{ $d === $picked ? 's' : (in_array($d, $busy) ? 'b' : '') }}">{{ $d }}</i>
            @endfor
          </div>
          <div class="mock-flow">
            <span class="n on">Diajukan</span><span class="n on">Disetujui</span><span class="n on">Bayar DP</span><span class="n">Terkonfirmasi</span>
          </div>
          <div class="mock-price"><div><span>DP 30% · batas 24 jam</span><br><b>Rp450.000</b></div><span class="bd info">Menunggu verifikasi</span></div>
        </div>
      </div>

      <div class="chipcard c2">
        <span class="ico"><svg class="i"><use href="#i-calendar"/></svg></span>
        <span>Jadwal tidak bentrok<small>Hold slot otomatis</small></span>
      </div>
    </div>
  </div>
</section>

{{-- ============================== TRUST ============================== --}}
<section class="trust rv">
  <div class="wrap trust-in">
    <p>Dirancang bersama organisasi kampus</p>
    <div class="trust-logos">
      <span><em>HM</em> Himatik</span>
      <span><em>PK</em> PKK PNUP</span>
      <span><em>UB</em> UKM Bahasa</span>
      <span><em>ES</em> E-Sport</span>
      <span><em>PH</em> PH UKM</span>
    </div>
  </div>
</section>

{{-- ============================== ABOUT ============================== --}}
<section class="sec" id="tentang">
  <div class="wrap bento">
    <div class="about-copy rv">
      <span class="kicker">Tentang CafeVenue</span>
      <h2>Mitra Kreatif untuk <span class="grad-text">Event Modern</span></h2>
      <p>Informasi tempat bazar biasanya tersebar di media sosial dan grup chat. CafeVenue merapikannya: harga, kapasitas, fasilitas, jadwal, dan kontak pengelola ada di satu halaman.</p>
      <ul class="tick">
        <li><svg class="i"><use href="#i-check"/></svg> Filter harga, lokasi & kapasitas</li>
        <li><svg class="i"><use href="#i-check"/></svg> Kalender ketersediaan per area</li>
        <li><svg class="i"><use href="#i-check"/></svg> Booking & DP yang terlacak</li>
      </ul>
      <a href="{{ route('venues.index') }}" class="btn s">Jelajahi Venue <svg class="i"><use href="#i-arrow-r"/></svg></a>
    </div>

    <div class="photo-card rv">
      <img src="/images/cafevenue-storefront.jpg" alt="Tampak depan cafe dengan kanopi merah" style="object-position:center 64%" loading="lazy">
      <div class="cap"><span>Venue terverifikasi<small>Dikurasi & diverifikasi admin</small></span><svg class="i" style="width:22px;height:22px"><use href="#i-shield"/></svg></div>
    </div>

    <div class="side-stack rv">
      <div class="gcard">
        <span class="go"><svg class="i"><use href="#i-arrow-ur"/></svg></span>
        <div><div class="big-n">100%</div><div class="lbl">responden ingin daftar venue + kalender ketersediaan</div></div>
        <svg class="spark" viewBox="0 0 200 56" preserveAspectRatio="none"><path d="M0 44 C20 44 28 22 50 28 S84 50 108 30 S150 6 176 20 S196 14 200 10"/></svg>
      </div>
      <a href="{{ route('register') }}" class="gcard">
        <span class="go"><svg class="i"><use href="#i-arrow-r"/></svg></span>
        <svg class="i" style="width:30px;height:30px;color:var(--ac)"><use href="#i-send"/></svg>
        <div><b style="font-size:18px;letter-spacing:-.03em">Ayo mulai event hebatmu</b><div class="lbl" style="margin-top:4px">Daftar gratis sebagai penyelenggara</div></div>
      </a>
    </div>
  </div>
</section>

{{-- ============================== FEATURES ============================== --}}
<section class="sec" id="fitur" style="padding-top:20px">
  <div class="wrap">
    <div class="sec-head rv">
      <div><span class="kicker">Fitur Utama</span><h2>Semua yang Kamu Butuhkan untuk Booking</h2></div>
      <p>Dari pencarian sampai konfirmasi, tiap langkah punya fitur yang menjawab kendala nyata penyelenggara.</p>
    </div>
    <div class="feat-grid">
      <a href="{{ route('venues.index') }}" class="feat hot rv">
        <span class="ficon"><svg class="i" style="width:22px;height:22px"><use href="#i-search"/></svg></span>
        <svg class="i go"><use href="#i-arrow-ur"/></svg>
        <h3>Cari & Filter Venue</h3>
        <p>Saring berdasarkan harga, lokasi, kapasitas, tipe area, fasilitas, dan skema kerja sama.</p>
      </a>
      <article class="feat rv">
        <span class="ficon"><svg class="i" style="width:22px;height:22px"><use href="#i-calendar"/></svg></span>
        <h3>Kalender Ketersediaan</h3>
        <p>Lihat tanggal kosong dan terisi tiap area. Slot ditahan sementara sampai DP dibayar agar tidak double booking.</p>
      </article>
      <article class="feat rv">
        <span class="ficon"><svg class="i" style="width:22px;height:22px"><use href="#i-wallet"/></svg></span>
        <h3>Booking & DP Terlacak</h3>
        <p>Ajukan, dapat persetujuan, unggah bukti DP, dan pantau verifikasi lengkap dengan notifikasi tiap perubahan status.</p>
      </article>
      <article class="feat rv">
        <span class="ficon"><svg class="i" style="width:22px;height:22px"><use href="#i-chat"/></svg></span>
        <h3>Ulasan, Pesan & Templat</h3>
        <p>Baca ulasan organisasi lain, tanya langsung ke pengelola, dan unduh templat proposal kerja sama.</p>
      </article>
    </div>
  </div>
</section>

{{-- ============================== FEATURED VENUES ============================== --}}
<section class="sec" id="venue" style="padding-top:20px">
  <div class="wrap">
    <div class="sec-head rv">
      <div><span class="kicker">Venue Pilihan Minggu Ini</span><h2>Ruang yang Siap Menyambut Acaramu</h2></div>
      <a href="{{ route('venues.index') }}" class="btn s">Lihat Semua Venue <svg class="i"><use href="#i-arrow-r"/></svg></a>
    </div>
    <div class="fv-grid">
      @forelse($featuredAreas as $area)
        @php($rating = $area->averageRating())
        <a href="{{ route('venues.show', $area) }}" class="fv rv">
          <div class="ph">
            <x-venue-scene :kind="$area->illustration_kind" :theme="$area->cafe->cover_theme" :photo="$area->coverPhoto()" :alt="$area->name" />
            <span class="tag">{{ $area->areaType?->name ?? 'Venue Cafe' }}</span>
            <span class="arr"><svg class="i"><use href="#i-arrow-ur"/></svg></span>
          </div>
          <div class="bd2">
            <div class="t"><h3>{{ $area->name }}</h3><span class="star">★ {{ $rating ?? 'Baru' }}</span></div>
            <p class="loc">{{ $area->cafe->fullName() }} · {{ $area->cafe->district }}</p>
            <div class="meta">
              <span><svg class="i"><use href="#i-users"/></svg> {{ $area->capacity }} orang</span>
              <span><svg class="i"><use href="#i-pin"/></svg> {{ number_format((float) $area->cafe->distance_km, 1) }} km</span>
            </div>
            <div class="pr"><b>Rp{{ number_format($area->base_price, 0, ',', '.') }}</b><span>{{ $area->cooperation_label }}</span></div>
          </div>
        </a>
      @empty
        <div class="empty-venues" style="grid-column:1/-1"><h3>Venue sedang dipersiapkan</h3><p>Silakan kembali lagi untuk melihat cafe dan area venue yang sudah terverifikasi.</p></div>
      @endforelse
    </div>
  </div>
</section>

{{-- ============================== JOURNEY ============================== --}}
<section class="sec" id="cara">
  <div class="wrap">
    <div class="sec-head rv">
      <div><span class="kicker">Cara Kerja</span><h2>Dari Pencarian sampai <span class="grad-text">Terkonfirmasi</span></h2></div>
      <p>Empat langkah jelas. Setiap perubahan status dicatat dan diberitahukan kepada kedua pihak.</p>
    </div>
    <div class="journey">
      <div class="jstep rv"><div class="jn"><svg class="i" style="width:24px;height:24px"><use href="#i-search"/></svg></div><h3>1. Temukan & Bandingkan</h3><p>Filter venue, lihat detail biaya, menu, aturan, dan ulasan sebelum memilih.</p></div>
      <div class="jstep rv"><div class="jn"><svg class="i" style="width:24px;height:24px"><use href="#i-calendar"/></svg></div><h3>2. Ajukan Booking</h3><p>Pilih tanggal kosong, isi data acara, lalu kirim permintaan ke pengelola cafe.</p></div>
      <div class="jstep rv"><div class="jn"><svg class="i" style="width:24px;height:24px"><use href="#i-wallet"/></svg></div><h3>3. Bayar DP</h3><p>Setelah disetujui, slot ditahan. Transfer DP sebelum tenggat dan unggah bukti.</p></div>
      <div class="jstep rv"><div class="jn"><svg class="i" style="width:24px;height:24px"><use href="#i-shield"/></svg></div><h3>4. Jadwal Terkunci</h3><p>Pengelola memverifikasi bukti. Bila valid, booking terkonfirmasi dan jadwal terkunci.</p></div>
    </div>
  </div>
</section>

{{-- ============================== INSIGHT ============================== --}}
<section class="sec" style="padding-top:20px">
  <div class="wrap insight">
    <div class="rv">
      <span class="kicker">Mengapa CafeVenue</span>
      <h2>Jangan Biarkan Urusan Tempat <span class="grad-text">Menghambat Acaramu</span></h2>
      <p>Kuesioner terhadap 10 anggota organisasi menunjukkan masalahnya bukan menemukan tempat, tetapi kecocokan biaya, jadwal, kapasitas, dan balasan pengelola. Itulah yang dijawab platform ini.</p>
      <a href="{{ route('venues.index') }}" class="btn">Cari Venue Sekarang <svg class="i"><use href="#i-arrow-r"/></svg></a>
    </div>
    <div class="ins-grid rv">
      <div class="ins"><b>90%</b><span>terkendala biaya sewa / bagi hasil yang mahal</span><div class="bar"><i style="width:90%"></i></div></div>
      <div class="ins"><b>90%</b><span>mengalami jadwal tempat bentrok atau penuh</span><div class="bar"><i style="width:90%"></i></div></div>
      <div class="ins"><b>70%</b><span>sulit mendapat balasan dari pihak tempat</span><div class="bar"><i style="width:70%"></i></div></div>
      <div class="ins"><b>80%</b><span>ingin membaca ulasan organisasi lain</span><div class="bar"><i style="width:80%"></i></div></div>
      <p class="ins-note">Sumber: hasil kuesioner (10 responden) pada laporan SRS CafeVenue.</p>
    </div>
  </div>
</section>

{{-- ============================== PORTALS ============================== --}}
<section class="sec" style="padding-top:20px">
  <div class="wrap">
    <div class="sec-head rv">
      <div><span class="kicker">Satu Platform, Tiga Portal</span><h2>Dirancang untuk Setiap Peran</h2></div>
      <p>Akses dibatasi sesuai peran sehingga data tiap pihak tetap aman dan rapi.</p>
    </div>
    <div class="portals">
      <article class="portal rv">
        <span class="pi"><svg class="i" style="width:24px;height:24px"><use href="#i-sparkle"/></svg></span>
        <span class="lb">PENYELENGGARA</span>
        <h3>Penyelenggara Event</h3>
        <p>Cari venue, ajukan booking, unggah bukti DP, kirim pesan ke pengelola, beri ulasan, dan unduh templat proposal.</p>
        <div class="acts"><a href="{{ route('login') }}" class="btn sm">Masuk</a><a href="{{ route('register') }}" class="lnk">Buat akun →</a></div>
      </article>
      <article class="portal p2 rv">
        <span class="pi"><svg class="i" style="width:24px;height:24px"><use href="#i-store"/></svg></span>
        <span class="lb" style="color:#F59E0B">MITRA CAFE</span>
        <h3>Pemilik & Pengelola Cafe</h3>
        <p>Kelola cafe, area, menu, harga, kalender, setujui booking, verifikasi DP, dan proses refund manual.</p>
        <div class="acts"><a href="{{ route('cafe.login') }}" class="btn sm">Portal Mitra</a><a href="{{ route('cafe.register') }}" class="lnk" style="color:#F59E0B">Daftarkan cafe →</a></div>
      </article>
      <article class="portal p3 rv">
        <span class="pi"><svg class="i" style="width:24px;height:24px"><use href="#i-shield"/></svg></span>
        <span class="lb" style="color:#38BDF8">ADMINISTRATOR</span>
        <h3>Admin Platform</h3>
        <p>Verifikasi cafe, kelola akun & data master, moderasi ulasan, pantau transaksi, laporan, dan audit log.</p>
        <div class="acts"><a href="{{ route('admin.login') }}" class="btn sm">Login Admin</a></div>
      </article>
    </div>
  </div>
</section>

{{-- ============================== FAQ ============================== --}}
<section class="sec" id="faq" style="padding-top:20px">
  <div class="wrap">
    <div class="sec-head rv" style="justify-content:center;text-align:center">
      <div><span class="kicker">Pertanyaan Umum</span><h2>Sebelum Kamu Mulai</h2></div>
    </div>
    <div class="faq rv">
      <details><summary>Apakah pembayaran DP dilakukan lewat sistem?</summary><p>DP ditransfer manual ke rekening cafe. Kamu mengunggah bukti transfer, lalu pengelola memverifikasinya. Sistem mencatat bukti dan status pembayaran; belum ada payment gateway.</p></details>
      <details><summary>Bagaimana jika DP tidak dibayar sebelum tenggat?</summary><p>Setelah booking disetujui, slot ditahan (hold) sementara. Jika tenggat lewat tanpa bukti valid, hold dilepas dan tanggal tersebut kembali tersedia untuk penyelenggara lain.</p></details>
      <details><summary>Bagaimana dengan pembatalan dan refund?</summary><p>Setiap cafe memiliki kebijakan pembatalan yang tertera di halaman venue. Refund diproses manual oleh pengelola, lengkap dengan nominal dan bukti refund yang tercatat di sistem.</p></details>
      <details><summary>Siapa yang memastikan cafe benar-benar ada?</summary><p>Setiap cafe yang mendaftar harus diverifikasi admin terlebih dahulu sebelum muncul di katalog publik.</p></details>
      <details><summary>Bisakah dipakai lewat ponsel?</summary><p>Bisa. CafeVenue berupa aplikasi web responsif yang dapat dipasang seperti aplikasi (PWA) dan mendukung mode terang maupun gelap.</p></details>
    </div>
  </div>
</section>

{{-- ============================== CTA ============================== --}}
<section class="sec" style="padding-top:0">
  <div class="wrap">
    <div class="cta rv">
      <div class="cta-l">
        <span class="cta-ic"><svg class="i"><use href="#i-send"/></svg></span>
        <div><h2>Punya Acara di Pikiran?</h2><p>Temukan venue yang pas, lalu wujudkan eventmu bersama CafeVenue.</p></div>
      </div>
      <a href="{{ route('venues.index') }}" class="btn big" style="position:relative">Temukan Venue <svg class="i"><use href="#i-arrow-r"/></svg></a>
    </div>
  </div>
</section>
@endsection
