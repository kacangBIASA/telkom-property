<x-publik :title="$aset->nama_aset">
    <div class="wrap space-y-3 py-8">
        <nav class="text-xs text-gray-500"><a href="{{ route('beranda') }}" class="hover:text-tel">Beranda</a> <span class="mx-1">/</span> <a href="{{ route('katalog') }}" class="hover:text-tel">Katalog Aset</a> <span class="mx-1">/</span> <span class="text-ink">{{ $aset->nama_aset }}</span></nav>

        <div class="grid grid-cols-5 gap-7">
            <div class="col-span-3 space-y-5">
                <div class="panel space-y-3 p-3">
                    <div class="relative h-[420px] overflow-hidden rounded-xl"><img src="{{ $aset->foto }}" class="h-full w-full object-cover" alt="{{ $aset->nama_aset }}">
                        <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-ink/70 px-3 py-1 text-xs font-medium text-white">{{ $aset->gambar->count() ?: 1 }} foto</span>
                    </div>
                    @if ($aset->gambar->isNotEmpty())
                        <div class="grid grid-cols-4 gap-3">@foreach ($aset->gambar->take(4) as $g)<img src="{{ asset($g->path) }}" class="h-24 w-full rounded-lg object-cover" alt="">@endforeach</div>
                    @endif
                </div>

                <div class="panel space-y-5 p-7">
                    <h2 class="flex items-center gap-2 text-lg font-semibold"><svg class="h-5 w-5 text-tel" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>Informasi Aset</h2>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach (['Luas tanah' => $aset->luas_tanah.' m²', 'Luas gedung' => $aset->luas_gedung.' m²', 'Ruang idle' => number_format($aset->luas_idle, 2, ',', '.').' m²', 'Lebar jalan' => $aset->lebar_jalan.' m', 'Jarak ke pusat kota' => $aset->jarak_pusat_kota, 'Status tanah' => $aset->status_tanah, 'Penggunaan saat ini' => $aset->penggunaan_saat_ini, 'Peruntukan' => $aset->peruntukan, 'Potensi pengembangan' => $aset->potensi_pengembangan, 'Properti sekitar' => $aset->properti_sekitar, 'Fasilitas' => $aset->fasilitas, 'Koordinat' => $aset->titik_koordinat] as $k => $v)
                            @if ($v)<div class="rounded-xl bg-blush p-3.5"><p class="text-xs text-gray-400">{{ $k }}</p><p class="mt-1 text-sm font-semibold">{{ $v }}</p></div>@endif
                        @endforeach
                    </div>
                    @if ($aset->alamat)<div><p class="text-xs text-gray-400">Alamat lengkap</p><p class="mt-1 text-sm font-medium">{{ $aset->alamat }}, {{ $aset->wilayah->nama_wilayah }}, Jawa Timur</p></div>@endif
                </div>
            </div>

            <div class="col-span-2 space-y-5 self-start">
                <div class="panel space-y-4 p-6">
                    <div class="flex items-center gap-2"><x-status :s="$aset->status_utilisasi" /><span class="badge bg-gray-100 text-gray-600">{{ ucfirst($aset->jenis) }}</span><span class="badge bg-gray-100 text-gray-600">{{ $aset->kode_aset }}</span></div>
                    <h1 class="text-2xl font-bold leading-snug">{{ $aset->nama_aset }}</h1>
                    <p class="flex items-center gap-1.5 text-sm text-gray-500"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.686-7-11a7 7 0 1 1 14 0c0 5.314-7 11-7 11z M12 12a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/></svg>{{ $aset->wilayah->nama_wilayah }} · {{ $aset->alamat }}</p>
                    <div class="rounded-xl bg-blush p-4">
                        <div class="mb-1.5 flex justify-between text-xs"><span class="text-gray-500">Utilisasi idle gedung</span><b class="text-tel">{{ number_format($aset->persen_idle, 1, ',', '.') }}%</b></div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-tel/15"><div class="h-full rounded-full bg-tel" style="width: {{ min(100, $aset->persen_idle) }}%"></div></div>
                        <p class="mt-2 text-xs text-gray-500">{{ number_format($aset->luas_idle, 2, ',', '.') }} m² ruang idle dari {{ $aset->jenis === 'gedung' ? $aset->luas_gedung : $aset->luas_tanah }} m² total</p>
                    </div>
                    <div class="flex gap-2"><a href="{{ route('katalog.pdf.aset', $aset) }}" class="btn flex-1">Export PDF</a><a href="{{ route('katalog') }}" class="btn-o">← Kembali ke Katalog</a></div>
                </div>

                @if ($hasil)
                    <div class="space-y-4 rounded-2xl bg-gradient-to-br from-tel to-tel-dark p-6 text-white shadow-lg">
                        <p class="text-xs font-semibold tracking-widest text-white/80">POSISI DALAM PERINGKAT</p>
                        <div class="flex items-end gap-2"><p class="text-5xl font-bold">#{{ $hasil->peringkat }}</p><p class="pb-1.5 text-sm text-white/85">dari {{ $p->jumlah_alternatif }} alternatif</p></div>
                        <div class="flex items-center justify-between rounded-lg bg-white/15 px-3.5 py-3 text-sm"><span class="text-white/90">Nilai preferensi (V)</span><b>{{ number_format($hasil->nilai_preferensi, 4, ',', '.') }}</b></div>
                        <a href="{{ route('prioritas') }}" class="block text-sm font-semibold hover:underline">{{ $p->judul }} · Lihat peringkat lengkap →</a>
                    </div>
                @endif

                @if ($kriteria->isNotEmpty())
                    <div class="panel space-y-3 p-6">
                        <h2 class="text-lg font-semibold">Nilai Kriteria</h2>
                        @foreach ($kriteria as $d)
                            @php $b = $bobot->firstWhere('kriteria_id', $d->kriteria_id); @endphp
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-tel/10 text-xs font-bold text-tel">{{ $d->kriteria->kode }}</span>
                                <div class="min-w-0 flex-1"><p class="truncate text-sm font-medium">{{ $d->kriteria->nama }}</p><p class="text-xs text-gray-400">Bobot {{ $b ? number_format($b->bobot, 4, ',', '.') : '—' }} · benefit</p></div>
                                <b class="text-sm">{{ number_format($d->nilai_awal, 2, ',', '.') }} {{ $d->kriteria->satuan }}</b>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @if ($lainnya->isNotEmpty())
            <section class="space-y-5 pt-6">
                <div class="flex items-end justify-between"><div><p class="eyebrow">Aset Lainnya</p><h2 class="text-xl font-bold">Aset idle lain di {{ $aset->wilayah->nama_wilayah }}</h2></div><a href="{{ route('katalog') }}" class="text-sm font-semibold text-tel hover:underline">Lihat semua katalog →</a></div>
                <div class="grid grid-cols-3 gap-5">
                    @foreach ($lainnya as $l)
                        <a href="{{ route('katalog.show', $l) }}" class="panel flex items-center gap-4 p-3.5 transition hover:-translate-y-0.5 hover:shadow-lg">
                            <img src="{{ $l->foto }}" class="h-20 w-20 shrink-0 rounded-xl object-cover" alt="">
                            <div class="min-w-0 space-y-1.5"><x-status :s="$l->status_utilisasi" /><p class="truncate text-sm font-semibold">{{ $l->nama_aset }}</p><p class="text-xs text-gray-400">{{ $l->kode_aset }} · idle {{ number_format($l->luas_idle, 2, ',', '.') }} m² · jalan {{ $l->lebar_jalan + 0 }} m</p></div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-publik>
