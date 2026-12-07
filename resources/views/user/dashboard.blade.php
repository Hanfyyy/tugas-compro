<x-main-layout title="Dashboard Pelanggan">
    <h1 class="text-2xl font-bold mb-4">Halo, {{ $user->name }} 👋</h1>

    <div class="grid sm:grid-cols-3 gap-4 mb-8">
        <x-stat-card label="Pengajuan Aktif" :value="$activeCount" />
        <x-stat-card label="Menunggu Persetujuan" :value="$pendingCount" color="yellow" />
        <x-stat-card label="Disetujui" :value="$approvedCount" color="green" />
    </div>

    <div class="bg-white border rounded-xl p-6 max-w-xl">
        <h2 class="font-semibold mb-4">Data Diri</h2>
        <form method="POST" action="{{ route('user.profile.update') }}" class="space-y-3">
            @csrf @method('PATCH')
            <div>
                <label class="text-sm font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border-gray-300">
            </div>
            <div>
                <label class="text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border-gray-300">
            </div>
            <div>
                <label class="text-sm font-medium">Nomor WhatsApp / HP</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full rounded-lg border-gray-300">
            </div>
            <button class="px-5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Simpan</button>
            <a href="{{ route('profile.edit') }}" class="ml-2 text-sm text-gray-500 underline">Ganti kata sandi</a>
        </form>
    </div>
</x-main-layout>
