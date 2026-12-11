@extends('layouts.app')

@section('content')
<section class="section" id="buyer-faq-hub">
    <div class="container">
        @php
            // ponytail: hub hardcoded to Batch-4 slugs; move to a featured flag column when the hub grows
            $hubPosts = \App\Models\Post::whereIn('slug', [
                'how-to-verify-canton-fair-booth-real-factory-vs-trading-company',
                'transparent-pricing-vs-hidden-kickbacks-china-sourcing-agent-guide',
                'small-moq-negotiation-strategies-chinese-factories-for-new-brands',
                '1688-sourcing-aql-2-5-quality-control-fbm-prep-workflow',
            ])->select(['id', 'slug', 'title', 'excerpt', 'published_at', 'type', 'status'])->where('status', 'published')->orderBy('id')->get();
        @endphp
        <h2>{{ __('site.blog.hub_title') }}</h2>
        <p>{{ __('site.blog.hub_subtitle') }}</p>
        <div class="grid grid-3">
            @foreach($hubPosts as $post)
                <a class="post-card" href="{{ localized_route('blog.show', ['slug' => $post->slug]) }}">
                    <span class="post-card__date">{{ $post->published_on }}</span>
                    <h3>{{ $post->title }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $post->excerpt), 120) }}</p>
                    <span class="post-card__more">{{ __('site.blog.read_more') }} →</span>
                </a>
            @endforeach
        </div>
        <p style="margin-top:24px">
            <a class="btn btn--primary" href="{{ localized_route('contact') }}">{{ __('site.blog.hub_cta') }}</a>
        </p>
    </div>
</section>

<section class="page-head">
    <div class="container">
        <h1>{{ __('site.blog.title') }}</h1>
        <p>{{ __('site.blog.subtitle') }}</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if($posts->isEmpty())
            <p class="empty-state">—</p>
        @else
            <div class="grid grid-3">
                @foreach($posts as $post)
                    <a class="post-card" href="{{ localized_route('blog.show', ['slug' => $post->slug]) }}">
                        <span class="post-card__date">{{ $post->published_on }}</span>
                        <h3>{{ $post->title }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $post->excerpt), 140) }}</p>
                        <span class="post-card__more">{{ __('site.blog.read_more') }} →</span>
                    </a>
                @endforeach
            </div>
            {{ $posts->links('partials.pagination') }}
        @endif
    </div>
</section>
@endsection
