{{-- 询盘 CTA：文章/类目页是自然搜索的主要落地页，2026-12-09 起直接内嵌询盘表单 --}}
<section class="section section--alt" id="rfq">
    <div class="container container--narrow">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">{{ __('site.cta.quote') }}</span>
                <h2>{{ __('site.home.form_card_title') }}</h2>
            </div>
        </div>
        <div class="panel-card">
            @include('partials.inquiry-form', ['source' => $source ?? 'article'])
        </div>
    </div>
</section>
