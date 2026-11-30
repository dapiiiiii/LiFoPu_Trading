<x-layout :title="__('sustainability.meta_title')" :description="__('sustainability.meta_description')" page="sustainability">

    <x-page-hero :eyebrow="__('sustainability.eyebrow')" :title="__('sustainability.title')" scene="horizon" tone="light" />

    {{-- Commitments first: operations, then community, in the company's own wording, each with its own illustration. --}}
    <section class="section commitments" data-sky="dusk" data-spine-label="{{ __('sustainability.commitments.0.eyebrow') }}" aria-label="{{ __('sustainability.commitments.0.eyebrow') }}">
        <div class="container">
            @foreach (__('sustainability.commitments') as $i => $commitment)
                @php
                    // Escape the statement, then mark the key phrases (exact matches only, so the wording never changes).
                    $statement = e($commitment['text']);
                    foreach ($commitment['highlights'] ?? [] as $phrase) {
                        $statement = str_replace(e($phrase), '<mark>'.e($phrase).'</mark>', $statement);
                    }
                    $nodes = $commitment['nodes'] ?? [];
                @endphp
                <article class="commitment commitment--{{ $commitment['visual'] }}" data-reveal>
                    <div class="cvis cvis--{{ $commitment['visual'] }}" aria-hidden="true">
                        <p class="cvis__caption">{{ $commitment['caption'] }}</p>

                        @if ($commitment['visual'] === 'flow')
                            {{-- Depot to customer: one pipeline, fuel flowing through every stage. --}}
                            <svg class="cvis__svg" viewBox="0 0 400 300" preserveAspectRatio="none" focusable="false">
                                <path class="cvis__track" d="M48 216C98 216 104 114 148 114S206 186 252 186 310 90 352 90" />
                                <path class="cvis__line" d="M48 216C98 216 104 114 148 114S206 186 252 186 310 90 352 90" pathLength="1" />
                                <path class="cvis__flow" d="M48 216C98 216 104 114 148 114S206 186 252 186 310 90 352 90" />
                            </svg>
                            @php $pos = [[12, 72], [37, 38], [63, 62], [88, 30]]; @endphp
                        @else
                            {{-- LiFoPu at the centre, rings reaching outward to four parts of the community. --}}
                            <svg class="cvis__svg" viewBox="0 0 400 300" preserveAspectRatio="none" focusable="false">
                                @foreach ([[68, 66], [332, 66], [68, 222], [332, 222]] as [$x, $y])
                                    <line class="cvis__spoke" x1="200" y1="150" x2="{{ $x }}" y2="{{ $y }}" pathLength="1" />
                                @endforeach
                            </svg>
                            <div class="cvis__hub">
                                <span class="cvis__ring"></span><span class="cvis__ring"></span><span class="cvis__ring"></span>
                                <svg viewBox="0 0 661.1 572.4" focusable="false"><use href="#lf-mark" /></svg>
                            </div>
                            @php $pos = [[17, 22], [83, 22], [17, 74], [83, 74]]; @endphp
                        @endif

                        @foreach ($nodes as $n => $node)
                            <span class="cnode" style="left: {{ $pos[$n][0] }}%; top: {{ $pos[$n][1] }}%; --n: {{ $n }}">
                                <span class="cnode__icon">@include('partials.commitment-icon', ['icon' => $node['icon']])</span>
                                <span class="cnode__label">{{ $node['label'] }}</span>
                            </span>
                        @endforeach
                    </div>

                    <div class="commitment__body">
                        <span class="commitment__num" aria-hidden="true">0{{ $i + 1 }}</span>
                        <p class="eyebrow eyebrow--light">{{ $commitment['eyebrow'] }}</p>
                        @if ($commitment['title'])
                            <h2 class="h3 commitment__title">{{ $commitment['title'] }}</h2>
                        @endif
                        <p class="commitment__text">{!! $statement !!}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- The four values behind them, side by side. --}}
    <section class="section pillars" data-sky="morning" data-spine-label="{{ __('sustainability.eyebrow') }}" aria-label="{{ __('sustainability.eyebrow') }}">
        <div class="container">
            @php $glyphs = ['safety' => 'diamond', 'environment' => 'pairs', 'continuity' => 'star', 'local' => 'mark']; @endphp
            <ol class="pillars__grid">
                @foreach (__('sustainability.pillars') as $pillar)
                    @php $glyph = $glyphs[$pillar['id']] ?? 'star'; @endphp
                    <li class="panel pillar" id="{{ $pillar['id'] }}" data-reveal>
                        <span class="pillar__glyph">
                            <svg class="panel__glyph" viewBox="{{ $glyph === 'mark' ? '0 0 661.1 572.4' : '0 0 1400 1400' }}" aria-hidden="true"><use href="#{{ $glyph === 'mark' ? 'lf-mark' : 'lf-motif-'.$glyph }}" /></svg>
                        </span>
                        <h2 class="panel__title">{{ $pillar['value'] }}</h2>
                        <p class="pillar__text">{{ \Illuminate\Support\Str::ucfirst($pillar['text']) }}</p>
                        <p class="panel__text">{{ $pillar['detail'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>


</x-layout>
