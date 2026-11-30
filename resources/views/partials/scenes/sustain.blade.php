{{-- Sustainability: the brand road winding through green hills toward a rising sun. Wind turbines turn on the hills,
     a solar field glints, and a fuel station by the road carries solar panels on its canopy and an EV charging post:
     fuel retail and cleaner energy on the same road. Trees sway, birds cross, leaves drift. Illustration only. --}}
@php
    // Wind turbines: [hub x, hub y, tower height, blade length, seconds per turn].
    $turbines = [[1185, 380, 120, 62, 7], [1330, 420, 95, 48, 5.5], [1460, 368, 135, 70, 8.5], [830, 420, 80, 40, 6.2]];
    // Trees: [x, ground y, size, shade].
    $trees = [[230, 770, 1.15, 0], [320, 790, 0.9, 1], [1270, 760, 1.05, 1], [1370, 790, 1.3, 0], [1495, 770, 0.95, 1], [700, 700, 0.6, 1], [1210, 690, 0.55, 0]];
    $leaves = [[420, 300], [760, 220], [1080, 260], [1360, 200], [560, 380], [1240, 330]];
@endphp
<svg class="scene scene--sustain" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="su-sky" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#f7efe4" />
            <stop offset=".55" stop-color="#f9e2c2" />
            <stop offset="1" stop-color="#f4c98f" />
        </linearGradient>
        <radialGradient id="su-glow" cx="1000" cy="450" r="520" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#ffd58a" stop-opacity=".85" />
            <stop offset=".4" stop-color="#ffc06a" stop-opacity=".35" />
            <stop offset="1" stop-color="#ffc06a" stop-opacity="0" />
        </radialGradient>
        <linearGradient id="su-road" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#6b5e55" />
            <stop offset="1" stop-color="#2e2824" />
        </linearGradient>
        <linearGradient id="su-panel" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#3a4d6e" />
            <stop offset="1" stop-color="#1e2a40" />
        </linearGradient>
        <linearGradient id="su-shine" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0" stop-color="#fff" stop-opacity="0" />
            <stop offset=".5" stop-color="#fff" stop-opacity=".55" />
            <stop offset="1" stop-color="#fff" stop-opacity="0" />
        </linearGradient>
    </defs>

    {{-- Sky, sun and slow rays --}}
    <rect width="1600" height="900" fill="url(#su-sky)" />
    <rect width="1600" height="900" fill="url(#su-glow)" />
    <g class="su__rays" stroke="#ffd58a" stroke-width="3" stroke-linecap="round" opacity=".5">
        @for ($a = 0; $a < 360; $a += 20)
            <line x1="1000" y1="330" x2="1000" y2="250" transform="rotate({{ $a }} 1000 450)" />
        @endfor
    </g>
    <circle cx="1000" cy="450" r="92" fill="#f6b24a" />
    <circle cx="1000" cy="450" r="70" fill="#ffd27a" />

    {{-- Clouds drifting --}}
    <g class="su__clouds" fill="#ffffff" opacity=".75">
        <g class="su__cloud" style="--d: 70s; --o: -10s"><ellipse cx="300" cy="170" rx="90" ry="22" /><ellipse cx="350" cy="155" rx="60" ry="26" /></g>
        <g class="su__cloud" style="--d: 90s; --o: -45s"><ellipse cx="900" cy="120" rx="110" ry="20" /><ellipse cx="960" cy="104" rx="64" ry="24" /></g>
        <g class="su__cloud" style="--d: 80s; --o: -25s"><ellipse cx="1350" cy="210" rx="80" ry="18" /><ellipse cx="1390" cy="197" rx="48" ry="20" /></g>
    </g>

    {{-- Birds crossing --}}
    <g class="su__birds" fill="none" stroke="#5a4a3e" stroke-width="2.4" stroke-linecap="round">
        <path d="M0 0q8-8 16 0q8-8 16 0" transform="translate(0 260)" />
        <path d="M0 0q6-6 12 0q6-6 12 0" transform="translate(40 240)" />
        <path d="M0 0q7-7 14 0q7-7 14 0" transform="translate(70 270)" />
    </g>

    {{-- Hills, far to near --}}
    <path fill="#dcdcc0" d="M0 500C200 440 400 470 600 452S1000 420 1200 462 1480 430 1600 440V900H0Z" />
    <path fill="#bccb9f" d="M0 560C250 505 450 540 700 522S1150 500 1400 540 1560 515 1600 520V900H0Z" />

    {{-- Wind turbines on the hills --}}
    @foreach ($turbines as $k => [$hx, $hy, $th, $bl, $sec])
        <g class="su__turbine">
            <polygon points="{{ $hx - 3 }},{{ $hy }} {{ $hx + 3 }},{{ $hy }} {{ $hx + 5 }},{{ $hy + $th }} {{ $hx - 5 }},{{ $hy + $th }}" fill="#fffaf2" stroke="#d8cdbd" stroke-width="1" />
            <g class="su__blades" style="transform-origin: {{ $hx }}px {{ $hy }}px; --s: {{ $sec }}s">
                @foreach ([0, 120, 240] as $a)
                    <path d="M{{ $hx }} {{ $hy }}c-4-{{ $bl * .3 }}-3-{{ $bl * .8 }} 0-{{ $bl }}c3 {{ $bl * .2 }} 4 {{ $bl * .7 }} 0 {{ $bl }}Z" fill="#fffaf2" stroke="#d8cdbd" stroke-width="1" transform="rotate({{ $a + $k * 17 }} {{ $hx }} {{ $hy }})" />
                @endforeach
                <circle cx="{{ $hx }}" cy="{{ $hy }}" r="5" fill="#e9dfd0" stroke="#cbbfae" />
            </g>
        </g>
    @endforeach

    {{-- Solar field on the left slope --}}
    <g class="su__solar">
        @foreach ([[90, 548], [115, 580], [140, 612]] as $r => [$sx, $sy])
            @for ($p = 0; $p < 5; $p++)
                @php $x = $sx + $p * 58; @endphp
                <polygon points="{{ $x }},{{ $sy }} {{ $x + 50 }},{{ $sy }} {{ $x + 58 }},{{ $sy + 22 }} {{ $x + 8 }},{{ $sy + 22 }}" fill="url(#su-panel)" stroke="#8fa0bd" stroke-width="1" />
                <line x1="{{ $x + 25 }}" y1="{{ $sy }}" x2="{{ $x + 33 }}" y2="{{ $sy + 22 }}" stroke="#8fa0bd" stroke-width=".8" opacity=".7" />
            @endfor
        @endforeach
        <rect class="su__shine" x="60" y="543" width="90" height="100" fill="url(#su-shine)" />
    </g>

    {{-- Near fields --}}
    <path fill="#9db582" d="M0 650C300 610 600 640 800 624S1300 610 1600 640V900H0Z" />

    {{-- The road, winding toward the sun --}}
    <path fill="url(#su-road)" d="M986 524C946 600 770 684 560 900H1130C990 724 1004 610 1012 524Z" />
    <path class="su__lane" d="M999 526C978 612 905 702 846 900" fill="none" stroke="#e2b54a" stroke-width="6" stroke-dasharray="26 26" />
    <path d="M986 524C946 600 770 684 560 900M1012 524C1004 610 990 724 1130 900" fill="none" stroke="#d84500" stroke-width="3" opacity=".55" />

    {{-- A fuel station by the road: solar panels on the canopy, an EV charging post beside the pumps --}}
    <g class="su__station">
        <ellipse cx="610" cy="690" rx="170" ry="16" fill="#6f8a5c" opacity=".45" />
        @for ($p = 0; $p < 5; $p++)
            <polygon points="{{ 476 + $p * 46 }},588 {{ 516 + $p * 46 }},588 {{ 522 + $p * 46 }},602 {{ 482 + $p * 46 }},602" fill="url(#su-panel)" stroke="#8fa0bd" stroke-width=".8" />
        @endfor
        <rect x="462" y="602" width="300" height="16" rx="2" fill="#fffaf2" />
        <rect x="462" y="614" width="300" height="4" fill="#d84500" />
        <rect x="490" y="618" width="8" height="70" fill="#e8ded0" /><rect x="726" y="618" width="8" height="70" fill="#e8ded0" />
        <g fill="#fffaf2" stroke="#d8cdbd"><rect x="560" y="646" width="26" height="42" rx="3" /><rect x="624" y="646" width="26" height="42" rx="3" /></g>
        <g fill="#d84500"><rect x="565" y="652" width="16" height="9" /><rect x="629" y="652" width="16" height="9" /></g>
        {{-- EV charging post --}}
        <rect x="684" y="640" width="22" height="48" rx="4" fill="#5f8458" />
        <path class="su__bolt" d="M697 648l-7 12h6l-3 10 8-13h-6z" fill="#fffaf2" />
    </g>

    {{-- Trees swaying --}}
    @foreach ($trees as [$tx, $ty, $ts, $shade])
        <g class="su__tree" style="transform-origin: {{ $tx }}px {{ $ty }}px; --d: {{ 5 + $tx % 3 }}s">
            <rect x="{{ $tx - 4 * $ts }}" y="{{ $ty - 40 * $ts }}" width="{{ 8 * $ts }}" height="{{ 40 * $ts }}" fill="#6b4f3a" />
            <circle cx="{{ $tx }}" cy="{{ $ty - 62 * $ts }}" r="{{ 34 * $ts }}" fill="{{ $shade ? '#6f9a5e' : '#5f8458' }}" />
            <circle cx="{{ $tx - 22 * $ts }}" cy="{{ $ty - 44 * $ts }}" r="{{ 24 * $ts }}" fill="{{ $shade ? '#5f8458' : '#6f9a5e' }}" />
            <circle cx="{{ $tx + 22 * $ts }}" cy="{{ $ty - 46 * $ts }}" r="{{ 24 * $ts }}" fill="#86a476" />
        </g>
    @endforeach

    {{-- Foreground meadow --}}
    <path fill="#7f9c69" d="M0 790C380 750 1180 760 1600 785V900H0Z" />

    {{-- Leaves drifting down --}}
    <g class="su__leaves" fill="#86a476">
        @foreach ($leaves as $i => [$lx, $ly])
            <ellipse cx="{{ $lx }}" cy="{{ $ly }}" rx="7" ry="3.5" style="--i: {{ $i }}" />
        @endforeach
    </g>
</svg>
