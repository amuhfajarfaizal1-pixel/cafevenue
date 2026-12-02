@extends('layouts.app')
@section('title', 'Kelola Cabang, Area & Menu — CafeVenue')

@section('content')
<div class="stack" style="gap:24px">
  <div class="between">
    <div>
      <h1>Cabang Cafe, Area Venue & Menu</h1>
      <p class="mu">Satu akun pengelola dapat mengelola beberapa cabang cafe. Perubahan harga, area, dan menu berlaku langsung tanpa persetujuan admin.</p>
    </div>
  </div>

  <details class="panel edit-box">
    <summary style="font-size:16px;color:var(--ink)">+ Daftarkan Cabang / Cafe Baru</summary>
    <form method="POST" action="{{ route('cafe.cafes.store') }}" enctype="multipart/form-data" class="stack" style="margin-top:14px">
      @csrf
      <div class="grid-2">
        <label class="fld">Nama Cafe <input type="text" name="name" required placeholder="Contoh: Kopi Pelataran"></label>
        <label class="fld">Nama Cabang (opsional) <input type="text" name="branch_name" placeholder="Cabang Pettarani"></label>
        <label class="fld">Kategori
          <select name="category_id">
            <option value="">-- Pilih --</option>
            @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
          </select>
        </label>
        <label class="fld">Kecamatan / Lokasi <input type="text" name="district" required placeholder="Tamalanrea"></label>
        <label class="fld">Alamat Lengkap <input type="text" name="address" required></label>
        <label class="fld">Jarak Kampus (km) <input type="number" step="0.1" min="0.1" name="distance_km" value="1.5" required></label>
        <label class="fld">No. Telepon / WA <input type="text" name="phone" required></label>
        <label class="fld">Jam Operasional <input type="text" name="operating_hours" value="09.00–22.00" required></label>
        <label class="fld">Nama Bank DP <input type="text" name="bank_name" required placeholder="BCA / BRI / Mandiri"></label>
        <label class="fld">No. Rekening DP <input type="text" name="bank_account_number" required></label>
        <label class="fld">Nama Pemilik Rekening <input type="text" name="bank_account_holder" required></label>
        <label class="fld">Foto Cafe (opsional) <input type="file" name="photo" accept="image/*"></label>
      </div>
      <label class="fld">Deskripsi Cafe <textarea name="description" rows="2"></textarea></label>
      <div class="grid-2">
        <label class="fld">Aturan Penggunaan Venue <textarea name="venue_rules" rows="2" placeholder="Contoh: Tidak boleh membawa makanan dari luar..."></textarea></label>
        <label class="fld">Kebijakan Pembatalan & Refund <textarea name="refund_policy" rows="2" placeholder="Contoh: Pembatalan H-7 refund 50% DP..."></textarea></label>
      </div>
      <button type="submit" class="btn" style="width:fit-content">Simpan & Ajukan Verifikasi Admin</button>
    </form>
  </details>

  @foreach($cafes as $cafe)
    @php([$vLabel, $vClass] = $cafe->verificationLabel())
    <div class="panel stack" style="gap:18px">
      <div class="between">
        <div>
          <div class="row">
            <h2>{{ $cafe->fullName() }}</h2>
            <span class="bd {{ $vClass }}">{{ $vLabel }}</span>
          </div>
          <p class="mu">{{ $cafe->address }} ({{ $cafe->district }}, {{ $cafe->distance_km }} km) • {{ $cafe->phone }} • Buka {{ $cafe->operating_hours }}</p>
          <p class="mu">Rekening DP: {{ $cafe->bank_name ?: '-' }} {{ $cafe->bank_account_number ?: '' }} a.n. {{ $cafe->bank_account_holder ?: '-' }}</p>
        </div>
        <div class="row">
          @if($cafe->photo_path)
            <img src="{{ route('media.cafe-photo', basename($cafe->photo_path)) }}" alt="Foto {{ $cafe->name }}" style="width:96px;height:64px;object-fit:cover;border-radius:14px;border:1px solid var(--ln)">
          @endif
          <a href="{{ route('cafes.show', $cafe) }}" target="_blank" class="btn sm s">Lihat Halaman Publik ↗</a>
        </div>
      </div>

      <details class="edit-box">
        <summary>Edit Profil, Rekening & Kebijakan Cafe</summary>
        <form method="POST" action="{{ route('cafe.cafes.update', $cafe) }}" enctype="multipart/form-data" class="stack" style="margin-top:12px">
          @csrf @method('PUT')
          <div class="grid-2">
            <label class="fld">Nama Cafe <input type="text" name="name" value="{{ $cafe->name }}" required></label>
            <label class="fld">Cabang <input type="text" name="branch_name" value="{{ $cafe->branch_name }}"></label>
            <label class="fld">Kecamatan <input type="text" name="district" value="{{ $cafe->district }}" required></label>
            <label class="fld">Alamat <input type="text" name="address" value="{{ $cafe->address }}" required></label>
            <label class="fld">Jarak (km) <input type="number" step="0.1" name="distance_km" value="{{ $cafe->distance_km }}" required></label>
            <label class="fld">Telepon <input type="text" name="phone" value="{{ $cafe->phone }}" required></label>
            <label class="fld">Jam Operasional <input type="text" name="operating_hours" value="{{ $cafe->operating_hours }}" required></label>
            <label class="fld">Bank DP <input type="text" name="bank_name" value="{{ $cafe->bank_name }}"></label>
            <label class="fld">No. Rekening <input type="text" name="bank_account_number" value="{{ $cafe->bank_account_number }}"></label>
            <label class="fld">Atas Nama <input type="text" name="bank_account_holder" value="{{ $cafe->bank_account_holder }}"></label>
          </div>
          <label class="fld">Aturan Venue <textarea name="venue_rules" rows="2">{{ $cafe->venue_rules }}</textarea></label>
          <label class="fld">Kebijakan Refund <textarea name="refund_policy" rows="2">{{ $cafe->refund_policy }}</textarea></label>
          <label class="fld">Ganti Foto Cafe <input type="file" name="photo" accept="image/*"></label>
          <button type="submit" class="btn sm" style="width:fit-content">Simpan Perubahan Profil</button>
        </form>
      </details>

      <!-- AREA VENUE -->
      <div class="stack" style="border-top:1px solid var(--ln);padding-top:14px">
        <div class="between">
          <h3>Area Venue ({{ $cafe->areas->count() }})</h3>
        </div>
        @foreach($cafe->areas as $area)
          <div class="panel" style="background:var(--bg)">
            <div class="between">
              @if($area->photo_path)
                <img src="{{ route('media.cafe-photo', basename($area->photo_path)) }}" alt="Foto {{ $area->name }}" style="width:88px;height:64px;object-fit:cover;border-radius:14px;border:1px solid var(--ln)">
              @endif
              <div style="flex:1;min-width:200px">
                <b>{{ $area->name }}</b>
                @if($area->areaType)<span class="chip">{{ $area->areaType->name }}</span>@endif
                <span class="bd {{ $area->is_active ? 'ok' : 'mute' }}">{{ $area->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                <div class="mu">Kapasitas {{ $area->capacity }} org • Harga Rp{{ number_format($area->base_price, 0, ',', '.') }} ({{ $area->cooperation_label }}) • DP {{ $area->dp_percentage }}% ({{ $area->dp_deadline_hours }} jam)</div>
                <div class="chips" style="margin-top:6px">
                  @foreach($area->facilities ?? [] as $f)<span class="chip">{{ $f }}</span>@endforeach
                </div>
              </div>
              <form method="POST" action="{{ route('cafe.areas.delete', $area) }}" onsubmit="return confirm('Hapus area ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn sm d">Hapus</button>
              </form>
            </div>
            <details class="edit-box" style="margin-top:8px">
              <summary>Edit Harga, Kapasitas & Fasilitas Area</summary>
              <form method="POST" action="{{ route('cafe.areas.update', $area) }}" enctype="multipart/form-data" class="stack" style="margin-top:10px">
                @csrf @method('PUT')
                <div class="grid-2">
                  <label class="fld">Nama Area <input type="text" name="name" value="{{ $area->name }}" required></label>
                  <label class="fld">Tipe Area
                    <select name="area_type_id">
                      @foreach($areaTypes as $t)<option value="{{ $t->id }}" @selected($area->area_type_id == $t->id)>{{ $t->name }}</option>@endforeach
                    </select>
                  </label>
                  <label class="fld">Kapasitas <input type="number" name="capacity" value="{{ $area->capacity }}" required></label>
                  <label class="fld">Biaya Dasar (Rp) <input type="number" name="base_price" value="{{ $area->base_price }}" required></label>
                  <label class="fld">Skema Kerja Sama
                    <select name="cooperation_scheme">
                      <option value="sewa" @selected($area->cooperation_scheme === 'sewa')>Sewa</option>
                      <option value="bagi_hasil" @selected($area->cooperation_scheme === 'bagi_hasil')>Bagi Hasil</option>
                      <option value="sewa_bagi_hasil" @selected($area->cooperation_scheme === 'sewa_bagi_hasil')>Sewa + Bagi Hasil</option>
                      <option value="sewa_minimum_spend" @selected($area->cooperation_scheme === 'sewa_minimum_spend')>Sewa + Minimum Spend</option>
                    </select>
                  </label>
                  <label class="fld">Label Skema <input type="text" name="cooperation_label" value="{{ $area->cooperation_label }}" required></label>
                  <label class="fld">Minimum Spend (Rp) <input type="number" name="minimum_spend" value="{{ $area->minimum_spend }}"></label>
                  <label class="fld">Persen DP (%) <input type="number" name="dp_percentage" min="10" max="100" value="{{ $area->dp_percentage }}" required></label>
                  <label class="fld">Batas Bayar DP (Jam) <input type="number" name="dp_deadline_hours" min="6" max="168" value="{{ $area->dp_deadline_hours }}" required></label>
                  <label class="fld">Status Aktif
                    <select name="is_active">
                      <option value="1" @selected($area->is_active)>Aktif</option>
                      <option value="0" @selected(! $area->is_active)>Nonaktif</option>
                    </select>
                  </label>
                </div>
                <label class="fld">Foto Area (JPG/PNG/WEBP, maks. 4 MB) @if($area->photo_path)<span class="mu">— sudah ada, unggah baru untuk mengganti</span>@endif
                  <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                </label>
                <div class="row">
                  @foreach($facilities as $fac)
                    <label class="row" style="font-size:13px;gap:5px"><input type="checkbox" name="facilities[]" value="{{ $fac->name }}" style="width:auto" @checked(in_array($fac->name, $area->facilities ?? []))> {{ $fac->name }}</label>
                  @endforeach
                </div>
                <button type="submit" class="btn sm" style="width:fit-content">Simpan Perubahan Area</button>
              </form>
            </details>
          </div>
        @endforeach

        <details class="edit-box">
          <summary>+ Tambah Area Venue di {{ $cafe->name }}</summary>
          <form method="POST" action="{{ route('cafe.areas.store', $cafe) }}" enctype="multipart/form-data" class="stack" style="margin-top:10px">
            @csrf
            <div class="grid-2">
              <label class="fld">Nama Area <input type="text" name="name" required placeholder="Contoh: Rooftop Lantai 3"></label>
              <label class="fld">Tipe Area
                <select name="area_type_id">
                  @foreach($areaTypes as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach
                </select>
              </label>
              <label class="fld">Kapasitas (orang) <input type="number" name="capacity" value="60" required></label>
              <label class="fld">Harga Dasar (Rp) <input type="number" name="base_price" value="400000" required></label>
              <label class="fld">Skema
                <select name="cooperation_scheme">
                  <option value="sewa">Sewa</option>
                  <option value="bagi_hasil">Bagi Hasil</option>
                  <option value="sewa_bagi_hasil">Sewa + Bagi Hasil</option>
                  <option value="sewa_minimum_spend">Sewa + Minimum Spend</option>
                </select>
              </label>
              <label class="fld">Keterangan Biaya <input type="text" name="cooperation_label" value="Sewa tempat" required></label>
              <label class="fld">Minimum Spend (Rp) <input type="number" name="minimum_spend" value="0"></label>
              <label class="fld">DP (%) <input type="number" name="dp_percentage" value="30" required></label>
              <label class="fld">Tenggat DP (Jam) <input type="number" name="dp_deadline_hours" value="48" required></label>
              <label class="fld">Tema Ilustrasi
                <select name="illustration_kind">
                  <option value="0">Indoor Hangat</option>
                  <option value="1">Halaman / Outdoor Tenda</option>
                  <option value="2">Rooftop Senja</option>
                  <option value="3">Teras Kopi</option>
                </select>
              </label>
            </div>
            <label class="fld">Foto Area (opsional, JPG/PNG/WEBP maks. 4 MB)
              <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            </label>
            <div class="row">
              @foreach($facilities as $fac)
                <label class="row" style="font-size:13px;gap:5px"><input type="checkbox" name="facilities[]" value="{{ $fac->name }}" style="width:auto"> {{ $fac->name }}</label>
              @endforeach
            </div>
            <button type="submit" class="btn sm" style="width:fit-content">Tambah Area</button>
          </form>
        </details>
      </div>

      <!-- MENU & PAKET EVENT -->
      <div class="stack" style="border-top:1px solid var(--ln);padding-top:14px">
        <h3>Menu Makanan/Minuman & Paket Event ({{ $cafe->menus->count() }})</h3>
        @if($cafe->menus->isNotEmpty())
          <div class="tw">
            <table>
              <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr></thead>
              <tbody>
                @foreach($cafe->menus as $m)
                  <tr>
                    <td><b>{{ $m->name }}</b> @if($m->description)<span class="mu">— {{ $m->description }}</span>@endif</td>
                    <td>{{ $m->category }}</td>
                    <td>Rp{{ number_format($m->price, 0, ',', '.') }}</td>
                    <td>
                      <form method="POST" action="{{ route('cafe.menus.delete', $m) }}">
                        @csrf @method('DELETE')
                        <button class="btn sm d" type="submit">Hapus</button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
        <form method="POST" action="{{ route('cafe.menus.store', $cafe) }}" class="row">
          @csrf
          <input type="text" name="name" required placeholder="Nama menu / paket bazar" style="flex:2;min-width:160px">
          <select name="category" style="flex:1;min-width:120px">
            <option value="Paket Event">Paket Event</option>
            <option value="Minuman">Minuman</option>
            <option value="Makanan">Makanan</option>
            <option value="Snack Box">Snack Box</option>
          </select>
          <input type="number" name="price" required placeholder="Harga (Rp)" style="flex:1;min-width:110px">
          <input type="text" name="description" placeholder="Keterangan singkat" style="flex:2;min-width:150px">
          <button type="submit" class="btn sm">+ Tambah Menu</button>
        </form>
      </div>
    </div>
  @endforeach
</div>
@endsection
