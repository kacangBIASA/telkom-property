<x-app title="Data Wilayah">
    <div class="grid grid-cols-3 gap-5">
        <div class="card col-span-2">
            <table class="tbl">
                <tr><th>Wilayah</th><th>Kabupaten</th><th>Aset</th><th></th></tr>
                @foreach ($items as $w)
                <tr>
                    <form method="POST" action="{{ route('wilayah.update', $w) }}">@csrf @method('PUT')
                        <td><input name="nama_wilayah" value="{{ $w->nama_wilayah }}" class="inp"></td>
                        <td><input name="kabupaten" value="{{ $w->kabupaten }}" class="inp"></td>
                        <td>{{ $w->aset_count }}</td>
                        <td class="whitespace-nowrap"><button class="btn-o">Simpan</button>
                    </form>
                    <form method="POST" action="{{ route('wilayah.destroy', $w) }}" class="inline" onsubmit="return confirm('Hapus wilayah?')">@csrf @method('DELETE')<button class="btn-o text-tel">Hapus</button></form></td>
                </tr>
                @endforeach
            </table>
        </div>
        <form method="POST" action="{{ route('wilayah.store') }}" class="card space-y-3 self-start">@csrf
            <h2 class="font-semibold">Tambah Wilayah</h2>
            <x-field name="nama_wilayah" label="Nama wilayah" />
            <x-field name="kabupaten" label="Kabupaten" />
            <button class="btn">Tambah</button>
        </form>
    </div>
</x-app>
