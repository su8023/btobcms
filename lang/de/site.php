<?php

return [

    // 站点品牌名（按语种本地化）。site_name() 优先读这里，缺失时回退 settings 的全局 site.name。
    'name' => "ChinaSupplier",
    'entity_full' => "ChinaSupplier — Einkaufsagentur in China",
    'brand_slogan' => 'Beschaffung jedes Produkts direkt aus den besten Fabriken Chinas',

    'nav' => [
        'industries' => 'Branchen',
        'services' => 'Leistungen',
        'catalog' => 'Produktkatalog',
        'home' => 'Startseite',
        'products' => 'Produkte',
        'blog' => 'Blog',
        'about' => 'Über uns',
        'contact' => 'Kontakt',
        'tools' => 'Werkzeuge',
    ],

    'cta' => [
        'quote' => 'Angebot anfordern',
        'inquiry' => 'Anfrage senden',
        'band_title' => 'Sagen Sie uns, was Sie brauchen — Angebot innerhalb von 24 Stunden',
    ],

    'faq' => [
        'title' => 'Häufige Fragen',
        'items' => [
            ['q' => 'Was ist Ihre Mindestbestellmenge (MOQ)?', 'a' => 'Die MOQ variiert je nach Produkt, typischerweise 50 bis 500 Stück pro Artikel. Probe- und Musterbestellungen sind für die meisten Produkte möglich.'],
            ['q' => 'Unterstützen Sie OEM- und ODM-Anpassungen?', 'a' => 'Ja. Wir unterstützen kundenspezifische Spezifikationen, Privatlabel und Verpackung. Teilen Sie uns Ihre Zeichnungen oder Muster mit — unser Engineering-Team liefert Machbarkeitsprüfung und Angebot.'],
            ['q' => 'Wie sichern Sie die Produktqualität?', 'a' => 'Jede Bestellung durchläuft Rohmaterialprüfung, In-Line-Kontrolle und AQL-Standard-Endkontrolle vor dem Versand — mit Fotodokumentation für den Käufer.'],
            ['q' => 'Welche Lieferbedingungen bieten Sie an?', 'a' => 'EXW, FOB und CIF verfügbar. Versand per See, Luft oder Express in alle wichtigen Häfen weltweit.'],
            ['q' => 'Wie schnell antworten Sie auf Anfragen?', 'a' => 'Jede Anfrage erhält an Werktagen innerhalb von 24 Stunden eine Antwort — inklusive Preisen und Lieferzeiten.'],
        ],
    ],

    'hero' => [
        'certs' => [
            'ISO 9001:2015 zertifiziert',
            'CE-konform',
            'SGS-geprüfter Lieferant',
            'T/T · L/C · Trade Assurance',
        ],
    ],

    'home' => [
        'hero_title' => 'Beschaffen Sie jedes Produkt direkt aus geprüften Fabriken in China',
        'hero_title_html' => 'Beschaffen Sie jedes Produkt direkt <em>aus geprüften Fabriken in China</em>',
        'hero_sub' => "Von Konsumgütern bis zu Industriemaschinen. Wir vermitteln den passenden chinesischen Lieferanten für Ihr Produkt, prüfen die Ware und handeln Direktpreise aus den führenden Fertigungsclustern Chinas in 48 Stunden aus.",
        'form_card_title' => 'Fabrikvermittlung anfragen (Angebot in 48 Std.)',
        'search_ph' => 'Produkte suchen, z. B. „Ohrhörer“, „Verpackungskartons“…',
        'search_btn' => 'Suchen',
        'hot' => 'Beliebt:',
        'categories' => 'Produktkategorien',
        'categories_eyebrow' => 'Katalog',
        'products_eyebrow' => 'Neuheiten',
        'blog_eyebrow' => 'Wissensdatenbank',
        'why_eyebrow' => 'Warum Käufer uns wählen',
        'why_us' => 'Ihre vertrauten Augen und Hände in der Fertigung',
        'why_sub' => "Direkter Zugang zu über 100 geprüften chinesischen Lieferanten in den führenden Fertigungsclustern, mit strengen Audits, transparenten Preisen und Qualitätskontrolle vor dem Versand.",
        'latest_products' => 'Neue Produkte',
        'latest_posts' => 'Neueste Sourcing-Ratgeber',
        'view_all' => 'Alle ansehen',
        'guarantees_title' => 'Unsere Garantien',
        'guarantees' => [
            '3 geprüfte Fabriken in 48 Std.',
            'Großhandelspreise direkt ab Werk',
            'Audit- und Inspektionsberichte vor Ort',
            'Sichere Zahlung per Treuhand (Escrow)',
        ],
        'industries_eyebrow' => 'Branchen, die wir beliefern',
        'industries_title' => 'Lösungen für Ihre Branche',
        'industries_sub' => 'Beschreiben Sie Ihre Anwendung — unsere Ingenieure wählen das passende Produkt und die richtige Spezifikation für Ihren Einsatzzweck.',
        'industries' => [
            'Bauwesen', 'Wasseraufbereitung und Sanitär', 'Automobil und Maschinenbau',
            'Landwirtschaft und Bewässerung', 'Öl, Gas und Petrochemie', 'HLK und Versorgung',
            'Verpackung und Einzelhandel', 'Medizin und Labor', 'Elektro und Elektronik',
            'Beleuchtung und LED', 'Möbel und Büro', 'Textil und Bekleidung',
            'Nahrungsmittel- und Getränkemaschinen', 'Sicherheit und Schutz', 'Werkzeuge und Hardware',
            'Energie und Solar', 'Transport und Kfz-Teile', 'Chemie und neue Werkstoffe',
        ],
        'cases_eyebrow' => 'Referenzen',
        'cases_title' => 'Ergebnisse unserer Käufer',
        'process_eyebrow' => 'Einfacher Prozess',
        'process_title' => 'Von der Anfrage bis zur Lieferung in 5 Schritten',
        'process_sub' => 'Ein transparenter, risikoarmer Bestellprozess — für Erst- und Wiederimporter gleichermaßen.',
        'process_steps' => [
            ['title' => 'Anfrage senden', 'text' => 'Nennen Sie Produkt, Menge und Spezifikationen — Antwort innerhalb von 24 Stunden.'],
            ['title' => 'Angebot erhalten', 'text' => 'Formelles Angebot mit Einzelpreisen, Lieferzeiten und Lieferbedingungen (EXW/FOB/CIF).'],
            ['title' => 'Muster freigeben', 'text' => 'Muster zur Qualitätsfreigabe vor jeder Serienproduktion.'],
            ['title' => 'Produktion und QS', 'text' => 'Serienproduktion mit AQL-Inspektion und Fotoberichten in jeder Phase.'],
            ['title' => 'Versand und Lieferung', 'text' => 'See-, Luft- oder Expressversand mit vollständigen Exportdokumenten bis zu Ihrem Hafen.'],
        ],
    ],

    'stats' => [
        'years' => 'Jahre Export',
        'products' => 'Aktive Artikel',
        'industries' => 'Branchen abgedeckt',
        'countries' => 'Belieferte Länder',
        'response' => 'Angebotsresponse',
    ],

    'features' => [
        'factory_title' => 'Geprüfte Lieferfabriken',
        'factory_text' => 'Wir umgehen Handelsaufschläge und verbinden Sie direkt mit echten Herstellern in Shenzhen, Yiwu, Ningbo und weiteren Industriezentren.',
        'oem_title' => 'OEM / ODM für alle Kategorien',
        'oem_text' => 'Individuelle Werkzeugformen, maßgeschneiderte Verpackung, Logo-Branding und Prüfung technischer Zeichnungen auf Machbarkeit — erstellt von erfahrenen Ingenieuren.',
        'qc_title' => 'Strenge Prüfung vor Ort',
        'qc_text' => 'Vollständige Rohstoff-, In-Line- und AQL-konforme Kontrollen vor Versand, ergänzt durch hochauflösende Fotos und einen Video-Nachweis.',
        'ship_title' => 'Weltweiter Versand',
        'ship_text' => 'EXW / FOB / CIF per See, Luft oder Express — zu jedem major port.',
    ],

    'products' => [
        'title' => 'Alle Produkte',
        'subtitle' => 'Durchsuchen Sie unseren kompletten Katalog fabrikdirekter Produkte — Großhandelspreise, OEM-Support und schneller weltweiter Versand.',
        'results_for' => 'Suchergebnisse für',
        'showing' => ':count Artikel angezeigt|:count Artikel angezeigt',
        'moq' => 'MOQ',
        'related' => 'Ähnliche Produkte',
        'specs' => 'Spezifikationen',
        'from' => 'Ab',
        'search_ph' => 'Produkte suchen…',
        'no_results' => 'Keine Produkte gefunden.',
        'request_quote' => 'Angebot für dieses Produkt anfordern',
    ],

    'category' => [
        'products_in' => 'Artikel|Artikel',
        'filter' => 'Filter',
        'clear' => 'Filter löschen',
        'subcategories' => 'Unterkategorien',
    ],

    'blog' => [
        'hub_title' => 'Käufer-FAQ-Zentrum: Werksverifizierung, Agenturgebühren, MOQ und Qualitätskontrolle',
        'hub_subtitle' => 'Die Fragen, die jeder ausländische Einkäufer vor der Überweisung nach China stellt: Audit-Checklisten, Gebührenaufschlüsselung und Inspektionsabläufe.',
        'hub_cta' => 'Kostenloses Sourcing-Angebot anfordern (RFQ) →',
        'title' => 'Blog & Sourcing-Ratgeber',
        'subtitle' => 'Praktisches Beschaffungswissen und Ratgeber von unserem Exportteam.',
        'subtitle' => 'Praktisches Beschaffungswissen, Werksinformationen und Einkaufsführer von unserem Exportteam.',
        'read_more' => 'Weiterlesen',
        'back' => 'Zurück zum Blog',
    ],

    'basket' => [
        'title' => 'Anfragekorb',
        'add' => '+ Korb',
        'remove' => '✓ Hinzugefügt',
        'empty' => 'Ihr Anfragekorb ist leer. Stöbern Sie in den Produkten und fügen Sie Artikel hinzu, um gemeinsam ein Angebot anzufordern.',
        'submit_hint' => 'Senden Sie eine Anfrage für alle oben genannten Artikel — wir kalkulieren die gesamte Liste innerhalb von 24 Stunden.',
    ],

    'form' => [

        'heading' => "Angebot anfordern",
        'name' => 'Ihr Name',
        'email' => 'E-Mail-Adresse',
        'phone' => 'Telefon / WhatsApp',
        'company' => 'Unternehmen',
        'country' => 'Land',
        'message' => 'Nachricht',
        'message_ph' => 'Beschreiben Sie das Produkt, das Sie beschaffen möchten, die Ziel-Spezifikationen, die voraussichtliche Menge (MOQ), die erforderlichen Zertifizierungen (CE/FDA/ISO) und den Zielhafen... (z. B. 5.000 Stück Silikon-Zahnbürsten / CNC-Aluminiumteile / smarte LED-Leuchten)',
        'submit' => 'Anfrage senden',
        'sending' => 'Wird gesendet…',
        'success' => 'Vielen Dank! Ihre Anfrage wurde gesendet. Wir antworten innerhalb von 24 Stunden.',
        'error' => 'Etwas ist schiefgelaufen. Bitte versuchen Sie es erneut oder schreiben Sie uns direkt.',
        'required_note' => 'Mit * markierte Felder sind Pflichtfelder.',
        'reassure' => 'Kein Spam, keine Verpflichtung — ein echtes Angebot innerhalb von 24 Stunden. Ihre Daten werden nie weitergegeben.',
    ],

    'contact_how_title' => 'So arbeiten wir',
    'contact_how' => 'Senden Sie uns Spezifikation, Zeichnung oder einen Referenz-Link — unsere Einkaufsingenieure antworten mit Preisen, Lieferzeiten und Versandbedingungen innerhalb von 24 Stunden. Muster sind vor jeder Grossbestellung verfügbar, jede Lieferung inkl. foto-dokumentierter AQL-Prüfung.',
    'contact_privacy_title' => 'Ihre Daten sind sicher',
    'contact_privacy' => 'Jede Anfrage beantwortet ein echter Ingenieur — nie ein Bot. Ihre Unterlagen sind vertraulich; wir unterschreiben gerne eine NDA vor dem Zeichnungsversand.',
    'contact_hours_title' => 'Arbeitszeiten & Antwortzeit',
    'contact_hours' => 'Wir antworten Montag bis Samstag, 9:00–19:00 Uhr (GMT+8), innerhalb von 24 Stunden an Werktagen. Dringendes Projekt? Schreiben Sie uns per WhatsApp — Antwort noch am selben Werktag.',
    'notfound' => [
        'title' => 'Seite nicht gefunden',
        'text' => 'Die gesuchte Seite wurde möglicherweise verschoben oder existiert nicht mehr. Stöbern Sie in unseren Branchen oder senden Sie eine Anfrage — Antwort in 24 Stunden.',
        'home' => 'Zur Startseite',
    ],
    'footer_privacy' => 'Datenschutzerklärung',
    'footer_terms' => 'Nutzungsbedingungen',
    'footer' => [
        'about' => 'Über uns',
        'links' => 'Schnelllinks',
        'contact' => 'Kontakt',
        'copyright' => 'Alle Rechte vorbehalten.',
    ],

    'pagination' => [
        'prev' => 'Zurück',
        'next' => 'Weiter',
    ],

    'whatsapp' => [
        'bubble' => "Per WhatsApp chatten",
        'message' => "Hallo! Ich möchte ein Angebot von einem chinesischen Lieferanten erhalten.",
    ],
];
