@props(['kind' => 0, 'theme' => 0, 'photo' => null, 'alt' => 'Venue Cafe'])

@if($photo)
  <img src="{{ route('media.cafe-photo', $photo) }}" alt="{{ $alt }}">
@else
  @php
    $palettes = [
      ['#F6E6CE', '#C8643B', '#8A5A36', '#3E8E6A'],
      ['#DCEAF7', '#2F6FB5', '#7B5B3C', '#4C9A5F'],
      ['#F7DDCB', '#B5482A', '#6E4630', '#5E9B54'],
      ['#E6E1F6', '#6B55C4', '#6A4A38', '#4F9A7A'],
    ];
    [$b, $a, $w, $g] = $palettes[$theme % 4];
  @endphp
  <svg viewBox="0 0 400 240" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    @if((int)$kind === 0)
      <rect width="400" height="240" fill="{{ $b }}"/>
      <rect y="180" width="400" height="60" fill="{{ $w }}"/>
      <rect x="40" y="50" width="120" height="90" rx="6" fill="#CFE6F5"/>
      <path d="M100 50v90M40 95h120" stroke="#fff" stroke-width="4"/>
      @foreach([230, 300, 360] as $x)
        <path d="M{{ $x }} 0v50" stroke="#333"/>
        <path d="M{{ $x - 20 }} 70a20 20 0 0 1 40 0z" fill="{{ $a }}" transform="translate(0 -20)"/>
      @endforeach
      <rect x="190" y="150" width="190" height="12" rx="4" fill="{{ $w }}"/>
      <rect x="215" y="160" width="8" height="40" fill="{{ $w }}"/>
      <rect x="345" y="160" width="8" height="40" fill="{{ $w }}"/>
      <rect x="240" y="138" width="14" height="12" rx="3" fill="#fff"/>
      <path class="st" d="M247 135q-3-6 0-10" stroke="#fff" stroke-opacity=".85" fill="none" stroke-width="2"/>
      <rect x="300" y="138" width="14" height="12" rx="3" fill="#fff"/>
      <path class="st" d="M307 135q-3-6 0-10" stroke="#fff" stroke-opacity=".85" fill="none" stroke-width="2"/>
      <rect x="62" y="172" width="36" height="34" rx="6" fill="{{ $a }}"/>
      <g class="sw">
        <ellipse cx="70" cy="150" rx="10" ry="24" fill="{{ $g }}" transform="rotate(-20 70 150)"/>
        <ellipse cx="92" cy="146" rx="10" ry="26" fill="{{ $g }}" transform="rotate(18 92 146)"/>
      </g>
    @elseif((int)$kind === 1)
      <rect width="400" height="240" fill="{{ $b }}"/>
      <circle class="cl" cx="320" cy="56" r="24" fill="#FFE08A"/>
      <rect y="170" width="400" height="70" fill="{{ $g }}"/>
      <circle cx="50" cy="150" r="44" fill="{{ $g }}" opacity=".8"/>
      <circle cx="360" cy="140" r="38" fill="{{ $g }}" opacity=".8"/>
      @for($i = 0; $i < 6; $i++)
        <rect x="{{ 104 + $i * 32 }}" y="76" width="32" height="34" fill="{{ $i % 2 ? '#fff' : $a }}"/>
        <circle cx="{{ 120 + $i * 32 }}" cy="110" r="16" fill="{{ $i % 2 ? '#fff' : $a }}"/>
      @endfor
      <rect x="106" y="80" width="5" height="110" fill="{{ $w }}"/>
      <rect x="289" y="80" width="5" height="110" fill="{{ $w }}"/>
      <rect x="130" y="160" width="140" height="10" rx="3" fill="{{ $w }}"/>
      <rect x="140" y="170" width="6" height="30" fill="{{ $w }}"/>
      <rect x="254" y="170" width="6" height="30" fill="{{ $w }}"/>
      <rect x="160" y="148" width="14" height="12" rx="3" fill="#fff"/>
      <rect x="220" y="148" width="14" height="12" rx="3" fill="#fff"/>
    @elseif((int)$kind === 2)
      <defs>
        <linearGradient id="sky{{ $theme }}" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0" stop-color="#2B2760"/>
          <stop offset="1" stop-color="{{ $a }}"/>
        </linearGradient>
      </defs>
      <rect width="400" height="240" fill="url(#sky{{ $theme }})"/>
      @foreach([[40,30],[120,18],[250,26],[340,14],[380,50]] as $idx => $pt)
        <circle class="twk" style="animation-delay:{{ $idx * 0.5 }}s" cx="{{ $pt[0] }}" cy="{{ $pt[1] }}" r="1.6" fill="#fff"/>
      @endforeach
      @foreach([[0,100,36],[30,80,40],[78,110,30],[260,90,44],[310,70,34],[350,105,50]] as $bldg)
        <rect x="{{ $bldg[0] }}" y="{{ $bldg[1] + 40 }}" width="{{ $bldg[2] }}" height="{{ 200 - $bldg[1] - 40 }}" fill="#1B1840"/>
      @endforeach
      <rect y="188" width="400" height="52" fill="{{ $w }}"/>
      <rect x="60" y="150" width="110" height="38" rx="12" fill="{{ $a }}"/>
      <rect x="250" y="150" width="90" height="38" rx="12" fill="{{ $a }}"/>
      <rect x="198" y="168" width="40" height="8" rx="3" fill="#fff"/>
      <path d="M0 22Q100 72 200 22M200 22Q300 72 400 22" stroke="#4a3a2e" stroke-width="1.5" fill="none"/>
      @foreach([[50,42],[100,48],[150,42],[250,42],[300,48],[350,42]] as $idx => $pt)
        <circle class="twk" style="animation-delay:{{ $idx * 0.4 }}s" cx="{{ $pt[0] }}" cy="{{ $pt[1] }}" r="4.5" fill="#FFD36B"/>
      @endforeach
    @else
      <rect width="400" height="240" fill="{{ $b }}"/>
      <rect y="190" width="400" height="50" fill="{{ $w }}"/>
      @for($i = 0; $i < 8; $i++)
        <rect x="{{ $i * 50 }}" y="0" width="50" height="38" fill="{{ $i % 2 ? '#fff' : $a }}"/>
        <circle cx="{{ $i * 50 + 25 }}" cy="38" r="25" fill="{{ $i % 2 ? '#fff' : $a }}"/>
      @endfor
      <g class="sw">
        <ellipse cx="60" cy="110" rx="9" ry="22" fill="{{ $g }}"/>
        <ellipse cx="80" cy="106" rx="9" ry="24" fill="{{ $g }}" transform="rotate(14 80 106)"/>
      </g>
      <rect x="52" y="140" width="40" height="44" rx="6" fill="{{ $a }}"/>
      @foreach([130, 260] as $x)
        <ellipse cx="{{ $x + 30 }}" cy="160" rx="42" ry="9" fill="{{ $w }}"/>
        <rect x="{{ $x + 27 }}" y="160" width="6" height="34" fill="{{ $w }}"/>
        <rect x="{{ $x - 6 }}" y="150" width="14" height="40" rx="5" fill="{{ $g }}"/>
        <rect x="{{ $x + 52 }}" y="150" width="14" height="40" rx="5" fill="{{ $g }}"/>
      @endforeach
    @endif
  </svg>
@endif
