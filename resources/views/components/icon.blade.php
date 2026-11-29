@props(['name'])

<svg
    {{ $attributes->merge(['class' => 'w-5 h-5 shrink-0']) }}
    xmlns="http://www.w3.org/2000/svg"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.8"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
>

    @switch($name)

        @case('home')
            <path d="m3 10 9-7 9 7v11H3z"/>
            <path d="M9 21v-8h6v8"/>
            @break

        @case('category')
            <path d="M20 13 11 22 2 13V3h10l8 8z"/>
            <circle cx="7" cy="8" r="1"/>
            @break

        @case('package')
            <path d="m3 7 9-4 9 4v10l-9 4-9-4z"/>
            <path d="m3 7 9 4 9-4M12 11v10M7 5l10 4"/>
            @break

        @case('truck')
            <rect x="2" y="4" width="13" height="13" rx="1"/>
            <path d="M15 9h4l3 4v4h-7"/>
            <circle cx="6" cy="18" r="2"/>
            <circle cx="18" cy="18" r="2"/>
            @break

        @case('users')
            <circle cx="9" cy="7" r="4"/>
            <path d="M2 21v-3a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v3"/>
            <path d="M17 4a4 4 0 0 1 0 8m5 9v-3a6 6 0 0 0-4-5"/>
            @break

        @case('cart')
            <path d="M2 3h3l3 12h11l3-9H6"/>
            <circle cx="9" cy="20" r="1"/>
            <circle cx="19" cy="20" r="1"/>
            @break

        @case('card')
            <rect x="2" y="5" width="20" height="14" rx="2"/>
            <path d="M2 10h20M6 15h4"/>
            @break

        @case('plus')
            <path d="M12 5v14M5 12h14"/>
            @break

        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16"/>
            @break

        @case('close')
            <path d="m6 6 12 12M18 6 6 18"/>
            @break

        @case('panel-left')
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <path d="M9 3v18"/>
            @break

        @case('panel-top')
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <path d="M3 9h18"/>
            @break

        @case('chevron-down')
            <path d="m6 9 6 6 6-6"/>
            @break

        @case('user')
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
            @break

        @case('logout')
            <path d="M10 3H4v18h6M14 8l4 4-4 4M8 12h14"/>
            @break

        @case('settings')
            <circle cx="12" cy="12" r="3"/>
            <path d="M12 2v3m0 14v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2M5 19l2-2M17 7l2-2"/>
            <circle cx="12" cy="12" r="7"/>
            @break

        @case('bolt')
            <path d="m13 2-9 12h7l-1 8 10-12h-7z"/>
            @break

        @case('search')
            <circle cx="10" cy="10" r="6"/>
            <path d="m15 15 6 6"/>
            @break

        @case('edit')
            <path d="m14 5 5 5M4 20l5-1L21 7l-5-5L4 14z"/>
            @break

        @case('trash')
            <path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/>
            @break

        @case('eye')
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z"/>
            <circle cx="12" cy="12" r="3"/>
            @break

        @case('check')
            <path d="m5 12 4 4L19 6"/>
            @break

        @case('alert')
            <path d="M12 3 2 21h20zM12 9v4m0 4h.01"/>
            @break

        @case('barcode')
            <path d="M3 4v16M6 4v16M10 4v16M12 4v16M16 4v16M19 4v16M21 4v16"/>
            @break

        @case('chart')
            <path d="M3 3v18h18M8 16v-5m5 5V6m5 10v-8"/>
            @break

        @case('money')
            <rect x="2" y="5" width="20" height="14" rx="2"/>
            <circle cx="12" cy="12" r="3"/>
            <path d="M6 12h.01M18 12h.01"/>
            @break

        @case('dollar')
            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            @break

        @case('receipt')
            <path d="M4 3l4 2 4-2 4 2 4-2v18l-4-2-4 2-4-2-4 2z"/>
            <path d="M8 9h8M8 13h8M8 17h4"/>
            @break

        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path d="M16 3v4M8 3v4M3 10h18"/>
            @break

        @case('phone')
            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 18 18 0 0 1-7.9-2.8 18 18 0 0 1-5.5-5.5 18 18 0 0 1-2.8-8A2 2 0 0 1 5.6 3h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 2.1l-1.3 1.3a14 14 0 0 0 5.5 5.5l1.3-1.3a2 2 0 0 1 2.1-.6l2.3.5a2 2 0 0 1 1.6 1.7z"/>
            @break

        @case('mobile')
            <rect x="6" y="2" width="12" height="20" rx="2"/>
            <path d="M11 18h2"/>
            @break

        @case('mail')
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <path d="m2 6 10 7L22 6"/>
            @break

        @case('location')
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/>
            <circle cx="12" cy="10" r="3"/>
            @break

        @case('document')
            <path d="M14 2H5v20h14V7zM14 2v6h5"/>
            <path d="M8 12h8M8 16h8"/>
            @break

        @case('clipboard')
            <rect x="5" y="4" width="14" height="18" rx="2"/>
            <rect x="9" y="2" width="6" height="4" rx="1"/>
            <path d="M9 11h6M9 15h6M9 19h4"/>
            @break

        @case('image')
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <circle cx="8" cy="8" r="2"/>
            <path d="m3 17 5-5 4 4 4-5 5 6"/>
            @break

        @case('camera')
            <path d="M3 6h4l2-3h6l2 3h4v15H3z"/>
            <circle cx="12" cy="13" r="4"/>
            @break

        @case('building')
            <rect x="4" y="2" width="16" height="20" rx="1"/>
            <path d="M9 22v-5h6v5M8 6h2m4 0h2M8 10h2m4 0h2M8 14h2m4 0h2"/>
            @break

        @case('bank')
            <path d="m2 8 10-6 10 6zM4 22h16M6 10v9M10 10v9M14 10v9M18 10v9M2 19h20"/>
            @break

        @case('printer')
            <path d="M6 8V2h12v6M6 17H3V8h18v9h-3"/>
            <rect x="6" y="14" width="12" height="8"/>
            <path d="M17 11h1"/>
            @break

        @case('trend')
            <path d="m3 17 6-6 4 4 8-10M15 5h6v6"/>
            @break

        @case('lightbulb')
            <path d="M9 18h6M10 22h4M8 15a7 7 0 1 1 8 0l-1 3H9z"/>
            @break

        @case('ban')
            <circle cx="12" cy="12" r="9"/>
            <path d="m6 6 12 12"/>
            @break

        @case('check-circle')
            <circle cx="12" cy="12" r="9"/>
            <path d="m8 12 3 3 5-6"/>
            @break

        @case('identification')
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <circle cx="8" cy="10" r="2"/>
            <path d="M4 17a4 4 0 0 1 8 0M15 9h4M15 13h4M15 17h4"/>
            @break

        @case('briefcase')
            <rect x="3" y="7" width="18" height="14" rx="2"/>
            <path d="M8 7V3h8v4M3 13h18M10 13v3h4v-3"/>
            @break

        @case('hand')
            <path d="M8 13V5a2 2 0 0 1 4 0v6-7a2 2 0 0 1 4 0v7-5a2 2 0 0 1 4 0v9a7 7 0 0 1-7 7h-1a7 7 0 0 1-6-3l-4-6a2 2 0 0 1 3-2l3 2z"/>
            @break

        @default
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5m0-8h.01"/>

    @endswitch

</svg>