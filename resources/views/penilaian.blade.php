<x-app title="Penilaian Alternatif">
    <div class="card">
        <table class="tbl">
            <tr><th>Kode</th><th>Aset</th>@foreach ($kriteria as $k)<th>{{ $k->kode }} {{ $k->nama }} ({{ $k->satuan }})</th>@endforeach<th>Kelengkapan</th></tr>
            @foreach ($items as $a)
            @php $ok = $a->luas_idle > 0 && $a->lebar_jalan > 0; @endphp
            <tr><td>{{ $a->kode_aset }}</td><td>{{ $a->nama_aset }}</td>
                <td>{{ number_format($a->luas_idle, 2, ',', '.') }}</td><td>{{ number_format($a->lebar_jalan, 2, ',', '.') }}</td>
                <td><span class="badge {{ $ok ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $ok ? 'Lengkap' : 'Belum' }}</span>
                    @unless($ok)<a class="ml-2 text-tel underline" href="{{ route('aset.edit', $a) }}">Lengkapi</a>@endunless</td></tr>
            @endforeach
        </table>
        <p class="mt-3 text-xs text-gray-500">Hanya aset berstatus kosong/sebagian. Nilai diubah lewat Data Aset.</p>
    </div>
</x-app>
