<x-main-layout title="Moderasi Kos">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <h1 class="text-2xl font-bold">Moderasi & Verifikasi Kos</h1>
        <form method="GET">
            <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm">
                <option value="">Semua Status</option>
                @foreach(['pending', 'approved', 'rejected'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="bg-white border rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr><th class="p-3">Kos</th><th class="p-3">Pemilik</th><th class="p-3">Kota</th><th class="p-3">Tipe</th><th class="p-3">Harga</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
            @forelse($kosts as $k)
                <tr>
                    <td class="p-3 font-medium"><a href="{{ route('kosts.show', $k) }}" class="text-indigo-600 hover:underline">{{ $k->name }}</a></td>
                    <td class="p-3">{{ $k->owner->name }}</td>
                    <td class="p-3">{{ $k->city }}</td>
                    <td class="p-3"><x-type-badge :type="$k->type" /></td>
                    <td class="p-3">Rp {{ number_format($k->price_per_month, 0, ',', '.') }}</td>
                    <td class="p-3"><x-status-badge :status="$k->status" /></td>
                    <td class="p-3 whitespace-nowrap">
                        @if($k->status !== 'approved')
                            <form method="POST" action="{{ route('admin.kosts.approve', $k) }}" class="inline">@csrf @method('PATCH')
                                <button class="px-3 py-1 rounded-lg bg-green-600 text-white text-xs hover:bg-green-700">Verifikasi / ACC</button></form>
                        @endif
                        @if($k->status !== 'rejected')
                            <form method="POST" action="{{ route('admin.kosts.reject', $k) }}" class="inline">@csrf @method('PATCH')
                                <button class="px-3 py-1 rounded-lg bg-yellow-500 text-white text-xs hover:bg-yellow-600">Tolak / Nonaktifkan</button></form>
                        @endif
                        <form method="POST" action="{{ route('admin.kosts.destroy', $k) }}" class="inline" onsubmit="return confirm('Hapus permanen kos ini?')">@csrf @method('DELETE')
                            <button class="px-3 py-1 rounded-lg bg-red-600 text-white text-xs hover:bg-red-700">Hapus Permanen</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-6 text-center text-gray-500">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $kosts->links() }}</div>
</x-main-layout>
