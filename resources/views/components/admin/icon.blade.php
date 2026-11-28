@props(['name' => 'file'])
@php
    // Small line-icon set (24px grid, stroke = currentColor).
    $paths = [
        'home' => 'M3 11l9-8 9 8M5 10v10h14V10',
        'chart' => 'M4 20V10M10 20V4M16 20v-7M22 20H2',
        'image' => 'M3 5h18v14H3zM3 16l5-5 4 4 3-3 6 6M9 9.5h.01',
        'shield' => 'M12 3l8 3v6c0 4.5-3.3 8-8 9-4.7-1-8-4.5-8-9V6zM8.5 12l2.5 2.5L16 9.5',
        'inbox' => 'M3 13l3-8h12l3 8v6H3zM3 13h5l1 3h6l1-3h5',
        'calendar' => 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4',
        'doc' => 'M6 3h9l4 4v14H6zM14 3v5h5M9 13h7M9 17h7',
        'mic' => 'M12 3a3 3 0 013 3v6a3 3 0 01-6 0V6a3 3 0 013-3zM5 11a7 7 0 0014 0M12 18v3',
        'trophy' => 'M8 4h8v6a4 4 0 01-8 0zM8 6H4v2a3 3 0 003 3M16 6h4v2a3 3 0 01-3 3M12 14v4M8 21h8',
        'pin' => 'M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11zM12 12a2.5 2.5 0 100-5 2.5 2.5 0 000 5z',
        'map' => 'M9 4L3 6v14l6-2 6 2 6-2V4l-6 2zM9 4v14M15 6v14',
        'building' => 'M5 21V4h9v17M14 9h5v12M8 8h3M8 12h3M8 16h3M3 21h18',
        'user' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21c0-4 3.5-7 8-7s8 3 8 7',
        'users' => 'M9 11a3.5 3.5 0 100-7 3.5 3.5 0 000 7zM2 20c0-3.5 3-6 7-6s7 2.5 7 6M17 5a3 3 0 010 6M22 20c0-2.5-1.5-4.4-4-5.3',
        'flag' => 'M5 21V4M5 4h12l-2 4 2 4H5',
        'mail' => 'M3 6h18v12H3zM3 7l9 7 9-7',
        'send' => 'M21 3L3 11l7 3 3 7zM10 14l11-11',
        'layers' => 'M12 3l9 5-9 5-9-5zM3 13l9 5 9-5',
        'list' => 'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01',
        'file' => 'M6 3h9l4 4v14H6zM14 3v5h5',
    ];
    $d = $paths[$name] ?? $paths['file'];
@endphp
<svg {{ $attributes->class('adm-ico') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $d }}"/></svg>
