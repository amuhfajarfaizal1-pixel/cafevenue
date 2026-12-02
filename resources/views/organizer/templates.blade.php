@extends('layouts.app')
@section('title', 'Templat Proposal — CafeVenue')

@section('content')
<div class="stack" style="gap:18px">
  <div>
    <h1>Templat Proposal & Surat</h1>
    <p class="mu">Unduh templat resmi untuk mempermudah pengajuan kerja sama bazar atau event dengan pihak cafe.</p>
  </div>

  <div class="stack">
    @forelse($templates as $tpl)
      <div class="panel stack">
        <div class="between">
          <div>
            <span class="chip">{{ $tpl->category }}</span>
            <h3 style="margin-top:6px">{{ $tpl->title }}</h3>
            @if($tpl->description)<p class="mu">{{ $tpl->description }}</p>@endif
          </div>
          <a href="{{ route('organizer.templates.download', $tpl) }}" class="btn sm">Unduh Templat (.txt)</a>
        </div>
        <details class="edit-box">
          <summary>Pratinjau isi templat</summary>
          <pre style="white-space:pre-wrap;background:var(--bg);padding:14px;border-radius:12px;margin-top:10px;font-size:13px">{{ $tpl->content }}</pre>
        </details>
      </div>
    @empty
      <div class="panel"><p class="mu">Belum ada templat tersedia.</p></div>
    @endforelse
  </div>
</div>
@endsection
