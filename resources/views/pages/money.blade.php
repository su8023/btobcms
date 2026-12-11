@extends('layouts.app')

{{-- 钱页模板：长文 HTML 来自 lang/{locale}/money.php，H1 与正文分离便于 SEO 覆盖关键词 --}}
@section('content')
<section class="page-head">
    <div class="container">
        <h1>{{ $h1 }}</h1>
    </div>
</section>

<section class="section">
    <div class="container container--narrow">
        <article class="article-body money-page">
            {!! $body !!}
        </article>
    </div>
</section>

<section class="section section--alt" id="rfq">
    <div class="container container--narrow">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">{{ __('site.cta.quote') }}</span>
                <h2>{{ __('site.home.form_card_title') }}</h2>
            </div>
        </div>
        <div class="panel-card">
            @include('partials.inquiry-form', ['source' => $source])
        </div>
    </div>
</section>
@endsection
