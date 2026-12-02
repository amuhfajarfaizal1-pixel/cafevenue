@extends('layouts.app')
@section('title', 'Dashboard Penyelenggara — CafeVenue')

@section('content')
<div class="stack" style="gap:22px">
  <div class="between">
    <div>
      <h1>Halo, {{ auth()->user()->organization_name ?: auth()->user()->name }}</h1>
      <p class="mu">Dashboard Penyelenggara Event & Bazar • Kelola pengajuan venue dan pembayaran DP Anda.</p>
    </div>
    <a href="{{ route('organizer.venues') }}" class="btn big">+ Cari & Booking Venue</a>
  </div>

  <div class="grid-4">
    <div class="stat-card"><span>Total Pengajuan</span><b>{{ $stats['total'] }}</b></div>
    <div class="stat-card"><span>Menunggu Persetujuan</span><b>{{ $stats['waiting'] }}</b></div>
    <div class="stat-card"><span>Perlu Bayar DP</span><b>{{ $stats['need_dp'] }}</b></div>
    <div class="stat-card"><span>Booking Terkonfirmasi</span><b>{{ $stats['confirmed'] }}</b></div>
  </div>

  <div class="grid-2">
    <div class="panel stack">
      <div class="between">
        <h3>Booking Terbaru</h3>
        <a href="{{ route('organizer.bookings') }}" class="mu" style="font-weight:700">Lihat semua →</a>
      </div>
      @forelse($bookings as $b)
        @php([$stLabel, $stClass] = $b->statusBadge())
        <div style="border-bottom:1px solid var(--ln);padding-bottom:10px" class="stack">
          <div class="between">
            <b>{{ $b->event_name }}</b>
            <span class="bd {{ $stClass }}">{{ $stLabel }}</span>
          </div>
          <p class="mu">{{ $b->area->name }} ({{ $b->area->cafe->name }}) • {{ $b->event_date->format('d M Y') }} • {{ substr($b->start_time, 0, 5) }}–{{ substr($b->end_time, 0, 5) }}</p>
        </div>
      @empty
        <p class="mu">Belum ada pengajuan booking. Mulai dari menu Cari Venue.</p>
      @endforelse
    </div>

    <div class="stack">
      <div class="panel stack">
        <h3>Riwayat Tanya Pengelola</h3>
        @forelse($messages as $m)
          <div style="border-bottom:1px solid var(--ln);padding-bottom:10px">
            <div class="mu" style="font-size:12px">Untuk {{ $m->area->cafe->name }} — {{ $m->area->name }}</div>
            <div>{{ $m->message }}</div>
            @if($m->reply)
              <div class="bd ok" style="margin-top:6px;white-space:normal">Balasan: {{ $m->reply }}</div>
            @else
              <span class="mu" style="font-size:12px">Menunggu balasan pengelola</span>
            @endif
          </div>
        @empty
          <p class="mu">Belum ada pesan yang dikirim ke pengelola cafe.</p>
        @endforelse
      </div>

      <div class="panel stack">
        <h3>Kirim Laporan / Komplain ke Admin</h3>
        <form method="POST" action="{{ route('organizer.reports.store') }}" class="stack">
          @csrf
          <input type="text" name="subject" required placeholder="Judul laporan atau kendala">
          <textarea name="description" rows="2" required placeholder="Jelaskan kendala atau komplain Anda..."></textarea>
          <button type="submit" class="btn s">Kirim Laporan</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
