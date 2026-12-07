<x-main-layout title="Dashboard Admin">
    <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>
    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <x-stat-card label="Total Pelanggan" :value="$stats['pelanggan']" />
        <x-stat-card label="Total Pemilik Kos" :value="$stats['pemilik']" color="purple" />
        <x-stat-card label="Kos Terdaftar" :value="$stats['kos']" color="green" />
        <x-stat-card label="Menunggu Verifikasi" :value="$stats['kos_pending']" color="yellow" />
        <x-stat-card label="Total Transaksi" :value="$stats['transaksi']" color="red" />
    </div>
    <a href="{{ route('admin.kosts.index', ['status' => 'pending']) }}" class="inline-block mt-6 px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Verifikasi Kos Baru</a>
</x-main-layout>
