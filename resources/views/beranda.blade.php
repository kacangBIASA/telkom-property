<x-publik title="Beranda">
    <section class="relative overflow-hidden bg-ink px-6 pb-24 pt-20 text-white bg-cover bg-center" style="background-image: linear-gradient(90deg, rgba(34,36,44,.94), rgba(34,36,44,.8) 55%, rgba(34,36,44,.45)), url('{{ asset('images/hero.png') }}')">
        <div class="wrap grid grid-cols-5 gap-10">
            <div class="col-span-3 space-y-5">
                <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-wider text-white/90"><span class="h-2 w-2 rounded-full bg-tel"></span>ASET &amp; PROPERTI · JAWA TIMUR BAGIAN TIMUR</p>
                <h1 class="text-5xl font-bold leading-tight">Aset Properti Idle Telkom Siap Dimanfaatkan</h1>
                <p class="max-w-lg text-base leading-relaxed text-white/80">Telusuri katalog gedung dan lahan idle di wilayah Jember beserta peringkat prioritas pemanfaatannya, dihitung secara objektif dengan metode Entropy dan SAW.</p>
                <div class="flex gap-3 pt-1">
                    <a href="{{ route('katalog') }}" class="btn px-6 py-3 text-[15px]">Lihat Katalog Aset</a>
                    <a href="{{ route('prioritas') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/50 bg-white/5 px-6 py-3 text-[15px] font-semibold transition hover:bg-white/10">Peringkat Prioritas</a>
                </div>
                <div class="flex gap-6 pt-2 text-xs font-medium text-white/70">
                    <span>✓ {{ $idle }} aset idle terdata</span><span>✓ Bobot objektif Entropy</span>
                    @if ($p)<span>✓ Diperbarui {{ $p->created_at->format('d/m/Y') }}</span>@endif
                </div>
            </div>
            <div class="col-span-2 self-start rounded-2xl bg-white p-6 text-ink shadow-xl">
                <div class="mb-4 flex items-center justify-between">
                    <div><p class="font-semibold">Prioritas teratas</p><p class="text-xs text-gray-400">Hasil perhitungan {{ $p?->judul ?? '—' }}</p></div>
                    <span class="badge bg-tel/10 text-tel">Terbaru</span>
                </div>
                <div class="space-y-2">
                    @forelse ($top as $h)
                        <a href="{{ route('katalog.show', $h->aset_id) }}" class="flex items-center gap-3 rounded-xl p-3 transition hover:bg-blush {{ $loop->first ? 'bg-blush' : '' }}">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-sm font-bold text-white {{ $loop->first ? 'bg-tel' : 'bg-ink' }}">{{ $h->peringkat }}</span>
                            <div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold">{{ $h->aset->nama_aset }}</p><p class="text-xs text-gray-400">{{ number_format($h->aset->luas_idle, 2, ',', '.') }} m² idle</p></div>
                            <div class="text-right"><p class="text-[10px] text-gray-400">Nilai V</p><p class="text-sm font-bold {{ $loop->first ? 'text-tel' : 'text-ink' }}">{{ number_format($h->nilai_preferensi, 4, ',', '.') }}</p></div>
                        </a>
                    @empty <p class="py-6 text-center text-sm text-gray-400">Belum ada hasil perhitungan.</p> @endforelse
                </div>
                <a href="{{ route('prioritas') }}" class="mt-3 inline-block text-sm font-semibold text-tel hover:underline">Lihat peringkat lengkap →</a>
            </div>
        </div>
    </section>

    <div class="wrap -mt-10 space-y-16 pb-16">
        <div class="relative z-10 grid grid-cols-4 gap-5">
            @foreach ([['M12 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 10h.01M15 10h.01', $idle, 'Aset idle tercatat'], ['M10 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M6 21v-2a4 4 0 0 1 4-4h0 M18 21v-2a4 4 0 0 0-3-3.87', $kosong, 'Aset kosong total'], ['M9 11l3 3L22 4 M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11', $sebagian, 'Aset terpakai sebagian'], ['M17.657 16.657L13.414 20.9a2 2 0 0 1-2.828 0l-4.243-4.243a8 8 0 1 1 11.314 0z M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0z', number_format($luasIdle, 0, ',', '.').' m²', 'Total ruang idle']] as [$icon, $v, $l])
                <div class="panel flex items-center gap-4 p-5">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-tel/10"><svg class="h-6 w-6 text-tel" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg></span>
                    <div><p class="text-2xl font-bold">{{ $v }}</p><p class="text-sm text-gray-500">{{ $l }}</p></div>
                </div>
            @endforeach
        </div>

        @if ($top->isNotEmpty())
        <section class="space-y-6">
            <div class="flex items-end justify-between">
                <div><p class="eyebrow">Prioritas</p><h2 class="text-2xl font-bold">Aset dengan prioritas tertinggi</h2><p class="mt-1 text-sm text-gray-500">Tiga aset idle dengan nilai preferensi tertinggi pada perhitungan terbaru.</p></div>
                <a href="{{ route('prioritas') }}" class="text-sm font-semibold text-tel hover:underline">Lihat semua peringkat →</a>
            </div>
            <div class="grid grid-cols-3 gap-6">
                @foreach ($top as $h)
                    <a href="{{ route('katalog.show', $h->aset_id) }}" class="group panel overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="relative h-48"><img src="{{ $h->aset->foto }}" class="h-full w-full object-cover" alt="{{ $h->aset->nama_aset }}">
                            <span class="absolute left-3 top-3 rounded-full px-3 py-1 text-xs font-semibold text-white {{ $loop->first ? 'bg-tel' : 'bg-ink' }}">Peringkat #{{ $h->peringkat }}</span>
                            <span class="absolute right-3 top-3"><x-status :s="$h->aset->status_utilisasi" /></span>
                        </div>
                        <div class="space-y-3 p-5">
                            <p class="font-semibold leading-snug group-hover:text-tel">{{ $h->aset->nama_aset }}</p>
                            <p class="flex items-center gap-1.5 text-xs text-gray-500"><svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.686-7-11a7 7 0 1 1 14 0c0 5.314-7 11-7 11z M12 12a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/></svg>{{ $h->aset->wilayah->nama_wilayah }}</p>
                            <div class="grid grid-cols-3 gap-2 border-t border-line pt-3 text-xs">
                                <div><p class="text-gray-400">Nilai V</p><p class="font-semibold text-tel">{{ number_format($h->nilai_preferensi, 4, ',', '.') }}</p></div>
                                <div><p class="text-gray-400">Ruang idle</p><p class="font-semibold">{{ number_format($h->aset->luas_idle, 2, ',', '.') }} m²</p></div>
                                <div><p class="text-gray-400">Lebar jalan</p><p class="font-semibold">{{ $h->aset->lebar_jalan + 0 }} m</p></div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

        <section class="panel grid grid-cols-5 gap-10 p-10">
            <div class="col-span-3 space-y-6">
                <div><p class="eyebrow">Metode</p><h2 class="text-2xl font-bold">Bagaimana peringkat dihitung</h2><p class="mt-1 text-sm text-gray-500">Peringkat disusun otomatis dari data aset, tanpa penilaian subjektif, sehingga hasilnya dapat ditelusuri dan diulang.</p></div>
                <div class="space-y-5 text-sm">
                    @foreach ([['1', 'Data aset idle', 'Aset berstatus kosong atau terpakai sebagian menjadi alternatif. Nilainya diambil dari luas ruang idle (C1) dan lebar jalan (C2).'], ['2', 'Bobot Entropy', 'Bobot tiap kriteria dihitung dari sebaran data: kriteria yang nilainya paling bervariasi mendapat bobot terbesar.'], ['3', 'Peringkat SAW', 'Nilai dinormalisasi, dikalikan bobot, lalu dijumlahkan menjadi nilai preferensi V dan diurutkan dari yang tertinggi.']] as [$n, $j, $d])
                        <div class="flex gap-4"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-tel/10 text-base font-bold text-tel">{{ $n }}</span><div><p class="font-semibold">{{ $j }}</p><p class="mt-1 text-xs leading-relaxed text-gray-500">{{ $d }}</p></div></div>
                    @endforeach
                </div>
            </div>
            <div class="col-span-2 space-y-4 rounded-2xl border border-line bg-blush p-6">
                <div><p class="font-semibold">Bobot kriteria (Entropy)</p><p class="text-xs text-gray-400">Perhitungan {{ $p?->judul ?? '—' }} · {{ $p?->jumlah_alternatif }} alternatif</p></div>
                @foreach ($p?->bobot()->with('kriteria')->orderBy('kriteria_id')->get() ?? [] as $b)
                    <div class="space-y-1.5">
                        <div class="flex items-end justify-between text-sm"><div><p class="font-semibold">{{ $b->kriteria->kode }} · {{ $b->kriteria->nama }}</p><p class="text-xs text-gray-400">Benefit · {{ $b->kriteria->satuan }}</p></div><p class="text-lg font-bold text-tel">{{ number_format($b->bobot, 4, ',', '.') }}</p></div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-tel/15"><div class="h-full rounded-full bg-tel" style="width: {{ min(100, $b->bobot * 100) }}%"></div></div>
                    </div>
                @endforeach
                <p class="flex gap-2 rounded-lg bg-white p-3 text-xs leading-relaxed text-gray-500"><svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>Kedua kriteria bertipe benefit: semakin besar nilainya, semakin tinggi prioritas aset.</p>
            </div>
        </section>

        <section class="flex items-center gap-10 rounded-2xl bg-gradient-to-br from-tel to-tel-dark p-10 text-white">
            <div class="flex-1 space-y-2"><h2 class="text-2xl font-bold">Butuh daftar lengkap aset idle?</h2><p class="text-sm text-white/85">Telusuri seluruh katalog atau unduh dalam format PDF untuk bahan rapat dan pertimbangan.</p></div>
            <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-6 py-3 text-sm font-semibold text-tel shadow-sm transition hover:bg-gray-50">Buka Katalog</a>
            <a href="{{ route('katalog.pdf') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/60 px-6 py-3 text-sm font-semibold transition hover:bg-white/10">Unduh PDF</a>
        </section>
    </div>
</x-publik>
