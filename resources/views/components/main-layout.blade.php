<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Kugost' }} - Kugost</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">
<nav x-data="{ open: false }" class="bg-white border-b sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">🏠 Kugost</a>

        <button @click="open = !open" class="md:hidden p-2" aria-label="Menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <div :class="open ? 'flex' : 'hidden'" class="md:flex absolute md:static top-16 left-0 right-0 bg-white md:bg-transparent border-b md:border-0 flex-col md:flex-row md:items-center gap-1 md:gap-5 p-4 md:p-0 text-sm font-medium">
            <a href="{{ route('kosts.index') }}" class="hover:text-indigo-600">Cari Kos</a>

            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                    <a href="{{ route('admin.kosts.index') }}" class="hover:text-indigo-600">Moderasi Kos</a>
                    <a href="{{ route('admin.users.index') }}" class="hover:text-indigo-600">Pengguna</a>
                    <a href="{{ route('admin.bookings.index') }}" class="hover:text-indigo-600">Transaksi</a>
                @elseif(auth()->user()->isOwner())
                    <a href="{{ route('owner.dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                    <a href="{{ route('owner.kosts.index') }}" class="hover:text-indigo-600">Kos Saya</a>
                    <a href="{{ route('owner.bookings.index') }}" class="hover:text-indigo-600">Pengajuan Masuk</a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="hover:text-indigo-600">Profil</a>
                    <a href="{{ route('user.bookings') }}" class="hover:text-indigo-600">Pengajuan Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 hover:underline">Keluar ({{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }})</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-lg border border-indigo-600 text-indigo-600 hover:bg-indigo-50">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6">
    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 text-sm">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 text-sm">
            <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{ $slot }}
</main>

<footer class="border-t bg-white text-center text-xs text-gray-500 py-4">&copy; {{ date('Y') }} Kugost - Sistem Informasi Manajemen Kos</footer>
</body>
</html>
