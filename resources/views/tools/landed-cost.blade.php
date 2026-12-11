@extends('layouts.app')

@section('content')
@php
$loc = app()->getLocale();
$ui = [
    'en' => [
        'eyebrow' => 'INCOTERMS 2020 · CHINA IMPORT ECONOMICS',
        'h1' => 'FOB → DDP Landed Cost & Margin Calculator',
        'sub' => 'Model your true per-unit landed cost from Chinese factory FOB to destination warehouse before locking supplier pricing.',
        'in_title' => 'Shipment & Cost Inputs',
        'fob' => 'Unit FOB Price',
        'qty' => 'Order Quantity',
        'freight' => 'Total Freight (Ocean / Air)',
        'duty' => 'Import Duty Rate',
        'vat' => 'VAT / GST (if non-recoverable)',
        'qc' => 'QC Inspection & Insurance',
        'sell' => 'Target Selling Price / Unit',
        'out_eyebrow' => 'UNIT ECONOMICS OUTPUT',
        'landed' => 'Landed Cost / Unit',
        'margin' => 'Gross Margin',
        'total_outlay' => 'Total Landed Outlay',
        'profit_unit' => 'Gross Profit / Unit',
        'total_profit' => 'Projected Gross Profit',
        'fob_share' => 'FOB Share of Landed Cost',
        'cta' => 'Request Factory Quote to Beat This FOB ↓',
    ],
    'de' => [
        'eyebrow' => 'INCOTERMS 2020 · IMPORTKALKULATION',
        'h1' => 'FOB → DDP Einstandspreis- & Margenrechner',
        'sub' => 'Kalkulieren Sie den realen Stück-Einstandspreis inkl. Seefracht, Zoll und QS-Prüfung vor der Auftragsvergabe.',
        'in_title' => 'Kostenparameter',
        'fob' => 'FOB Stückpreis',
        'qty' => 'Bestellmenge',
        'freight' => 'Gesamtfracht (See / Luft)',
        'duty' => 'Zollsatz',
        'vat' => 'Einfuhrumsatzsteuer (falls Kosten)',
        'qc' => 'Inspektion & Versicherung',
        'sell' => 'Ziel-Verkaufspreis / Stk.',
        'out_eyebrow' => 'STÜCKKOSTEN-ERGEBNIS',
        'landed' => 'DDP Einstandspreis / Stk.',
        'margin' => 'Bruttomarge',
        'total_outlay' => 'Gesamtkapitalbedarf',
        'profit_unit' => 'Rohertrag / Stk.',
        'total_profit' => 'Gesamter Rohertrag',
        'fob_share' => 'FOB-Anteil am Einstandspreis',
        'cta' => 'Direktes Fabrikangebot unter diesem FOB anfragen ↓',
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
                    <span class="tool-spec-tag">FOB → DDP</span>
                </div>
                <div class="tool-form-grid">
                    <div class="tool-field">
                        <label class="tool-label" for="lc-fob">{{ $u['fob'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="lc-fob" type="number" step="0.01" min="0" value="4.85"><span class="tool-unit">USD</span></div>
                    </div>
                    <div class="tool-field">
                        <label class="tool-label" for="lc-qty">{{ $u['qty'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="lc-qty" type="number" step="1" min="1" value="1000"><span class="tool-unit">pcs</span></div>
                    </div>
                    <div class="tool-field">
                        <label class="tool-label" for="lc-freight">{{ $u['freight'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="lc-freight" type="number" step="10" min="0" value="950"><span class="tool-unit">USD</span></div>
                    </div>
                    <div class="tool-field">
                        <label class="tool-label" for="lc-duty">{{ $u['duty'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="lc-duty" type="number" step="0.1" min="0" value="6.5"><span class="tool-unit">%</span></div>
                    </div>
                    <div class="tool-field">
                        <label class="tool-label" for="lc-vat">{{ $u['vat'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="lc-vat" type="number" step="0.1" min="0" value="0"><span class="tool-unit">%</span></div>
                    </div>
                    <div class="tool-field">
                        <label class="tool-label" for="lc-qc">{{ $u['qc'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="lc-qc" type="number" step="10" min="0" value="299"><span class="tool-unit">USD</span></div>
                    </div>
                    <div class="tool-field tool-field--full">
                        <label class="tool-label" for="lc-sell">{{ $u['sell'] }}</label>
                        <div class="tool-input-wrap"><input class="tool-input" id="lc-sell" type="number" step="0.01" min="0" value="14.90"><span class="tool-unit">USD</span></div>
                    </div>
                </div>
            </div>

            <div class="tool-readout">
                <div class="tool-readout__eyebrow">{{ $u['out_eyebrow'] }}</div>
                <div class="tool-readout__primary">
                    <div>
                        <div class="tool-readout__sub">{{ $u['landed'] }}</div>
                        <div class="tool-readout__big" id="lc-out-unit">$6.20</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="tool-readout__sub">{{ $u['margin'] }}</div>
                        <div class="tool-readout__big" id="lc-out-margin" style="color:#4ade80;">58.4%</div>
                    </div>
                </div>

                <div class="tool-bar">
                    <span id="bar-fob" style="background:#1d5c8f;width:78%;"></span>
                    <span id="bar-fr" style="background:#d95d18;width:15%;"></span>
                    <span id="bar-tax" style="background:#9aa4b0;width:7%;"></span>
                </div>

                <div class="tool-metrics">
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['total_outlay'] }}</div>
                        <div class="tool-metric__v" id="lc-out-total">$6,199</div>
                    </div>
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['profit_unit'] }}</div>
                        <div class="tool-metric__v tool-metric__v--ok" id="lc-out-punit">$8.70</div>
                    </div>
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['total_profit'] }}</div>
                        <div class="tool-metric__v tool-metric__v--ok" id="lc-out-ptotal">$8,701</div>
                    </div>
                    <div class="tool-metric">
                        <div class="tool-metric__k">{{ $u['fob_share'] }}</div>
                        <div class="tool-metric__v" id="lc-out-fobshare">78.2%</div>
                    </div>
                </div>

                <a href="#rfq" id="lc-rfq-btn" class="btn btn-primary" style="width:100%;justify-content:center;">{{ $u['cta'] }}</a>
            </div>
        </div>
    </div>
</section>

@include('partials.rfq-cta', ['source' => 'tool_landed_cost'])

<script>
(function(){
    const ids = ['lc-fob','lc-qty','lc-freight','lc-duty','lc-vat','lc-qc','lc-sell'];
    const g = id => parseFloat(document.getElementById(id).value || '0');
    function calc(){
        const fob = Math.max(0, g('lc-fob'));
        const qty = Math.max(1, g('lc-qty'));
        const fr  = Math.max(0, g('lc-freight'));
        const dutyR = Math.max(0, g('lc-duty')) / 100;
        const vatR  = Math.max(0, g('lc-vat')) / 100;
        const qc  = Math.max(0, g('lc-qc'));
        const sell = Math.max(0, g('lc-sell'));

        const goods = fob * qty;
        const duty = goods * dutyR;
        const vat = (goods + fr + duty) * vatR;
        const total = goods + fr + duty + vat + qc;
        const unit = total / qty;
        const pUnit = sell - unit;
        const margin = sell > 0 ? (pUnit / sell) * 100 : 0;

        document.getElementById('lc-out-unit').textContent = '$' + unit.toFixed(2);
        const mEl = document.getElementById('lc-out-margin');
        mEl.textContent = margin.toFixed(1) + '%';
        mEl.style.color = margin >= 40 ? '#4ade80' : (margin >= 20 ? '#fb923c' : '#f87171');

        document.getElementById('lc-out-total').textContent = '$' + Math.round(total).toLocaleString();
        document.getElementById('lc-out-punit').textContent = '$' + pUnit.toFixed(2);
        document.getElementById('lc-out-ptotal').textContent = '$' + Math.round(pUnit * qty).toLocaleString();

        const fobPct = total > 0 ? (goods / total * 100) : 0;
        const frPct  = total > 0 ? ((fr + qc) / total * 100) : 0;
        const taxPct = Math.max(0, 100 - fobPct - frPct);
        document.getElementById('lc-out-fobshare').textContent = fobPct.toFixed(1) + '%';
        document.getElementById('bar-fob').style.width = fobPct.toFixed(1) + '%';
        document.getElementById('bar-fr').style.width  = frPct.toFixed(1) + '%';
        document.getElementById('bar-tax').style.width = taxPct.toFixed(1) + '%';
    }
    ids.forEach(id => document.getElementById(id).addEventListener('input', calc));
    document.getElementById('lc-rfq-btn').addEventListener('click', function(){
        const msg = document.querySelector('#rfq textarea[name="message"]');
        if (msg) {
            msg.value = `Target Cost Benchmark — Qty: ${g('lc-qty')} pcs | Current FOB: $${g('lc-fob').toFixed(2)} | Est. Landed Cost: ${document.getElementById('lc-out-unit').textContent}. Looking for verified factory quote.`;
        }
    });
    calc();
})();
</script>
@endsection
