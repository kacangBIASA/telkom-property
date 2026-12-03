<x-app :title="$aset->exists ? 'Ubah Aset' : 'Tambah Aset'">
    <form method="POST" action="{{ $aset->exists ? route('aset.update', $aset) : route('aset.store') }}" class="card grid grid-cols-2 gap-4" enctype="multipart/form-data">
        @csrf @if ($aset->exists) @method('PUT') @endif
        <x-field name="kode_aset" label="Kode aset" :value="$aset->kode_aset" />
        <x-field name="nama_aset" label="Nama aset" :value="$aset->nama_aset" />
        <div><label class="mb-1 block text-sm font-medium">Wilayah</label>
            <select name="wilayah_id" class="inp"><option value="">Pilih…</option>@foreach ($wilayah as $w)<option value="{{ $w->id }}" @selected(old('wilayah_id', $aset->wilayah_id) == $w->id)>{{ $w->nama_wilayah }}</option>@endforeach</select>
            @error('wilayah_id')<p class="err">{{ $message }}</p>@enderror</div>
        <div><label class="mb-1 block text-sm font-medium">Jenis</label>
            <select name="jenis" class="inp">@foreach (['gedung', 'lahan'] as $j)<option @selected(old('jenis', $aset->jenis) === $j)>{{ $j }}</option>@endforeach</select>
            @error('jenis')<p class="err">{{ $message }}</p>@enderror</div>
        <x-field name="alamat" label="Alamat" :value="$aset->alamat" />
        <div><label class="mb-1 block text-sm font-medium">Status utilisasi</label>
            <select name="status_utilisasi" class="inp">@foreach (['kosong', 'sebagian', 'terpakai'] as $j)<option @selected(old('status_utilisasi', $aset->status_utilisasi) === $j)>{{ $j }}</option>@endforeach</select>
            @error('status_utilisasi')<p class="err">{{ $message }}</p>@enderror</div>
        <x-field name="luas_tanah" label="Luas tanah (m²)" step="any" type="number" :value="$aset->luas_tanah" />
        <x-field name="luas_gedung" label="Luas gedung (m²) — gedung" step="any" type="number" :value="$aset->luas_gedung" />
        <x-field name="space_idle_gedung" label="Space idle gedung (m²) — gedung" step="any" type="number" :value="$aset->space_idle_gedung" />
        <x-field name="luas_lahan_idle" label="Luas lahan idle (m²) — lahan" step="any" type="number" :value="$aset->luas_lahan_idle" />
        <x-field name="lebar_jalan" label="Lebar jalan (m) — C2 aksesibilitas" step="any" type="number" :value="$aset->lebar_jalan" />
        <x-field name="potensi_pengembangan" label="Potensi pengembangan" :value="$aset->potensi_pengembangan" />
        <x-field name="status_tanah" label="Status tanah" :value="$aset->status_tanah" />
        <x-field name="penggunaan_saat_ini" label="Penggunaan saat ini" :value="$aset->penggunaan_saat_ini" />
        <x-field name="peruntukan" label="Peruntukan" :value="$aset->peruntukan" />
        <x-field name="jarak_pusat_kota" label="Jarak ke pusat kota" :value="$aset->jarak_pusat_kota" />
        <x-field name="properti_sekitar" label="Properti sekitar" :value="$aset->properti_sekitar" />
        <x-field name="fasilitas" label="Fasilitas" :value="$aset->fasilitas" />
        <x-field name="bentuk_lahan" label="Bentuk lahan" :value="$aset->bentuk_lahan" />
        <x-field name="lebar_lahan" label="Lebar lahan" :value="$aset->lebar_lahan" />
        <x-field name="kedalaman_lahan" label="Kedalaman lahan" :value="$aset->kedalaman_lahan" />
        <x-field name="kondisi_lahan" label="Kondisi lahan" :value="$aset->kondisi_lahan" />
        <x-field name="titik_koordinat" label="Titik koordinat" :value="$aset->titik_koordinat" />
        <div class="col-span-2"><label class="mb-1 block text-sm font-medium">Foto aset (boleh lebih dari satu)</label>
            <input type="file" name="gambar[]" multiple accept="image/*" class="inp">
            @error('gambar.*')<p class="err">{{ $message }}</p>@enderror
            @if ($aset->exists && $aset->gambar->isNotEmpty())
                <div class="mt-3 grid grid-cols-5 gap-3">@foreach ($aset->gambar as $g)
                    <label class="text-xs"><img src="{{ asset($g->path) }}" class="h-20 w-full rounded-lg object-cover" alt=""><input type="checkbox" name="hapus_gambar[]" value="{{ $g->id }}"> Hapus</label>
                @endforeach</div>
            @endif
        </div>
        <div class="col-span-2"><label class="mb-1 block text-sm font-medium">Keterangan (internal)</label><textarea name="keterangan" rows="2" class="inp">{{ old('keterangan', $aset->keterangan) }}</textarea></div>
        <div class="col-span-2 flex gap-3"><button class="btn">Simpan</button><a href="{{ route('aset.index') }}" class="btn-o">Batal</a></div>
    </form>
</x-app>
