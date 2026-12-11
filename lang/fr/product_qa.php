<?php

// Product-page procurement Q&A (GEO/BLUF block). Injected 2026-12-03.
return [
    'title' => 'Les questions d\'achat, en bref',
    'moq_q' => 'Quelle est la quantité minimale de commande (MOQ) ?',
    'moq_a' => 'Le MOQ est de :moq. Les commandes d\'essai inférieures au MOQ sont chiffrées au cas par cas, généralement à un prix unitaire plus élevé.',
    'price_q' => 'Quelle est la fourchette de prix FOB ?',
    'price_a' => 'Le prix FOB est de :currency :min-:max par unité au MOQ. Les moules, les échantillons et l\'emballage personnalisé sont chiffrés séparément.',
    'lead_q' => 'Quel est le délai de production ?',
    'lead_a' => 'La production prend :lead_time après l\'acompte et la validation de l\'échantillon. Les commandes répétées sont généralement expédiées plus vite.',
    'cert_q' => 'Quelles certifications sont disponibles ?',
    'cert_a' => 'Documents disponibles : :cert. Les certificats sont établis au nom du fabricant et fournis avant l\'expédition.',
    'qc_q' => 'Comment la qualité est-elle contrôlée avant expédition ?',
    'qc_a' => 'Le contrôle suit :aql, avec un plan AQL 2,5 majeurs / 4,0 mineurs. Une inspection tierce (SGS, TÜV, BV) peut être organisée aux frais de l\'acheteur.',
    'port_q' => 'Quel port est utilisé pour l\'expédition ?',
    'port_a' => 'La marchandise part de :port. Les conditions FOB, CIF et DDP sont disponibles ; le fret DDP est chiffré séparément.',
];
