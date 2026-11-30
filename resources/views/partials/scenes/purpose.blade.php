{{-- Mission & Vision. Mission is the road today: the winding road, its route lighting up ahead toward the summit,
     delivering without interruption. Vision is where the road leads: the summit, a flag, and the LiFoPu mark (the arrow
     that points north) shining above it like a north star. Clean layered hills under a warm sky. Illustration only. --}}
@php
    // One road, climbing from the foreground to the summit.
    $road = 'M760 900C760 800 990 760 905 690S760 612 905 560 1070 470 1000 418 1062 300 1080 252';
    $near = 'M760 900C760 800 990 760 905 690S760 612 905 560';
    $far = 'M905 560C1000 520 1070 470 1000 418S1062 300 1080 252';
@endphp
<svg class="scene scene--purpose" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="pu-sky" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#f8f0e4" />
            <stop offset=".6" stop-color="#f9dfbc" />
            <stop offset="1" stop-color="#f3c28a" />
        </linearGradient>
        <radialGradient id="pu-glow" cx="1080" cy="250" r="460" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#ffd08a" stop-opacity=".9" />
            <stop offset=".45" stop-color="#ffb862" stop-opacity=".3" />
            <stop offset="1" stop-color="#ffb862" stop-opacity="0" />
        </radialGradient>
        <linearGradient id="pu-peak" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#e8b98a" />
            <stop offset="1" stop-color="#f1d2ad" />
        </linearGradient>
        <linearGradient id="pu-hill" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#d79a66" />
            <stop offset="1" stop-color="#e7b886" />
        </linearGradient>
        <linearGradient id="pu-ground" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#c47c48" />
            <stop offset="1" stop-color="#a9653a" />
        </linearGradient>
    </defs>

    {{-- Sky and the sun behind the summit --}}
    <rect width="1600" height="900" fill="url(#pu-sky)" />
    <rect width="1600" height="900" fill="url(#pu-glow)" />
    {{-- Everything but the sky, so dark full-bleed heroes can lower it clear of the menu bar. --}}
    <g class="pu__world">
    <circle cx="1080" cy="300" r="78" fill="#f6b24a" opacity=".9" />

    {{-- The north star: the LiFoPu mark above the summit, with slow rays --}}
    <g class="pu__star">
        <g class="pu__rays" stroke="#ffd08a" stroke-width="2.5" stroke-linecap="round">
            @for ($a = 0; $a < 360; $a += 30)
                <line x1="1080" y1="88" x2="1080" y2="64" transform="rotate({{ $a }} 1080 140)" />
            @endfor
        </g>
        <circle cx="1080" cy="140" r="40" fill="#fff7ea" />
        <use href="#lf-mark" x="1058" y="122" width="44" height="38" fill="#d84500" />
    </g>

    {{-- Mountains: the far range with the summit, then the near hills --}}
    <path fill="url(#pu-peak)" d="M0 560L240 430 420 500 640 372 820 470 1080 250 1320 430 1480 372 1600 440V900H0Z" />
    <path fill="#fff6ea" opacity=".85" d="M1080 250L1030 292 1052 296 1066 284 1084 300 1104 286 1124 292Z" />
    <path fill="url(#pu-hill)" d="M0 650L300 540 520 610 760 520 980 600 1200 532 1400 590 1600 560V900H0Z" />
    <path fill="url(#pu-ground)" d="M0 760C400 712 1200 722 1600 752V900H0Z" />

    {{-- The road: wide in front, narrowing as it climbs --}}
    <path d="{{ $near }}" fill="none" stroke="#3d3632" stroke-width="40" stroke-linecap="round" />
    <path d="{{ $far }}" fill="none" stroke="#4a413b" stroke-width="16" stroke-linecap="round" />
    <path d="{{ $near }}" fill="none" stroke="#e2b54a" stroke-width="3" stroke-dasharray="18 18" class="pu__lane" />
    {{-- The route ahead lights up toward the summit --}}
    <path class="pu__route" d="{{ $road }}" fill="none" stroke="#ff7a3d" stroke-width="3" stroke-linecap="round" pathLength="1" />

    {{-- Flag on the summit --}}
    <line x1="1080" y1="252" x2="1080" y2="196" stroke="#3d3632" stroke-width="3" />
    <path class="pu__flag" d="M1081 198C1096 192 1108 206 1124 200V222C1108 228 1096 214 1081 220Z" fill="#d84500" />


    {{-- Labels: Mission on the road, Vision at the summit --}}
    <g class="pu__tag" transform="translate(986 778)">
        <rect width="138" height="40" rx="20" fill="#14110f" />
        <circle cx="22" cy="20" r="5" fill="#ff7a3d" />
        <text x="38" y="26" class="pu__tag-text">{{ __('about.mission_label') }}</text>
    </g>
    <g class="pu__tag pu__tag--vision" transform="translate(1140 160)">
        <rect width="128" height="40" rx="20" fill="#fffaf2" stroke="#d84500" stroke-width="2" />
        <circle cx="22" cy="20" r="5" fill="#d84500" />
        <text x="38" y="26" class="pu__tag-text pu__tag-text--dark">{{ __('about.vision_label') }}</text>
    </g>
    </g>
</svg>
