@extends('layouts.app')
@section('title', $cafe->fullName() . ' — Area Venue | CafeVenue')

@section('content')
@php
  $first = $cafe->areas->first();
  $avg = $reviews->isNotEmpty() ? number_format((float) $reviews->avg('rating'), 1) : null;
@endphp

<div class="stack" style="gap:22px">
  <div><a href="{{ route('venues.index', array_filter(['date' => $filterDate])) }}" class="back">← Kembali ke Daftar Cafe</a></div>

  @if($cafe->verification_status !== 'verified' || ! $cafe->is_active)
    <div class="alert warn">Pratinjau: cafe ini belum tampil untuk publik (status: {{ $cafe->verificationLabel()[0] }}).</div>
  @endif

  <div class="cv" style="height:320px;border-radius:30px;border:1px solid var(--ln)">
    <x-venue-scene :kind="$first?->illustration_kind ?? 0" :theme="$cafe->cover_theme" :photo="$cafe->photo_path" :alt="$cafe->fullName()" />
    <span class="pill">{{ number_format((float) $cafe->distance_km, 1) }} km dari kampus • {{ $cafe->district }}</span>
  </div>

  <div class="panel stack">
    <div class="between">
      <div>
        <h1>{{ $cafe->fullName() }}</h1>
        <p class="mu" style="margin-top:4px">{{ $cafe->address }}</p>
      </div>
      <span class="bd warn">★ {{ $avg ?? 'Baru' }}</span>
    </div>
    <div class="chips">
      @if($cafe->category)<span class="chip">{{ $cafe->category->name }}</span>@endif
      <span class="chip">Buka {{ $cafe->operating_hours }}</span>
      <span class="chip">Kontak {{ $cafe->phone }}</span>
      <span class="chip">{{ $cafe->areas->count() }} area venue</span>
    </div>
    @if($cafe->description)<p class="mu">{{ $cafe->description }}</p>@endif
  </div>

  <div class="stack" style="gap:14px">
    <div class="between">
      <div>
        <h2>Pilih Area Venue</h2>
        <p class="mu">Pilih area untuk melihat kalender ketersediaan dan mengajukan booking.</p>
      </div>
      <form method="GET" class="row">
        <label class="fld" style="min-width:170px">Cek tanggal
          <input type="date" name="date" min="{{ date('Y-m-d') }}" value="{{ $filterDate }}" onchange="this.form.submit()">
        </label>
      </form>
    </div>

    <div class="grid">
      @forelse($cafe->areas as $area)
        @php($rating = $area->averageRating())
        <a href="{{ route('venues.show', ['area' => $area->id, 'date' => $filterDate]) }}" class="vc {{ $area->is_busy_on_date ? 'dim' : '' }}">
          <div class="cv">
            <x-venue-scene :kind="$area->illustration_kind" :theme="$cafe->cover_theme" :photo="$area->coverPhoto()" :alt="$area->name" />
            @if($area->areaType)<span class="pill">{{ $area->areaType->name }}</span>@endif
          </div>
          <div class="cb">
            <div class="between">
              <h3>{{ $area->name }}</h3>
              <span style="font-weight:700;font-size:13px">★ {{ $rating ?? 'Baru' }}</span>
            </div>
            <div class="chips">
              <span class="chip">{{ $area->capacity }} orang</span>
              @foreach(array_slice($area->facilities ?? [], 0, 3) as $fac)<span class="chip">{{ $fac }}</span>@endforeach
            </div>
            @if($filterDate)
              <span class="bd {{ $area->is_busy_on_date ? 'bad' : 'ok' }}">{{ $area->is_busy_on_date ? "Terisi pada {$filterDate}" : "Tersedia pada {$filterDate}" }}</span>
            @endif
            <div class="pf">
              <span class="price">Rp{{ number_format($area->base_price, 0, ',', '.') }}</span>
              <span class="mu">{{ $area->cooperation_label }}</span>
            </div>
          </div>
        </a>
      @empty
        <div class="panel" style="grid-column:1/-1"><p class="mu">Cafe ini belum memiliki area venue aktif.</p></div>
      @endforelse
    </div>
  </div>

  <div class="grid-2">
    <div class="panel stack">
      <h3>Aturan Penggunaan Venue</h3>
      <p class="mu">{{ $cafe->venue_rules ?: 'Mengikuti ketentuan umum operasional cafe.' }}</p>
      <h3 style="margin-top:6px">Kebijakan Pembatalan & Refund</h3>
      <p class="mu">{{ $cafe->refund_policy ?: 'Hubungi pengelola untuk ketentuan refund.' }}</p>
    </div>

    <div class="panel stack">
      <h3>Menu & Paket Event</h3>
      @forelse($cafe->menus as $menu)
        <div class="between" style="border-bottom:1px solid var(--ln);padding-bottom:8px">
          <div><b>{{ $menu->name }}</b>@if($menu->description)<div class="mu">{{ $menu->description }}</div>@endif</div>
          <b>Rp{{ number_format($menu->price, 0, ',', '.') }}</b>
        </div>
      @empty
        <p class="mu">Pengelola belum menambahkan daftar menu.</p>
      @endforelse
    </div>
  </div>

  <div class="panel stack">
    <h3>Ulasan Organisasi Lain ({{ $reviews->count() }})</h3>
    @forelse($reviews->take(6) as $rev)
      <div style="border-bottom:1px solid var(--ln);padding-bottom:10px">
        <div class="between"><b>{{ $rev->reviewer_name }}</b><span class="bd warn">★ {{ $rev->rating }}</span></div>
        <p class="mu" style="margin-top:4px">{{ $rev->comment }}</p>
      </div>
    @empty
      <p class="mu">Belum ada ulasan untuk cafe ini.</p>
    @endforelse
  </div>
</div>
@endsection
