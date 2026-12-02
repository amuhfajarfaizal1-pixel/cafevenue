@extends('layouts.app')
@section('title', 'Admin CRUD & Verifikasi Cafe — CafeVenue')

@section('content')
<div class="stack" style="gap:20px">
  <div class="between">
    <div>
      <h1>CRUD & Verifikasi Cafe / Cabang</h1>
      <p class="mu">Admin memverifikasi cafe baru sebelum tampil ke publik, mengedit/menonaktifkan cafe bermasalah, atau menambah data cafe.</p>
    </div>
    <form method="GET" class="row">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama/kecamatan..." style="width:200px">
      <select name="verification_status" onchange="this.form.submit()" style="width:auto">
        <option value="">Semua Status</option>
        <option value="pending" @selected(request('verification_status') === 'pending')>Menunggu Verifikasi</option>
        <option value="verified" @selected(request('verification_status') === 'verified')>Terverifikasi</option>
        <option value="revision" @selected(request('verification_status') === 'revision')>Perlu Perbaikan</option>
        <option value="rejected" @selected(request('verification_status') === 'rejected')>Ditolak</option>
      </select>
      <button type="submit" class="btn sm s">Cari</button>
    </form>
  </div>

  <details class="panel edit-box">
    <summary style="font-size:15px;color:var(--ink)">+ Tambah Cafe Baru (Create)</summary>
    <form method="POST" action="{{ route('admin.cafes.store') }}" class="stack" style="margin-top:14px">
      @csrf
      <div class="grid-2">
        <label class="fld">Pemilik / Pengelola Cafe
          <select name="owner_id" required>
            @foreach($owners as $o)<option value="{{ $o->id }}">{{ $o->name }} ({{ $o->email }})</option>@endforeach
          </select>
        </label>
        <label class="fld">Kategori
          <select name="category_id">
            <option value="">-- Pilih --</option>
            @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
          </select>
        </label>
        <label class="fld">Nama Cafe <input type="text" name="name" required></label>
        <label class="fld">Cabang <input type="text" name="branch_name"></label>
        <label class="fld">Kecamatan <input type="text" name="district" required></label>
        <label class="fld">Alamat <input type="text" name="address" required></label>
        <label class="fld">Jarak Kampus (km) <input type="number" step="0.1" name="distance_km" value="1.5" required></label>
        <label class="fld">Telepon <input type="text" name="phone" required></label>
        <label class="fld">Jam Operasional <input type="text" name="operating_hours" value="09.00–22.00" required></label>
        <label class="fld">Status Verifikasi
          <select name="verification_status">
            <option value="verified">Terverifikasi</option>
            <option value="pending">Pending</option>
          </select>
        </label>
      </div>
      <button type="submit" class="btn sm" style="width:fit-content">Simpan Cafe</button>
    </form>
  </details>

  <div class="stack">
    @foreach($cafes as $cafe)
      @php([$vLabel, $vClass] = $cafe->verificationLabel())
      <div class="panel stack">
        <div class="between">
          <div>
            <div class="row">
              <h3>{{ $cafe->fullName() }}</h3>
              <span class="bd {{ $vClass }}">{{ $vLabel }}</span>
              <span class="bd {{ $cafe->is_active ? 'ok' : 'bad' }}">{{ $cafe->is_active ? 'Aktif' : 'Dinonaktifkan' }}</span>
            </div>
            <p class="mu">Pemilik: <b>{{ $cafe->owner->name }}</b> ({{ $cafe->owner->email }}) • {{ $cafe->district }} ({{ $cafe->distance_km }} km) • {{ $cafe->areas->count() }} area</p>
            @if($cafe->verification_note)
              <p class="mu">Catatan Verifikasi: {{ $cafe->verification_note }}</p>
            @endif
          </div>

          <div class="row">
            <form method="POST" action="{{ route('admin.cafes.toggle', $cafe) }}">
              @csrf
              <button type="submit" class="btn sm {{ $cafe->is_active ? 'w' : 's' }}">{{ $cafe->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
            </form>
            <form method="POST" action="{{ route('admin.cafes.destroy', $cafe) }}" onsubmit="return confirm('Hapus permanen cafe ini beserta area & booking terkait?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn sm d">Hapus</button>
            </form>
          </div>
        </div>

        <form method="POST" action="{{ route('admin.cafes.verify', $cafe) }}" class="row" style="background:var(--bg);padding:10px 12px;border-radius:12px">
          @csrf
          <select name="verification_status" style="width:auto">
            <option value="verified" @selected($cafe->verification_status === 'verified')>Setujui (Terverifikasi)</option>
            <option value="revision" @selected($cafe->verification_status === 'revision')>Minta Perbaikan</option>
            <option value="rejected" @selected($cafe->verification_status === 'rejected')>Tolak</option>
          </select>
          <input type="text" name="verification_note" value="{{ $cafe->verification_note }}" placeholder="Catatan verifikasi untuk pengelola cafe..." style="flex:1;min-width:200px">
          <button type="submit" class="btn sm">Proses Verifikasi</button>
        </form>

        <details class="edit-box">
          <summary>Edit Data Cafe (Update)</summary>
          <form method="POST" action="{{ route('admin.cafes.update', $cafe) }}" class="stack" style="margin-top:10px">
            @csrf @method('PUT')
            <div class="grid-2">
              <label class="fld">Pemilik
                <select name="owner_id">
                  @foreach($owners as $o)<option value="{{ $o->id }}" @selected($cafe->owner_id == $o->id)>{{ $o->name }}</option>@endforeach
                </select>
              </label>
              <label class="fld">Kategori
                <select name="category_id">
                  <option value="">-- Pilih --</option>
                  @foreach($categories as $cat)<option value="{{ $cat->id }}" @selected($cafe->category_id == $cat->id)>{{ $cat->name }}</option>@endforeach
                </select>
              </label>
              <label class="fld">Nama Cafe <input type="text" name="name" value="{{ $cafe->name }}" required></label>
              <label class="fld">Cabang <input type="text" name="branch_name" value="{{ $cafe->branch_name }}"></label>
              <label class="fld">Kecamatan <input type="text" name="district" value="{{ $cafe->district }}" required></label>
              <label class="fld">Alamat <input type="text" name="address" value="{{ $cafe->address }}" required></label>
              <label class="fld">Jarak (km) <input type="number" step="0.1" name="distance_km" value="{{ $cafe->distance_km }}" required></label>
              <label class="fld">Telepon <input type="text" name="phone" value="{{ $cafe->phone }}" required></label>
              <label class="fld">Jam Buka <input type="text" name="operating_hours" value="{{ $cafe->operating_hours }}" required></label>
              <label class="fld">Status Verifikasi
                <select name="verification_status">
                  <option value="pending" @selected($cafe->verification_status === 'pending')>Pending</option>
                  <option value="verified" @selected($cafe->verification_status === 'verified')>Verified</option>
                  <option value="revision" @selected($cafe->verification_status === 'revision')>Revision</option>
                  <option value="rejected" @selected($cafe->verification_status === 'rejected')>Rejected</option>
                </select>
              </label>
            </div>
            <button type="submit" class="btn sm" style="width:fit-content">Simpan Perubahan Cafe</button>
          </form>
        </details>
      </div>
    @endforeach
  </div>
</div>
@endsection
