<?php

// Product-page procurement Q&A (GEO/BLUF block). Injected 2026-12-03.
return [
    'title' => 'Preguntas de compra, respondidas brevemente',
    'moq_q' => '¿Cuál es la cantidad mínima de pedido (MOQ)?',
    'moq_a' => 'El MOQ es :moq. Los pedidos de prueba por debajo del MOQ se cotizan caso por caso, normalmente con un precio unitario más alto.',
    'price_q' => '¿Cuál es el rango de precio FOB?',
    'price_a' => 'El precio FOB es :currency :min-:max por unidad con el MOQ. Los moldes, las muestras y el embalaje personalizado se cotizan por separado.',
    'lead_q' => '¿Cuál es el plazo de producción?',
    'lead_a' => 'La producción tarda :lead_time tras el depósito y la aprobación de la muestra. Los pedidos repetidos suelen embarcarse antes.',
    'cert_q' => '¿Qué certificaciones están disponibles?',
    'cert_a' => 'Documentación disponible: :cert. Los certificados se emiten a nombre del fabricante y se entregan antes del embarque.',
    'qc_q' => '¿Cómo se controla la calidad antes del embarque?',
    'qc_a' => 'La inspección sigue :aql, con un plan AQL 2,5 mayores / 4,0 menores. La inspección de terceros (SGS, TÜV, BV) se puede organizar a cargo del comprador.',
    'port_q' => '¿Desde qué puerto se embarca?',
    'port_a' => 'La mercancía sale de :port. Hay condiciones FOB, CIF y DDP; el flete DDP se cotiza por separado.',
];
