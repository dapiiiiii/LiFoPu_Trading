{{-- Fuel retail: refuelling at a forecourt at dusk. The amber nozzle sits in the open fuel door of a car, spout down
     into the filler the way you hold it at the pump, hose hanging to the ground. Fuel pulses run up the hose and the
     ring round the fuel door fills like the pump's counter. The forecourt behind is out of focus. Illustration only. --}}
@php
    // Out-of-focus forecourt lights: [x, y, radius, warm?].
    $bokeh = [[140, 470, 34, 1], [260, 560, 18, 0], [420, 500, 46, 1], [610, 590, 22, 1], [700, 470, 14, 0], [980, 560, 30, 1],
        [1090, 470, 18, 0], [1210, 600, 40, 1], [1330, 520, 22, 1], [1470, 580, 50, 1], [1540, 470, 16, 0], [890, 620, 12, 1]];
    $sparks = [[1060, 300], [1160, 360], [930, 250], [1240, 420], [1010, 180], [1320, 300]];
    // Where the spout goes into the car.
    [$fx, $fy] = [640, 452];
    $hose = 'M1294 392C1330 470 1352 562 1402 622S1500 692 1640 700';
@endphp
<svg class="scene scene--nozzle" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="nz-sky" x1="0" y1="0" x2="0" y2="660" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#0b0a10" />
            <stop offset=".5" stop-color="#21140f" />
            <stop offset=".85" stop-color="#6b2c11" />
            <stop offset="1" stop-color="#b24a17" />
        </linearGradient>
        <linearGradient id="nz-floor" x1="0" y1="660" x2="0" y2="900" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#2e1c14" />
            <stop offset="1" stop-color="#060404" />
        </linearGradient>
        <radialGradient id="nz-glow" cx="900" cy="420" r="700" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#ff7a3d" stop-opacity=".42" />
            <stop offset=".45" stop-color="#d84500" stop-opacity=".14" />
            <stop offset="1" stop-color="#d84500" stop-opacity="0" />
        </radialGradient>
        <radialGradient id="nz-sheen">
            <stop offset="0" stop-color="#ff9a5c" stop-opacity=".3" />
            <stop offset="1" stop-color="#ff9a5c" stop-opacity="0" />
        </radialGradient>
        <radialGradient id="nz-bokeh-warm">
            <stop offset="0" stop-color="#ffd59a" stop-opacity=".7" />
            <stop offset=".6" stop-color="#ffb05c" stop-opacity=".35" />
            <stop offset="1" stop-color="#ff9a3d" stop-opacity="0" />
        </radialGradient>
        <radialGradient id="nz-bokeh-cool">
            <stop offset="0" stop-color="#ffffff" stop-opacity=".6" />
            <stop offset=".6" stop-color="#fff2e0" stop-opacity=".25" />
            <stop offset="1" stop-color="#fff2e0" stop-opacity="0" />
        </radialGradient>
        <radialGradient id="nz-shadow">
            <stop offset="0" stop-color="#000" stop-opacity=".75" />
            <stop offset="1" stop-color="#000" stop-opacity="0" />
        </radialGradient>

        {{-- The car: dark graphite paint catching the orange forecourt light along the shoulder. --}}
        <linearGradient id="nz-paint" x1="0" y1="225" x2="0" y2="660" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#3a302b" />
            <stop offset=".32" stop-color="#5a3d2e" />
            <stop offset=".36" stop-color="#2c2522" />
            <stop offset="1" stop-color="#141110" />
        </linearGradient>
        <linearGradient id="nz-glass" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#3b2a22" />
            <stop offset=".55" stop-color="#1a1513" />
            <stop offset="1" stop-color="#0c0a09" />
        </linearGradient>
        <radialGradient id="nz-rim">
            <stop offset="0" stop-color="#9a9c9c" />
            <stop offset=".7" stop-color="#5b5e5e" />
            <stop offset="1" stop-color="#2c2e2e" />
        </radialGradient>

        {{-- Moulded amber plastic: deeper orange in the hollow of the head, yellow where it curves to the light. --}}
        <radialGradient id="nz-body" cx=".3" cy=".5" r=".75">
            <stop offset="0" stop-color="#f58700" />
            <stop offset=".45" stop-color="#fb9d06" />
            <stop offset=".8" stop-color="#ffb512" />
            <stop offset="1" stop-color="#ffc22a" />
        </radialGradient>
        <linearGradient id="nz-band" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#ffb10f" />
            <stop offset=".5" stop-color="#ffbf1f" />
            <stop offset="1" stop-color="#ff9f0a" />
        </linearGradient>
        <linearGradient id="nz-cheek" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0" stop-color="#ffe066" />
            <stop offset="1" stop-color="#ffb21a" />
        </linearGradient>
        <linearGradient id="nz-steel" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#4c4e4e" />
            <stop offset=".45" stop-color="#727575" />
            <stop offset="1" stop-color="#3c3e3e" />
        </linearGradient>
        <linearGradient id="nz-rib" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0" stop-color="#3e4040" />
            <stop offset=".45" stop-color="#b8baba" />
            <stop offset=".7" stop-color="#8a8c8c" />
            <stop offset="1" stop-color="#3a3c3c" />
        </linearGradient>
        <linearGradient id="nz-black" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#4a4442" />
            <stop offset=".3" stop-color="#1c1918" />
            <stop offset="1" stop-color="#050404" />
        </linearGradient>
        <filter id="nz-lift" x="-10%" y="-10%" width="125%" height="130%">
            <feDropShadow dx="0" dy="26" stdDeviation="22" flood-color="#000" flood-opacity=".55" />
        </filter>
        <filter id="nz-far" x="-10%" y="-20%" width="120%" height="140%"><feGaussianBlur stdDeviation="7" /></filter>
        <radialGradient id="nz-inglow">
            <stop offset="0" stop-color="#fff1b8" stop-opacity=".95" />
            <stop offset=".45" stop-color="#ffc24a" stop-opacity=".6" />
            <stop offset="1" stop-color="#ff9a3d" stop-opacity="0" />
        </radialGradient>
    </defs>

    {{-- Backdrop --}}
    <rect width="1600" height="660" fill="url(#nz-sky)" />
    <rect width="1600" height="900" fill="url(#nz-glow)" />

    {{-- The forecourt, out of focus --}}
    <g class="nz__far" filter="url(#nz-far)" opacity=".6">
        <polygon points="-40,206 700,206 660,232 -40,232" fill="#1c1715" />
        <rect x="-40" y="150" width="1700" height="58" fill="#d84500" />
        <rect x="-40" y="150" width="1700" height="6" fill="#ff9a5c" />
        @foreach ([90, 250, 430, 590, 1150, 1330, 1510] as $x)
            <rect x="{{ $x - 30 }}" y="222" width="60" height="7" rx="3" fill="#fff4dd" />
        @endforeach
        @foreach ([150, 1420] as $x)
            <rect x="{{ $x - 10 }}" y="232" width="20" height="430" fill="#6e625a" />
            <polygon points="{{ $x - 120 }},232 {{ $x + 120 }},232 {{ $x + 260 }},660 {{ $x - 260 }},660" fill="#fff2d9" opacity=".14" />
        @endforeach
        <rect x="1500" y="250" width="72" height="410" fill="#211d1b" />
        <rect x="1500" y="250" width="72" height="110" fill="#d84500" />
        <rect x="1514" y="390" width="44" height="22" fill="#ffb347" />
        <rect x="1514" y="424" width="44" height="22" fill="#ffb347" />
    </g>
    <path fill="#2b170f" d="M0 660V622l120-8 60-18h150l50 16 200 6 80-12h170l40 14 210 8 120-14 40-12h140l50 12 160 8 60-4v62Z" />

    <g class="nz__bokeh">
        @foreach ($bokeh as $i => [$x, $y, $r, $warm])
            <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $r }}" fill="url(#nz-bokeh-{{ $warm ? 'warm' : 'cool' }})" style="--i: {{ $i }}" />
        @endforeach
    </g>

    {{-- Ground --}}
    <rect y="660" width="1600" height="240" fill="url(#nz-floor)" />
    <rect y="660" width="1600" height="2" fill="#ff7a3d" opacity=".45" />
    <ellipse cx="800" cy="676" rx="780" ry="70" fill="url(#nz-sheen)" />

    {{-- The subject: car, nozzle and hose move together (page heroes shift them right of the headline). --}}
    <g class="nz__subject">
        <ellipse cx="300" cy="708" rx="760" ry="26" fill="url(#nz-shadow)" />
        <ellipse cx="1560" cy="712" rx="140" ry="12" fill="url(#nz-shadow)" opacity=".6" />

        {{-- Car, side view: the rear quarter with the fuel door; the front runs out of frame to the left. --}}
        <g class="nz__car">
            <path fill="url(#nz-paint)" d="M-420 640V300C-420 262-400 232-360 228L470 224C520 224 560 240 600 262L790 330C850 338 900 344 930 352 962 360 978 382 984 420L990 596C990 622 978 640 952 640H872A112 112 0 0 0 648 640Z" />
            {{-- Side glass with the C-pillar, and the B-pillar --}}
            <path fill="url(#nz-glass)" d="M-300 258H462C500 258 532 270 566 290L690 346H-300Z" />
            <rect x="100" y="258" width="26" height="88" fill="#1b1614" />
            <path d="M-300 258H462C500 258 532 270 566 290L690 346" fill="none" stroke="#7a5a48" stroke-width="2" opacity=".6" />
            {{-- Shoulder line catching the light, and a door seam --}}
            <path d="M-420 372H760C820 374 900 380 980 392" fill="none" stroke="#ff7a3d" stroke-width="3" opacity=".45" />
            <path d="M126 346V600" fill="none" stroke="#0c0a09" stroke-width="3" opacity=".7" />
            {{-- Tail light --}}
            <path d="M950 384C970 388 980 400 983 420L985 470H956Z" fill="#d84500" />
            <path d="M958 392L978 398 981 420H960Z" fill="#ffb07a" opacity=".7" />
            {{-- Rear wheel --}}
            <path d="M648 640A112 112 0 0 1 872 640" fill="none" stroke="#0a0807" stroke-width="10" />
            <circle cx="760" cy="615" r="90" fill="#0d0b0a" />
            <circle cx="760" cy="615" r="58" fill="url(#nz-rim)" />
            @foreach ([0, 72, 144, 216, 288] as $a)
                <rect x="756" y="565" width="8" height="44" rx="3" fill="#2c2e2e" transform="rotate({{ $a }} 760 615)" />
            @endforeach
            <circle cx="760" cy="615" r="12" fill="#2c2e2e" />

            {{-- Fuel door: the recess, the filler neck, and the flap swung open on its hinge --}}
            <rect x="{{ $fx - 46 }}" y="{{ $fy - 46 }}" width="92" height="92" rx="18" fill="#0f0c0b" stroke="#000" stroke-width="3" />
            <circle cx="{{ $fx }}" cy="{{ $fy }}" r="30" fill="#050404" stroke="#6c6e6e" stroke-width="6" />
            <path d="M{{ $fx - 48 }} {{ $fy - 44 }}L{{ $fx - 96 }} {{ $fy - 34 }}V{{ $fy + 40 }}L{{ $fx - 48 }} {{ $fy + 46 }}Z" fill="#3e332d" stroke="#120f0d" stroke-width="3" />
            <path d="M{{ $fx - 90 }} {{ $fy - 26 }}V{{ $fy + 32 }}" stroke="#7a5a48" stroke-width="3" opacity=".6" />
        </g>

        {{-- Pump counter: a ring round the fuel door that fills while the fuel flows --}}
        <g class="nz__meter" fill="none">
            <circle cx="{{ $fx }}" cy="{{ $fy }}" r="128" stroke="#fff0e6" stroke-opacity=".08" stroke-width="1.5" />
            <circle class="nz__ticks" cx="{{ $fx }}" cy="{{ $fy }}" r="150" stroke="#fff0e6" stroke-opacity=".14" stroke-width="10" pathLength="120" stroke-dasharray=".12 .88" />
            <circle class="nz__arc" cx="{{ $fx }}" cy="{{ $fy }}" r="128" stroke="#ff7a3d" stroke-width="3" stroke-linecap="round" pathLength="1" transform="rotate(-90 {{ $fx }} {{ $fy }})" />
        </g>

        {{-- Hose: from the back of the handle down to the ground and out of frame; fuel pulses run up it. --}}
        <path d="{{ $hose }}" fill="none" stroke="#0f0d0c" stroke-width="28" stroke-linecap="round" />
        <path d="{{ $hose }}" fill="none" stroke="#6a605a" stroke-width="4" stroke-linecap="round" opacity=".45" transform="translate(-6 -8)" />
        <path class="nz__flow" d="{{ $hose }}" fill="none" stroke="#ffc24a" stroke-width="5" stroke-linecap="round" stroke-dasharray="10 50" />

        {{-- Nozzle, drawn in its own units (spout to the left, handle down to the right), then tilted so the spout
             goes down into the filler: one transform puts the spout tip on the fuel door. --}}
        <g transform="translate(540.2 431.8) rotate(-35) scale(.36)" filter="url(#nz-lift)">
            {{-- Valve housing and trigger guard: dark grey, with the open loop the hand goes through --}}
            <path fill-rule="evenodd" fill="url(#nz-steel)" d="M1118 772L1300 700 1480 690 1700 1060C1600 1100 1460 1150 1390 1166 1330 1180 1295 1165 1275 1125L1130 820C1122 800 1118 785 1118 772ZM1300 780C1360 730 1440 700 1480 712L1650 1000C1570 1030 1480 1060 1420 1085 1385 1100 1360 1090 1350 1060 1330 990 1300 880 1300 780Z" />
            <path d="M1132 826 1278 1122C1300 1162 1336 1172 1392 1160" fill="none" stroke="#9a9c9c" stroke-width="7" stroke-linecap="round" opacity=".55" />

            {{-- Trigger lever, squeezed --}}
            <path d="M1248 832C1290 800 1345 792 1365 815 1385 880 1388 990 1368 1062" fill="none" stroke="#7d8080" stroke-width="40" stroke-linecap="round" />
            <path d="M1248 832C1290 800 1345 792 1365 815 1385 880 1388 990 1368 1062" fill="none" stroke="#c9cbcb" stroke-width="7" stroke-linecap="round" opacity=".7" transform="translate(-9 -5)" />
            <path d="M1242 866 1266 862 1322 980Z" fill="#b4b6b6" />
            <circle cx="1250" cy="830" r="10" fill="#f4f4f4" />
            <circle cx="1600" cy="1062" r="10" fill="#f4f4f4" />

            {{-- Spout: a grey tube, lit from above, ribbed where the hand would grip it --}}
            @php $spout = 'M195 205C450 180 760 190 990 305'; @endphp
            <path d="{{ $spout }}" fill="none" stroke="#323434" stroke-width="104" />
            <path d="{{ $spout }}" fill="none" stroke="#6c6e6e" stroke-width="84" />
            <path d="{{ $spout }}" fill="none" stroke="#9a9c9c" stroke-width="44" transform="translate(0 -12)" />
            <path d="{{ $spout }}" fill="none" stroke="#f2f2f2" stroke-width="10" opacity=".75" transform="translate(0 -22)" />
            <path d="{{ $spout }}" fill="none" stroke="#1e2020" stroke-width="14" opacity=".5" transform="translate(0 40)" />
            @php
                // Points along the spout curve, with the angle of the tube there.
                $onSpout = function (float $t): array {
                    [$x0, $y0, $x1, $y1, $x2, $y2, $x3, $y3] = [195, 205, 450, 180, 760, 190, 990, 305];
                    $u = 1 - $t;
                    $x = $u ** 3 * $x0 + 3 * $u ** 2 * $t * $x1 + 3 * $u * $t ** 2 * $x2 + $t ** 3 * $x3;
                    $y = $u ** 3 * $y0 + 3 * $u ** 2 * $t * $y1 + 3 * $u * $t ** 2 * $y2 + $t ** 3 * $y3;
                    $dx = 3 * $u ** 2 * ($x1 - $x0) + 6 * $u * $t * ($x2 - $x1) + 3 * $t ** 2 * ($x3 - $x2);
                    $dy = 3 * $u ** 2 * ($y1 - $y0) + 6 * $u * $t * ($y2 - $y1) + 3 * $t ** 2 * ($y3 - $y2);

                    return [round($x, 1), round($y, 1), round(rad2deg(atan2($dy, $dx)), 1)];
                };
            @endphp
            @for ($i = 0; $i < 8; $i++)
                @php [$rx, $ry, $ra] = $onSpout(0.34 + $i * 0.065); @endphp
                <g transform="translate({{ $rx }} {{ $ry }}) rotate({{ $ra }})">
                    <rect x="-17" y="-62" width="34" height="124" rx="17" fill="url(#nz-rib)" />
                    <rect x="-3" y="-50" width="5" height="72" rx="2.5" fill="#fff" opacity=".55" />
                </g>
            @endfor

            {{-- Handle and head: moulded amber plastic --}}
            <path fill="url(#nz-body)" d="M1010 300C1020 260 1035 232 1065 226 1110 222 1150 236 1175 232 1200 215 1230 203 1270 203 1330 203 1390 225 1430 258 1462 285 1462 318 1448 332 1520 410 1580 520 1600 610 1605 640 1600 660 1590 670L1790 990C1800 1010 1795 1025 1780 1032L1705 1068C1690 1072 1680 1066 1675 1058L1490 712C1478 690 1460 676 1430 672 1350 668 1260 690 1215 712 1180 728 1150 750 1118 772 1128 700 1146 620 1140 560 1132 480 1080 430 1000 395 990 380 995 330 1010 300Z" />
            <path fill="url(#nz-band)" d="M1065 226C1110 222 1150 236 1175 232 1200 215 1230 203 1270 203 1330 203 1390 225 1430 258 1462 285 1462 318 1448 332 1520 410 1580 520 1600 610 1540 500 1450 395 1380 345 1290 290 1160 262 1050 250 1052 238 1058 229 1065 226Z" />
            <path fill="url(#nz-cheek)" d="M1060 452C1112 478 1150 556 1142 640 1138 690 1128 735 1120 768L1112 770C1088 660 1076 556 1060 452Z" />
            <path d="M1452 336C1520 410 1580 520 1600 610M1600 664 1784 994" fill="none" stroke="#ffe38a" stroke-width="6" stroke-linecap="round" opacity=".6" />
            <ellipse cx="1250" cy="232" rx="90" ry="14" fill="#fff" opacity=".35" transform="rotate(-4 1250 232)" />

            {{-- Collar where the spout enters the head --}}
            @php [$cx, $cy, $ca] = $onSpout(1); @endphp
            <g transform="translate({{ $cx - 8 }} {{ $cy }}) rotate({{ $ca }})">
                <rect x="-36" y="-78" width="72" height="156" rx="28" fill="url(#nz-rib)" />
                <rect x="-6" y="-62" width="8" height="96" rx="4" fill="#fff" opacity=".5" />
            </g>

            {{-- Hose stub at the end of the handle --}}
            <g transform="translate(1778 1112) rotate(58)">
                <rect x="-78" y="-40" width="156" height="80" rx="10" fill="url(#nz-black)" />
                <rect x="-70" y="-30" width="140" height="8" rx="4" fill="#fff" opacity=".18" />
            </g>
        </g>

        {{-- Fuel going in: a warm glow pulses in the filler and vapour rises off it --}}
        <circle class="nz__inflow" cx="{{ $fx }}" cy="{{ $fy }}" r="44" fill="url(#nz-inglow)" />
        <g class="nz__vapor" fill="none" stroke="#fff0dc" stroke-width="3" stroke-linecap="round">
            @foreach ([-16, 2, 18] as $i => $dx)
                <path d="M{{ $fx + $dx }} {{ $fy - 30 }}q-7-11 0-22q7-11 0-22" style="--i: {{ $i }}" />
            @endforeach
        </g>

        {{-- Fuel gauge beside the fuel door: E to F, filling in step with the counter ring --}}
        <g class="nz__gauge" transform="translate({{ $fx - 214 }} {{ $fy - 190 }})">
            <rect width="176" height="36" rx="18" fill="#14110f" fill-opacity=".88" stroke="#ff7a3d" stroke-opacity=".55" stroke-width="1.5" />
            <path d="M15 11h9v15h-9zM24 14h3l3 3v7a2 2 0 0 1-4 0v-4" fill="none" stroke="#ffc24a" stroke-width="2" stroke-linejoin="round" />
            <text x="40" y="23" class="nz__gauge-label">E</text>
            <rect x="56" y="14" width="92" height="8" rx="4" fill="#3a302b" />
            <rect class="nz__gauge-bar" x="56" y="14" width="92" height="8" rx="4" fill="#ffc24a" />
            <text x="155" y="23" class="nz__gauge-label">F</text>
        </g>

        {{-- The filler's front lip, drawn over the spout so the tip reads as inside the car --}}
        <path d="M{{ $fx - 30 }} {{ $fy + 4 }}A30 30 0 0 0 {{ $fx + 26 }} {{ $fy + 16 }}" fill="none" stroke="#6c6e6e" stroke-width="6" stroke-linecap="round" />
        <path d="M{{ $fx - 34 }} {{ $fy + 10 }}A34 34 0 0 0 {{ $fx + 28 }} {{ $fy + 22 }}" fill="none" stroke="#0f0c0b" stroke-width="5" stroke-linecap="round" />

        <g class="nz__sparks" fill="#ffb46b">
            @foreach ($sparks as $i => [$x, $y])
                <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ 2 + $i % 2 }}" style="--i: {{ $i }}" />
            @endforeach
        </g>
    </g>
</svg>
