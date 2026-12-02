@extends('layouts.app')
@section('title', 'Admin CRUD Templat Proposal — CafeVenue')

@section('content')
<div class="stack" style="gap:20px">
  <div>
    <h1>CRUD Templat Proposal & Surat</h1>
    <p class="mu">Kelola templat dokumen yang dapat diunduh oleh penyelenggara acara.</p>
  </div>

  <div class="panel stack">
    <h3>Tambah Templat Baru</h3>
    <form method="POST" action="{{ route('admin.templates.store') }}" class="stack">
      @csrf
      <div class="grid-2">
        <label class="fld">Judul Templat <input type="text" name="title" required placeholder="Contoh: Templat Proposal Bazar Kampus"></label>
        <label class="fld">Kategori <input type="text" name="category" required value="Proposal"></label>
      </div>
      <label class="fld">Deskripsi Singkat <input type="text" name="description"></label>
      <label class="fld">Isi Dokumen Templat <textarea name="content" rows="5" required placeholder="Tulis kerangka surat / proposal..."></textarea></label>
      <button type="submit" class="btn sm" style="width:fit-content">+ Simpan Templat</button>
    </form>
  </div>

  @foreach($templates as $tpl)
    <div class="panel stack">
      <div class="between">
        <div>
          <span class="chip">{{ $tpl->category }}</span>
          <span class="bd {{ $tpl->is_active ? 'ok' : 'mute' }}">{{ $tpl->is_active ? 'Tampil' : 'Disembunyikan' }}</span>
          <h3 style="margin-top:6px">{{ $tpl->title }}</h3>
          @if($tpl->description)<p class="mu">{{ $tpl->description }}</p>@endif
        </div>
        <form method="POST" action="{{ route('admin.templates.destroy', $tpl) }}" onsubmit="return confirm('Hapus templat ini?')">
          @csrf @method('DELETE')
          <button type="submit" class="btn sm d">Hapus</button>
        </form>
      </div>
      <details class="edit-box">
        <summary>Edit Templat</summary>
        <form method="POST" action="{{ route('admin.templates.update', $tpl) }}" class="stack" style="margin-top:10px">
          @csrf @method('PUT')
          <div class="grid-2">
            <label class="fld">Judul <input type="text" name="title" value="{{ $tpl->title }}" required></label>
            <label class="fld">Kategori <input type="text" name="category" value="{{ $tpl->category }}" required></label>
          </div>
          <label class="fld">Deskripsi <input type="text" name="description" value="{{ $tpl->description }}"></label>
          <label class="fld">Isi Dokumen <textarea name="content" rows="5" required>{{ $tpl->content }}</textarea></label>
          <label class="row" style="font-size:13px"><input type="checkbox" name="is_active" value="1" @checked($tpl->is_active) style="width:auto"> Aktif untuk penyelenggara</label>
          <button type="submit" class="btn sm" style="width:fit-content">Simpan Perubahan</button>
        </form>
      </details>
    </div>
  @endforeach
</div>
@endsection
