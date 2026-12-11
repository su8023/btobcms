@extends('layouts.app')

@section('content')
@php
$loc = app()->getLocale();
$ui = [
    'en' => [
        'eyebrow' => 'OCEAN FREIGHT · CONTAINER UTILIZATION',
        'h1' => 'Carton CBM & Container Load Calculator',
        'sub' => 'Compute total shipment volume (CBM), gross weight, and optimal container fit across LCL, 20GP, 40GP, and 40HQ.',
        'in_title' => 'Master Carton Dimensions',
        'l' => 'Length', 'w' => 'Width', 'h' => 'Height',
        'ctns' => 'Total Cartons', 'gw' => 'Gross Weight / Carton',
        'out_eyebrow' => 'SHIPMENT LOAD SUMMARY',
        'total_cbm' => 'Total Volume (CBM)',
        'rec' => 'Recommended Mode',
        'total_gw' => 'Total Gross Weight',
        'per_ctn' => 'Volume / Carton',
        'fill_20' => '20GP Fill (28 CBM)',
        'fill_40hq' => '40HQ Fill (68 CBM)',
        'cta' => 'Request Freight + Factory Consolidation Quote ↓',
    ],
    'de' => [
        'eyebrow' => 'SEEFRACHT · CONTAINERAUSLASTUNG',
        'h1' => 'CBM- & Container-Beladungsrechner',
        'sub' => 'Berechnen Sie Gesamtvolumen (CBM), Bruttogewicht und die optimale Containergröße (LCL, 20GP, 40GP, 40HQ).',
        'in_title' => 'Umkarton-Maße',
        'l' => 'Länge', 'w' => 'Breite', 'h' => 'Höhe',
        'ctns' => 'Anzahl Kartons', 'gw' => 'Bruttogewicht / Karton',
        'out_eyebrow' => 'LADUNGS-ERGEBNIS',
        'total_cbm' => 'Gesamtvolumen (CBM)',
        'rec' => 'Empfohlene Versandart',
        'total_gw' => 'Gesamtgewicht (Brutto)',
        'per_ctn' => 'Volumen / Karton',
        'fill_20' => '20GP Auslastung (28 CBM)',
        'fill_40hq' => '40HQ Auslastung (68 CBM)',
        'cta' => 'Fracht- & Konsolidierungsangebot anfragen ↓',
    ],
];
$u = $ui[$loc] ?? $ui['en'];
@endphp

<section class="page-head">
    <div class="container">
        <span class="section-eyebrow" style="color:var(--dark-muted);">{{ $u['eyebrow'] }}</span>
        <h1>{{ $u['h1'] }}</h1>
        <p>{{ $u['sub'] }}</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @include('tools._tabs')

        <div class="tool-shell">
            <div class="tool-panel">
                <div class="tool-panel__head">
                    <h2 class="tool-panel__title">{{ $u['in_title'] }}</h2>
                    <span class="tool-spec-tag">CM → CBM</span>
                </div>
                <div class="tool-form-grid">
                    <div class="tool-field">
                        <label class="tool-label" for="cbm-l">{{ $u['l'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="cbm-l" type="number" step="0.1" min="1" value="50"><span class="tool-unit">cm</span></div>
                    </div>
                    <div class="tool-field">
                        <label class="tool-label" for="cbm-w">{{ $u['w'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="cbm-w" type="number" step="0.1" min="1" value="40"><span class="tool-unit">cm</span></div>
                    </div>
                    <div class="tool-field">
                        <label class="tool-label" for="cbm-h">{{ $u['h'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="cbm-h" type="number" step="0.1" min="1" value="35"><span class="tool-unit">cm</span></div>
                    </div>
                    <div class="tool-field">
                        <label class="tool-label" for="cbm-ctns">{{ $u['ctns'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="cbm-ctns" type="number" step="1" min="1" value="260"><span class="tool-unit">ctns</span></div>
                    </div>
                    <div class="tool-field tool-field--full">
                        <label class="tool-label" for="cbm-gw">{{ $u['gw'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="cbm-gw" type="number" step="0.1" min="0.1" value="14.5"><span class="tool-unit">kg</span></div>
                    </div>
                </div>
            </div>

            <div class="tool-readout">
                <div class="tool-readout__eyebrow">{{ $u['out_eyebrow'] }}</div>
                <div class="tool-readout__primary">
                    <div>
                        <div class="tool-readout__sub">{{ $u['total_cbm'] }}</div>
                        <div class="tool-readout__big" id="cbm-out-total">18.20</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="tool-readout__sub">{{ $u['rec'] }}</div>
                        <div class="tool-readout__big" id="cbm-out-rec" style="color:var(--accent);">1 × 20GP</div>
                    </div>
                </div>

                <div class="tool-metrics">
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['total_gw'] }}</div>
                        <div class="tool-metric__v" id="cbm-out-gw">3,770 kg</div>
                    </div>
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['per_ctn'] }}</div>
                        <div class="tool-metric__v" id="cbm-out-one">0.070 m³</div>
                    </div>
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['fill_20'] }}</div>
                        <div class="tool-metric__v tool-metric__v--ok" id="cbm-out-20">65.0%</div>
                    </div>
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['fill_40hq'] }}</div>
                        <div class="tool-metric__v" id="cbm-out-40hq">26.8%</div>
                    </div>
                </div>

                <a href="#rfq" id="cbm-rfq-btn" class="btn btn-primary" style="width:100%;justify-content:center;">{{ $u['cta'] }}</a>
            </div>
        </div>
    </div>
</section>

@include('partials.rfq-cta', ['source' => 'tool_cbm'])

<script>
(function(){
    const ids = ['cbm-l','cbm-w','cbm-h','cbm-ctns','cbm-gw'];
    const g = id => parseFloat(document.getElementById(id).value || '0');
    function calc(){
        const one = (Math.max(1,g('cbm-l')) * Math.max(1,g('cbm-w')) * Math.max(1,g('cbm-h'))) / 1000000;
        const ctns = Math.max(1, g('cbm-ctns'));
        const total = one * ctns;
        const gw = ctns * Math.max(0.1, g('cbm-gw'));
        let rec = 'LCL';
        if (total > 68) rec = Math.ceil(total / 68) + ' × 40HQ';
        else if (total > 58) rec = '1 × 40HQ';
        else if (total > 28) rec = '1 × 40GP';
        else if (total >= 15) rec = '1 × 20GP';

        document.getElementById('cbm-out-total').textContent = total.toFixed(2);
        document.getElementById('cbm-out-rec').textContent = rec;
        document.getElementById('cbm-out-gw').textContent = Math.round(gw).toLocaleString() + ' kg';
        document.getElementById('cbm-out-one').textContent = one.toFixed(3) + ' m³';
        document.getElementById('cbm-out-20').textContent = Math.min(999, total / 28 * 100).toFixed(1) + '%';
        document.getElementById('cbm-out-40hq').textContent = Math.min(999, total / 68 * 100).toFixed(1) + '%';
    }
    ids.forEach(id => document.getElementById(id).addEventListener('input', calc));
    document.getElementById('cbm-rfq-btn').addEventListener('click', function(){
        const msg = document.querySelector('#rfq textarea[name="message"]');
        if (msg) {
            msg.value = `Freight & Consolidation Inquiry — ${g('cbm-ctns')} ctns (${g('cbm-l')}×${g('cbm-w')}×${g('cbm-h')} cm) | Total: ${document.getElementById('cbm-out-total').textContent} CBM / ${document.getElementById('cbm-out-gw').textContent} | Mode: ${document.getElementById('cbm-out-rec').textContent}.`;
        }
    });
    calc();
})();
</script>
@endsection
