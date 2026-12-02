@extends('layouts.app')
@section('title', 'Admin Monitoring Transaksi Booking — CafeVenue')

@section('content')
<div class="stack" style="gap:18px">
  <div class="between">
    <div>
      <h1>Monitoring Booking & Pembayaran Lintas Cafe</h1>
      <p class="mu">Admin memantau status booking, bukti transfer DP, dan catatan refund tanpa mengambil alih operasional harian cafe (FR-A03, BR-10).</p>
    </div>
    <form method="GET" class="row">
      <select name="cafe_id" onchange="this.form.submit()" style="width:auto">
        <option value="">Semua Cafe</option>
        @foreach($cafes as $c)<option value="{{ $c->id }}" @selected(request('cafe_id') == $c->id)>{{ $c->fullName() }}</option>@endforeach
      </select>
      <select name="status" onchange="this.form.submit()" style="width:auto">
        <option value="">Semua Status</option>
        <option value="menunggu_persetujuan" @selected(request('status') === 'menunggu_persetujuan')>Menunggu Persetujuan</option>
        <option value="disetujui_menunggu_dp" @selected(request('status') === 'disetujui_menunggu_dp')>Menunggu DP</option>
        <option value="terkonfirmasi" @selected(request('status') === 'terkonfirmasi')>Terkonfirmasi</option>
        <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
      </select>
    </form>
  </div>

  <div class="panel tw">
    <table>
      <thead><tr><th>Kode & Acara</th><th>Cafe & Area</th><th>Penyelenggara</th><th>Jadwal</th><th>Status & DP</th><th>Bukti</th></tr></thead>
      <tbody>
        @forelse($bookings as $b)
          @php([$stLabel, $stClass] = $b->statusBadge())
          @php([$payLabel, $payClass] = $b->paymentBadge())
          <tr>
            <td><b>{{ $b->booking_code }}</b><div>{{ $b->event_name }}</div></td>
            <td>{{ $b->area->cafe->fullName() }}<div class="mu">{{ $b->area->name }}</div></td>
            <td>{{ $b->organizer_name }}</td>
            <td>{{ $b->event_date->format('d M Y') }}<div class="mu">{{ substr($b->start_time, 0, 5) }}–{{ substr($b->end_time, 0, 5) }}</div></td>
            <td>
              <span class="bd {{ $stClass }}">{{ $stLabel }}</span>
              <div style="margin-top:4px"><span class="bd {{ $payClass }}">{{ $payLabel }}</span></div>
              <div class="mu">DP: Rp{{ number_format($b->dp_amount, 0, ',', '.') }}</div>
            </td>
            <td>
              @if($b->latestPayment)
                <a href="{{ route('media.payment-proof', $b->latestPayment) }}" target="_blank" class="btn sm s">Bukti DP</a>
              @endif
              @if($b->refund_proof_path)
                <a href="{{ route('media.refund-proof', $b) }}" target="_blank" class="btn sm s">Bukti Refund</a>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="mu">Tidak ada data booking.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
