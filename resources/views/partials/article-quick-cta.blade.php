@php
$ctaMap = [
    'en' => ['badge' => '48h Factory Matching · ISO 2859-1 AQL 2.5', 'title' => 'Need vetted factory quotes or pre-shipment inspection?', 'rfq' => 'Request Free RFQ ↓', 'agent' => 'Sourcing Agent', 'tools' => 'QC & Cost Tools'],
    'de' => ['badge' => '48h Fabrik-Matching · CE & AQL 2,5', 'title' => 'Direkte Fabrikpreise oder Werksprüfung in China benötigt?', 'rfq' => 'Kostenloses RFQ anfragen ↓', 'agent' => 'Sourcing Agent', 'tools' => 'AQL & DDP Rechner'],
    'es' => ['badge' => 'Fábricas en 48h · Control AQL 2.5', 'title' => '¿Necesita cotización directa de fábrica o auditoría?', 'rfq' => 'Solicitar RFQ gratis ↓', 'agent' => 'Sourcing Agent', 'tools' => 'Calculadoras'],
    'fr' => ['badge' => 'Matching usine 48h · AQL 2.5', 'title' => 'Besoin de devis d’usine vérifiés ou d’un audit ?', 'rfq' => 'Demander un devis ↓', 'agent' => 'Agent Sourcing', 'tools' => 'Outils AQL & DDP'],
    'it' => ['badge' => 'Fabbriche in 48h · AQL 2.5', 'title' => 'Cerchi preventivi diretti da fabbrica o ispezione AQL?', 'rfq' => 'Richiedi RFQ gratuito ↓', 'agent' => 'Sourcing Agent', 'tools' => 'Calcolatori'],
    'pt' => ['badge' => 'Fábricas em 48h · AQL 2.5', 'title' => 'Precisa de cotação direta de fábrica ou auditoria?', 'rfq' => 'Pedir RFQ grátis ↓', 'agent' => 'Sourcing Agent', 'tools' => 'Calculadoras'],
    'ru' => ['badge' => 'Подбор фабрик 48ч · AQL 2.5', 'title' => 'Нужен прямой расчёт с фабрики или инспекция партии?', 'rfq' => 'Запросить расчёт (RFQ) ↓', 'agent' => 'Сорсинг-агент', 'tools' => 'Калькуляторы'],
    'ar' => ['badge' => 'مطابقة مصانع 48 ساعة · AQL 2.5', 'title' => 'هل تحتاج عروض أسعار مصانع موثوقة أو فحص جودة؟', 'rfq' => 'اطلب عرض سعر مجاني ↓', 'agent' => 'وكيل التوريد', 'tools' => 'حاسبات التوريد'],
];
$c = $ctaMap[app()->getLocale()] ?? $ctaMap['en'];
@endphp
<div class="quick-cta-bar">
    <div style="flex:1 1 280px;">
        <div class="quick-cta-bar__eyebrow">{{ $c['badge'] }}</div>
        <div class="quick-cta-bar__title">{{ $c['title'] }}</div>
    </div>
    <div class="quick-cta-bar__actions">
        <a class="btn btn-primary btn-sm" href="#rfq">{{ $c['rfq'] }}</a>
        <a class="btn btn-ghost btn-sm" href="{{ localized_route('sourcing_agent') }}">{{ $c['agent'] }}</a>
        <a class="btn btn-ghost btn-sm" href="{{ localized_route('tools.index') }}">{{ $c['tools'] }}</a>
    </div>
</div>
