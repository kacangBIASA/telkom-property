<!DOCTYPE html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px}h1{color:#E30613;font-size:16px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:4px;text-align:left}th{background:#F4F6F9}</style></head><body>
<h1>Peringkat Prioritas Pemanfaatan Aset Idle</h1>
@if ($p)<p>{{ $p->judul }} — {{ $p->created_at->format('d/m/Y') }} — {{ $p->jumlah_alternatif }} alternatif</p>
<table><tr><th>Peringkat</th><th>Aset</th><th>Wilayah</th><th>Nilai V</th></tr>
@foreach ($hasil as $h)<tr><td>{{ $h->peringkat }}</td><td>{{ $h->aset->nama_aset }}</td><td>{{ $h->aset->wilayah->nama_wilayah }}</td><td>{{ number_format($h->nilai_preferensi, 4, ',', '.') }}</td></tr>@endforeach</table>
<p>Rekomendasi berdasarkan metode Entropy dan SAW, bukan keputusan akhir.</p>@else<p>Belum ada hasil perhitungan.</p>@endif
</body></html>
