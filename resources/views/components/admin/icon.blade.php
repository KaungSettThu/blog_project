@props(['name'])
<svg {{ $attributes->merge(['class' => 'size-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('grid') <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/> @break
        @case('plus') <path d="M12 5v14M5 12h14"/> @break
        @case('queue') <path d="M3 12h4l3-8 4 16 3-8h4"/> @break
        @case('arrow') <path d="M7 17 17 7M7 7h10v10"/> @break
        @case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
        @case('close') <path d="m6 6 12 12M6 18 18 6"/> @break
        @case('sun') <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2m-3-7 1.5-1.5M5.5 18.5 7 17m10 0 1.5 1.5M5.5 5.5 7 7"/> @break
        @case('moon') <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/> @break
        @case('chevron') <path d="m6 9 6 6 6-6"/> @break
        @case('logout') <path d="M9 5H4v14h5m5-14 7 7-7 7m-6-7h13"/> @break
        @case('edit') <path d="m15 5 4 4M4 20l4-1L20 7a2.8 2.8 0 0 0-4-4L4 15v5Z"/> @break
        @case('trash') <path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/> @break
        @case('file') <path d="M14 2H5v20h14V7l-5-5Zm0 0v6h5M8 13h8m-8 4h5"/> @break
        @case('folder') <path d="M3 7V4h6l3 3h9v13H3V7Z"/> @break
        @case('image') <rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8" cy="8" r="1.5"/><path d="m3 17 5-5 4 4 4-6 5 7"/> @break
        @case('check') <path d="m5 12 4 4L19 6"/> @break
    @endswitch
</svg>
