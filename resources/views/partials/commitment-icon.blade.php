{{-- Small line icons for the sustainability commitment illustrations. --}}
<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($icon)
        @case('depot')
            <ellipse cx="24" cy="13" rx="13" ry="4.5" /><path d="M11 13v20c0 2.5 5.8 4.5 13 4.5s13-2 13-4.5V13" /><path d="M11 23c0 2.5 5.8 4.5 13 4.5s13-2 13-4.5" />
            @break
        @case('truck')
            <rect x="5" y="16" width="25" height="13" rx="6.5" /><path d="M30 19h6l5 6v6h-11" /><circle cx="12" cy="33" r="3" /><circle cx="35" cy="33" r="3" /><path d="M9 22.5h17" />
            @break
        @case('pump')
            <rect x="9" y="9" width="18" height="30" rx="2" /><rect x="13" y="13" width="10" height="7" /><path d="M27 18h5l4 4v12a3 3 0 0 1-6 0v-6h-3" /><path d="M6 39h24" />
            @break
        @case('customer')
            <circle cx="24" cy="15" r="6.5" /><path d="M11 39c1.5-8 6.5-12 13-12s11.5 4 13 12" />
            @break
        @case('jobs')
            <rect x="7" y="16" width="34" height="22" rx="3" /><path d="M18 16v-4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v4M7 26h34" />
            @break
        @case('homes')
            <path d="M5 38V23l9-7 9 7v15M25 38V19l9-7 9 7v19M3 38h42" /><path d="M11 38v-7h6v7M31 38v-7h6v7" />
            @break
        @case('people')
            <circle cx="16" cy="16" r="5" /><circle cx="32" cy="16" r="5" /><path d="M6 37c1-7 5-10 10-10s9 3 10 10M22 37c1-7 5-10 10-10s9 3 10 10" />
            @break
        @case('growth')
            <path d="M6 40h36" /><path d="M10 34 19 24l7 6 13-15" /><path d="M31 15h8v8" />
            @break
    @endswitch
</svg>
