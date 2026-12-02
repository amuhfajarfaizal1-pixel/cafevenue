@extends('layouts.app')
@section('title', 'Admin CRUD Data Master — CafeVenue')

@section('content')
<div class="stack" style="gap:24px">
  <div>
    <h1>CRUD Data Master Platform</h1>
    <p class="mu">Kelola kategori cafe, tipe area venue, dan fasilitas standar yang dipakai oleh seluruh mitra cafe (FR-A05).</p>
  </div>

  <!-- KATEGORI CAFE -->
  <div class="panel stack">
    <h3>1. Kategori Cafe</h3>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="row">
      @csrf
      <input type="text" name="name" required placeholder="Nama kategori baru (misal: Coffee Shop)" style="flex:1">
      <input type="text" name="description" placeholder="Deskripsi singkat" style="flex:1">
      <button type="submit" class="btn sm">+ Tambah Kategori</button>
    </form>
    <div class="tw">
      <table>
        <thead><tr><th>Nama</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($categories as $cat)
            <tr>
              <td><b>{{ $cat->name }}</b></td>
              <td class="mu">{{ $cat->description ?? '-' }}</td>
              <td><span class="bd {{ $cat->is_active ? 'ok' : 'mute' }}">{{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
              <td class="row">
                <details class="edit-box">
                  <summary>Edit</summary>
                  <form method="POST" action="{{ route('admin.categories.update', $cat) }}" class="row" style="margin-top:6px">
                    @csrf @method('PUT')
                    <input type="text" name="name" value="{{ $cat->name }}" required style="width:150px">
                    <input type="text" name="description" value="{{ $cat->description }}" style="width:160px">
                    <label class="row" style="font-size:12px"><input type="checkbox" name="is_active" value="1" @checked($cat->is_active) style="width:auto"> Aktif</label>
                    <button type="submit" class="btn sm">Simpan</button>
                  </form>
                </details>
                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn sm d">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- TIPE AREA -->
  <div class="panel stack">
    <h3>2. Tipe Area Venue</h3>
    <form method="POST" action="{{ route('admin.area-types.store') }}" class="row">
      @csrf
      <input type="text" name="name" required placeholder="Tipe area (misal: Indoor, Rooftop, Taman)" style="flex:1">
      <input type="text" name="description" placeholder="Deskripsi" style="flex:1">
      <button type="submit" class="btn sm">+ Tambah Tipe Area</button>
    </form>
    <div class="tw">
      <table>
        <thead><tr><th>Nama</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($areaTypes as $t)
            <tr>
              <td><b>{{ $t->name }}</b></td>
              <td class="mu">{{ $t->description ?? '-' }}</td>
              <td><span class="bd {{ $t->is_active ? 'ok' : 'mute' }}">{{ $t->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
              <td class="row">
                <details class="edit-box">
                  <summary>Edit</summary>
                  <form method="POST" action="{{ route('admin.area-types.update', $t) }}" class="row" style="margin-top:6px">
                    @csrf @method('PUT')
                    <input type="text" name="name" value="{{ $t->name }}" required style="width:150px">
                    <input type="text" name="description" value="{{ $t->description }}" style="width:160px">
                    <label class="row" style="font-size:12px"><input type="checkbox" name="is_active" value="1" @checked($t->is_active) style="width:auto"> Aktif</label>
                    <button type="submit" class="btn sm">Simpan</button>
                  </form>
                </details>
                <form method="POST" action="{{ route('admin.area-types.destroy', $t) }}">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn sm d">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- FASILITAS STANDAR -->
  <div class="panel stack">
    <h3>3. Fasilitas Standar</h3>
    <form method="POST" action="{{ route('admin.facilities.store') }}" class="row">
      @csrf
      <input type="text" name="name" required placeholder="Nama fasilitas (misal: Sound System)" style="flex:1">
      <input type="text" name="icon" placeholder="Kode ikon / catatan" style="flex:1">
      <button type="submit" class="btn sm">+ Tambah Fasilitas</button>
    </form>
    <div class="tw">
      <table>
        <thead><tr><th>Nama</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($facilities as $f)
            <tr>
              <td><b>{{ $f->name }}</b></td>
              <td><span class="bd {{ $f->is_active ? 'ok' : 'mute' }}">{{ $f->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
              <td class="row">
                <details class="edit-box">
                  <summary>Edit</summary>
                  <form method="POST" action="{{ route('admin.facilities.update', $f) }}" class="row" style="margin-top:6px">
                    @csrf @method('PUT')
                    <input type="text" name="name" value="{{ $f->name }}" required style="width:160px">
                    <label class="row" style="font-size:12px"><input type="checkbox" name="is_active" value="1" @checked($f->is_active) style="width:auto"> Aktif</label>
                    <button type="submit" class="btn sm">Simpan</button>
                  </form>
                </details>
                <form method="POST" action="{{ route('admin.facilities.destroy', $f) }}">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn sm d">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
