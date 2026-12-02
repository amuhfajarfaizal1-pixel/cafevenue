@extends('layouts.app')
@section('title', 'Login Khusus Admin Platform — CafeVenue')

@section('content')
<div class="auth-wrap">
  <div class="auth-card stack t-admin">
    <div>
      <span class="portal-pill info">Portal Terbatas — Administrator Platform</span>
      <h2>Login Admin Platform</h2>
      <p class="mu" style="margin-top:4px">Akses khusus admin untuk verifikasi cafe/cabang, CRUD data master, pengelolaan akun, moderasi ulasan, dan audit transaksi.</p>
    </div>

    <form method="POST" action="{{ route('admin.login.submit') }}" class="stack">
      @csrf
      <label class="fld">Email Administrator
        <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@cafevenue.id">
      </label>
      <label class="fld">Kata Sandi Admin
        <input type="password" name="password" required placeholder="••••••••">
      </label>
      <button type="submit" class="btn big sky">Masuk ke Panel Admin</button>
    </form>

    <div class="panel" style="background:var(--bg);padding:14px;font-size:12px">
      <div class="mu">Akun demo Admin: <b>admin@cafevenue.id</b> / password: <b>admin123</b></div>
    </div>
  </div>
</div>
@endsection
