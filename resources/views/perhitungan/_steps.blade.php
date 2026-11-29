@php $f = fn ($v, $n = 4) => number_format($v, $n, ',', '.'); @endphp
<h3 class="mb-2 font-semibold">1. Matriks Keputusan</h3>
<table class="tbl mb-5"><tr><th>Aset</th>@foreach ($bobot as $b)<th>{{ $b->kriteria->kode }} ({{ $b->tipe }})</th>@endforeach</tr>
    @foreach ($asetList as $a)<tr><td>{{ $a->nama_aset }}</td>@foreach ($detail[$a->id] as $d)<td>{{ $f($d->nilai_awal, 2) }}</td>@endforeach</tr>@endforeach</table>
<h3 class="mb-2 font-semibold">2. Normalisasi Entropy (p)</h3>
<table class="tbl mb-5"><tr><th>Aset</th>@foreach ($bobot as $b)<th>{{ $b->kriteria->kode }}</th>@endforeach</tr>
    @foreach ($asetList as $a)<tr><td>{{ $a->nama_aset }}</td>@foreach ($detail[$a->id] as $d)<td>{{ $f($d->nilai_normal_entropy) }}</td>@endforeach</tr>@endforeach</table>
<h3 class="mb-2 font-semibold">3. Entropy &amp; Bobot</h3>
<table class="tbl mb-5"><tr><th>Kriteria</th><th>Entropy (e)</th><th>Diversifikasi (d)</th><th>Bobot (w)</th></tr>
    @foreach ($bobot as $b)<tr><td>{{ $b->kriteria->kode }} {{ $b->kriteria->nama }}</td><td>{{ $f($b->entropy) }}</td><td>{{ $f($b->diversifikasi) }}</td><td><b>{{ $f($b->bobot) }}</b></td></tr>@endforeach</table>
@if ($bobot->contains(fn ($b) => $b->bobot == 0))<p class="mb-5 text-sm text-yellow-700">Peringatan: ada kriteria seragam di semua alternatif sehingga bobotnya 0.</p>@endif
<h3 class="mb-2 font-semibold">4. Normalisasi SAW (r)</h3>
<table class="tbl mb-5"><tr><th>Aset</th>@foreach ($bobot as $b)<th>{{ $b->kriteria->kode }}</th>@endforeach</tr>
    @foreach ($asetList as $a)<tr><td>{{ $a->nama_aset }}</td>@foreach ($detail[$a->id] as $d)<td>{{ $f($d->nilai_normal_saw) }}</td>@endforeach</tr>@endforeach</table>
<h3 class="mb-2 font-semibold">5. Nilai Preferensi &amp; Peringkat</h3>
<table class="tbl"><tr><th>Peringkat</th><th>Aset</th><th>Nilai V</th></tr>
    @foreach ($hasil as $h)<tr><td>{{ $h->peringkat }}</td><td>{{ $h->aset->nama_aset }}</td><td>{{ $f($h->nilai_preferensi) }}</td></tr>@endforeach</table>
