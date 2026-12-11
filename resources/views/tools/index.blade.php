@extends('layouts.app')

@section('content')
@php
$loc = app()->getLocale();
$copy = [
    'en' => [
        'eyebrow' => 'ENGINEERING & PROCUREMENT UTILITIES',
        'h1' => 'China Sourcing & QC Calculators',
        'sub' => 'Verify inspection sample sizes, landed DDP unit costs, and container utilization before issuing a PO or booking pre-shipment QC.',
        'c1_tag' => 'ISO 2859-1:1999',
        'c1_t' => 'AQL 2.5 Sample Size Calculator',
        'c1_d' => 'Compute exact code letter, sample size, and Major/Minor Accept-Reject thresholds across Inspection Levels I, II, and III.',
        'c2_tag' => 'INCOTERMS 2020',
        'c2_t' => 'FOB → DDP Landed Cost & Margin',
        'c2_d' => 'Factor unit FOB, ocean/air freight, import duty, VAT, and inspection fees into your true warehouse landed cost and gross margin.',
        'c3_tag' => '20GP / 40GP / 40HQ',
        'c3_t' => 'Carton CBM & Container Load',
        'c3_d' => 'Calculate total shipment CBM, gross weight, container fill percentage, and LCL vs. FCL threshold.',
        'open' => 'Open Calculator →',
    ],
    'de' => [
        'eyebrow' => 'EINKAUFS- & QUALITÄTSWERKZEUGE',
        'h1' => 'China-Beschaffungs- & QS-Rechner',
        'sub' => 'Prüfen Sie AQL-Stichproben, reale DDP-Einstandspreise und Containerauslastung vor Bestellung oder Endkontrolle.',
        'c1_tag' => 'ISO 2859-1:1999',
        'c1_t' => 'AQL 2,5 Stichprobenrechner',
        'c1_d' => 'Exakter Kennbuchstabe, Stichprobenumfang und Annahme-/Rückweisungszahlen für Stufe I, II und III.',
        'c2_tag' => 'INCOTERMS 2020',
        'c2_t' => 'FOB → DDP Einstandspreis & Marge',
        'c2_d' => 'Kalkulieren Sie Stück-FOB, Fracht, Zoll, EUSt und Inspektionskosten bis ins deutsche Lager.',
        'c3_tag' => '20GP / 40GP / 40HQ',
        'c3_t' => 'CBM- & Container-Beladung',
        'c3_d' => 'Gesamtvolumen in CBM, Bruttogewicht, Auslastung in % und LCL- vs. FCL-Empfehlung.',
        'open' => 'Rechner öffnen →',
    ],
];
$c = $copy[$loc] ?? $copy['en'];
@endphp

<section class="page-head">
    <div class="container">
        <span class="section-eyebrow" style="color:var(--dark-muted);">{{ $c['eyebrow'] }}</span>
        <h1>{{ $c['h1'] }}</h1>
        <p>{{ $c['sub'] }}</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @include('tools._tabs')

        <div class="grid grid-3">
            <a href="{{ localized_route('tools.aql') }}" class="tool-panel" style="display:flex;flex-direction:column;justify-content:space-between;gap:1rem;">
                <div>
                    <span class="tool-spec-tag">{{ $c['c1_tag'] }}</span>
                    <h2 style="margin:.75rem 0 .4rem;font-size:var(--fs-lg);">{{ $c['c1_t'] }}</h2>
                    <p style="color:var(--muted);margin:0;">{{ $c['c1_d'] }}</p>
                </div>
                <span style="font-weight:700;color:var(--accent);">{{ $c['open'] }}</span>
            </a>

            <a href="{{ localized_route('tools.landed_cost') }}" class="tool-panel" style="display:flex;flex-direction:column;justify-content:space-between;gap:1rem;">
                <div>
                    <span class="tool-spec-tag">{{ $c['c2_tag'] }}</span>
                    <h2 style="margin:.75rem 0 .4rem;font-size:var(--fs-lg);">{{ $c['c2_t'] }}</h2>
                    <p style="color:var(--muted);margin:0;">{{ $c['c2_d'] }}</p>
                </div>
                <span style="font-weight:700;color:var(--accent);">{{ $c['open'] }}</span>
            </a>

            <a href="{{ localized_route('tools.cbm') }}" class="tool-panel" style="display:flex;flex-direction:column;justify-content:space-between;gap:1rem;">
                <div>
                    <span class="tool-spec-tag">{{ $c['c3_tag'] }}</span>
                    <h2 style="margin:.75rem 0 .4rem;font-size:var(--fs-lg);">{{ $c['c3_t'] }}</h2>
                    <p style="color:var(--muted);margin:0;">{{ $c['c3_d'] }}</p>
                </div>
                <span style="font-weight:700;color:var(--accent);">{{ $c['open'] }}</span>
            </a>
        </div>
    </div>
</section>

@include('partials.rfq-cta', ['source' => 'tools_hub'])
@endsection
