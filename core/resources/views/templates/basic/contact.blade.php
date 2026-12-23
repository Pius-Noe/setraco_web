@extends($activeTemplate . 'layouts.frontend')
@section('content')
    @php
        $content = getContent('contact_us.content', true);
        $phone = trim((string) data_get($content, 'data_values.contact_number', ''));
        $phoneHref = preg_replace('/[^0-9+]/', '', $phone);
        $email = trim((string) data_get($content, 'data_values.email_address', ''));
        $emailIsUsable = filter_var($email, FILTER_VALIDATE_EMAIL) && !str_ends_with(strtolower($email), '.local');
        $address = trim((string) (data_get($content, 'data_values.contact_address') ?: data_get($content, 'data_values.address', '')));
    @endphp
    <div class="contact-section padding-top padding-bottom">
        <div class="container">
            <div class="section-header">
                <p class="subtitle">SETRACO</p>
                <h2 class="title">{{ __(data_get($content, 'data_values.title') ?: 'Nous Contacter') }}</h2>
                <p>{{ __('Une question ou une demande d’information ? Écrivez-nous à l’aide du formulaire.') }}</p>
            </div>
            <div class="row g-4 justify-content-center mb-5">
                <div class="col-xl-4 col-md-6">
                    <div class="contact__item">
                        <div class="contact__icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact__body">
                            <h5 class="contact__title">{{ __('Téléphone') }}</h5>
                            <ul class="contact__info">
                                <li>
                                    @if ($phoneHref !== '')
                                        <a href="tel:{{ $phoneHref }}">{{ $phone }}</a>
                                    @else
                                        <span class="contact__pending">{{ __('Téléphone à confirmer') }}</span>
                                    @endif
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="contact__item">
                        <div class="contact__icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact__body">
                            <h5 class="contact__title">{{ __('E-mail') }}</h5>
                            <ul class="contact__info">
                                <li>
                                    @if ($emailIsUsable)
                                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                                    @else
                                        <span class="contact__pending">{{ __('Adresse e-mail à confirmer') }}</span>
                                    @endif
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="contact__item">
                        <div class="contact__icon">
                            <i class="fas fa-map-marker"></i>
                        </div>
                        <div class="contact__body">
                            <h5 class="contact__title">{{ __('Adresse') }}</h5>
                            <ul class="contact__info">
                                <li>
                                    @if ($address !== '')
                                        <span>{{ __($address) }}</span>
                                    @else
                                        <span class="contact__pending">{{ __('Adresse à confirmer') }}</span>
                                    @endif
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-wrapper">
                <h3 class="title text-center cl-white mb-20 mb-lg-4">{{ __('Envoyez-nous un message') }}</h3>
                <form class="contact-form row mb--25 verify-gcaptcha" action="{{ route('contact') }}" method="POST">
                    @csrf
                    <div class="col-md-6">
                        <div class="contact-form-group">
                            <label for="name">{{ __('Nom') }}</label>
                            <input type="text" placeholder="{{ __('Votre nom') }}" id="name"
                                value="@if (auth()->user()){{ auth()->user()->fullname }}@else{{ old('name') }}@endif"
                                @if (auth()->user()) readonly @endif required name="name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="contact-form-group">
                            <label for="email">{{ __('E-mail') }}</label>
                            <input type="email" placeholder="{{ __('Votre adresse e-mail') }}" id="email"
                                value="@if (auth()->user()) {{ auth()->user()->email }} @else {{ old('email') }} @endif"
                                @if (auth()->user()) readonly @endif required name="email">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="contact-form-group">
                            <label for="subject">{{ __('Sujet') }}</label>
                            <input type="text" placeholder="{{ __('Objet de votre demande') }}" id="subject"
                                value="{{ old('subject') }}" required name="subject">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="contact-form-group">
                            <label for="message">{{ __('Message') }}</label>
                            <textarea name="message" id="message" placeholder="{{ __('Écrivez votre message') }}" required="">{{ old('message') }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <x-captcha />
                    </div>

                    <div class="col-md-12">
                        <div class="contact-form-group">
                            <button type="submit" class="w-100">{{ __('Envoyer le message') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
