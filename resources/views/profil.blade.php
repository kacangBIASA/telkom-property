<x-app title="Profil Saya">
    <div class="grid grid-cols-2 gap-5">
        <form method="POST" action="{{ route('profil.update') }}" class="card space-y-3">@csrf @method('PUT')
            <h2 class="font-semibold">Data Profil</h2>
            <x-field name="name" label="Nama" :value="auth()->user()->name" />
            <x-field name="username" label="Username" :value="auth()->user()->username" />
            <button class="btn">Simpan</button>
        </form>
        <form method="POST" action="{{ route('profil.password') }}" class="card space-y-3">@csrf @method('PUT')
            <h2 class="font-semibold">Ubah Password</h2>
            <x-field name="password_lama" label="Password lama" type="password" />
            <x-field name="password" label="Password baru" type="password" />
            <x-field name="password_confirmation" label="Konfirmasi password baru" type="password" />
            <button class="btn">Ubah Password</button>
        </form>
    </div>
</x-app>
