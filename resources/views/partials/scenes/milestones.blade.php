{{-- History: four illustrated prints, one per milestone, fanned like a hand of photos. Each print is a button that
     opens its milestone (company.timeline) in a pop-up filling the picture box, with previous / next and close.
     Behaviour: resources/js/modules/milestones.js. --}}
@php
    $stops = trans('home.glance.route');
    $timeline = collect(trans('company.timeline'))->keyBy('id');
    $tilt = [[-6, 4], [-1, -3], [4, 3], [7, -2]];
    $count = count($stops);
@endphp
<div class="scene scene--milestones" data-milestones>
    <div class="milestones__deck">
        @foreach ($stops as $i => $stop)
            <button type="button" class="mcard" data-ms-open="{{ $stop['id'] }}" aria-controls="mpanel-{{ $stop['id'] }}" aria-expanded="false"
                aria-label="{{ $stop['marker'] }}: {{ $timeline[$stop['id']]['title'] }}"
                style="--i: {{ $i }}; --r: {{ $tilt[$i][0] }}deg; --y: {{ $tilt[$i][1] }}%">
                <span class="mcard__pic">@include('partials.scenes.milestone-pic', ['id' => $stop['id'], 'sfx' => 'card'])</span>
                {{-- A label can be one line, or a list shown as bullets (one per sector). --}}
                <span class="mcard__cap"><b>{{ $stop['marker'] }}</b>@if (is_array($stop['label']))@foreach ($stop['label'] as $line)<span class="mcard__item">{{ $line }}</span>@endforeach @else<span>{{ $stop['label'] }}</span>@endif</span>
            </button>
        @endforeach
    </div>

    @foreach ($stops as $i => $stop)
        @php
            $m = $timeline[$stop['id']];
            $prev = $stops[($i - 1 + $count) % $count];
            $next = $stops[($i + 1) % $count];
        @endphp
        <article class="mpanel" id="mpanel-{{ $stop['id'] }}" data-ms-panel="{{ $stop['id'] }}" role="dialog" aria-labelledby="mpanel-{{ $stop['id'] }}-title" hidden>
            <div class="mpanel__pic">@include('partials.scenes.milestone-pic', ['id' => $stop['id'], 'sfx' => 'panel'])</div>
            <div class="mpanel__body">
                <span class="mpanel__marker" aria-hidden="true">{{ $m['marker'] }}</span>
                <p class="mpanel__date">{{ $m['gc'] }}</p>
                <h2 class="mpanel__title" id="mpanel-{{ $stop['id'] }}-title">{{ $m['title'] }}</h2>
                <p class="mpanel__text">{{ $m['text'] }}</p>
                <div class="mpanel__nav">
                    <button type="button" class="mpanel__step" data-ms-step="-1" aria-label="{{ $prev['marker'] }}: {{ $timeline[$prev['id']]['title'] }}"><span aria-hidden="true">←</span> {{ $prev['marker'] }}</button>
                    <span class="mpanel__count" aria-hidden="true">0{{ $i + 1 }} / 0{{ $count }}</span>
                    <button type="button" class="mpanel__step" data-ms-step="1" aria-label="{{ $next['marker'] }}: {{ $timeline[$next['id']]['title'] }}">{{ $next['marker'] }} <span aria-hidden="true">→</span></button>
                </div>
            </div>
            <button type="button" class="mpanel__close" data-ms-close aria-label="{{ __('common.actions.close') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg>
            </button>
        </article>
    @endforeach
</div>
