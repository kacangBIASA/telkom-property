<x-publik title="Katalog Aset">
    <div class="bg-white/60">
        <div class="wrap space-y-5 py-11">
            <nav class="text-xs text-gray-500"><a href="{{ route('beranda') }}" class="hover:text-tel">Beranda</a> <span class="mx-1">/</span> <span class="text-ink">Katalog Aset</span></nav>
            <div class="flex items-end justify-between gap-6">
                <div><p class="eyebrow">Katalog</p><h1 class="mt-1 text-3xl font-bold">Katalog Aset Properti</h1><p class="mt-2 max-w-xl text-sm text-gray-500">Gedung dan lahan Telkom Property yang dapat dimanfaatkan, lengkap dengan luas ruang idle dan aksesibilitas jalan.</p></div>
                <a href="{{ route('katalog.pdf', request()->query()) }}" class="btn-o whitespace-nowrap !border-tel !text-tel">Export Semua (PDF)</a>
            </div>
        </div>
    </div>

    <div class="wrap space-y-6 py-8">
        <form class="panel grid grid-cols-12 gap-3 p-4">
            <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau alamat aset…" class="inp col-span-6">
            <select name="wilayah_id" class="inp col-span-3"><option value="">Semua daerah</option>@foreach ($wilayah as $w)<option value="{{ $w->id }}" @selected(request('wilayah_id') == $w->id)>{{ $w->nama_wilayah }}</option>@endforeach</select>
            <select name="jenis" class="inp col-span-2"><option value="">Semua jenis</option>@foreach (['gedung', 'lahan'] as $j)<option value="{{ $j }}" @selected(request('jenis') === $j)>{{ ucfirst($j) }}</option>@endforeach</select>
            <button class="btn col-span-1">Cari</button>
        </form>

        <div class="flex items-center gap-2">
            @php $status = request('status'); @endphp
                        @foreach ([['', 'Semua', $semua->count()], ['kosong', 'Kosong', $semua->where('status_utilisasi', 'kosong')->count()], ['sebagian', 'Sebagian', $semua->where('status_utilisasi', 'sebagian')->count()]] as [$v, $l, $n])
                <a href="{{ request()->fullUrlWithQuery(['status' => $v ?: null]) }}" class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-sm font-semibold transition {{ $status === $v || (!$status && !$v) ? 'bg-ink text-white' : 'border border-line bg-white text-ink hover:bg-blush' }}">
                    {{ $l }}<span class="rounded-full px-1.5 text-xs {{ $status === $v || (!$status && !$v) ? 'bg-white/20' : 'bg-blush text-gray-500' }}">{{ $n }}</span>
                </a>
            @endforeach
            <span class="ml-auto text-sm text-gray-500">Menampilkan {{ $items->count() }} aset</span>
        </div>

        <div class="grid grid-cols-3 gap-6">
            @forelse ($items as $a)
                <a href="{{ route('katalog.show', $a) }}" class="group overflow-hidden rounded-2xl border border-line bg-white shadow-[0_1px_3px_rgba(44,47,56,0.06)] transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative h-44"><img src="{{ $a->foto }}" class="h-full w-full object-cover" alt="{{ $a->nama_aset }}">
                        <div class="absolute left-3 top-3"><x-status :s="$a->status_utilisasi" /></div>
                        <span class="absolute right-3 top-3 rounded-full bg-white/90 px-2.5 py-0.5 text-xs font-medium">{{ ucfirst($a->jenis) }}</span>
                    </div>
                    <div class="space-y-2 p-5">
                        <p class="text-xs font-medium text-gray-400">{{ $a->kode_aset }}</p>
                        <h2 class="font-semibold leading-snug group-hover:text-tel">{{ $a->nama_aset }}</h2>
                        <p class="line-clamp-1 text-xs text-gray-500">{{ $a->wilayah->nama_wilayah }} · {{ $a->alamat }}</p>
                        <div class="flex items-center justify-between border-t border-line pt-3 text-xs"><span class="text-gray-500">Ruang idle</span><b class="text-sm">{{ number_format($a->luas_idle, 2, ',', '.') }} m²</b></div>
                        <div class="flex items-center justify-between text-xs"><span class="text-gray-500">Lebar jalan</span><b class="text-sm">{{ $a->lebar_jalan + 0 }} m</b></div>
                        <p class="pt-1 text-xs font-semibold text-tel">Lihat detail →</p>
                    </div>
                </a>
            @empty <p class="col-span-3 py-16 text-center text-sm text-gray-500">Tidak ada aset yang cocok dengan pencarian.</p> @endforelse
            @if ($items->isNotEmpty())
                <a href="{{ route('katalog.pdf', request()->query()) }}" class="flex flex-col justify-center gap-3 rounded-2xl bg-gradient-to-br from-tel to-tel-dark p-7 text-white transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-white/15"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M4 4h16v16H4z"/></svg></span>
                    <p class="text-lg font-bold">Butuh versi cetak?</p>
                    <p class="text-sm text-white/85">Unduh seluruh katalog aset idle beserta rinciannya dalam satu dokumen PDF.</p>
                    <span class="mt-1 inline-block w-fit rounded-lg bg-white px-4 py-2 text-sm font-semibold text-tel">Unduh Katalog PDF</span>
                </a>
            @endif
        </div>
    </div>
</x-publik>
