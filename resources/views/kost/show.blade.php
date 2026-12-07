<x-main-layout :title="$kost->name">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            @if($kost->image_url)
                <img src="{{ $kost->image_url }}" alt="{{ $kost->name }}" class="w-full h-80 object-cover rounded-xl">
            @else
                <div class="h-80 rounded-xl bg-gradient-to-br from-indigo-200 to-purple-200 flex items-center justify-center text-7xl">🏠</div>
            @endif

            <div class="bg-white border rounded-xl p-5 space-y-3">
                <div class="flex items-center gap-2 flex-wrap">
                    <x-type-badge :type="$kost->type" />
                    @if($kost->status !== 'approved') <x-status-badge :status="$kost->status" /> @endif
                    <span class="text-sm text-gray-500">Sisa {{ $kost->available_rooms }} dari {{ $kost->total_rooms }} kamar</span>
                </div>
                <h1 class="text-2xl font-bold">{{ $kost->name }}</h1>
                <p class="text-gray-600">📍 {{ $kost->address }}, {{ $kost->city }}</p>
                <p class="text-gray-700 whitespace-pre-line">{{ $kost->description ?: 'Belum ada deskripsi.' }}</p>

                <div>
                    <h3 class="font-semibold mb-2">Fasilitas</h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse($kost->facilities ?? [] as $f)
                            <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-sm">✓ {{ $f }}</span>
                        @empty
                            <span class="text-sm text-gray-500">-</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white border rounded-xl p-5">
                <h3 class="font-semibold mb-1">Pemilik Kos</h3>
                <p>{{ $kost->owner->name }}</p>
                <p class="text-sm text-gray-500">{{ $kost->owner->phone ?: 'Kontak belum tersedia' }}</p>
            </div>
        </div>

        {{-- Form ajukan sewa --}}
        <aside>
            <div class="bg-white border rounded-xl p-5 sticky top-20"
                 x-data="{ duration: 1, price: {{ (float) $kost->price_per_month }},
                           get total() { return (this.price * (parseInt(this.duration) || 0)).toLocaleString('id-ID') } }">
                <p class="text-2xl font-bold text-indigo-600">Rp {{ number_format($kost->price_per_month, 0, ',', '.') }}<span class="text-sm font-normal text-gray-500"> / bulan</span></p>

                @if($kost->status !== 'approved' || $kost->available_rooms < 1)
                    <p class="mt-4 p-3 rounded-lg bg-gray-100 text-sm text-gray-600">Kos ini belum dapat disewa.</p>
                @elseif(auth()->guest())
                    <a href="{{ route('login') }}" class="mt-4 block text-center py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Masuk untuk Ajukan Sewa</a>
                    <p class="text-xs text-gray-500 mt-2 text-center">Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 underline">Daftar</a></p>
                @elseif(auth()->user()->isCustomer())
                    <form method="POST" action="{{ route('bookings.store', $kost) }}" class="mt-4 space-y-3">
                        @csrf
                        <div>
                            <label class="text-sm font-medium">Tanggal Mulai</label>
                            <input type="date" name="start_date" min="{{ now()->toDateString() }}" value="{{ old('start_date') }}" required class="w-full rounded-lg border-gray-300">
                        </div>
                        <div>
                            <label class="text-sm font-medium">Durasi (bulan)</label>
                            <input type="number" name="duration_months" x-model="duration" min="1" max="36" required class="w-full rounded-lg border-gray-300">
                        </div>
                        <div>
                            <label class="text-sm font-medium">Catatan (opsional)</label>
                            <textarea name="notes" rows="2" class="w-full rounded-lg border-gray-300">{{ old('notes') }}</textarea>
                        </div>
                        <div class="p-3 rounded-lg bg-indigo-50 flex justify-between text-sm">
                            <span>Total Biaya</span><span class="font-bold">Rp <span x-text="total"></span></span>
                        </div>
                        <button class="w-full py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">Ajukan Sewa</button>
                    </form>
                @else
                    <p class="mt-4 p-3 rounded-lg bg-gray-100 text-sm text-gray-600">Hanya akun Pelanggan yang dapat mengajukan sewa.</p>
                @endif
            </div>
        </aside>
    </div>
</x-main-layout>
