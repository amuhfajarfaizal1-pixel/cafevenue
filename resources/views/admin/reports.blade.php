@extends('layouts.app')
@section('title', 'Admin Laporan & Komplain — CafeVenue')

@section('content')
<div class="stack" style="gap:18px">
  <div>
    <h1>Penanganan Laporan & Komplain</h1>
    <p class="mu">Tinjau keluhan atau kendala dari penyelenggara maupun pengelola cafe (FR-A04).</p>
  </div>

  @forelse($reports as $r)
    <div class="panel stack">
      <div class="between">
        <div>
          <span class="bd {{ $r->status === 'selesai' ? 'ok' : ($r->status === 'diproses' ? 'info' : 'warn') }}">{{ strtoupper($r->status) }}</span>
          <h3 style="margin-top:6px">{{ $r->subject }}</h3>
          <p class="mu">Pelapor: <b>{{ $r->reporter->name }}</b> ({{ $r->reporter->roleLabel() }}) • {{ $r->created_at->format('d M Y H:i') }}</p>
        </div>
        <form method="POST" action="{{ route('admin.reports.destroy', $r) }}">
          @csrf @method('DELETE')
          <button type="submit" class="btn sm d">Hapus</button>
        </form>
      </div>
      <p>{{ $r->description }}</p>
      <form method="POST" action="{{ route('admin.reports.update', $r) }}" class="row">
        @csrf @method('PUT')
        <select name="status" style="width:auto">
          <option value="baru" @selected($r->status === 'baru')>Baru</option>
          <option value="diproses" @selected($r->status === 'diproses')>Diproses</option>
          <option value="selesai" @selected($r->status === 'selesai')>Selesai</option>
        </select>
        <input type="text" name="admin_note" value="{{ $r->admin_note }}" placeholder="Catatan penanganan admin..." style="flex:1">
        <button type="submit" class="btn sm">Simpan Penanganan</button>
      </form>
    </div>
  @empty
    <div class="panel"><p class="mu">Belum ada laporan atau komplain.</p></div>
  @endforelse
</div>
@endsection
