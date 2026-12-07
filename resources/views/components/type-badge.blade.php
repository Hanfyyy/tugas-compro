@props(['type'])
@php
    $map = ['putra' => 'bg-blue-100 text-blue-800', 'putri' => 'bg-pink-100 text-pink-800', 'campur' => 'bg-purple-100 text-purple-800'];
@endphp
<span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $map[$type] ?? 'bg-gray-100' }}">{{ ucfirst($type) }}</span>
