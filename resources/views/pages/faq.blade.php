@extends('layouts.app')

@section('content')
<section class="section">
    <div class="container container-narrow">
        <div class="section-head">
            <h1>{{ __('site.faq.title') }}</h1>
        </div>

        <div class="article">
            @if(!empty($general) && $general->isNotEmpty())
                <h2>{{ __('site.faq.title') }}</h2>
                <div class="faq-list">
                    @foreach($general as $item)
                        <details class="faq-item">
                            <summary>{{ $item['q'] }}</summary>
                            <p class="faq-item__a">{{ $item['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            @endif

            @foreach($grouped as $group)
                <h2><a href="{{ $group['url'] }}">{{ $group['title'] }}</a></h2>
                <div class="faq-list">
                    @foreach($group['items'] as $item)
                        <details class="faq-item">
                            <summary>{{ $item['q'] }}</summary>
                            <p class="faq-item__a">{{ $item['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            @endforeach
        </div>

        <p>
            <a href="{{ localized_route('contact') }}" class="btn btn-primary">{{ __('site.cta.quote') }}</a>
        </p>
    </div>
</section>
@endsection
