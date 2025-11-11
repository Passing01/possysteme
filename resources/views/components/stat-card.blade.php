@props(['color' => 'blue', 'title', 'value'])

@php
    $colorText = [
        'blue' => 'text-blue-800',
        'green' => 'text-green-800',
        'purple' => 'text-purple-800',
    ][$color] ?? 'text-gray-800';

    $colorBg = [
        'blue' => 'bg-blue-50',
        'green' => 'bg-green-50',
        'purple' => 'bg-purple-50',
    ][$color] ?? 'bg-gray-50';

    $colorValue = str_replace('text-', 'text-', $colorText);
@endphp

<div class="{{ $colorBg }} p-4 rounded-lg shadow">
    <h3 class="text-sm font-medium {{ $colorText }}">{{ $title }}</h3>
    <p class="text-2xl font-bold {{ $colorValue }}">{{ $value }}</p>
</div>
