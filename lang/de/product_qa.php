<?php

// Product-page procurement Q&A (GEO/BLUF block). Injected 2026-12-03.
return [
    'title' => 'Einkaufsfragen – kurz beantwortet',
    'moq_q' => 'Wie hoch ist die Mindestbestellmenge (MOQ)?',
    'moq_a' => 'Der MOQ beträgt :moq. Testbestellungen unter dem MOQ werden einzeln kalkuliert, in der Regel zu einem höheren Stückpreis.',
    'price_q' => 'Welche FOB-Preisspanne gilt?',
    'price_a' => 'Der FOB-Preis liegt bei :currency :min-:max pro Einheit beim MOQ. Werkzeuge, Muster und kundenspezifische Verpackung werden separat kalkuliert.',
    'lead_q' => 'Wie lang ist die Produktionszeit?',
    'lead_a' => 'Die Produktion dauert :lead_time nach Anzahlung und Musterfreigabe. Folgeaufträge werden meist schneller versandt.',
    'cert_q' => 'Welche Zertifikate sind verfügbar?',
    'cert_a' => 'Verfügbare Dokumente: :cert. Zertifikate werden auf den Namen des Herstellers ausgestellt und vor dem Versand bereitgestellt.',
    'qc_q' => 'Wie wird die Qualität vor dem Versand geprüft?',
    'qc_a' => 'Die Prüfung folgt :aql mit einem AQL-Plan 2,5 Hauptfehler / 4,0 Nebenfehler. Eine Prüfung durch Dritte (SGS, TÜV, BV) ist auf Kosten des Käufers möglich.',
    'port_q' => 'Über welchen Hafen wird versandt?',
    'port_a' => 'Die Ware wird ab :port versandt. FOB-, CIF- und DDP-Konditionen sind verfügbar; die DDP-Fracht wird separat kalkuliert.',
];
