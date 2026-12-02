@extends('layouts.app')
@section('title', 'Dashboard Admin Platform — CafeVenue')

@section('content')
<div class="stack" style="gap:22px">
  <div class="between">
    <div>
      <h1>Panel Administrator Platform</h1>
      <p class="mu">Fokus pada verifikasi cafe, pengelolaan akun, data master, moderasi ulasan, monitoring transaksi, dan audit log.</p>
    </div>
    <div class="row">
      <a href="{{ route('admin.cafes') }}" class="btn sm sky">Verifikasi Cafe ({{ $stats['pending_cafes'] }})</a>
      <a href="{{ route('admin.users') }}" class="btn sm s">CRUD Akun</a>
      <a href="{{ route('admin.masters') }}" class="btn sm s">CRUD Data Master</a>
    </div>
  </div>

  <div class="grid-4">
    <div class="stat-card"><span>Total Cafe / Pending</span><b>{{ $stats['total_cafes'] }} / {{ $stats['pending_cafes'] }}</b><span style="font-size:12px">{{ $stats['verified_cafes'] }} terverifikasi</span></div>
    <div class="stat-card"><span>Total Akun Pengguna</span><b>{{ $stats['total_users'] }}</b><span style="font-size:12px">{{ $stats['organizers'] }} penyelenggara • {{ $stats['cafe_owners'] }} mitra cafe</span></div>
    <div class="stat-card"><span>Total Booking / Sukses</span><b>{{ $stats['total_bookings'] }} / {{ $stats['confirmed_bookings'] }}</b></div>
    <div class="stat-card"><span>Laporan Terbuka / Ulasan</span><b>{{ $stats['open_reports'] }} / {{ $stats['total_reviews'] }}</b></div>
  </div>

  <div class="grid-2">
    <div class="panel stack">
      <div class="between">
        <h3>Cafe Menunggu Verifikasi</h3>
        <a href="{{ route('admin.cafes', ['verification_status' => 'pending']) }}" class="mu" style="font-weight:700">Kelola →</a>
      </div>
      @forelse($pendingCafes as $cafe)
        <div style="border-bottom:1px solid var(--ln);padding-bottom:10px" class="between">
          <div>
            <b>{{ $cafe->fullName() }}</b>
            <div class="mu">{{ $cafe->district }} • Pemilik: {{ $cafe->owner->name }}</div>
          </div>
          <form method="POST" action="{{ route('admin.cafes.verify', $cafe) }}">
            @csrf
            <input type="hidden" name="verification_status" value="verified">
            <button type="submit" class="btn sm">Verifikasi Cepat</button>
          </form>
        </div>
      @empty
        <p class="mu">Semua pengajuan cafe sudah diverifikasi.</p>
      @endforelse
    </div>

    <div class="panel stack">
      <div class="between">
        <h3>Monitoring Booking Lintas Cafe</h3>
        <a href="{{ route('admin.bookings') }}" class="mu" style="font-weight:700">Lihat semua →</a>
      </div>
      @forelse($recentBookings as $b)
        @php([$stLabel, $stClass] = $b->statusBadge())
        <div style="border-bottom:1px solid var(--ln);padding-bottom:8px" class="between">
          <div>
            <b>{{ $b->event_name }}</b> <span class="mu">({{ $b->booking_code }})</span>
            <div class="mu">{{ $b->area->cafe->name }} — {{ $b->area->name }} • {{ $b->event_date->format('d M Y') }}</div>
          </div>
          <span class="bd {{ $stClass }}">{{ $stLabel }}</span>
        </div>
      @empty
        <p class="mu">Belum ada transaksi booking.</p>
      @endforelse
    </div>
  </div>

  <div class="panel stack">
    <div class="between">
      <h3>Audit Log Terbaru</h3>
      <a href="{{ route('admin.audit-logs') }}" class="mu" style="font-weight:700">Lihat seluruh log →</a>
    </div>
    <div class="tw">
      <table>
        <thead><tr><th>Waktu</th><th>Pelaku</th><th>Aksi</th><th>Deskripsi</th></tr></thead>
        <tbody>
          @foreach($recentLogs as $log)
            <tr>
              <td class="mu" style="white-space:nowrap">{{ $log->created_at?->format('d M Y H:i') }}</td>
              <td><b>{{ $log->actor_name }}</b> <span class="chip">{{ $log->actor_role }}</span></td>
              <td><code>{{ $log->action }}</code></td>
              <td>{{ $log->description }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
