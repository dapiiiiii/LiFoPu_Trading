{{-- One milestone picture for the History prints and their pop-ups. $id: founded | machinery | petroleum | future.
     $sfx keeps gradient ids unique when the same picture appears twice on a page. --}}
@php $sky = 'ms-sky-'.$id.'-'.($sfx ?? 'a'); @endphp
<svg viewBox="0 0 200 150" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
    @switch($id)
        @case('founded')
            {{-- 2013: transport at dawn --}}
            <defs><linearGradient id="{{ $sky }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1b2350" /><stop offset=".62" stop-color="#d9733a" /><stop offset="1" stop-color="#f7b366" /></linearGradient></defs>
            <rect width="200" height="150" fill="url(#{{ $sky }})" />
            <circle cx="100" cy="98" r="18" fill="#ffe2b0" />
            <rect y="98" width="200" height="52" fill="#2a2622" />
            <polygon points="94,98 106,98 160,150 40,150" fill="#171513" />
            <path d="M100 104v6M100 116v9M100 132v13" stroke="#e2b54a" stroke-width="2" />
            <g transform="translate(122 84)">
                <rect width="44" height="15" rx="7.5" fill="#0d0c0b" />
                <rect y="6.5" width="44" height="2" fill="#d84500" />
                <path d="M45 3h9l5 6v6H45z" fill="#0d0c0b" />
                <circle cx="8" cy="16" r="3.2" fill="#0d0c0b" /><circle cx="17" cy="16" r="3.2" fill="#0d0c0b" /><circle cx="52" cy="16" r="3.2" fill="#0d0c0b" />
            </g>
            @break
        @case('machinery')
            {{-- Then: construction machinery rental, golden hour --}}
            <defs><linearGradient id="{{ $sky }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f8e7bf" /><stop offset="1" stop-color="#e4b45c" /></linearGradient></defs>
            <rect width="200" height="150" fill="url(#{{ $sky }})" />
            <circle cx="150" cy="46" r="14" fill="#fff4dc" />
            <path d="M0 104C40 84 70 92 104 98s70-18 96-8v60H0z" fill="#c69822" opacity=".55" />
            <rect y="118" width="200" height="32" fill="#7a5c0f" />
            <path d="M18 118l14-10h22l10 10z" fill="#a07a1c" />
            <g transform="translate(70 76)">
                <rect x="0" y="34" width="64" height="12" rx="6" fill="#171513" />
                <rect x="10" y="16" width="42" height="18" rx="2" fill="#d84500" />
                <rect x="38" y="4" width="16" height="16" rx="2" fill="#171513" />
                <rect x="41" y="7" width="9" height="7" fill="#f8e7bf" opacity=".85" />
                <path d="M14 20L-12 -2L-26 22" fill="none" stroke="#171513" stroke-width="6" stroke-linejoin="round" />
                <path d="M-32 18h14l-4 12h-8z" fill="#171513" />
            </g>
            @break
        @case('petroleum')
            {{-- 2023: petroleum retail, a forecourt at dusk --}}
            <defs><linearGradient id="{{ $sky }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2b1a12" /><stop offset=".7" stop-color="#b03a00" /><stop offset="1" stop-color="#f39a4a" /></linearGradient></defs>
            <rect width="200" height="150" fill="url(#{{ $sky }})" />
            <rect y="112" width="200" height="38" fill="#17110d" />
            <ellipse cx="100" cy="114" rx="80" ry="12" fill="#ffd6ad" opacity=".28" />
            <rect x="26" y="52" width="148" height="12" fill="#f6f1ea" />
            <rect x="26" y="61" width="148" height="3" fill="#d84500" />
            <rect x="42" y="64" width="5" height="48" fill="#f6f1ea" /><rect x="153" y="64" width="5" height="48" fill="#f6f1ea" />
            <g fill="#f6f1ea"><rect x="72" y="84" width="16" height="28" rx="2" /><rect x="112" y="84" width="16" height="28" rx="2" /></g>
            <g fill="#d84500"><rect x="75" y="88" width="10" height="6" /><rect x="115" y="88" width="10" height="6" /></g>
            <rect x="92" y="40" width="16" height="12" fill="#d84500" />
            @break
        @case('future')
            {{-- Future plans: integrated energy at sunrise, solar, a turbine and an EV charger beside the fuel --}}
            <defs><linearGradient id="{{ $sky }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff4e2" /><stop offset=".7" stop-color="#ffd59a" /><stop offset="1" stop-color="#f7a95c" /></linearGradient></defs>
            <rect width="200" height="150" fill="url(#{{ $sky }})" />
            <circle cx="64" cy="96" r="24" fill="#fff8ea" />
            <g stroke="#ffb862" stroke-width="2" stroke-linecap="round" opacity=".8">
                <path d="M64 62v-10M38 70l-7-7M90 70l7-7M30 96H20M98 96h10" />
            </g>
            <path d="M0 102C40 90 80 96 120 92s60-6 80-2v60H0z" fill="#e7b886" />
            {{-- Wind turbine on the hill --}}
            <line x1="168" y1="92" x2="168" y2="46" stroke="#f6f1ea" stroke-width="2.5" />
            <g fill="#f6f1ea"><path d="M168 46l-2-24 4 0z" /><path d="M168 46l20 12-2 3z" /><path d="M168 46l-20 12 2 3z" /></g>
            <circle cx="168" cy="46" r="2.5" fill="#d84500" />
            <rect y="112" width="200" height="38" fill="#2a2622" />
            {{-- Solar panels --}}
            <g fill="#1d2a44" stroke="#8fb3d9" stroke-width=".8">
                <path d="M10 112l8-16h30l-8 16z" /><path d="M14 104h30M29 96l-6 16" fill="none" />
                <path d="M52 112l8-16h30l-8 16z" /><path d="M56 104h30M71 96l-6 16" fill="none" />
            </g>
            {{-- Fuel pump and EV charger side by side --}}
            <rect x="104" y="80" width="16" height="32" rx="2" fill="#f6f1ea" />
            <rect x="107" y="84" width="10" height="6" fill="#d84500" />
            <rect x="128" y="76" width="18" height="36" rx="3" fill="#f6f1ea" />
            <rect x="131" y="80" width="12" height="12" rx="1.5" fill="#14110f" />
            <path d="M138 81.5l-4 5.5h3l-1 4 4-5.5h-3z" fill="#ffb000" />
            <path d="M146 96c8 0 8 14 0 16" fill="none" stroke="#14110f" stroke-width="2" />
            <path d="M0 126h200" stroke="#e2b54a" stroke-width="1.5" stroke-dasharray="10 8" />
            @break
    @endswitch
</svg>
