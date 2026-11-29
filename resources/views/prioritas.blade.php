<x-publik title="Peringkat Prioritas">
    @if (! $p)
        <div class="wrap py-24"><div class="panel py-16 text-center text-sm text-gray-500">Belum ada hasil perhitungan.</div></div>
    @else
    <div class="bg-white/60">
        <div class="wrap space-y-5 py-11">
            <nav class="text-xs text-gray-500"><a href="{{ route('beranda') }}" class="hover:text-tel">Beranda</a> <span class="mx-1">/</span> <span class="text-ink">Peringkat Prioritas</span></nav>
            <div class="flex items-end justify-between gap-6">
                <div>
                    <p class="eyebrow">Prioritas</p>
                    <h1 class="mt-1 text-3xl font-bold">Peringkat Prioritas Pemanfaatan Aset Idle</h1>
                    <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-sm text-gray-500">
                        <span>{{ $p->judul }}</span><span>Dihitung {{ $p->created_at->format('d/m/Y') }}</span><span>{{ $p->jumlah_alternatif }} alternatif</span><span>Entropy + SAW</span>
                    </div>
                </div>
                <a href="{{ route('prioritas.pdf') }}" class="btn whitespace-nowrap">Export PDF</a>
            </div>
        </div>
    </div>

    <div class="wrap space-y-8 py-8">
        <div class="grid grid-cols-3 items-end gap-6">
            @foreach ($hasil->take(3) as $h)
                @php $first = $loop->first; @endphp
                <div class="order-{{ $first ? 2 : ($loop->index === 1 ? 1 : 3) }} space-y-3 rounded-2xl p-6 shadow-md {{ $first ? 'bg-gradient-to-br from-tel to-tel-dark py-8 text-white' : 'panel' }}">
                    <div class="flex items-center gap-3">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full text-lg font-bold text-white {{ $first ? 'bg-white/20' : ($loop->index === 1 ? 'bg-ink' : 'bg-gray-400') }}">{{ $h->peringkat }}</span>
                        <div class="min-w-0 flex-1"><p class="text-xs font-semibold {{ $first ? 'text-white/80' : 'text-tel' }}">{{ $first ? 'PRIORITAS UTAMA' : 'PERINGKAT '.$h->peringkat }}</p><p class="truncate text-xs {{ $first ? 'text-white/70' : 'text-gray-400' }}">{{ $h->aset->kode_aset }}</p></div>
                        @unless ($first)<x-status :s="$h->aset->status_utilisasi" />@endunless
                    </div>
                    <p class="line-clamp-2 font-bold leading-snug {{ $first ? 'text-xl' : 'text-lg' }}">{{ $h->aset->nama_aset }}</p>
                    <p class="flex items-end gap-1.5"><b class="{{ $first ? 'text-4xl' : 'text-3xl text-tel' }}">{{ number_format($h->nilai_preferensi, 4, ',', '.') }}</b><span class="pb-1 text-xs {{ $first ? 'text-white/80' : 'text-gray-400' }}">nilai V</span></p>
                    <div class="grid grid-cols-2 gap-2 rounded-xl p-3 text-xs {{ $first ? 'bg-white/15' : 'bg-blush' }}">
                        <div><p class="{{ $first ? 'text-white/75' : 'text-gray-400' }}">Ruang idle</p><p class="font-semibold">{{ number_format($h->aset->luas_idle, 2, ',', '.') }} m²</p></div>
                        <div><p class="{{ $first ? 'text-white/75' : 'text-gray-400' }}">Lebar jalan</p><p class="font-semibold">{{ $h->aset->lebar_jalan + 0 }} m</p></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-5 gap-6">
            <div class="panel col-span-3 space-y-4 p-7">
                <div><p class="font-semibold">Nilai preferensi (V)</p><p class="text-xs text-gray-400">Semakin panjang batang, semakin tinggi prioritas pemanfaatan</p></div>
                <div class="space-y-2.5">
                    @foreach ($hasil as $h)
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-56 shrink-0 truncate {{ $loop->index < 3 ? 'font-semibold' : 'text-gray-600' }}">{{ $h->peringkat }}. {{ $h->aset->nama_aset }}</span>
                            <div class="h-3 flex-1 overflow-hidden rounded-full bg-tel/10"><div class="h-full rounded-full {{ $loop->index < 3 ? 'bg-tel' : 'bg-tel/40' }}" style="width: {{ max(2, $h->nilai_preferensi * 100) }}%"></div></div>
                            <b class="w-16 shrink-0 text-right {{ $loop->index < 3 ? 'text-tel' : '' }}">{{ number_format($h->nilai_preferensi, 4, ',', '.') }}</b>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-span-2 space-y-4 rounded-2xl border border-line bg-blush p-7">
                <p class="font-semibold">Bobot kriteria (Entropy)</p>
                @foreach ($bobot as $b)
                    <div class="space-y-1.5">
                        <div class="flex items-end justify-between text-sm"><div><p class="font-semibold">{{ $b->kriteria->kode }} · {{ $b->kriteria->nama }}</p><p class="text-xs text-gray-400">Benefit · {{ $b->kriteria->satuan }}</p></div><p class="text-lg font-bold text-tel">{{ number_format($b->bobot, 4, ',', '.') }}</p></div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-tel/15"><div class="h-full rounded-full bg-tel" style="width: {{ min(100, $b->bobot * 100) }}%"></div></div>
                    </div>
                @endforeach
                <p class="flex gap-2 rounded-lg bg-white p-3 text-xs leading-relaxed text-gray-500"><svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>Peringkat adalah rekomendasi berdasarkan metode Entropy dan SAW, bukan keputusan akhir perusahaan.</p>
            </div>
        </div>

        <div class="panel overflow-hidden !p-0">
            <div class="border-b border-line p-6"><p class="font-semibold">Tabel peringkat lengkap</p><p class="text-xs text-gray-400">{{ $p->jumlah_alternatif }} alternatif · diurutkan dari nilai preferensi tertinggi</p></div>
            <table class="tbl"><tr><th class="w-24">Peringkat</th><th>Aset</th><th>Status</th><th class="text-right">Ruang idle</th><th class="text-right">Lebar jalan</th><th class="text-right">Nilai V</th><th></th></tr>
                @foreach ($hasil as $h)<tr class="{{ $loop->first ? 'bg-blush/60' : '' }}">
                    <td><span class="grid h-8 w-8 place-items-center rounded-full text-sm font-semibold {{ $h->peringkat <= 3 ? 'bg-tel text-white' : 'bg-gray-100 text-gray-600' }}">{{ $h->peringkat }}</span></td>
                    <td><a class="font-medium hover:text-tel" href="{{ route('katalog.show', $h->aset_id) }}">{{ $h->aset->nama_aset }}</a><p class="text-xs text-gray-400">{{ $h->aset->kode_aset }} · {{ $h->aset->wilayah->nama_wilayah }}</p></td>
                    <td><x-status :s="$h->aset->status_utilisasi" /></td>
                    <td class="text-right">{{ number_format($h->aset->luas_idle, 2, ',', '.') }} m²</td>
                    <td class="text-right">{{ $h->aset->lebar_jalan + 0 }} m</td>
                    <td class="text-right font-semibold {{ $h->peringkat <= 3 ? 'text-tel' : '' }}">{{ number_format($h->nilai_preferensi, 4, ',', '.') }}</td>
                    <td class="text-right"><a href="{{ route('katalog.show', $h->aset_id) }}" class="text-sm font-semibold text-tel hover:underline">Detail →</a></td>
                </tr>@endforeach</table>
        </div>
    </div>
    @endif
</x-publik>
