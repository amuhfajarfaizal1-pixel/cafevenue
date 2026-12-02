@extends('layouts.app')
@section('title', 'Dashboard Mitra Cafe — CafeVenue')

@section('content')
<div class="stack" style="gap:22px">
  <div class="between">
    <div>
      <h1>Portal Pengelola Cafe — {{ auth()->user()->name }}</h1>
      <p class="mu">Kelola cabang cafe, area venue, harga, menu, kalender ketersediaan, dan persetujuan booking secara mandiri.</p>
    </div>
    <a href="{{ route('cafe.cafes') }}" class="btn amber">+ Tambah Cabang / Area</a>
  </div>

  <div class="grid-4">
    <div class="stat-card"><span>Total Cafe / Cabang</span><b>{{ $stats['cafes'] }}</b><span style="font-size:12px">{{ $stats['verified_cafes'] }} terverifikasi</span></div>
    <div class="stat-card"><span>Menunggu Persetujuan</span><b>{{ $stats['pending_approval'] }}</b></div>
    <div class="stat-card"><span>Verifikasi Bukti DP</span><b>{{ $stats['pending_dp_verify'] }}</b></div>
    <div class="stat-card"><span>Terkonfirmasi / Pesan Baru</span><b>{{ $stats['confirmed'] }} / {{ $stats['unread_messages'] }}</b></div>
  </div>

  <div class="grid-2">
    <div class="panel stack">
      <div class="between">
        <h3>Cabang Cafe Anda</h3>
        <a href="{{ route('cafe.cafes') }}" class="mu" style="font-weight:700">Kelola semua →</a>
      </div>
      @forelse($cafes as $cafe)
        @php([$vLabel, $vClass] = $cafe->verificationLabel())
        <div style="border-bottom:1px solid var(--ln);padding-bottom:10px" class="between">
          <div>
            <b>{{ $cafe->fullName() }}</b>
            <div class="mu">{{ $cafe->district }} • {{ $cafe->areas->count() }} area venue</div>
            @if($cafe->verification_note)
              <div class="mu" style="color:var(--wa)">Catatan Admin: {{ $cafe->verification_note }}</div>
            @endif
          </div>
          <span class="bd {{ $vClass }}">{{ $vLabel }}</span>
        </div>
      @empty
        <p class="mu">Anda belum memiliki cafe terdaftar.</p>
      @endforelse
    </div>

    <div class="panel stack">
      <div class="between">
        <h3>Permintaan Booking Terbaru</h3>
        <a href="{{ route('cafe.bookings') }}" class="mu" style="font-weight:700">Kelola antrian →</a>
      </div>
      @forelse($bookings as $b)
        @php([$stLabel, $stClass] = $b->statusBadge())
        <div style="border-bottom:1px solid var(--ln);padding-bottom:10px" class="between">
          <div>
            <b>{{ $b->event_name }}</b> <span class="mu">({{ $b->organizer_name }})</span>
            <div class="mu">{{ $b->area->name }} • {{ $b->event_date->format('d M Y') }}</div>
          </div>
          <span class="bd {{ $stClass }}">{{ $stLabel }}</span>
        </div>
      @empty
        <p class="mu">Belum ada permintaan booking masuk.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
