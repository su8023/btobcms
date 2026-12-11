<?php

// Product-page procurement Q&A (GEO/BLUF block). Injected 2026-12-03.
return [
    'title' => 'Domande d\'acquisto, risposte brevi',
    'moq_q' => 'Qual è la quantità minima d\'ordine (MOQ)?',
    'moq_a' => 'Il MOQ è :moq. Gli ordini di prova inferiori al MOQ sono quotati caso per caso, di solito con un prezzo unitario più alto.',
    'price_q' => 'Qual è la fascia di prezzo FOB?',
    'price_a' => 'Il prezzo FOB è :currency :min-:max per unità al MOQ. Stampi, campioni e imballaggio personalizzato sono quotati separatamente.',
    'lead_q' => 'Qual è il tempo di produzione?',
    'lead_a' => 'La produzione richiede :lead_time dopo l\'acconto e l\'approvazione del campione. Gli ordini ripetuti vengono spediti più rapidamente.',
    'cert_q' => 'Quali certificazioni sono disponibili?',
    'cert_a' => 'Documentazione disponibile: :cert. I certificati sono emessi a nome del produttore e forniti prima della spedizione.',
    'qc_q' => 'Come viene controllata la qualità prima della spedizione?',
    'qc_a' => 'L\'ispezione segue :aql, con un piano AQL 2,5 maggiori / 4,0 minori. Un\'ispezione di terzi (SGS, TÜV, BV) può essere organizzata a spese dell\'acquirente.',
    'port_q' => 'Da quale porto avviene la spedizione?',
    'port_a' => 'La merce parte da :port. Sono disponibili condizioni FOB, CIF e DDP; il trasporto DDP è quotato separatamente.',
];
