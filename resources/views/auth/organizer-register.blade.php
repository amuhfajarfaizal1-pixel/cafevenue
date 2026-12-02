@extends('layouts.app')
@section('title', 'Daftar Akun Penyelenggara — CafeVenue')

@section('content')
<div class="auth-wrap" style="max-width:540px">
  <div class="auth-card stack">
    <div>
      <span class="portal-pill ok">Registrasi Penyelenggara</span>
      <h2>Buat Akun Penyelenggara</h2>
      <p class="mu" style="margin-top:4px">Ajukan booking venue cafe, unggah bukti DP, dan pantau jadwal acara organisasi Anda.</p>
    </div>

    <form method="POST" action="{{ route('organizer.register.submit') }}" class="stack">
      @csrf
      <label class="fld">Nama Penanggung Jawab
        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Andi Fajri">
      </label>
      <label class="fld">Nama Organisasi / Komunitas / Panitia
        <input type="text" name="organization_name" value="{{ old('organization_name') }}" required placeholder="Contoh: Himatik PNUP">
      </label>
      <div class="grid-2" style="gap:12px">
        <label class="fld">Email
          <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@organisasi.id">
        </label>
        <label class="fld">No. WhatsApp / Telepon
          <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812xxxxxxxx">
        </label>
      </div>
      <div class="grid-2" style="gap:12px">
        <label class="fld">Kata Sandi
          <input type="password" name="password" required placeholder="Min. 6 karakter">
        </label>
        <label class="fld">Konfirmasi Kata Sandi
          <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi">
        </label>
      </div>
      <button type="submit" class="btn big">Daftar Sekarang</button>
    </form>

    <p class="mu" style="text-align:center">Sudah punya akun penyelenggara? <a href="{{ route('login') }}" style="color:var(--br);font-weight:700">Masuk di sini</a></p>
  </div>
</div>
@endsection
