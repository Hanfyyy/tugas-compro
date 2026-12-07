@props(['status'])
@php
    $map = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'approved' => 'bg-green-100 text-green-800',
        'rejected' => 'bg-red-100 text-red-800',
    ];
@endphp
<span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $map[$status] ?? 'bg-gray-100' }}">{{ ucfirst($status) }}</span>
