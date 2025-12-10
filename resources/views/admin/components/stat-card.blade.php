@props(['title', 'value', 'color' => 'blue'])

@php
$colors = [
    'blue' => 'bg-blue-100 text-blue-700',
    'yellow' => 'bg-yellow-100 text-yellow-700',
    'green' => 'bg-green-100 text-green-700',
    'red' => 'bg-red-100 text-red-700',
];
@endphp

<div class="p-6 bg-white border border-gray-200 rounded-xl flex items-center gap-4">
    <div class="p-3 rounded-lg {{ $colors[$color] }}">
        ●
    </div>
    <div>
        <p class="text-gray-600">{{ $title }}</p>
        <p class="text-2xl font-bold text-gray-900">{{ $value }}</p>
    </div>
</div>
