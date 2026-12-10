@props(['name', 'size' => 20])
@php
    $paths = [
        'wave' => 'M2 8c3-4 6 4 10 0s7 4 10 0 M2 13c3-4 6 4 10 0s7 4 10 0 M2 18c3-4 6 4 10 0s7 4 10 0',
        'arrow' => 'M4 12h15m-6-6 6 6-6 6',
        'up-right' => 'M5 19 19 5M7 5h12v12',
        'pin' => 'M19 10c0 5-7 12-7 12S5 15 5 10a7 7 0 1 1 14 0ZM14 10a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z',
        'machine' => 'M4 3h16v18H4z M4 7h16 M7 5h1 M16 14a4 4 0 1 1-8 0 4 4 0 0 1 8 0z M8 14q2-2 4 0t4 0',
        'suit' => 'm8 3-6 4 3 5 3-2v11h8V10l3 2 3-5-6-4q-4 4-8 0z',
        'iron' => 'M3 17h18l-2-9H9m-6 9c1-4 4-6 9-6h7 M3 20h18 M17 8l-1-3h-5',
        'carpet' => 'm3 8 9-5 9 5-9 5z M3 12l9 5 9-5 M3 16l9 5 9-5',
        'shoes' => 'M3 16V9l4 2 4-2 3 4 7 2v4H3z M3 16h18',
        'fast' => 'M3 6h8 M2 11h6 M4 16h5 M12 19a8 8 0 1 0 0-16 M14 7v5l3 2',
        'grid' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'orders' => 'M5 3h14v18l-3-2-4 2-4-2-3 2z M8 8h8 M8 12h6',
        'truck' => 'M2 5h12v12H2z M14 9h4l4 4v4h-8 M8 18a2 2 0 1 1-4 0 2 2 0 0 1 4 0z M20 18a2 2 0 1 1-4 0 2 2 0 0 1 4 0z',
        'users' => 'M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0z M2 21v-2a8 8 0 0 1 16 0v2 M17 4q5 3 1 7 M19 14q3 2 3 6',
        'report' => 'M3 3v18h18 M7 17v-5 M12 17V7 M17 17v-8',
        'logout' => 'M10 3H4v18h6 M9 12h12m-5-5 5 5-5 5',
        'plus' => 'M12 4v16 M4 12h16',
        'moon' => 'M20 15A9 9 0 0 1 9 4a9 9 0 1 0 11 11z',
        'menu' => 'M3 6h18 M3 12h18 M3 18h18',
        'user' => 'M16 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0z M4 21a8 8 0 0 1 16 0',
        'print' => 'M7 8V3h10v5 M7 17H3V8h18v9h-4 M7 14h10v7H7z',
        'check' => 'm4 12 5 5L20 6',
        'clock' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z M12 6v6l4 2',
    ];
@endphp
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
    <path d="{{ $paths[$name] ?? $paths['machine'] }}" />
</svg>
