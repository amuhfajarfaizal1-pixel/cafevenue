@extends('layouts.app')
@section('title', 'Pesan Masuk Pengelola — CafeVenue')

@section('content')
<div class="stack" style="gap:18px">
  <div>
    <h1>Pesan & Pertanyaan Penyelenggara</h1>
    <p class="mu">Jawab pertanyaan seputar fasilitas, negosiasi skema kerja sama, atau menu paket.</p>
  </div>

  @forelse($messages as $m)
    <div class="panel stack">
      <div class="between">
        <b>{{ $m->sender_name }} <span class="mu">untuk {{ $m->area->cafe->name }} — {{ $m->area->name }}</span></b>
        <span class="mu" style="font-size:12px">{{ $m->created_at->format('d M Y H:i') }}</span>
      </div>
      <p>{{ $m->message }}</p>
      @if($m->reply)
        <div class="bd ok" style="white-space:normal">Balasan Anda: {{ $m->reply }}</div>
      @else
        <form method="POST" action="{{ route('cafe.messages.reply', $m) }}" class="row">
          @csrf
          <input type="text" name="reply" required placeholder="Tulis balasan Anda..." style="flex:1">
          <button type="submit" class="btn sm">Kirim Balasan</button>
        </form>
      @endif
    </div>
  @empty
    <div class="panel"><p class="mu">Belum ada pesan masuk.</p></div>
  @endforelse
</div>
@endsection
