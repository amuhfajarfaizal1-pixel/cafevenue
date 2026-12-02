@extends('layouts.app')
@section('title', 'Cari Cafe untuk Event — CafeVenue')

@section('content')
<div class="stack" style="gap:20px">
  <div class="between">
    <div>
      <h1>Pilih Cafe</h1>
      <p class="mu" style="margin-top:4px">Pilih cafe terlebih dahulu, lalu lihat area venue, kalender, dan ajukan booking. Filter di bawah menyaring area yang tersedia di tiap cafe.</p>
    </div>
    @guest
      <a href="{{ route('login') }}" class="btn s">Login untuk Booking</a>
    @endguest
  </div>

  <form method="GET" action="{{ url()->current() }}" class="panel stack">
    <div class="sb">
      <label>Kata kunci / Lokasi
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Tamalanrea, rooftop...">
      </label>
      <label>Tanggal Acara
        <input type="date" name="date" min="{{ date('Y-m-d') }}" value="{{ request('date') }}">
      </label>
      <label>Anggaran Maks.
        <select name="max_price">
          <option value="">Semua harga</option>
          <option value="300000" @selected(request('max_price') == '300000')>Hingga Rp300.000</option>
          <option value="500000" @selected(request('max_price') == '500000')>Hingga Rp500.000</option>
          <option value="1000000" @selected(request('max_price') == '1000000')>Hingga Rp1.000.000</option>
          <option value="2000000" @selected(request('max_price') == '2000000')>Hingga Rp2.000.000</option>
        </select>
      </label>
      <label>Kapasitas Min.
        <select name="min_capacity">
          <option value="">Semua</option>
          <option value="40" @selected(request('min_capacity') == '40')>Min. 40 orang</option>
          <option value="60" @selected(request('min_capacity') == '60')>Min. 60 orang</option>
          <option value="100" @selected(request('min_capacity') == '100')>Min. 100 orang</option>
        </select>
      </label>
      <label>Jarak Kampus
        <select name="max_distance">
          <option value="">Semua</option>
          <option value="2" @selected(request('max_distance') == '2')>Maks. 2 km</option>
          <option value="5" @selected(request('max_distance') == '5')>Maks. 5 km</option>
          <option value="10" @selected(request('max_distance') == '10')>Maks. 10 km</option>
        </select>
      </label>
      <label>Tipe Area
        <select name="area_type_id">
          <option value="">Semua area</option>
          @foreach($areaTypes as $type)
            <option value="{{ $type->id }}" @selected(request('area_type_id') == $type->id)>{{ $type->name }}</option>
          @endforeach
        </select>
      </label>
    </div>

    <div class="between">
      <div class="row">
        <select name="scheme" style="width:auto">
          <option value="">Semua skema kerja sama</option>
          <option value="sewa" @selected(request('scheme') == 'sewa')>Sewa</option>
          <option value="bagi_hasil" @selected(request('scheme') == 'bagi_hasil')>Bagi Hasil</option>
          <option value="minimum_spend" @selected(request('scheme') == 'minimum_spend')>Minimum Spend</option>
        </select>
        <select name="facility" style="width:auto">
          <option value="">Semua fasilitas</option>
          @foreach($facilities as $fac)
            <option value="{{ $fac->name }}" @selected(request('facility') == $fac->name)>{{ $fac->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="row">
        <a href="{{ url()->current() }}" class="btn sm s">Reset Filter</a>
        <button type="submit" class="btn sm">Terapkan Filter</button>
      </div>
    </div>
  </form>

  <h2>{{ $cafes->count() }} cafe ditemukan</h2>

  <div class="grid">
    @forelse($cafes as $cafe)
      @php($first = $cafe->areas->first())
      @php($allBusy = $filterDate && $cafe->available_count === 0)
      <a href="{{ route('cafes.show', ['cafe' => $cafe->id, 'date' => $filterDate]) }}" class="vc {{ $allBusy ? 'dim' : '' }}">
        <div class="cv">
          <x-venue-scene :kind="$first?->illustration_kind ?? 0" :theme="$cafe->cover_theme" :photo="$cafe->cover" :alt="$cafe->fullName()" />
          <span class="pill">{{ number_format((float) $cafe->distance_km, 1) }} km dari kampus</span>
        </div>
        <div class="cb">
          <div class="between">
            <h3>{{ $cafe->fullName() }}</h3>
            <span style="font-weight:700;font-size:13px">★ {{ $cafe->avg_rating ?? 'Baru' }}</span>
          </div>
          <p class="mu">{{ $cafe->district }} • {{ $cafe->address }}</p>
          <div class="chips">
            <span class="chip">{{ $cafe->area_count }} area venue</span>
            <span class="chip">hingga {{ $cafe->max_capacity }} orang</span>
            @foreach($cafe->areas->pluck('areaType.name')->filter()->unique()->take(2) as $tn)
              <span class="chip">{{ $tn }}</span>
            @endforeach
          </div>
          @if($filterDate)
            <span class="bd {{ $allBusy ? 'bad' : 'ok' }}">
              {{ $allBusy ? "Semua area terisi pada {$filterDate}" : "{$cafe->available_count} dari {$cafe->area_count} area tersedia pada {$filterDate}" }}
            </span>
          @endif
          <div class="pf">
            <span class="price"><span class="mu" style="font-weight:600">mulai </span>Rp{{ number_format($cafe->min_price, 0, ',', '.') }}</span>
            <span class="mu">Lihat area →</span>
          </div>
        </div>
      </a>
    @empty
      <div class="panel" style="grid-column:1/-1">
        <p class="mu">Tidak ada cafe dengan area yang cocok dengan kriteria pencarian. Silakan longgarkan filter Anda.</p>
      </div>
    @endforelse
  </div>
</div>
@endsection
