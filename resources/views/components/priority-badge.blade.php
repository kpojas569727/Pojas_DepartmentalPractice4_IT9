@props(['priority'])

@php
    $classes = match ($priority) {
        'Urgent' => 'bg-red-100 text-red-800',
        'Scheduled' => 'bg-yellow-100 text-yellow-800',
        default => 'bg-green-100 text-green-800',
    };
@endphp

<span class="px-2 py-1 rounded text-xs font-semibold {{ $classes }}">{{ $priority }}</span>