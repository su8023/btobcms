<?php

// 静态页 TDK 本地化模板（嵌套结构，与 config/site.php 对齐；Seo::page 回退链：后台设置 → 语言包 → 配置）

return [
    'home' => [
        'title' => 'Fabricante y Proveedor Mayorista Fiable | {site}',
        'description' => 'Abastecimiento B2B directo de fábrica: soporte OEM/ODM, control de calidad AQL y envíos mundiales. Cotización en 24 horas.',
    ],
    'products' => [
        'index' => [
            'title' => 'Productos al Por Mayor de China | {site}',
            'description' => 'Catálogo completo: precios mayoristas de fábrica, calidad verificada, MOQ flexible y soporte OEM/ODM para compradores globales.',
        ],
    ],
    'blog' => [
        'index' => [
            'title' => 'Guías de Abastecimiento | {site}',
            'description' => 'Guías prácticas de abastecimiento y conocimientos del sector de nuestro equipo de exportación para importar con confianza.',
        ],
    ],
    'services' => [
        'index' => [
            'title' => 'Servicios OEM, ODM, QC y Logística | {site}',
            'description' => 'Servicio integral de cadena de suministro: ingeniería OEM/ODM, control de calidad AQL, logística global y abastecimiento personalizado, del inquiry a la entrega.',
        ],
    ],
    'contact' => [
        'title' => 'Contáctenos — Cotización en 24h | {site}',
        'description' => 'Envíe su consulta: cotizaciones, muestras y cooperación OEM/ODM. Respuesta real en menos de 24 horas.',
    ],
    'about' => [
        'title' => 'Sobre Nosotros — +10 Años Exportando | {site}',
        'description' => 'Conozca al equipo de {site}: red de fábricas, control de calidad AQL y más de 10 años sirviendo a compradores B2B.',
    ],
    'industries' => [
        'index' => [
            'title' => 'Industrias que Servimos — Sourcing desde China | {site}',
            'description' => 'Abastecimiento directo de fábrica en 18 industrias: construcción, maquinaria, médico, energía y más. Soporte OEM/ODM, control AQL y envío mundial.',
        ],
    ],
    'privacy' => [
        'title' => 'Política de Privacidad | {site}',
        'description' => 'Cómo recopilamos, usamos y protegemos sus datos personales — derechos RGPD y contacto.',
    ],
    'terms' => [
        'title' => 'Términos del Servicio | {site}',
        'description' => 'Cómo funcionan consultas, cotizaciones, pedidos, pagos y reclamaciones de calidad con nosotros.',
    ],

    'faq' => [
        'title' => 'Preguntas Frecuentes de Abastecimiento: MOQ, QC AQL, Plazos | {site}',
        'description' => 'Respuestas a las dudas más comunes del importador: pedido mínimo, inspección AQL 2.5, plazo de muestra, verificación de fábrica y condiciones de envío.',
    ],
    'tools' => [
        'index' => [
            'title' => 'Calculadoras de Abastecimiento y Herramientas QC (ISO 2859-1, DDP, CBM) | {site}',
            'description' => 'Herramientas gratuitas para importadores: calculadora de tamaño de muestra AQL 2.5 según ISO 2859-1, calculadora de costo puesto en destino DDP y calculadora de carga CBM.',
        ],
    ],
    // === 模型页（产品/分类/文章）TDK 本地化模板 ===
    // 商品名本身保持工业级英文（跨境 B2B 通用术语），仅把周边模板本地化。
    'product' => [
        'title' => "{name} | Fabricante y Proveedor | {site}",
        'description' => "Compra {name} directamente de {site}: precio de fábrica al por mayor, MOQ {moq}, servicio OEM/ODM. Solicita presupuesto hoy.",
    ],
    'category' => [
        'title' => "{name} | Fabricantes y Proveedores | {site}",
        'description' => "Abastece {name} de fabricantes verificados en {site}. Precios mayoristas, inspección de calidad y soporte OEM.",
    ],
    'post' => [
        'title' => "{name} | {site}",
        'description' => "Guía experta de {site}: consejos de abastecimiento, especificaciones y recomendaciones de compra para compradores B2B globales.",
    ],
];
