@use('App\Support\ServiceLink')
@php
    $services = trans('services.items');
    $contact = config('lifopu.contact');
    $cta = $cta ?? true;
@endphp
<footer class="footer @if ($cta) footer--cta @endif" data-sky="night">
    {{-- Next stop: the call to action, built into the top of the footer on every page. --}}
    @if ($cta)
        <div class="footer__cta container">
            <section class="fcta" data-pattern-zone data-spine-label="{{ __('common.nav.contact') }}" aria-labelledby="fcta-title">
                <x-pattern class="fcta__pattern" scale="0.045" interactive />
                <div class="fcta__sun" aria-hidden="true"></div>
                <svg class="fcta__mark" viewBox="0 0 661.1 572.4" aria-hidden="true" focusable="false"><use href="#lf-mark" /></svg>

                <div class="fcta__copy">
                    <p class="fcta__eyebrow">{{ __('home.cta.eyebrow') }}</p>
                    <h2 id="fcta-title" class="fcta__title" data-split>{{ __('home.cta.title') }}</h2>
                    <p class="fcta__lede">{{ __('home.cta.lede') }}</p>
                </div>
                <div class="fcta__actions">
                    <a href="{{ $ctaHref ?? route('team') }}" class="btn btn--light btn--lg">{{ $ctaLabel ?? __('common.actions.contact_team') }} <span aria-hidden="true">→</span></a>
                    <a href="tel:{{ $contact['phone_href'] }}" class="btn btn--ghost-light btn--lg">{{ __('common.actions.call') }} {{ $contact['phone'] }}</a>
                </div>
            </section>
        </div>
    @endif
    <div class="footer__road" aria-hidden="true"><span></span></div>
    <div class="footer__inner container">
        <div class="footer__brand">
            <a href="{{ route('home') }}" class="footer__logo"
                aria-label="{{ config('lifopu.company.name') }}: {{ __('common.nav.home') }}">
                <x-logo variant="stacked" title="" />
            </a>
            <p class="footer__tagline">{{ config('lifopu.company.tagline') }}</p>
        </div>

        <nav class="footer__col" aria-labelledby="footer-explore">
            <h2 id="footer-explore" class="footer__heading">{{ __('common.footer.explore') }}</h2>
            <ul>
                <li><a href="{{ route('about') }}">{{ __('common.nav.about') }}</a></li>
                <li><a href="{{ route('services') }}">{{ __('common.nav.services') }}</a></li>
                <li><a href="{{ route('sustainability') }}">{{ __('common.nav.sustainability') }}</a></li>
                <li><a href="{{ route('contact') }}">{{ __('common.nav.contact') }}</a></li>
            </ul>
        </nav>

        <nav class="footer__col" aria-labelledby="footer-services">
            <h2 id="footer-services" class="footer__heading">{{ __('common.footer.services') }}</h2>
            <ul>
                @foreach ($services as $slug => $service)
                    <li><a href="{{ ServiceLink::href($slug) }}" {{ ServiceLink::attributes($slug) }}>{{ $service['title'] }}{{ ServiceLink::marker($slug) }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="footer__col">
            <h2 class="footer__heading">{{ __('common.footer.contact') }}</h2>
            <address class="footer__contact">
                @foreach (config('lifopu.office') as $key => $office)
                    <a href="{{ $office['map'] }}" target="_blank" rel="noopener" class="footer__office">
                        <span class="footer__office-tag">{{ __('common.office.' . $key) }}</span>
                        {{ $office['name'] }}{{ $office['street'] ? ', ' . $office['street'] : '' }},
                        {{ $office['city'] }}<span class="ext-mark" aria-hidden="true">↗</span><span class="sr-only">
                            ({{ __('common.opens_new_tab', ['site' => 'Google Maps']) }})</span>
                    </a>
                @endforeach
            </address>
            @if (count(config('lifopu.social')))
                <ul class="footer__social">
                    @foreach (config('lifopu.social') as $network => $url)
                        <li><a href="{{ $url }}" rel="me noopener" target="_blank">{{ ucfirst($network) }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="footer__legal container">
        <p>© {{ now()->year }} {{ config('lifopu.company.name') }}. {{ __('common.footer.rights') }}</p>
        <p class="footer__credit">{{ __('common.footer.credit') }} <a href="https://drongotechnology.com/" target="_blank" rel="noopener">Drongo Technology</a></p>
        <ul>
            <li><a href="{{ route('privacy') }}">{{ __('common.footer.privacy') }}</a></li>
            <li><a href="{{ route('sitemap') }}">{{ __('common.footer.sitemap') }}</a></li>
            <li><a href="#main" class="footer__top">{{ __('common.footer.top') }} <span aria-hidden="true">↑</span></a>
            </li>
        </ul>
    </div>
</footer>