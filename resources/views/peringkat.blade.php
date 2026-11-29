<x-app title="Peringkat Prioritas">
    @if (! $p)
        <div class="card text-sm text-gray-500">Belum ada perhitungan. Jalankan di menu Perhitungan.</div>
    @else
    <div class="card flex items-center justify-between">
        <form method="GET"><select name="id" class="inp" onchange="this.form.submit()">@foreach ($semua as $s)<option value="{{ $s->id }}" @selected($s->id === $p->id)>{{ $s->judul }} ({{ $s->created_at->format('d/m/Y') }})</option>@endforeach</select></form>
        <a class="btn" href="{{ route('perhitungan.pdf', $p) }}" target="_blank">Cetak PDF</a>
    </div>
    <div class="card"><canvas id="c" height="90"></canvas></div>
    <div class="card"><table class="tbl"><tr><th>Peringkat</th><th>Aset</th><th>Wilayah</th><th>Nilai V</th></tr>
        @foreach ($hasil as $h)<tr><td>{{ $h->peringkat }}</td><td>{{ $h->aset->nama_aset }}</td><td>{{ $h->aset->wilayah->nama_wilayah }}</td><td>{{ number_format($h->nilai_preferensi, 4, ',', '.') }}</td></tr>@endforeach</table></div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>new Chart(document.getElementById('c'), {type: 'bar', data: {labels: @json($hasil->pluck('aset.nama_aset')), datasets: [{label: 'Nilai V', data: @json($hasil->pluck('nilai_preferensi')->map(fn ($v) => round($v, 4))), backgroundColor: '#DB0612'}]}});</script>
    @endif
</x-app>
