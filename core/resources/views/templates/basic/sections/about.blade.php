@php
    $content = getContent('about.content', true);
    $pillars = getContent('about.element', false, null, true);
    $heading = data_get($content, 'data_values.heading') ?: 'SETRACO — Seed Trade Company';
    $subHeading = data_get($content, 'data_values.sub_heading') ?: 'Imbuto yo Kwizera · Semences de confiance au Burundi';
    $motto = data_get($content, 'data_values.motto') ?: 'Imbuto yo Kwizera';
    $description = data_get($content, 'data_values.description')
        ?: 'Basée à Ngozi au Burundi, SETRACO (Seed Trade Company) est une société privée engagée dans la production, la sélection et la diffusion de semences agricoles de qualité, dans la continuité de la mission SETRACO / SETRA.';
    $mission = data_get($content, 'data_values.mission')
        ?: 'Nous travaillons aux côtés des producteurs multiplicateurs, des coopératives agricoles et des programmes de développement rural afin de sécuriser l’accès à des semences performantes, adaptées aux terroirs burundais.';
    $location = data_get($content, 'data_values.location') ?: 'Ngozi, Burundi';
    $buttonText = data_get($content, 'data_values.button_text') ?: 'Découvrir nos activités';
    $buttonUrl = data_get($content, 'data_values.button_url') ?: route('blog');
    $videoLink = trim((string) data_get($content, 'data_values.video_link', ''));
    $imageFile = data_get($content, 'data_values.video_background_image') ?: 'setraco_about_terrain.jpg';
@endphp
<section class="about-section padding-top padding-bottom">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-content">
                    <span class="setraco-badge">{{ __($motto) }}</span>
                    <div class="section-header margin-olpo left-style mt-2">
                        <h2 class="title">{{ __($heading) }}</h2>
                        <p class="setraco-lead">{{ __($subHeading) }}</p>
                    </div>
                    <p>{{ __($description) }}</p>
                    <p class="mt-3">{{ __($mission) }}</p>

                    <div class="setraco-meta-strip mt-4">
                        <div class="setraco-meta-strip__item">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <span><strong>{{ __('Implantation') }} :</strong> {{ __($location) }}</span>
                        </div>
                        <div class="setraco-meta-strip__item">
                            <i class="fas fa-seedling" aria-hidden="true"></i>
                            <span><strong>{{ __('Vocation') }} :</strong> {{ __('Production & accompagnement semencier') }}</span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url($buttonUrl) }}" class="custom-button theme">{{ __($buttonText) }}</a>
                        <a href="{{ route('contact') }}" class="custom-button setraco-btn-outline">{{ __('Nous contacter') }}</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="setraco-media-frame">
                    <img src="{{ getImage('assets/images/frontend/about/' . $imageFile, '595x400') }}"
                        alt="{{ __($heading) }}" class="w-100">
                    @if ($videoLink !== '')
                        <a href="{{ $videoLink }}" class="video-button popup" aria-label="{{ __('Voir la vidéo') }}">
                            <i class="fas fa-play"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if ($pillars && $pillars->count())
            <div class="row g-4 mt-5">
                @foreach ($pillars as $pillar)
                    <div class="col-md-4">
                        <div class="setraco-card h-100">
                            <div class="setraco-card__icon">
                                @php echo @$pillar->data_values->icon ?: '<i class="fas fa-seedling"></i>' @endphp
                            </div>
                            <h4 class="setraco-card__title">{{ __(@$pillar->data_values->title) }}</h4>
                            <p class="mb-0">{{ __(@$pillar->data_values->description) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
