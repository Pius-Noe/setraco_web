<header class="header-section">
    <div class="container">
        <div class="header-wrapper">
            <div class="logo">
                <a href="{{ route('home') }}">
                    <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png') }}" alt="logo">
                </a>
            </div>
            <ul class="menu">
                <li>
                    <a href="{{ route('home') }}">@lang('Accueil')</a>
                </li>

                <li>
                    <a href="{{ route('about') }}">@lang('À propos')</a>
                </li>

                @foreach ($pages as $k => $data)
                    @continue(in_array($data->slug, ['a-propos', 'semences'], true))
                    <li><a href="{{ route('pages', [$data->slug]) }}">{{ __($data->name) }}</a></li>
                @endforeach

                {{-- Phase 2 J4 : lien Plan MLM retiré --}}

                <li>
                    <a href="{{ route('blog') }}">@lang('Nos Activités')</a>
                </li>

                <li>
                    <a href="{{ route('contact') }}">@lang('Nous Contacter')</a>
                </li>
            </ul>
            <div class="right-area ms-lg-0 ms-auto">
                
                @if ($general->language == 1)
                    <select name="language" class="select-bar langSel">
                        @foreach ($language as $item)
                            <option value="{{ $item->code }}" @if (session('lang') == $item->code) selected @endif>
                                {{ __($item->name) }}</option>
                        @endforeach
                    </select>
                @endif

            </div>
            <div class="header-bar ms-2 ms-md-4">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
</header>
