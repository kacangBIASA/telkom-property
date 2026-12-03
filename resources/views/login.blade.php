<!DOCTYPE html>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login — Telkom Property</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">@vite('resources/css/app.css')</head>
<body class="grid min-h-screen place-items-center bg-mist font-sans text-ink">
<form method="POST" action="/login" class="card w-[400px] space-y-4 !p-8">
    @csrf
    <div class="space-y-3 text-center">
        <img src="{{ asset('images/logo.png') }}" alt="Telkom Property" class="mx-auto h-14 w-14 object-contain">
        <div><p class="eyebrow">Panel Admin</p><h1 class="mt-1 text-xl font-bold">SPK Aset Idle</h1><p class="text-xs text-gray-500">Telkom Property · PT Graha Sarana Duta</p></div>
    </div>
    <x-field name="username" label="Username" />
    <x-field name="password" label="Password" type="password" />
    <button class="btn w-full">Masuk</button>
    <a href="{{ route('beranda') }}" class="block text-center text-xs text-gray-500 hover:text-tel">← Kembali ke beranda</a>
</form></body></html>
