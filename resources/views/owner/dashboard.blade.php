<x-main-layout title="Dashboard Pemilik">
    <h1 class="text-2xl font-bold mb-4">Dashboard Pemilik Kos</h1>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card label="Total Kos Dimiliki" :value="$stats['total_kos']" />
        <x-stat-card label="Total Kamar Tersedia" :value="$stats['kamar_tersedia']" color="green" />
        <x-stat-card label="Pengajuan Pending" :value="$stats['pending']" color="yellow" />
        <x-stat-card label="Estimasi Pendapatan" :value="'Rp '.number_format($stats['pendapatan'], 0, ',', '.')" color="purple" />
    </div>
    <div class="mt-6 flex gap-3">
        <a href="{{ route('owner.kosts.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">+ Tambah Kos</a>
        <a href="{{ route('owner.bookings.index') }}" class="px-4 py-2 rounded-lg border hover:bg-gray-50">Lihat Pengajuan Masuk</a>
    </div>
</x-main-layout>
