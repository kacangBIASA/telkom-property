<x-app title="Dashboard Utilisasi">
    <div class="grid grid-cols-2 gap-5 xl:grid-cols-4">
        @foreach ([
            ['Total aset', $totalAset, 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6'],
            ['Alternatif idle', $jumlahIdle, 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Luas idle', number_format($luasIdle, 2, ',', '.').' m²', 'M4 8V4h4M20 8V4h-4M4 16v4h4M20 16v4h-4'],
            ['% idle', number_format($persenIdle, 1, ',', '.').'%', 'M3 3v18h18M7 15l4-4 3 3 5-6'],
        ] as [$l, $v, $d])
            <div class="card flex items-center gap-4">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-tel/10 text-tel"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $d }}"/></svg></span>
                <div class="min-w-0"><p class="text-xs text-gray-500">{{ $l }}</p><p class="truncate text-2xl font-bold">{{ $v }}</p></div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-5 xl:grid-cols-5">
        <div class="card xl:col-span-3 space-y-4">
            <div><p class="font-semibold">% Idle per aset</p><p class="text-xs text-gray-400">Porsi ruang idle terhadap luas total, diurutkan dari terbesar</p></div>
            <div class="space-y-2.5">
                @foreach ($perAset as $a)
                    <div class="flex items-center gap-3 text-sm">
                        <span class="w-44 shrink-0 truncate text-gray-600 xl:w-56">{{ $a['nama'] }}</span>
                        <div class="h-3 flex-1 overflow-hidden rounded-full bg-tel/10"><div class="h-full rounded-full bg-tel" style="width: {{ max(2, min(100, $a['persen'])) }}%"></div></div>
                        <b class="w-14 shrink-0 text-right">{{ number_format($a['persen'], 1, ',', '.') }}%</b>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="card xl:col-span-2 space-y-3">
            <div class="flex items-end justify-between"><div><p class="eyebrow">Peringkat</p><p class="font-semibold">5 besar terbaru</p></div><a href="{{ route('peringkat') }}" class="text-sm font-semibold text-tel hover:underline">Lihat semua →</a></div>
            @forelse ($top as $h)
                <div class="flex items-center gap-3 rounded-xl {{ $loop->first ? 'bg-blush' : '' }} p-2.5">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-sm font-semibold {{ $h->peringkat <= 3 ? 'bg-tel text-white' : 'bg-gray-100 text-gray-600' }}">{{ $h->peringkat }}</span>
                    <span class="min-w-0 flex-1 truncate text-sm font-medium">{{ $h->aset->nama_aset }}</span>
                    <b class="text-sm {{ $h->peringkat <= 3 ? 'text-tel' : '' }}">{{ number_format($h->nilai_preferensi, 4, ',', '.') }}</b>
                </div>
            @empty <p class="text-sm text-gray-500">Belum ada perhitungan.</p> @endforelse
            @if ($terbaru)<p class="border-t border-line pt-3 text-xs text-gray-400">{{ $terbaru->judul }} · {{ $terbaru->created_at->format('d/m/Y') }}</p>@endif
        </div>
    </div>
</x-app>
