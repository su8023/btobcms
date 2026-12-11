<?php

// 静态页 TDK 本地化模板（嵌套结构，与 config/site.php 对齐；Seo::page 回退链：后台设置 → 语言包 → 配置）

return [
    'home' => [
        'title' => 'Zuverlässiger Hersteller & Großhändler | {site}',
        'description' => 'Direkter B2B-Einkauf ab Werk: OEM/ODM-Unterstützung, AQL-Qualitätskontrolle und weltweite Lieferung. Angebot in 24 Stunden.',
    ],
    'products' => [
        'index' => [
            'title' => 'Großhandelsprodukte aus China | {site}',
            'description' => 'Katalog: Werksab-Preise, geprüfte Qualität, flexibler MOQ und OEM/ODM-Unterstützung für Einkäufer weltweit.',
        ],
    ],
    'blog' => [
        'index' => [
            'title' => 'Einkaufsratgeber | {site}',
            'description' => 'Praktische Einkaufsratgeber und Brancheneinblicke unseres Exportteams — sicher aus China importieren.',
        ],
    ],
    'services' => [
        'index' => [
            'title' => 'OEM-, ODM-, QS- & Logistikservices | {site}',
            'description' => 'Full-Service-Lieferkette: OEM/ODM-Engineering, AQL-Qualitätskontrolle, globale Logistik und individuelle Beschaffung — von der Anfrage bis zur Lieferung.',
        ],
    ],
    'contact' => [
        'title' => 'Kontakt — Angebot in 24h | {site}',
        'description' => 'Senden Sie Ihre Anfrage: Angebote, Muster und OEM/ODM-Zusammenarbeit. Echte Antwort innerhalb von 24 Stunden.',
    ],
    'about' => [
        'title' => 'Über Uns — Über 10 Jahre Export | {site}',
        'description' => 'Das Team hinter {site}: Werksnetzwerk, AQL-Qualitätskontrolle und über 10 Jahre Erfahrung mit B2B-Käufern.',
    ],
    'industries' => [
        'index' => [
            'title' => 'Branche, die wir bedienen — China-Sourcing | {site}',
            'description' => 'Fabrikdirekte Beschaffung in 18 Branchen: Bau, Maschinenbau, Medizin, Energie u.v.m. OEM/ODM-Support, AQL-Prüfung und weltweiter Versand.',
        ],
    ],
    'privacy' => [
        'title' => 'Datenschutzerklärung | {site}',
        'description' => 'Wie wir Ihre personenbezogenen Daten erheben, nutzen und schützen — DSGVO-Rechte und Kontakt.',
    ],
    'terms' => [
        'title' => 'Nutzungsbedingungen | {site}',
        'description' => 'Wie Anfragen, Angebote, Bestellungen, Zahlungsbedingungen und Qualitätsreklamationen ablaufen.',
    ],

    'faq' => [
        'title' => 'Einkauf FAQ: MOQ, AQL-Prüfung, Lieferzeiten & Incoterms | {site}',
        'description' => 'Antworten auf die häufigsten Fragen von Importeuren: Mindestbestellmenge, AQL-2.5-Prüfung, Musterlaufzeit, Werksverifizierung und Lieferbedingungen.',
    ],
    'tools' => [
        'index' => [
            'title' => 'China-Beschaffungsrechner & QS-Werkzeuge (ISO 2859-1, DDP, CBM) | {site}',
            'description' => 'Kostenlose Werkzeuge für Importeure: AQL-2.5-Stichprobenrechner nach ISO 2859-1, DDP-Landed-Cost-Rechner und CBM-Containerlade-Rechner.',
        ],
    ],
    // === 模型页（产品/分类/文章）TDK 本地化模板 ===
    // 商品名本身保持工业级英文（跨境 B2B 通用术语），仅把周边模板本地化。
    'product' => [
        'title' => "{name} | Hersteller & Lieferant | {site}",
        'description' => "Kaufen Sie {name} direkt bei {site}: Großhandels-Werkspreis, MOQ {moq}, OEM/ODM verfügbar. Jetzt Angebot anfordern.",
    ],
    'category' => [
        'title' => "{name} | Hersteller & Lieferanten | {site}",
        'description' => "Beschaffen Sie {name} bei geprüften Herstellern auf {site}. Großhandelspreise, Qualitätsprüfung und OEM-Support.",
    ],
    'post' => [
        'title' => "{name} | {site}",
        'description' => "Expertenleitfaden von {site}: Beschaffungstipps, Spezifikationen und Kauftipps für globale B2B-Einkäufer.",
    ],
];
