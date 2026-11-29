<!DOCTYPE html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:4px;text-align:left}th{background:#eee}h3{margin:14px 0 4px}</style></head><body>
<h2>Laporan Peringkat Prioritas Pemanfaatan Aset Idle</h2>
<p>{{ $p->judul }} — {{ $p->created_at->format('d/m/Y H:i') }} — {{ $p->jumlah_alternatif }} alternatif</p>
@include('perhitungan._steps')
</body></html>
