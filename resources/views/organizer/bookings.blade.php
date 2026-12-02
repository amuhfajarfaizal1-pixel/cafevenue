@extends('layouts.app')
@section('title', 'Booking Saya — CafeVenue')

@section('content')
<div class="stack" style="gap:20px">
  <div class="between">
    <div>
      <h1>Booking Saya</h1>
      <p class="mu">Pantau status persetujuan cafe, unggah bukti DP, ajukan pembatalan/refund, atau tulis ulasan.</p>
    </div>
    <a href="{{ route('organizer.venues') }}" class="btn">Cari Venue Baru</a>
  </div>

  @forelse($bookings as $b)
    @php
      [$stLabel, $stClass] = $b->statusBadge();
      [$payLabel, $payClass] = $b->paymentBadge();
      $step = $b->progressStep();
    @endphp
    <div class="panel stack">
      <div class="between">
        <div>
          <span class="mu" style="font-size:12px">Kode: <b>{{ $b->booking_code }}</b></span>
          <h3 style="font-size:19px">{{ $b->event_name }} <span class="chip">{{ $b->event_type }}</span></h3>
          <p class="mu">{{ $b->area->name }} di <b>{{ $b->area->cafe->fullName() }}</b> • {{ $b->event_date->format('d M Y') }}, {{ substr($b->start_time, 0, 5) }}–{{ substr($b->end_time, 0, 5) }} • {{ $b->estimated_participants }} peserta</p>
        </div>
        <div class="row">
          <span class="bd {{ $stClass }}">{{ $stLabel }}</span>
          <span class="bd {{ $payClass }}">{{ $payLabel }}</span>
        </div>
      </div>

      @if($step > 0)
        <div class="steps" aria-label="Progres booking">
          @for($i = 1; $i <= 4; $i++)
            <i class="{{ $i <= $step ? 'on' : '' }}"></i>
          @endfor
        </div>
      @endif

      <div class="row" style="justify-content:space-between;background:var(--bg);padding:12px 14px;border-radius:12px">
        <span>Total Biaya: <b>Rp{{ number_format($b->total_amount, 0, ',', '.') }}</b></span>
        <span>Nominal DP: <b>Rp{{ number_format($b->dp_amount, 0, ',', '.') }}</b></span>
        @if($b->dp_deadline)
          <span>Tenggat DP: <b>{{ $b->dp_deadline->format('d M Y H:i') }}</b></span>
        @endif
      </div>

      @if($b->rejection_reason)
        <div class="alert bad" style="margin:0">Alasan penolakan: {{ $b->rejection_reason }}</div>
      @endif

      @if($b->status === \App\Models\Booking::STATUS_DISETUJUI)
        <div class="panel" style="background:var(--inb);border-color:transparent">
          <p style="font-weight:700;margin-bottom:6px">Instruksi Pembayaran DP Langsung ke Rekening Cafe:</p>
          <p>Bank <b>{{ $b->area->cafe->bank_name ?: 'Transfer Cafe' }}</b> • No. Rekening: <b>{{ $b->area->cafe->bank_account_number ?: '-' }}</b> a.n. <b>{{ $b->area->cafe->bank_account_holder ?: $b->area->cafe->name }}</b></p>
          <p class="mu" style="margin-top:4px">Slot area ditahan sementara sampai {{ $b->dp_deadline?->format('d M Y H:i') }}.</p>
        </div>

        @if($b->latestPayment && $b->payment_status === \App\Models\Booking::PAY_TIDAK_VALID)
          <div class="alert bad" style="margin:0">
            Catatan Bukti Tidak Valid: {{ $b->latestPayment->verification_note }} — Silakan unggah ulang bukti pembayaran yang benar.
          </div>
        @endif

        @if(in_array($b->payment_status, [\App\Models\Booking::PAY_BELUM_BAYAR, \App\Models\Booking::PAY_TIDAK_VALID], true))
          <form method="POST" action="{{ route('organizer.bookings.payment', $b) }}" enctype="multipart/form-data" class="stack">
            @csrf
            <div class="grid-2" style="gap:12px">
              <label class="fld">Bank Pengirim <input type="text" name="sender_bank" required placeholder="BRI / BCA / Mandiri / Dana"></label>
              <label class="fld">Nama Pengirim <input type="text" name="sender_name" required placeholder="Nama di rekening pengirim"></label>
            </div>
            <label class="fld">File Bukti Transfer (JPG, PNG, WEBP, PDF maks. 4MB)
              <input type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
            </label>
            <button type="submit" class="btn">Unggah Bukti Pembayaran DP</button>
          </form>
        @endif
      @endif

      @if($b->payments->isNotEmpty())
        <div class="row">
          @foreach($b->payments as $pay)
            <a href="{{ route('media.payment-proof', $pay) }}" target="_blank" class="btn sm s">Lihat Bukti DP #{{ $loop->iteration }} ({{ $pay->status }})</a>
          @endforeach
        </div>
      @endif

      @if(in_array($b->status, [\App\Models\Booking::STATUS_MENUNGGU, \App\Models\Booking::STATUS_DISETUJUI, \App\Models\Booking::STATUS_TERKONFIRMASI], true))
        <details class="edit-box">
          <summary style="color:var(--ba)">Ajukan Pembatalan Booking</summary>
          <form method="POST" action="{{ route('organizer.bookings.cancel', $b) }}" class="stack" style="margin-top:10px">
            @csrf
            <p class="mu">Kebijakan cafe: {{ $b->area->cafe->refund_policy ?: 'Refund manual mengikuti ketentuan pengelola cafe.' }}</p>
            <input type="text" name="cancellation_reason" required placeholder="Alasan pembatalan acara...">
            <button type="submit" class="btn d sm" style="width:fit-content">Konfirmasi Pembatalan</button>
          </form>
        </details>
      @endif

      @if($b->status === \App\Models\Booking::STATUS_DIBATALKAN)
        @php([$rfLabel, $rfClass] = $b->refundBadge())
        <div class="row">
          <span class="bd {{ $rfClass }}">{{ $rfLabel }}</span>
          @if($b->refund_amount > 0)
            <span class="mu">Nominal Refund: <b>Rp{{ number_format($b->refund_amount, 0, ',', '.') }}</b></span>
          @endif
          @if($b->refund_note)
            <span class="mu">Catatan: {{ $b->refund_note }}</span>
          @endif
          @if($b->refund_proof_path)
            <a href="{{ route('media.refund-proof', $b) }}" target="_blank" class="btn sm s">Lihat Bukti Transfer Refund</a>
          @endif
        </div>
      @endif

      @if(in_array($b->status, [\App\Models\Booking::STATUS_TERKONFIRMASI, \App\Models\Booking::STATUS_SELESAI], true))
        @if($b->review)
          <div class="bd ok" style="width:fit-content">Ulasan Anda terkirim: ★ {{ $b->review->rating }} — "{{ $b->review->comment }}"</div>
        @else
          <form method="POST" action="{{ route('organizer.bookings.review', $b) }}" class="row">
            @csrf
            <select name="rating" style="width:auto" required>
              <option value="5">★ 5 - Sangat Puas</option>
              <option value="4">★ 4 - Bagus</option>
              <option value="3">★ 3 - Cukup</option>
              <option value="2">★ 2 - Kurang</option>
              <option value="1">★ 1 - Buruk</option>
            </select>
            <input type="text" name="comment" required placeholder="Tulis ulasan jujur untuk venue ini..." style="flex:1;min-width:220px">
            <button type="submit" class="btn sm">Kirim Ulasan</button>
          </form>
        @endif
      @endif
    </div>
  @empty
    <div class="panel">
      <p class="mu">Belum ada riwayat booking. Buka halaman <a href="{{ route('organizer.venues') }}" style="color:var(--br);font-weight:700">Cari Venue</a> untuk memulai.</p>
    </div>
  @endforelse
</div>
@endsection
