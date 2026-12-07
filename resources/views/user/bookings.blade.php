<x-main-layout title="Pengajuan Saya">
    <h1 class="text-2xl font-bold mb-4">Riwayat Pengajuan Sewa</h1>

    <div class="bg-white border rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr><th class="p-3">Nama Kos</th><th class="p-3">Tanggal Masuk</th><th class="p-3">Durasi</th><th class="p-3">Total Bayar</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody class="divide-y">
            @forelse($bookings as $b)
                <tr>
                    <td class="p-3"><a href="{{ route('kosts.show', $b->kost) }}" class="text-indigo-600 hover:underline">{{ $b->kost->name }}</a></td>
                    <td class="p-3">{{ $b->start_date->format('d M Y') }}</td>
                    <td class="p-3">{{ $b->duration_months }} bulan</td>
                    <td class="p-3">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                    <td class="p-3"><x-status-badge :status="$b->status" /></td>
                    <td class="p-3">
                        @if($b->status === 'pending')
                            <form method="POST" action="{{ route('bookings.destroy', $b) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 rounded-lg bg-red-600 text-white text-xs hover:bg-red-700">Batalkan Pengajuan</button>
                            </form>
                        @elseif($b->status === 'approved' && $b->whatsappUrl())
                            <a href="{{ $b->whatsappUrl() }}" target="_blank" rel="noopener" class="inline-block px-3 py-1 rounded-lg bg-green-600 text-white text-xs hover:bg-green-700">Hubungi Pemilik via WhatsApp</a>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada pengajuan. <a href="{{ route('kosts.index') }}" class="text-indigo-600 underline">Cari kos</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $bookings->links() }}</div>
</x-main-layout>
