@extends('layouts.app')
@section('title', 'Admin CRUD Akun Pengguna — CafeVenue')

@section('content')
<div class="stack" style="gap:20px">
  <div class="between">
    <div>
      <h1>CRUD Akun Pengguna</h1>
      <p class="mu">Tambah, edit, aktifkan/nonaktifkan, dan hapus akun Penyelenggara, Pemilik Cafe, maupun Admin.</p>
    </div>
    <form method="GET" class="row">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email..." style="width:190px">
      <select name="role" onchange="this.form.submit()" style="width:auto">
        <option value="">Semua Peran</option>
        <option value="organizer" @selected(request('role') === 'organizer')>Penyelenggara</option>
        <option value="cafe_owner" @selected(request('role') === 'cafe_owner')>Pemilik Cafe</option>
        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
      </select>
      <button type="submit" class="btn sm s">Cari</button>
    </form>
  </div>

  <details class="panel edit-box">
    <summary style="font-size:15px;color:var(--ink)">+ Buat Akun Pengguna Baru (Create)</summary>
    <form method="POST" action="{{ route('admin.users.store') }}" class="stack" style="margin-top:14px">
      @csrf
      <div class="grid-2">
        <label class="fld">Nama Lengkap <input type="text" name="name" required></label>
        <label class="fld">Email <input type="email" name="email" required></label>
        <label class="fld">Peran (Role)
          <select name="role" required>
            <option value="organizer">Penyelenggara</option>
            <option value="cafe_owner">Pemilik / Pengelola Cafe</option>
            <option value="admin">Admin Platform</option>
          </select>
        </label>
        <label class="fld">Organisasi / Nama Cafe <input type="text" name="organization_name"></label>
        <label class="fld">No. Telepon <input type="text" name="phone"></label>
        <label class="fld">Kata Sandi <input type="password" name="password" required></label>
      </div>
      <button type="submit" class="btn sm" style="width:fit-content">Buat Akun</button>
    </form>
  </details>

  <div class="panel tw">
    <table>
      <thead><tr><th>Nama & Organisasi</th><th>Email</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @foreach($users as $u)
          <tr>
            <td>
              <b>{{ $u->name }}</b>
              @if($u->organization_name)<div class="mu">{{ $u->organization_name }}</div>@endif
              <div class="mu">{{ $u->phone ?? '-' }}</div>
            </td>
            <td>{{ $u->email }}</td>
            <td><span class="chip">{{ $u->roleLabel() }}</span></td>
            <td><span class="bd {{ $u->is_active ? 'ok' : 'bad' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td>
              <div class="stack" style="gap:8px">
                <div class="row">
                  @if($u->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                      @csrf
                      <button type="submit" class="btn sm {{ $u->is_active ? 'w' : 's' }}">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun ini?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn sm d">Hapus</button>
                    </form>
                  @endif
                </div>
                <details class="edit-box">
                  <summary>Edit Akun</summary>
                  <form method="POST" action="{{ route('admin.users.update', $u) }}" class="stack" style="margin-top:8px;min-width:260px">
                    @csrf @method('PUT')
                    <input type="text" name="name" value="{{ $u->name }}" required placeholder="Nama">
                    <input type="email" name="email" value="{{ $u->email }}" required placeholder="Email">
                    <select name="role">
                      <option value="organizer" @selected($u->role === 'organizer')>Penyelenggara</option>
                      <option value="cafe_owner" @selected($u->role === 'cafe_owner')>Pemilik Cafe</option>
                      <option value="admin" @selected($u->role === 'admin')>Admin</option>
                    </select>
                    <input type="text" name="organization_name" value="{{ $u->organization_name }}" placeholder="Organisasi/Cafe">
                    <input type="text" name="phone" value="{{ $u->phone }}" placeholder="Telepon">
                    <input type="password" name="password" placeholder="Password baru (opsional)">
                    <button type="submit" class="btn sm">Simpan</button>
                  </form>
                </details>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
