<x-app :title="$aset->nama_aset">
    <div class="card space-y-3">
        <div class="flex items-center gap-3"><x-status :s="$aset->status_utilisasi" /><span class="text-sm text-gray-500">{{ $aset->kode_aset }} · {{ ucfirst($aset->jenis) }} · {{ $aset->wilayah->nama_wilayah }}</span></div>
        <div class="h-3 w-full overflow-hidden rounded-full bg-gray-200"><div class="h-full bg-tel" style="width: {{ min(100, $aset->persen_idle) }}%"></div></div>
        <p class="text-sm">Idle {{ number_format($aset->luas_idle, 2, ',', '.') }} m² ({{ number_format($aset->persen_idle, 1, ',', '.') }}%)</p>
        <dl class="grid grid-cols-2 gap-x-6 gap-y-2 text-sm">
            @foreach (['Alamat' => $aset->alamat, 'Luas tanah' => $aset->luas_tanah.' m²', 'Luas gedung' => $aset->luas_gedung.' m²', 'Lebar jalan (C2)' => $aset->lebar_jalan.' m', 'Potensi pengembangan' => $aset->potensi_pengembangan, 'Keterangan' => $aset->keterangan] as $k => $v)
                <div><dt class="text-xs text-gray-500">{{ $k }}</dt><dd>{{ $v ?: '-' }}</dd></div>
            @endforeach
        </dl>
        <a href="{{ route('aset.index') }}" class="btn-o">Kembali</a>
    </div>
</x-app>
