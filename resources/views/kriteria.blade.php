<x-app title="Kriteria">
    <div class="card">
        <table class="tbl">
            <tr><th>Kode</th><th>Nama</th><th>Satuan</th><th>Sumber nilai</th><th>Tipe</th><th></th></tr>
            @foreach ($items as $k)
            <tr><form method="POST" action="{{ route('kriteria.update', $k) }}">@csrf @method('PUT')
                <td>{{ $k->kode }}</td><td>{{ $k->nama }}</td><td>{{ $k->satuan }}</td>
                <td>Otomatis dari data aset</td>
                <td><select name="tipe" class="inp w-32">@foreach (['benefit', 'cost'] as $t)<option @selected($k->tipe === $t)>{{ $t }}</option>@endforeach</select></td>
                <td><button class="btn-o">Simpan</button></td></form></tr>
            @endforeach
        </table>
        <p class="mt-3 text-xs text-gray-500">C1 = luas ruang idle (space idle gedung / luas lahan idle). C2 = lebar jalan di depan aset.</p>
    </div>
</x-app>
