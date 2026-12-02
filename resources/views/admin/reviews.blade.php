@extends('layouts.app')
@section('title', 'Admin Moderasi Ulasan — CafeVenue')

@section('content')
<div class="stack" style="gap:18px">
  <div>
    <h1>Moderasi Ulasan Penyelenggara</h1>
    <p class="mu">Sembunyikan atau hapus ulasan yang mengandung spam atau melanggar ketentuan platform.</p>
  </div>

  <div class="panel tw">
    <table>
      <thead><tr><th>Penyelenggara</th><th>Venue Area</th><th>Rating & Ulasan</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($reviews as $r)
          <tr>
            <td><b>{{ $r->reviewer_name }}</b><div class="mu">{{ $r->created_at->format('d M Y') }}</div></td>
            <td>{{ $r->area->cafe->name }} — {{ $r->area->name }}</td>
            <td><span class="bd warn">★ {{ $r->rating }}</span> {{ $r->comment }}</td>
            <td><span class="bd {{ $r->is_visible ? 'ok' : 'mute' }}">{{ $r->is_visible ? 'Tampil' : 'Disembunyikan' }}</span></td>
            <td class="row">
              <form method="POST" action="{{ route('admin.reviews.toggle', $r) }}">
                @csrf
                <button type="submit" class="btn sm s">{{ $r->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
              </form>
              <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn sm d">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="mu">Belum ada ulasan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
