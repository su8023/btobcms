<?php

// Product-page procurement Q&A (GEO/BLUF block). Injected 2026-12-03.
return [
    'title' => 'Procurement questions, answered briefly',
    'moq_q' => 'What is the minimum order quantity (MOQ)?',
    'moq_a' => 'The MOQ is :moq. Trial orders below the MOQ are quoted case by case, usually at a higher unit price.',
    'price_q' => 'What is the FOB price range?',
    'price_a' => 'The FOB price is :currency :min-:max per unit at the MOQ. Tooling, samples and custom packaging are quoted separately.',
    'lead_q' => 'What is the production lead time?',
    'lead_a' => 'Production takes :lead_time after deposit and sample approval. Repeat orders usually ship faster.',
    'cert_q' => 'Which certifications are available?',
    'cert_a' => 'Available documentation: :cert. Certificates are issued in the manufacturer\'s name and provided before shipment.',
    'qc_q' => 'How is quality controlled before shipment?',
    'qc_a' => 'Inspection follows :aql, with an AQL 2.5 major / 4.0 minor plan. Third-party inspection (SGS, TUV, BV) can be arranged at the buyer\'s cost.',
    'port_q' => 'Which port is used for shipment?',
    'port_a' => 'Goods ship from :port. FOB, CIF and DDP terms are available; DDP freight is quoted separately.',
];
