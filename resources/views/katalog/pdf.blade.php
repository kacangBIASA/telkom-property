<!DOCTYPE html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#2C2F38}h1{color:#E30613;font-size:18px}h2{margin:14px 0 4px;font-size:13px}
table{width:100%;border-collapse:collapse;margin-bottom:6px}td{border:1px solid #ccc;padding:4px}td:first-child{width:32%;background:#F4F6F9}.pb{page-break-after:always}</style></head><body>
<h1>Katalog Aset — Telkom Property</h1>
@foreach ($items as $a)
<h2>{{ $a->nama_aset }} ({{ $a->kode_aset }})</h2>
<table>
@foreach (['Wilayah' => $a->wilayah->nama_wilayah, 'Jenis' => ucfirst($a->jenis), 'Status' => ucfirst($a->status_utilisasi), 'Alamat' => $a->alamat, 'Luas tanah' => $a->luas_tanah.' m²', 'Luas gedung' => $a->luas_gedung.' m²', 'Luas idle' => number_format($a->luas_idle, 2, ',', '.').' m²', 'Lebar jalan' => $a->lebar_jalan.' m', 'Jarak ke pusat kota' => $a->jarak_pusat_kota, 'Status tanah' => $a->status_tanah, 'Penggunaan saat ini' => $a->penggunaan_saat_ini, 'Peruntukan' => $a->peruntukan, 'Potensi pengembangan' => $a->potensi_pengembangan] as $k => $v)
@if ($v)<tr><td>{{ $k }}</td><td>{{ $v }}</td></tr>@endif
@endforeach
</table>
@endforeach
</body></html>
