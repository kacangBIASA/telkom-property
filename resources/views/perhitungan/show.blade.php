<x-app title="Detail Perhitungan">
    <div class="card">
        <div class="mb-4 flex items-center justify-between">
            <div><h2 class="font-semibold">{{ $p->judul }}</h2><p class="text-xs text-gray-500">{{ $p->created_at->format('d/m/Y H:i') }} · {{ $p->jumlah_alternatif }} alternatif</p></div>
            <div class="flex gap-2"><a class="btn" href="{{ route('perhitungan.pdf', $p) }}" target="_blank">Cetak PDF</a><a class="btn-o" href="{{ route('perhitungan.index') }}">Kembali</a></div>
        </div>
        @include('perhitungan._steps')
    </div>
</x-app>
