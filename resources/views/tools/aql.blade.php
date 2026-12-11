@extends('layouts.app')

@section('content')
@php
$loc = app()->getLocale();
$ui = [
    'en' => [
        'eyebrow' => 'ISO 2859-1:1999 · NORMAL INSPECTION',
        'h1' => 'AQL Sample Size & Defect Calculator',
        'sub' => 'Determine the exact sample size, Accept (Ac), and Reject (Re) limits for pre-shipment quality inspection in China.',
        'in_title' => 'Lot Parameters',
        'lot' => 'Order / Lot Quantity',
        'level' => 'General Inspection Level',
        'maj_aql' => 'Major Defects AQL',
        'min_aql' => 'Minor Defects AQL',
        'out_eyebrow' => 'INSPECTION PLAN OUTPUT',
        'sample' => 'Sample Size (Units)',
        'code' => 'Code Letter',
        'crit' => 'Critical (AQL 0)',
        'maj' => 'Major (Ac / Re)',
        'min' => 'Minor (Ac / Re)',
        'cta' => 'Book AQL Inspection for This Lot ↓',
        'ref_title' => 'ISO 2859-1 Single Sampling Reference (Normal)',
    ],
    'de' => [
        'eyebrow' => 'ISO 2859-1:1999 · NORMALE PRÜFUNG',
        'h1' => 'AQL Stichproben- & Fehlerrechner',
        'sub' => 'Berechnen Sie Stichprobenumfang sowie Annahme- (Ac) und Rückweisungszahlen (Re) für Ihre Endkontrolle in China.',
        'in_title' => 'Los-Parameter',
        'lot' => 'Bestell- / Losgröße',
        'level' => 'Prüfniveau (General Level)',
        'maj_aql' => 'AQL Hauptfehler (Major)',
        'min_aql' => 'AQL Nebenfehler (Minor)',
        'out_eyebrow' => 'PRÜFPLAN-ERGEBNIS',
        'sample' => 'Stichprobenumfang (Stk.)',
        'code' => 'Kennbuchstabe',
        'crit' => 'Kritisch (AQL 0)',
        'maj' => 'Hauptfehler (Ac / Re)',
        'min' => 'Nebenfehler (Ac / Re)',
        'cta' => 'AQL-Inspektion für dieses Los anfragen ↓',
        'ref_title' => 'ISO 2859-1 Referenztabelle (Normale Prüfung)',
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
                    <span class="tool-spec-tag">ISO 2859-1</span>
                </div>
                <div class="tool-form-grid">
                    <div class="tool-field tool-field--full">
                        <label class="tool-label" for="aql-lot">{{ $u['lot'] }}</label>
                        <div class="tool-input-wrap">
                            <input class="tool-input" id="aql-lot" type="number" min="2" max="1000000" value="3000">
                            <span class="tool-unit">pcs</span>
                        </div>
                    </div>
                    <div class="tool-field tool-field--full">
                        <label class="tool-label" for="aql-level">{{ $u['level'] }}</label>
                        <div class="tool-input-wrap">
                            <select class="tool-select" id="aql-level">
                                <option value="I">Level I (Reduced)</option>
                                <option value="II" selected>Level II (Standard Default)</option>
                                <option value="III">Level III (Tightened)</option>
                            </select>
                        </div>
                    </div>
                    <div class="tool-field">
                        <label class="tool-label" for="aql-major">{{ $u['maj_aql'] }}</label>
                        <div class="tool-input-wrap">
                            <select class="tool-select" id="aql-major">
                                <option value="0.65">0.65</option>
                                <option value="1.0">1.0</option>
                                <option value="1.5">1.5</option>
                                <option value="2.5" selected>2.5 (Standard)</option>
                                <option value="4.0">4.0</option>
                            </select>
                        </div>
                    </div>
                    <div class="tool-field">
                        <label class="tool-label" for="aql-minor">{{ $u['min_aql'] }}</label>
                        <div class="tool-input-wrap">
                            <select class="tool-select" id="aql-minor">
                                <option value="1.5">1.5</option>
                                <option value="2.5">2.5</option>
                                <option value="4.0" selected>4.0 (Standard)</option>
                                <option value="6.5">6.5</option>
                            </select>
                        </div>
                    </div>
                </div>

                <h3 style="margin-top:1.5rem;font-size:var(--fs-sm);color:var(--muted);">{{ $u['ref_title'] }}</h3>
                <div style="overflow-x:auto;">
                    <table class="tool-table" id="aql-ref-table">
                        <thead><tr><th>Code</th><th>Sample</th><th>1.0</th><th>1.5</th><th>2.5</th><th>4.0</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            <div class="tool-readout">
                <div class="tool-readout__eyebrow">{{ $u['out_eyebrow'] }}</div>
                <div class="tool-readout__primary">
                    <div>
                        <div class="tool-readout__sub">{{ $u['sample'] }}</div>
                        <div class="tool-readout__big" id="out-sample">125</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="tool-readout__sub">{{ $u['code'] }}</div>
                        <div class="tool-readout__big" id="out-code" style="color:var(--accent);">K</div>
                    </div>
                </div>

                <div class="tool-metrics">
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['crit'] }}</div>
                        <div class="tool-metric__v tool-metric__v--bad">0 / 1</div>
                    </div>
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['maj'] }}</div>
                        <div class="tool-metric__v tool-metric__v--ok" id="out-major">7 / 8</div>
                    </div>
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['min'] }}</div>
                        <div class="tool-metric__v tool-metric__v--warn" id="out-minor">10 / 11</div>
                    </div>
                    <div class="tool-metric">
                        <div class="tool-metric__k">Est. Inspection</div>
                        <div class="tool-metric__v" id="out-mandays">1 man-day</div>
                    </div>
                </div>

                <a href="#rfq" id="aql-rfq-btn" class="btn btn-primary" style="width:100%;justify-content:center;">{{ $u['cta'] }}</a>
            </div>
        </div>
    </div>
</section>

@include('partials.rfq-cta', ['source' => 'tool_aql'])

<script>
(function(){
    const LOTS = [
        [2, 8, 'A','A','B'], [9, 15, 'A','B','C'], [16, 25, 'B','C','D'],
        [26, 50, 'C','D','E'], [51, 90, 'C','E','F'], [91, 150, 'D','F','G'],
        [151, 280, 'E','G','H'], [281, 500, 'F','H','J'], [501, 1200, 'G','J','K'],
        [1201, 3200, 'H','K','L'], [3201, 10000, 'J','L','M'], [10001, 35000, 'K','M','N'],
        [35001, 150000, 'L','N','P'], [150001, 500000, 'M','P','Q'], [500001, 1e9, 'N','Q','R']
    ];
    // ISO 2859-1 Normal Single Sampling: [sample, {aql: [Ac, Re]}]
    const PLANS = {
        'A': [2,   {'0.65':[0,1],'1.0':[0,1],'1.5':[0,1],'2.5':[0,1],'4.0':[0,1],'6.5':[0,1]}],
        'B': [3,   {'0.65':[0,1],'1.0':[0,1],'1.5':[0,1],'2.5':[0,1],'4.0':[0,1],'6.5':[0,1]}],
        'C': [5,   {'0.65':[0,1],'1.0':[0,1],'1.5':[0,1],'2.5':[0,1],'4.0':[0,1],'6.5':[1,2]}],
        'D': [8,   {'0.65':[0,1],'1.0':[0,1],'1.5':[0,1],'2.5':[0,1],'4.0':[1,2],'6.5':[1,2]}],
        'E': [13,  {'0.65':[0,1],'1.0':[0,1],'1.5':[0,1],'2.5':[1,2],'4.0':[1,2],'6.5':[2,3]}],
        'F': [20,  {'0.65':[0,1],'1.0':[0,1],'1.5':[1,2],'2.5':[1,2],'4.0':[2,3],'6.5':[3,4]}],
        'G': [32,  {'0.65':[0,1],'1.0':[1,2],'1.5':[1,2],'2.5':[2,3],'4.0':[3,4],'6.5':[5,6]}],
        'H': [50,  {'0.65':[1,2],'1.0':[1,2],'1.5':[2,3],'2.5':[3,4],'4.0':[5,6],'6.5':[7,8]}],
        'J': [80,  {'0.65':[1,2],'1.0':[2,3],'1.5':[3,4],'2.5':[5,6],'4.0':[7,8],'6.5':[10,11]}],
        'K': [125, {'0.65':[2,3],'1.0':[3,4],'1.5':[5,6],'2.5':[7,8],'4.0':[10,11],'6.5':[14,15]}],
        'L': [200, {'0.65':[3,4],'1.0':[5,6],'1.5':[7,8],'2.5':[10,11],'4.0':[14,15],'6.5':[21,22]}],
        'M': [315, {'0.65':[5,6],'1.0':[7,8],'1.5':[10,11],'2.5':[14,15],'4.0':[21,22],'6.5':[21,22]}],
        'N': [500, {'0.65':[7,8],'1.0':[10,11],'1.5':[14,15],'2.5':[21,22],'4.0':[21,22],'6.5':[21,22]}],
        'P': [800, {'0.65':[10,11],'1.0':[14,15],'1.5':[21,22],'2.5':[21,22],'4.0':[21,22],'6.5':[21,22]}],
        'Q': [1250,{'0.65':[14,15],'1.0':[21,22],'1.5':[21,22],'2.5':[21,22],'4.0':[21,22],'6.5':[21,22]}],
        'R': [2000,{'0.65':[21,22],'1.0':[21,22],'1.5':[21,22],'2.5':[21,22],'4.0':[21,22],'6.5':[21,22]}]
    };

    const lotEl = document.getElementById('aql-lot');
    const lvlEl = document.getElementById('aql-level');
    const majEl = document.getElementById('aql-major');
    const minEl = document.getElementById('aql-minor');
    const tbody = document.querySelector('#aql-ref-table tbody');

    function calc() {
        const lot = Math.max(2, parseInt(lotEl.value || '2', 10));
        const lvlIdx = lvlEl.value === 'I' ? 2 : (lvlEl.value === 'III' ? 4 : 3);
        const row = LOTS.find(r => lot >= r[0] && lot <= r[1]) || LOTS[LOTS.length - 1];
        const code = row[lvlIdx];
        const plan = PLANS[code];
        const sample = Math.min(plan[0], lot);
        const maj = plan[1][majEl.value] || [0,1];
        const min = plan[1][minEl.value] || [0,1];

        document.getElementById('out-code').textContent = code;
        document.getElementById('out-sample').textContent = sample.toLocaleString();
        document.getElementById('out-major').textContent = maj[0] + ' / ' + maj[1];
        document.getElementById('out-minor').textContent = min[0] + ' / ' + min[1];
        document.getElementById('out-mandays').textContent = (sample <= 200 ? 1 : (sample <= 500 ? 2 : 3)) + ' man-day(s)';

        tbody.innerHTML = ['G','H','J','K','L','M','N'].map(c => {
            const p = PLANS[c];
            return `<tr class="${c===code?'is-active':''}"><td>${c}</td><td>${p[0]}</td><td>${p[1]['1.0'].join('/')}</td><td>${p[1]['1.5'].join('/')}</td><td>${p[1]['2.5'].join('/')}</td><td>${p[1]['4.0'].join('/')}</td></tr>`;
        }).join('');
    }

    [lotEl, lvlEl, majEl, minEl].forEach(el => el.addEventListener('input', calc));
    document.getElementById('aql-rfq-btn').addEventListener('click', function(){
        const msg = document.querySelector('#rfq textarea[name="message"]');
        if (msg) {
            msg.value = `AQL Inspection Request — Lot: ${lotEl.value} pcs | Level ${lvlEl.value} | Code ${document.getElementById('out-code').textContent} | Sample: ${document.getElementById('out-sample').textContent} pcs (Major AQL ${majEl.value}, Minor AQL ${minEl.value}).`;
        }
    });
    calc();
})();
</script>
@endsection
