@extends('layouts.app')
@section('title', 'Permintaan Booking, DP & Refund — CafeVenue')

@section('content')
<div class="stack" style="gap:20px">
  <div class="between">
    <div>
      <h1>Permintaan Booking, Verifikasi DP & Refund</h1>
      <p class="mu">Tinjau kelayakan acara, tahan slot saat menunggu DP, verifikasi bukti transfer, dan catat refund manual.</p>
    </div>
    <form method="GET" class="row">
      <select name="status" onchange="this.form.submit()" style="width:auto">
        <option value="">Semua Status</option>
        <option value="menunggu_persetujuan" @selected(request('status') === 'menunggu_persetujuan')>Menunggu Persetujuan</option>
        <option value="disetujui_menunggu_dp" @selected(request('status') === 'disetujui_menunggu_dp')>Disetujui / Menunggu DP</option>
        <option value="terkonfirmasi" @selected(request('status') === 'terkonfirmasi')>Terkonfirmasi</option>
        <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan / Refund</option>
      </select>
    </form>
  </div>

  @forelse($bookings as $b)
    @php
      [$stLabel, $stClass] = $b->statusBadge();
      [$payLabel, $payClass] = $b->paymentBadge();
    @endphp
    <div class="panel stack">
      <div class="between">
        <div>
          <span class="mu" style="font-size:12px">{{ $b->booking_code }} • {{ $b->area->cafe->fullName() }} — {{ $b->area->name }}</span>
          <h3>{{ $b->event_name }} <span class="chip">{{ $b->event_type }}</span></h3>
          <p class="mu">Penyelenggara: <b>{{ $b->organizer_name }}</b> ({{ $b->organizer->phone ?? '-' }}) • {{ $b->event_date->format('d M Y') }}, {{ substr($b->start_time, 0, 5) }}–{{ substr($b->end_time, 0, 5) }} • {{ $b->estimated_participants }} peserta</p>
          @if($b->needed_facilities)<p class="mu">Kebutuhan fasilitas: {{ $b->needed_facilities }}</p>@endif
          @if($b->notes)<p class="mu">Catatan: {{ $b->notes }}</p>@endif
        </div>
        <div class="row">
          <span class="bd {{ $stClass }}">{{ $stLabel }}</span>
          <span class="bd {{ $payClass }}">{{ $payLabel }}</span>
        </div>
      </div>

      <div class="row" style="background:var(--bg);padding:10px 14px;border-radius:12px;justify-content:space-between">
        <span>Total: <b>Rp{{ number_format($b->total_amount, 0, ',', '.') }}</b></span>
        <span>DP: <b>Rp{{ number_format($b->dp_amount, 0, ',', '.') }}</b></span>
        @if($b->dp_deadline)<span>Tenggat DP: <b>{{ $b->dp_deadline->format('d M Y H:i') }}</b></span>@endif
      </div>

      @if($b->status === \App\Models\Booking::STATUS_MENUNGGU)
        <div class="grid-2" style="gap:12px">
          <form method="POST" action="{{ route('cafe.bookings.approve', $b) }}" class="panel stack" style="background:var(--bg)">
            @csrf
            <b>Setujui & Tahan Slot Sementara</b>
            <div class="row">
              <label class="fld" style="flex:1">Nominal DP (Rp) <input type="number" name="dp_amount" value="{{ $b->dp_amount }}"></label>
              <label class="fld" style="flex:1">Tenggat (Jam) <input type="number" name="dp_deadline_hours" value="{{ $b->area->dp_deadline_hours }}"></label>
            </div>
            <button type="submit" class="btn sm">Setujui & Tahan Slot</button>
          </form>

          <form method="POST" action="{{ route('cafe.bookings.reject', $b) }}" class="panel stack" style="background:var(--bg)">
            @csrf
            <b>Tolak Permintaan</b>
            <input type="text" name="rejection_reason" required placeholder="Alasan wajib diisi (misal: acara musik terlalu bising)...">
            <button type="submit" class="btn sm d">Tolak Booking</button>
          </form>
        </div>
      @endif

      @if($b->latestPayment)
        <div class="panel stack" style="background:var(--bg)">
          <div class="between">
            <div>
              <b>Bukti Transfer DP Terbaru</b>
              <div class="mu">Dari {{ $b->latestPayment->sender_name }} ({{ $b->latestPayment->sender_bank }}) • Nominal: Rp{{ number_format($b->latestPayment->amount, 0, ',', '.') }}</div>
            </div>
            <a href="{{ route('media.payment-proof', $b->latestPayment) }}" target="_blank" class="btn sm s">Buka File Bukti DP</a>
          </div>

          @if($b->payment_status === \App\Models\Booking::PAY_MENUNGGU_VERIFIKASI)
            <div class="row">
              <form method="POST" action="{{ route('cafe.bookings.payment-valid', $b) }}">
                @csrf
                <button type="submit" class="btn sm">Bukti Valid — Kunci Jadwal (Terkonfirmasi)</button>
              </form>
              <form method="POST" action="{{ route('cafe.bookings.payment-invalid', $b) }}" class="row" style="flex:1">
                @csrf
                <input type="text" name="verification_note" required placeholder="Keterangan jika bukti tidak valid / buram..." style="flex:1;min-width:200px">
                <button type="submit" class="btn sm d">Tandai Tidak Valid</button>
              </form>
            </div>
          @endif
        </div>
      @endif

      @if($b->status === \App\Models\Booking::STATUS_TERKONFIRMASI)
        <form method="POST" action="{{ route('cafe.bookings.complete', $b) }}">
          @csrf
          <button type="submit" class="btn sm s">Tandai Event Selesai</button>
        </form>
      @endif

      @if($b->status === \App\Models\Booking::STATUS_DIBATALKAN && $b->refund_status && $b->refund_status !== 'tidak_ada')
        @php([$rfLabel, $rfClass] = $b->refundBadge())
        <form method="POST" action="{{ route('cafe.bookings.refund', $b) }}" enctype="multipart/form-data" class="panel stack" style="background:var(--bg)">
          @csrf
          <div class="between">
            <b>Proses Refund Manual</b>
            <span class="bd {{ $rfClass }}">{{ $rfLabel }}</span>
          </div>
          <p class="mu">Alasan pembatalan: {{ $b->cancellation_reason }}</p>
          <div class="grid-2">
            <label class="fld">Status Refund
              <select name="refund_status">
                <option value="diproses" @selected($b->refund_status === 'diproses')>Refund Diproses</option>
                <option value="selesai" @selected($b->refund_status === 'selesai')>Refund Selesai</option>
                <option value="ditolak" @selected($b->refund_status === 'ditolak')>Tidak Memenuhi Kebijakan</option>
              </select>
            </label>
            <label class="fld">Nominal Refund (Rp) <input type="number" name="refund_amount" value="{{ $b->refund_amount ?: $b->dp_amount }}" required></label>
            <label class="fld">Catatan Refund <input type="text" name="refund_note" value="{{ $b->refund_note }}" placeholder="Ref transfer / alasan..."></label>
            <label class="fld">Bukti Transfer Refund <input type="file" name="refund_proof" accept=".jpg,.jpeg,.png,.webp,.pdf"></label>
          </div>
          <button type="submit" class="btn sm" style="width:fit-content">Simpan Status Refund</button>
        </form>
      @endif
    </div>
  @empty
    <div class="panel"><p class="mu">Belum ada permintaan booking.</p></div>
  @endforelse
</div>
@endsection
