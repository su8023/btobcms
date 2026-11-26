@extends('layouts.app')

@section('content')
<section class="section">
    <div class="container container-narrow">
        <div class="section-head">
            <h1>Get Your Factory Featured</h1>
        </div>

        <div class="article">
            <h2>Featured Supplier Placement — 30 Days</h2>
            <p>
                Put your factory in front of qualified overseas buyers searching our sourcing catalog.
                Your company card appears at the top of the homepage and inside your product category,
                with a direct link to your own website or contact page.
            </p>

            <h3>What is included</h3>
            <ul>
                <li><strong>Homepage feature slot</strong> — your logo + one-line pitch, top of the homepage for 30 days.</li>
                <li><strong>Category page placement</strong> — pinned card at the top of one category page of your choice.</li>
                <li><strong>Dofollow company link</strong> — a direct link to the page you choose (website, Alibaba storefront or contact form).</li>
                <li><strong>Buyer inquiry routing</strong> — buyers who ask about your category via our RFQ form are told a featured supplier is available.</li>
            </ul>

            <h3>Who this is for</h3>
            <p>
                Factories and trading companies with real production capacity that want direct exposure to
                overseas buyers browsing our sourcing guides and catalog. We feature suppliers we have
                verified ourselves — your basic company information will be checked before the slot goes live.
            </p>

            <h3>Price</h3>
            <p><strong>{{ $priceLabel }}</strong> — one slot per category, first come first served.</p>
            <p>
                <a href="{{ $checkoutUrl }}" class="btn btn-primary" rel="noopener">Reserve the slot — secure checkout</a>
            </p>
            <p>
                Payment is processed securely by our payment provider. After payment you will receive a
                confirmation e-mail; send your logo, pitch line and target link in reply and your slot
                goes live within 24 hours after a short verification call or document check.
            </p>

            <h3>Process</h3>
            <ul>
                <li>1. Pay for the slot via the secure checkout above.</li>
                <li>2. Send us your company name, logo, one-line pitch and target link.</li>
                <li>3. We verify basic company registration information.</li>
                <li>4. Your feature slot goes live within 24 hours of verification and runs for 30 days.</li>
            </ul>

            <h3>Questions before paying?</h3>
            <p>
                Ask us first via the <a href="{{ localized_route('contact') }}">inquiry form</a> —
                we answer within 24 hours and can share current slot availability for your category.
            </p>
        </div>
    </div>
</section>
@endsection
