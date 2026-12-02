@extends('layouts.app')
@section('title', 'Portal Khusus Pemilik Cafe — CafeVenue')

@section('content')
<div class="auth-wrap">
  <div class="auth-card stack t-cafe">
    <div>
      <span class="portal-pill warn">Portal Khusus Pemilik / Pengelola Cafe</span>
      <h2>Login Mitra Cafe</h2>
      <p class="mu" style="margin-top:4px">Kelola cabang cafe, area venue, kalender ketersediaan, persetujuan booking, dan verifikasi DP secara mandiri.</p>
    </div>

    <form method="POST" action="{{ route('cafe.login.submit') }}" class="stack">
      @csrf
      <label class="fld">Email Pengelola Cafe
        <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="mitra@namacafe.id">
      </label>
      <label class="fld">Kata Sandi
        <input type="password" name="password" required placeholder="••••••••">
      </label>
      <label class="row" style="font-size:13px;color:var(--mu);cursor:pointer">
        <input type="checkbox" name="remember" style="width:auto"> Ingat sesi mitra
      </label>
      <button type="submit" class="btn big amber">Masuk ke Dashboard Pengelola Cafe</button>
    </form>

    <div class="panel" style="background:var(--bg);padding:14px">
      <div class="between" style="font-size:13px">
        <span>Ingin mendaftarkan cafe/cabang Anda?</span>
        <a href="{{ route('cafe.register') }}" style="font-weight:700;color:#F59E0B">Daftar Mitra Cafe →</a>
      </div>
      <div class="mu" style="margin-top:10px;padding-top:10px;border-top:1px solid var(--ln);font-size:12px">
        Akun demo Pemilik Cafe: <b>rahman@kopipelataran.id</b> / password: <b>password</b>
      </div>
    </div>

    <div class="between" style="font-size:12px">
      <a href="{{ route('login') }}" class="mu">← Kembali ke Login Penyelenggara</a>
    </div>
  </div>
</div>
@endsection
