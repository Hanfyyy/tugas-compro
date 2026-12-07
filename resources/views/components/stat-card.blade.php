@props(['label', 'value', 'color' => 'indigo'])
@php
    $colors = [
        'indigo' => 'text-indigo-600', 'green' => 'text-green-600', 'yellow' => 'text-yellow-600',
        'purple' => 'text-purple-600', 'red' => 'text-red-600',
    ];
@endphp
<div class="bg-white rounded-xl border shadow-sm p-5">
    <p class="text-sm text-gray-500">{{ $label }}</p>
    <p class="mt-1 text-2xl font-bold {{ $colors[$color] ?? 'text-indigo-600' }}">{{ $value }}</p>
</div>
