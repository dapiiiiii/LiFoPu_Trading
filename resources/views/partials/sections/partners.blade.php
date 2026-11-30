@php $partners = trans('home.partners.items'); @endphp
<section class="section partners" id="partners" data-sky="noon" data-spine-label="{{ __('home.partners.eyebrow') }}" aria-labelledby="partners-title">
    <div class="container">
        <header class="section-head section-head--split">
            <div>
                <p class="eyebrow">{{ __('home.partners.eyebrow') }}</p>
                <h2 id="partners-title" class="h2" data-split>{{ __('home.partners.title') }}</h2>
            </div>
            <p class="lead">{{ __('home.partners.lede') }}</p>
        </header>
    </div>

    @if (count($partners) <= 3)
        {{-- A few partners: large cards, joined through the LiFoPu mark to show the partnership. --}}
        <div class="container">
            <ul class="partners__cards" aria-label="{{ __('home.partners.list_label') }}">
                @foreach ($partners as $partner)
                    <li class="partners__card" data-reveal>
                        <x-pattern class="partners__pattern" scale="0.03" />
                        <span class="partners__logo"><img src="{{ asset('images/partners/'.$partner['logo']) }}" alt="{{ $partner['name'] }}" loading="lazy" decoding="async"></span>
                        <span class="partners__name">{{ $partner['name'] }}</span>
                    </li>
                    @unless ($loop->last)
                        <li class="partners__link" aria-hidden="true">
                            <span class="partners__line"></span>
                            <span class="partners__hub"><svg viewBox="0 0 661.1 572.4" focusable="false"><use href="#lf-mark" /></svg></span>
                            <span class="partners__line"></span>
                        </li>
                    @endunless
                @endforeach
            </ul>
        </div>
    @else
    {{-- Many partners: an endless belt. The track holds the list twice so the loop seams invisibly; the copy is hidden from assistive tech. --}}
    <div class="partners__marquee">
        <div class="partners__track">
            @foreach ([false, true] as $copy)
                <ul class="partners__list" @if ($copy) aria-hidden="true" @else aria-label="{{ __('home.partners.list_label') }}" @endif>
                    @foreach ($partners as $partner)
                        <li class="partners__item">
                            <img src="{{ asset('images/partners/'.$partner['logo']) }}" alt="{{ $copy ? '' : $partner['name'] }}" loading="lazy" decoding="async">
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>
    @endif
</section>
