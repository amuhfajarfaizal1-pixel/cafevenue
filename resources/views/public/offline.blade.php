@extends('layouts.app')
@section('title', 'Offline — CafeVenue PWA')

@section('content')
<div class="auth-wrap">
  <div class="panel stack" style="text-align:center">
    <h2>Anda Sedang Offline</h2>
    <p class="mu">Koneksi internet terputus. Halaman publik yang sudah tersimpan di cache PWA masih dapat dibuka, dan transaksi booking akan aktif kembali saat online.</p>
    <div class="row" style="justify-content:center">
      <a href="{{ route('landing') }}" class="btn">Kembali ke Beranda</a>
      <button type="button" onclick="location.reload()" class="btn s">Coba Muat Ulang</button>
    </div>
  </div>
</div>
@endsection
