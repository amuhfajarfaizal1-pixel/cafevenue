@extends('layouts.app')
@section('title', 'Login Penyelenggara — CafeVenue')

@section('content')
<div class="auth-wrap">
  <div class="auth-card stack">
    <div>
      <span class="portal-pill ok">Portal Penyelenggara Event & Bazar</span>
      <h2>Masuk sebagai Penyelenggara</h2>
      <p class="mu" style="margin-top:4px">Untuk organisasi mahasiswa, panitia bazar, komunitas, dan UMKM yang mencari venue cafe.</p>
    </div>

    <form method="POST" action="{{ route('organizer.login.submit') }}" class="stack">
      @csrf
      <label class="fld">Email
        <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="organisasi@pnup.ac.id">
      </label>
      <label class="fld">Kata Sandi
        <input type="password" name="password" required placeholder="••••••••">
      </label>
      <label class="row" style="font-size:13px;color:var(--mu);cursor:pointer">
        <input type="checkbox" name="remember" style="width:auto"> Ingat sesi saya
      </label>
      <button type="submit" class="btn big">Masuk ke Dashboard Penyelenggara</button>
    </form>

    <div class="panel" style="background:var(--bg);padding:14px">
      <div class="between" style="font-size:13px">
        <span>Belum punya akun penyelenggara?</span>
        <a href="{{ route('register') }}" style="font-weight:700;color:var(--br)">Daftar Penyelenggara →</a>
      </div>
      <div class="mu" style="margin-top:10px;padding-top:10px;border-top:1px solid var(--ln);font-size:12px">
        Akun demo Penyelenggara: <b>himatik@pnup.ac.id</b> / password: <b>password</b>
      </div>
    </div>

    <div class="between" style="font-size:12px">
      <a href="{{ route('cafe.login') }}" class="mu">Anda Pemilik Cafe? Masuk di Portal Mitra Cafe →</a>
    </div>
  </div>
</div>
@endsection
