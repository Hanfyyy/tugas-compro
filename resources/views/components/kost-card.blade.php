@props(['kost'])
<div class="bg-white rounded-xl shadow-sm border overflow-hidden flex flex-col hover:shadow-md transition">
    @if($kost->image_url)
        <img src="{{ $kost->image_url }}" alt="{{ $kost->name }}" class="h-44 w-full object-cover">
    @else
        <div class="h-44 bg-gradient-to-br from-indigo-200 to-purple-200 flex items-center justify-center text-5xl">🏠</div>
    @endif
    <div class="p-4 flex flex-col flex-1 gap-2">
        <div class="flex items-center justify-between">
            <x-type-badge :type="$kost->type" />
            <span class="text-xs px-2 py-0.5 rounded-full {{ $kost->available_rooms <= 2 ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700' }}">
                Sisa {{ $kost->available_rooms }} kamar
            </span>
        </div>
        <h3 class="font-semibold text-lg leading-tight">{{ $kost->name }}</h3>
        <p class="text-sm text-gray-500">📍 {{ $kost->city }}</p>
        <p class="mt-auto text-indigo-600 font-bold">Rp {{ number_format($kost->price_per_month, 0, ',', '.') }}<span class="text-xs font-normal text-gray-500"> / bulan</span></p>
        <a href="{{ route('kosts.show', $kost) }}" class="text-center mt-1 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700">Lihat Detail</a>
    </div>
</div>
