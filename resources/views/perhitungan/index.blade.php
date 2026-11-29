<x-app title="Perhitungan">
    <div class="grid grid-cols-3 gap-5">
        <div class="card space-y-3 self-start">
            <h2 class="font-semibold">Jalankan Perhitungan</h2>
            <form method="GET" class="flex gap-2" id="f">
                <select name="jenis" class="inp" onchange="f.submit()"><option value="">Semua jenis</option>@foreach (['gedung', 'lahan'] as $j)<option @selected(request('jenis') === $j)>{{ $j }}</option>@endforeach</select>
                <select name="wilayah_id" class="inp" onchange="f.submit()"><option value="">Semua wilayah</option>@foreach ($wilayah as $w)<option value="{{ $w->id }}" @selected(request('wilayah_id') == $w->id)>{{ $w->nama_wilayah }}</option>@endforeach</select>
            </form>
            <form method="POST" action="{{ route('perhitungan.store') }}" class="space-y-3">@csrf
                <input type="hidden" name="jenis" value="{{ request('jenis') }}"><input type="hidden" name="wilayah_id" value="{{ request('wilayah_id') }}">
                <x-field name="judul" label="Judul / periode" />
                <p class="text-sm">Alternatif: <b>{{ $alt->count() }}</b> aset</p>
                @if ($masalah)<p class="err">{{ $masalah }}</p>@endif
                @foreach ($belum as $a)<p class="err">Belum lengkap: {{ $a->nama_aset }}</p>@endforeach
                <button class="btn" @disabled($masalah)>Hitung</button>
            </form>
        </div>
        <div class="card col-span-2">
            <h2 class="mb-3 font-semibold">Riwayat</h2>
            <table class="tbl"><tr><th>Judul</th><th>Filter</th><th>Alt.</th><th>Waktu</th><th></th></tr>
                @forelse ($riwayat as $p)
                <tr><td>{{ $p->judul }}</td><td>{{ $p->filter_jenis ?: 'semua' }} / {{ $p->wilayah->nama_wilayah ?? 'semua' }}</td><td>{{ $p->jumlah_alternatif }}</td><td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td class="whitespace-nowrap"><a class="btn-o" href="{{ route('perhitungan.show', $p) }}">Detail</a>
                        <form method="POST" action="{{ route('perhitungan.destroy', $p) }}" class="inline" onsubmit="return confirm('Hapus riwayat?')">@csrf @method('DELETE')<button class="btn-o text-tel">Hapus</button></form></td></tr>
                @empty <tr><td colspan="5" class="text-center text-gray-500">Belum ada perhitungan.</td></tr> @endforelse
            </table>
        </div>
    </div>
</x-app>
