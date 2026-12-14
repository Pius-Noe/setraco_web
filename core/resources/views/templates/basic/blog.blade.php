@extends($activeTemplate.'layouts.frontend')
@section('content')
<section class="blog-section padding-top padding-bottom">
    <div class="container">
        <div class="section-header">
            <p class="subtitle">SETRACO</p>
            <h2 class="title">Nos Activités</h2>
            <p>Découvrez les projets, les actualités et les réalisations de SETRACO.</p>
        </div>

        @if ($blogs->count())
            <div class="row justify-content-center mb-30-none">
                @foreach($blogs as $element)
                    <div class="col-md-6 col-xl-4 col-sm-10">
                        <article class="post-item">
                            <div class="post-thumb c-thumb">
                                <a href="{{ route('blog.details', [$element->id, slug($element->data_values->title)]) }}">
                                    <img src="{{ getImage('assets/images/frontend/blog/thumb_'. @$element->data_values->blog_image, '370x275')}}" alt="{{ __(@$element->data_values->title) }}">
                                </a>
                            </div>
                            <div class="post-content">
                                <div class="blog-header">
                                    <h3 class="title">
                                        <a href="{{ route('blog.details', [$element->id, slug($element->data_values->title)]) }}">{{__(@$element->data_values->title)}}</a>
                                    </h3>
                                </div>
                                <div class="meta-post">
                                    <span class="date"><i class="flaticon-calendar" aria-hidden="true"></i> {{ showDateTime($element->created_at, 'd M Y') }}</span>
                                </div>
                                <div class="entry-content">
                                    <p>{{ strlimit(strip_tags(@$element->data_values->description_nic), 160) }}</p>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            {{ paginateLinks($blogs) }}
        @else
            <div class="activity-empty-state text-center">
                <div class="activity-empty-state__icon" aria-hidden="true"><i class="fas fa-folder-open"></i></div>
                <h3>Aucune activité publiée pour le moment</h3>
                <p>Les informations sur nos projets seront présentées ici prochainement.</p>
                <a href="{{ route('contact') }}" class="custom-button theme hover-cl-light">Nous contacter</a>
            </div>
        @endif
    </div>
</section>
@endsection


