<x-app title="Data Aset">
    <div class="card space-y-4">
        <div class="flex items-end justify-between">
            <form class="flex gap-3">
                <select name="jenis" class="inp"><option value="">Semua jenis</option>@foreach (['gedung', 'lahan'] as $j)<option @selected(request('jenis') === $j)>{{ $j }}</option>@endforeach</select>
                <select name="status" class="inp"><option value="">Semua status</option>@foreach (['kosong', 'sebagian', 'terpakai'] as $j)<option @selected(request('status') === $j)>{{ $j }}</option>@endforeach</select>
                <select name="wilayah_id" class="inp"><option value="">Semua wilayah</option>@foreach ($wilayah as $w)<option value="{{ $w->id }}" @selected(request('wilayah_id') == $w->id)>{{ $w->nama_wilayah }}</option>@endforeach</select>
                <button class="btn-o">Filter</button>
            </form>
            <a href="{{ route('aset.create') }}" class="btn">Tambah Aset</a>
        </div>
        <table class="tbl">
            <tr><th>Kode</th><th>Nama</th><th>Wilayah</th><th>Jenis</th><th>Luas idle (m²)</th><th>Lebar jalan (m)</th><th>Status</th><th></th></tr>
            @forelse ($items as $a)
            <tr><td>{{ $a->kode_aset }}</td><td><a class="hover:underline" href="{{ route('aset.show', $a) }}">{{ $a->nama_aset }}</a></td><td>{{ $a->wilayah->nama_wilayah }}</td><td>{{ ucfirst($a->jenis) }}</td>
                <td>{{ number_format($a->luas_idle, 2, ',', '.') }}</td><td>{{ $a->lebar_jalan + 0 }}</td><td><x-status :s="$a->status_utilisasi" /></td>
                <td class="whitespace-nowrap"><a href="{{ route('aset.edit', $a) }}" class="btn-o">Ubah</a>
                    <form method="POST" action="{{ route('aset.destroy', $a) }}" class="inline" onsubmit="return confirm('Hapus aset?')">@csrf @method('DELETE')<button class="btn-o text-tel">Hapus</button></form></td></tr>
            @empty <tr><td colspan="8" class="text-center text-gray-500">Tidak ada aset.</td></tr> @endforelse
        </table>
    </div>
</x-app>
