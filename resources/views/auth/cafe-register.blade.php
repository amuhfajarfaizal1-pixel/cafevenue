@extends('layouts.app')
@section('title', 'Daftar Mitra Pemilik Cafe — CafeVenue')

@section('content')
<div class="auth-wrap" style="max-width:620px">
  <div class="auth-card stack t-cafe">
    <div>
      <span class="portal-pill warn">Pendaftaran Mitra Pemilik / Pengelola Cafe</span>
      <h2>Daftarkan Akun & Cafe Pertama Anda</h2>
      <p class="mu" style="margin-top:4px">Satu akun pengelola dapat mengelola beberapa cabang cafe dan area venue (indoor, outdoor, rooftop). Cafe akan diverifikasi Admin sebelum tampil ke publik.</p>
    </div>

    <form method="POST" action="{{ route('cafe.register.submit') }}" class="stack">
      @csrf
      <h3>1. Data Akun Pengelola</h3>
      <div class="grid-2" style="gap:12px">
        <label class="fld">Nama Pemilik / Pengelola
          <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Pak Rahman">
        </label>
        <label class="fld">No. Telepon / WhatsApp
          <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812xxxxxxxx">
        </label>
      </div>
      <label class="fld">Email Login Mitra
        <input type="email" name="email" value="{{ old('email') }}" required placeholder="owner@namacafe.id">
      </label>
      <div class="grid-2" style="gap:12px">
        <label class="fld">Kata Sandi
          <input type="password" name="password" required placeholder="Min. 6 karakter">
        </label>
        <label class="fld">Konfirmasi Kata Sandi
          <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi">
        </label>
      </div>

      <h3 style="margin-top:8px">2. Profil Cafe / Cabang Pertama</h3>
      <div class="grid-2" style="gap:12px">
        <label class="fld">Nama Cafe
          <input type="text" name="cafe_name" value="{{ old('cafe_name') }}" required placeholder="Contoh: Kopi Pelataran">
        </label>
        <label class="fld">Nama Cabang (opsional)
          <input type="text" name="branch_name" value="{{ old('branch_name') }}" placeholder="Contoh: Cabang Tamalanrea">
        </label>
      </div>
      <div class="grid-2" style="gap:12px">
        <label class="fld">Kategori Cafe
          <select name="category_id">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
          </select>
        </label>
        <label class="fld">Kecamatan / Area
          <input type="text" name="district" value="{{ old('district') }}" required placeholder="Contoh: Tamalanrea">
        </label>
      </div>
      <div class="grid-2" style="gap:12px">
        <label class="fld">Alamat Lengkap
          <input type="text" name="address" value="{{ old('address') }}" required placeholder="Jl. Perintis Kemerdekaan...">
        </label>
        <label class="fld">Jarak dari Kampus (km)
          <input type="number" step="0.1" min="0.1" name="distance_km" value="{{ old('distance_km', '1.5') }}" required>
        </label>
      </div>

      <button type="submit" class="btn big amber">Daftarkan Mitra Cafe</button>
    </form>

    <p class="mu" style="text-align:center">Sudah terdaftar sebagai mitra? <a href="{{ route('cafe.login') }}" style="color:#F59E0B;font-weight:700">Masuk di Portal Mitra Cafe</a></p>
  </div>
</div>
@endsection
