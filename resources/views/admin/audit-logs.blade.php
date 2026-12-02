@extends('layouts.app')
@section('title', 'Admin Audit Log — CafeVenue')

@section('content')
<div class="stack" style="gap:18px">
  <div>
    <h1>Audit Log Aktivitas Penting</h1>
    <p class="mu">Jejak pemeriksaan verifikasi cafe, perubahan akun, status booking, verifikasi pembayaran, dan refund (NFR-09).</p>
  </div>

  <div class="panel tw">
    <table>
      <thead><tr><th>Waktu</th><th>Pelaku</th><th>Aksi</th><th>Deskripsi</th><th>IP</th></tr></thead>
      <tbody>
        @forelse($logs as $log)
          <tr>
            <td class="mu" style="white-space:nowrap">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
            <td><b>{{ $log->actor_name }}</b> <span class="chip">{{ $log->actor_role }}</span></td>
            <td><code>{{ $log->action }}</code></td>
            <td>{{ $log->description }}</td>
            <td class="mu">{{ $log->ip_address }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="mu">Belum ada catatan log.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
