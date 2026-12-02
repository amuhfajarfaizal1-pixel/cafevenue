@extends('layouts.app')
@section('title', $area->name . ' — ' . $area->cafe->name . ' | CafeVenue')

@section('content')
@php
  $prevMonth = \Carbon\Carbon::createFromDate($calendar['year'], $calendar['month'], 1)->subMonth();
  $nextMonth = \Carbon\Carbon::createFromDate($calendar['year'], $calendar['month'], 1)->addMonth();
  $rating = $area->averageRating();
@endphp

<div class="stack" style="gap:20px">
  <div>
    <a href="{{ route('cafes.show', $area->cafe) }}" class="back">← Kembali ke {{ $area->cafe->fullName() }}</a>
  </div>

  <div class="cv" style="height:300px;border-radius:30px;border:1px solid var(--ln)">
    <x-venue-scene :kind="$area->illustration_kind" :theme="$area->cafe->cover_theme" :photo="$area->coverPhoto()" :alt="$area->name" />
    <span class="pill">{{ number_format((float)$area->cafe->distance_km, 1) }} km dari kampus • {{ $area->cafe->district }}</span>
  </div>

  <div style="display:grid;gap:24px;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));align-items:start">
    <div class="stack" style="gap:18px">
      <div class="panel stack">
        <div class="between">
          <div>
            <h1>{{ $area->name }}</h1>
            <p class="mu" style="margin-top:4px">{{ $area->cafe->fullName() }} • {{ $area->cafe->address }}</p>
          </div>
          <span class="bd warn">★ {{ $rating ?? 'Baru' }}</span>
        </div>

        <div class="chips">
          <span class="chip">Kapasitas {{ $area->capacity }} orang</span>
          @if($area->areaType)<span class="chip">{{ $area->areaType->name }}</span>@endif
          <span class="chip">Buka {{ $area->operating_hours ?: $area->cafe->operating_hours }}</span>
          @foreach($area->facilities ?? [] as $fac)
            <span class="chip">{{ $fac }}</span>
          @endforeach
        </div>

        <div class="panel" style="background:var(--bg)">
          <div class="mu">Skema Biaya & DP</div>
          <div class="price" style="font-size:24px;margin-top:2px">Rp{{ number_format($area->base_price, 0, ',', '.') }}</div>
          <p class="mu" style="margin-top:4px">
            Skema: <b>{{ $area->cooperation_label }}</b>
            @if($area->minimum_spend > 0) • Minimum spend Rp{{ number_format($area->minimum_spend, 0, ',', '.') }} @endif
            • DP {{ $area->dp_percentage }}% (Rp{{ number_format($area->dpAmount(), 0, ',', '.') }}) dengan batas bayar {{ $area->dp_deadline_hours }} jam setelah disetujui.
          </p>
        </div>

        @if($area->cafe->description)
          <div>
            <h3>Tentang Cafe</h3>
            <p class="mu" style="margin-top:4px">{{ $area->cafe->description }}</p>
          </div>
        @endif

        <div class="grid-2">
          <div>
            <h3>Aturan Penggunaan Venue</h3>
            <p class="mu" style="margin-top:4px">{{ $area->cafe->venue_rules ?: 'Mengikuti ketentuan umum operasional cafe.' }}</p>
          </div>
          <div>
            <h3>Kebijakan Pembatalan & Refund</h3>
            <p class="mu" style="margin-top:4px">{{ $area->cafe->refund_policy ?: 'Hubungi pengelola untuk ketentuan refund H-7 sebelum acara.' }}</p>
          </div>
        </div>
      </div>

      <div class="panel stack">
        <h3>Menu Makanan, Minuman & Paket Event</h3>
        @if($area->cafe->menus->isNotEmpty())
          <div class="tw">
            <table>
              <thead><tr><th>Menu / Paket</th><th>Kategori</th><th>Harga</th></tr></thead>
              <tbody>
                @foreach($area->cafe->menus as $menu)
                  <tr>
                    <td><b>{{ $menu->name }}</b>@if($menu->description)<div class="mu">{{ $menu->description }}</div>@endif</td>
                    <td><span class="chip">{{ $menu->category }}</span></td>
                    <td><b>Rp{{ number_format($menu->price, 0, ',', '.') }}</b></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <p class="mu">Pengelola belum menambahkan daftar menu.</p>
        @endif
      </div>

      <div class="panel stack">
        <h3>Ulasan Organisasi Lain</h3>
        @forelse($area->reviews as $rev)
          <div style="border-bottom:1px solid var(--ln);padding-bottom:10px">
            <div class="between"><b>{{ $rev->reviewer_name }}</b><span class="bd warn">★ {{ $rev->rating }}</span></div>
            <p class="mu" style="margin-top:4px">{{ $rev->comment }}</p>
          </div>
        @empty
          <p class="mu">Belum ada ulasan untuk area ini.</p>
        @endforelse
      </div>

      <div class="panel stack">
        <h3>Tanya Pengelola Cafe</h3>
        <p class="mu">Kontak Cafe: <b>{{ $area->cafe->phone }}</b></p>
        @auth
          @if(auth()->user()->isOrganizer())
            <form method="POST" action="{{ route('organizer.messages.store', $area) }}" class="stack">
              @csrf
              <textarea name="message" rows="2" required placeholder="Tanyakan ketersediaan alat, negosiasi bagi hasil, atau menu paket..."></textarea>
              <button type="submit" class="btn s">Kirim Pesan ke Pengelola</button>
            </form>
          @endif
        @else
          <a href="{{ route('login') }}" class="btn s">Login Penyelenggara untuk Kirim Pesan</a>
        @endauth
      </div>
    </div>

    <aside class="panel stack" style="position:sticky;top:92px">
      <h3>Kalender Ketersediaan & Ajukan Booking</h3>
      <div class="between">
        <a class="ib" href="{{ route('venues.show', ['area' => $area->id, 'year' => $prevMonth->year, 'month' => $prevMonth->month]) }}" aria-label="Bulan sebelumnya">‹</a>
        <b>{{ $calendar['month_label'] }}</b>
        <a class="ib" href="{{ route('venues.show', ['area' => $area->id, 'year' => $nextMonth->year, 'month' => $nextMonth->month]) }}" aria-label="Bulan berikutnya">›</a>
      </div>

      <div class="cal">
        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $dw)
          <i class="dw">{{ $dw }}</i>
        @endforeach
        @for($i = 0; $i < $calendar['leading_empty']; $i++)
          <i></i>
        @endfor
        @foreach($calendar['days'] as $d)
          @if($d['state'] === 'free')
            <button type="button" class="day free {{ $selectedDate === $d['date'] ? 'sel' : '' }}" onclick="pickVenueDate('{{ $d['date'] }}', this)">{{ $d['day'] }}</button>
          @else
            <span class="day {{ $d['state'] }}" title="{{ $d['block_reason'] ?? 'Terisi' }}">{{ $d['day'] }}</span>
          @endif
        @endforeach
      </div>
      <p class="mu" style="font-size:12px">Hijau: kosong (ketuk untuk memilih). Merah: terisi booking atau ditutup pengelola.</p>

      @auth
        @if(auth()->user()->isOrganizer())
          <form method="POST" action="{{ route('organizer.bookings.store', $area) }}" class="stack">
            @csrf
            <label class="fld">Tanggal Acara
              <input type="date" id="bookingDateInput" name="event_date" min="{{ date('Y-m-d') }}" value="{{ old('event_date', $selectedDate) }}" required>
            </label>
            <label class="fld">Nama Acara / Bazar
              <input type="text" name="event_name" value="{{ old('event_name') }}" required placeholder="Contoh: Bazar Himatik Fest">
            </label>
            <div class="row">
              <label class="fld" style="flex:1">Jenis Acara
                <select name="event_type" required>
                  @foreach(['Bazar', 'Event Komunitas', 'Seminar', 'Gathering', 'Pameran', 'Lainnya'] as $type)
                    <option value="{{ $type }}" @selected(old('event_type') === $type)>{{ $type }}</option>
                  @endforeach
                </select>
              </label>
              <label class="fld" style="flex:1">Estimasi Peserta
                <input type="number" name="estimated_participants" min="1" max="{{ $area->capacity }}" value="{{ old('estimated_participants', min(50, $area->capacity)) }}" required>
              </label>
            </div>
            <div class="row">
              <label class="fld" style="flex:1">Jam Mulai
                <input type="time" name="start_time" value="{{ old('start_time', '10:00') }}" required>
              </label>
              <label class="fld" style="flex:1">Jam Selesai
                <input type="time" name="end_time" value="{{ old('end_time', '17:00') }}" required>
              </label>
            </div>
            <label class="fld">Kebutuhan Fasilitas Tambahan
              <input type="text" name="needed_facilities" value="{{ old('needed_facilities') }}" placeholder="Contoh: 10 meja tenant, colokan listrik">
            </label>
            <label class="fld">Catatan untuk Pengelola
              <textarea name="notes" rows="2" placeholder="Catatan singkat acara...">{{ old('notes') }}</textarea>
            </label>
            <button type="submit" class="btn big">Ajukan Booking Sekarang</button>
          </form>
        @else
          <div class="alert warn">Anda login sebagai {{ auth()->user()->roleLabel() }}. Hanya akun Penyelenggara yang dapat mengajukan booking.</div>
        @endif
      @else
        <div class="panel" style="background:var(--bg)">
          <p class="mu" style="margin-bottom:10px">Ingin memesan area <b>{{ $area->name }}</b>? Masuk atau daftar akun penyelenggara terlebih dahulu.</p>
          <div class="row">
            <a href="{{ route('login') }}" class="btn" style="flex:1">Login Penyelenggara</a>
            <a href="{{ route('register') }}" class="btn s" style="flex:1">Buat Akun</a>
          </div>
        </div>
      @endauth
    </aside>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function pickVenueDate(dateStr, btn) {
    document.querySelectorAll('.cal .day.sel').forEach(function (el) { el.classList.remove('sel'); });
    btn.classList.add('sel');
    var input = document.getElementById('bookingDateInput');
    if (input) input.value = dateStr;
  }
</script>
@endpush
