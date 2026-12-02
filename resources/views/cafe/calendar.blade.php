@extends('layouts.app')
@section('title', 'Kalender & Blokir Tanggal Area — CafeVenue')

@section('content')
<div class="stack" style="gap:20px">
  <div>
    <h1>Kalender Ketersediaan & Blokir Tanggal</h1>
    <p class="mu">Kelola jadwal per area venue. Ketuk tanggal hijau untuk menutup tanggal (misal: renovasi/acara internal), atau ketuk tanggal merah blokir untuk membukanya.</p>
  </div>

  @if($areas->isEmpty())
    <div class="panel"><p class="mu">Belum ada area venue. Tambahkan area terlebih dahulu di menu Cabang, Area & Menu.</p></div>
  @else
    <form method="GET" class="panel row">
      <label class="fld" style="flex:1">Pilih Area Venue
        <select name="area_id" onchange="this.form.submit()">
          @foreach($areas as $a)
            <option value="{{ $a->id }}" @selected($selectedArea && $selectedArea->id === $a->id)>{{ $a->cafe->fullName() }} — {{ $a->name }}</option>
          @endforeach
        </select>
      </label>
    </form>

    @if($calendar && $selectedArea)
      @php
        $prevMonth = \Carbon\Carbon::createFromDate($calendar['year'], $calendar['month'], 1)->subMonth();
        $nextMonth = \Carbon\Carbon::createFromDate($calendar['year'], $calendar['month'], 1)->addMonth();
      @endphp
      <div class="panel stack">
        <div class="between">
          <a class="ib" href="{{ route('cafe.calendar', ['area_id' => $selectedArea->id, 'year' => $prevMonth->year, 'month' => $prevMonth->month]) }}">‹</a>
          <h3>{{ $selectedArea->cafe->name }}: {{ $selectedArea->name }} — {{ $calendar['month_label'] }}</h3>
          <a class="ib" href="{{ route('cafe.calendar', ['area_id' => $selectedArea->id, 'year' => $nextMonth->year, 'month' => $nextMonth->month]) }}">›</a>
        </div>

        <div class="cal">
          @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $dw)
            <i class="dw">{{ $dw }}</i>
          @endforeach
          @for($i = 0; $i < $calendar['leading_empty']; $i++)
            <i></i>
          @endfor
          @foreach($calendar['days'] as $d)
            @if($d['is_past'])
              <span class="day past">{{ $d['day'] }}</span>
            @elseif($d['is_booked'])
              <span class="day busy" title="Ada booking aktif">{{ $d['day'] }}</span>
            @else
              <form method="POST" action="{{ route('cafe.calendar.toggle-block', $selectedArea) }}" style="display:contents">
                @csrf
                <input type="hidden" name="blocked_date" value="{{ $d['date'] }}">
                <button type="submit" class="day {{ $d['is_blocked'] ? 'busy' : 'free' }}" title="{{ $d['is_blocked'] ? 'Klik untuk buka tanggal' : 'Klik untuk tutup tanggal' }}">
                  {{ $d['day'] }}
                </button>
              </form>
            @endif
          @endforeach
        </div>
        <p class="mu">Hijau: kosong. Merah: terisi booking atau ditutup pengelola. Perubahan berlaku langsung.</p>
      </div>
    @endif
  @endif
</div>
@endsection
