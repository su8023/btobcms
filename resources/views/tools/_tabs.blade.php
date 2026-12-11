@php
$loc = app()->getLocale();
$tabLabels = [
    'en' => ['hub' => 'All Tools', 'aql' => 'AQL 2.5 Calculator', 'cost' => 'FOB → DDP Cost', 'cbm' => 'CBM & Container'],
    'de' => ['hub' => 'Alle Tools', 'aql' => 'AQL 2,5 Rechner', 'cost' => 'FOB → DDP Kosten', 'cbm' => 'CBM & Container'],
    'es' => ['hub' => 'Herramientas', 'aql' => 'Calculadora AQL 2.5', 'cost' => 'Coste FOB → DDP', 'cbm' => 'CBM y Contenedor'],
    'fr' => ['hub' => 'Tous les outils', 'aql' => 'Calculateur AQL 2.5', 'cost' => 'Coût FOB → DDP', 'cbm' => 'CBM & Conteneur'],
    'it' => ['hub' => 'Tutti gli strumenti', 'aql' => 'Calcolatore AQL 2.5', 'cost' => 'Costo FOB → DDP', 'cbm' => 'CBM e Container'],
    'pt' => ['hub' => 'Ferramentas', 'aql' => 'Calculadora AQL 2.5', 'cost' => 'Custo FOB → DDP', 'cbm' => 'CBM e Contêiner'],
    'ru' => ['hub' => 'Все инструменты', 'aql' => 'Калькулятор AQL 2.5', 'cost' => 'Расчёт FOB → DDP', 'cbm' => 'CBM и Контейнер'],
    'ar' => ['hub' => 'كل الأدوات', 'aql' => 'حاسبة AQL 2.5', 'cost' => 'تكلفة FOB → DDP', 'cbm' => 'CBM والحاويات'],
];
$t = $tabLabels[$loc] ?? $tabLabels['en'];
@endphp
<nav class="tool-tabs" aria-label="Sourcing Tools">
    <a href="{{ localized_route('tools.index') }}" class="tool-tab {{ request()->routeIs('*.tools.index', 'tools.index') ? 'tool-tab--active' : '' }}">
        {{ $t['hub'] }}
    </a>
    <a href="{{ localized_route('tools.aql') }}" class="tool-tab {{ request()->routeIs('*.tools.aql', 'tools.aql') ? 'tool-tab--active' : '' }}">
        <span class="tool-spec-tag">ISO 2859-1</span> {{ $t['aql'] }}
    </a>
    <a href="{{ localized_route('tools.landed_cost') }}" class="tool-tab {{ request()->routeIs('*.tools.landed_cost', 'tools.landed_cost') ? 'tool-tab--active' : '' }}">
        <span class="tool-spec-tag">DDP</span> {{ $t['cost'] }}
    </a>
    <a href="{{ localized_route('tools.cbm') }}" class="tool-tab {{ request()->routeIs('*.tools.cbm', 'tools.cbm') ? 'tool-tab--active' : '' }}">
        <span class="tool-spec-tag">20GP/40HQ</span> {{ $t['cbm'] }}
    </a>
</nav>
