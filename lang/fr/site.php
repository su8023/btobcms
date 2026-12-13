<?php

return [

    // 站点品牌名（按语种本地化）。site_name() 优先读这里，缺失时回退 settings 的全局 site.name。
    'name' => "ChinaSupplier",
    'entity_full' => "ChinaSupplier — agent d'achats en Chine",
    'brand_slogan' => 'L\u2019approvisionnement direct de tout produit auprès des meilleures usines de Chine',

    'nav' => [
        'industries' => 'Secteurs',
        'services' => 'Services',
        'catalog' => 'Catalogue de produits',
        'home' => 'Accueil',
        'products' => 'Produits',
        'blog' => 'Blog',
        'about' => 'À propos',
        'contact' => 'Contact',
        'tools' => 'Outils',
    ],

    'cta' => [
        'quote' => 'Demander un devis',
        'inquiry' => 'Envoyer une demande',
        'band_title' => 'Dites-nous ce dont vous avez besoin — devis sous 24 heures',
    ],

    'faq' => [
        'title' => 'Questions fréquentes',
        'items' => [
            ['q' => 'Quel est votre quantité minimale de commande (MOQ) ?', 'a' => "Le MOQ varie selon le produit, généralement de 50 à 500 pièces par référence. Les commandes d'essai et d'échantillons sont acceptées pour la plupart des produits."],
            ['q' => 'Supportez-vous la personnalisation OEM et ODM ?', 'a' => "Oui. Spécifications personnalisées, marque blanche et emballage sur mesure. Envoyez vos plans ou échantillons : notre équipe d'ingénierie fournit une étude de faisabilité et un devis."],
            ['q' => 'Comment contrôlez-vous la qualité des produits ?', 'a' => 'Chaque commande passe par une inspection des matières premières, un contrôle en ligne et une inspection avant expédition selon la norme AQL, avec documentation photo envoyée à l\u2019acheteur.'],
            ['q' => 'Quelles conditions d\u2019expédition proposez-vous ?', 'a' => 'EXW, FOB et CIF disponibles. Expédition par mer, air et express international vers les principaux ports mondiaux.'],
            ['q' => 'Quelle est la rapidité de réponse aux demandes ?', 'a' => 'Chaque demande reçoit une réponse sous 24 heures ouvrées, incluant prix et délais de livraison.'],
        ],
    ],

    'hero' => [
        'certs' => [
            'Certifié ISO 9001:2015',
            'Conforme CE',
            'Fournisseur vérifié SGS',
            'T/T · L/C · Trade Assurance',
        ],
    ],

    'home' => [
        'hero_title' => 'Approvisionnement direct de tout produit auprès d\u2019usines vérifiées en Chine',
        'hero_title_html' => 'Approvisionnement direct de tout produit <em>auprès d\u2019usines vérifiées en Chine</em>',
        'hero_sub' => "Des biens de consommation aux machines industrielles. Nous identifions le fournisseur chinois adapté à votre produit, inspectons la marchandise et négocions des prix directs usine dans les principaux pôles industriels chinois en 48 heures.",
        'form_card_title' => 'Demandez une mise en relation usine (devis sous 48 h)',
        'search_ph' => 'Rechercher des produits, ex. « écouteurs », « boîtes d’emballage »…',
        'search_btn' => 'Rechercher',
        'hot' => 'Populaire :',
        'categories' => 'Catégories de produits',
        'categories_eyebrow' => 'Catalogue',
        'products_eyebrow' => 'Nouveautés',
        'blog_eyebrow' => 'Base de connaissances',
        'why_eyebrow' => 'Pourquoi les acheteurs nous choisissent',
        'why_us' => 'Vos yeux et vos mains de confiance sur le terrain',
        'why_sub' => "Accès direct à plus de 100 fournisseurs chinois vérifiés dans les principaux pôles industriels, avec audits rigoureux, prix transparents et contrôle qualité avant expédition.",
        'latest_products' => 'Derniers produits',
        'latest_posts' => 'Derniers guides d\u2019achat',
        'view_all' => 'Voir tout',
        'guarantees_title' => 'Nos garanties',
        'guarantees' => [
            '3 usines vérifiées en 48 h',
            'Prix de gros directs usine',
            'Rapports d\u2019audit et d\u2019inspection sur site',
            'Paiement sécurisé par séquestre (escrow)',
        ],
        'industries_eyebrow' => 'Secteurs servis',
        'industries_title' => 'Des solutions pour votre secteur',
        'industries_sub' => 'Décrivez votre application — nos ingénieurs sélectionnent le produit et les spécifications adaptés à votre usage.',
        'industries' => [
            'Construction et bâtiment', 'Traitement des eaux et plomberie', 'Automobile et machinerie',
            'Agriculture et irrigation', 'Pétrole, gaz et pétrochimie', 'CVC et services publics',
            'Emballage et retail', 'Médical et laboratoire', 'Électricité et électronique',
            'Éclairage et LED', 'Mobilier et bureau', 'Textile et habillement',
            'Machines agroalimentaires', 'Sécurité et protection', 'Outillage et quincaillerie',
            'Énergie et solaire', 'Transport et pièces auto', 'Chimie et nouveaux matériaux',
        ],
        'cases_eyebrow' => 'Études de cas',
        'cases_title' => 'Les résultats obtenus par nos clients',
        'process_eyebrow' => 'Processus simple',
        'process_title' => 'De la demande à la livraison en 5 étapes',
        'process_sub' => 'Un processus de commande transparent et à faible risque, pour les importateurs débutants comme expérimentés.',
        'process_steps' => [
            ['title' => 'Envoyer la demande', 'text' => 'Indiquez produit, quantité et spécifications — réponse sous 24 heures.'],
            ['title' => 'Recevoir le devis', 'text' => 'Devis officiel avec prix unitaires, délais et conditions d\u2019expédition (EXW/FOB/CIF).'],
            ['title' => 'Valider l\u2019échantillon', 'text' => 'Échantillons pour validation qualité avant tout engagement de production en série.'],
            ['title' => 'Production et contrôle', 'text' => 'Production en série avec inspection norme AQL et rapports photo à chaque étape.'],
            ['title' => 'Expédition et livraison', 'text' => 'Expédition mer, air ou express avec documentation d\u2019exportation complète jusqu\u2019à votre port.'],
        ],
    ],

    'stats' => [
        'years' => "Années d'export",
        'products' => 'Références actives',
        'industries' => 'Secteurs desservis',
        'countries' => 'Pays desservis',
        'response' => 'Délai de devis',
    ],

    'features' => [
        'factory_title' => 'Usines sources vérifiées',
        'factory_text' => 'Nous supprimons les marges des négociants pour vous mettre en relation directe avec de véritables fabricants à Shenzhen, Yiwu, Ningbo et dans les pôles industriels.',
        'oem_title' => 'OEM / ODM toutes catégories',
        'oem_text' => 'Moulages sur mesure, emballage personnalisé, pose de logo et revue de faisabilité des plans techniques, pris en charge par des ingénieurs expérimentés.',
        'qc_title' => 'Inspection rigoureuse sur site',
        'qc_text' => 'Inspections complètes des matières premières, en ligne et avant expédition selon la norme AQL, avec photos haute résolution et vérification vidéo avant l\u2019expédition.',
        'ship_title' => 'Livraison mondiale',
        'ship_text' => 'Incoterms EXW / FOB / CIF par mer, air ou express — vers tout port majeur.',
    ],

    'products' => [
        'title' => 'Tous les produits',
        'subtitle' => 'Parcourez notre catalogue complet de produits directs usine — prix de gros, support OEM et expédition rapide dans le monde entier.',
        'results_for' => 'Résultats de recherche pour',
        'showing' => ':count produit affiché|:count produits affichés',
        'moq' => 'MOQ',
        'related' => 'Produits associés',
        'specs' => 'Spécifications',
        'from' => 'À partir de',
        'search_ph' => 'Rechercher des produits…',
        'no_results' => 'Aucun produit trouvé.',
        'request_quote' => 'Demander un devis pour ce produit',
    ],

    'category' => [
        'products_in' => 'Produit|Produits',
        'filter' => 'Filtrer',
        'clear' => 'Effacer les filtres',
        'subcategories' => 'Sous-catégories',
    ],

    'blog' => [
        'hub_title' => 'Centre FAQ acheteurs : vérification d\'usine, honoraires d\'agent, MOQ et contrôle qualité',
        'hub_subtitle' => 'Les questions que chaque acheteur étranger se pose avant de virer de l\'argent vers la Chine : listes d\'audit, détail des honoraires et processus d\'inspection.',
        'hub_cta' => 'Demandez un devis de sourcing gratuit (RFQ) →',
        'title' => 'Blog et guides d\u2019achat',
        'subtitle' => 'Connaissances pratiques d\u2019approvisionnement et guides de notre équipe export.',
        'subtitle' => 'Connaissances pratiques d\u2019approvisionnement, informations usine et guides d\u2019achat de notre équipe export.',
        'read_more' => 'Lire la suite',
        'back' => 'Retour au blog',
    ],

    'basket' => [
        'title' => 'Panier de demande',
        'add' => '+ Panier',
        'remove' => '✓ Ajouté',
        'empty' => 'Votre panier est vide. Parcourez les produits et ajoutez des articles pour demander un devis groupé.',
        'submit_hint' => 'Envoyez une seule demande pour tous les articles — nous chiffrons la liste complète sous 24 heures.',
    ],

    'form' => [

        'heading' => "Demander un devis",
        'name' => 'Votre nom',
        'email' => 'Adresse e-mail',
        'phone' => 'Téléphone / WhatsApp',
        'company' => 'Société',
        'country' => 'Pays',
        'message' => 'Message',
        'message_ph' => 'Décrivez le produit que vous souhaitez sourcer, les spécifications visées, la quantité estimée (MOQ), les certifications requises (CE/FDA/ISO) et le port de destination... (ex. 5 000 unités de brosses à dents en silicone sur mesure / pièces en aluminium CNC / lampadaires LED intelligents)',
        'submit' => 'Envoyer la demande',
        'sending' => 'Envoi…',
        'success' => 'Merci ! Votre demande a été envoyée. Nous répondrons sous 24 heures.',
        'error' => 'Une erreur est survenue. Réessayez ou contactez-nous directement.',
        'required_note' => 'Les champs marqués d\u2019un * sont obligatoires.',
        'reassure' => 'Sans spam ni engagement — un vrai devis sous 24 heures. Vos informations ne sont jamais partagées.',
    ],

    'contact_how_title' => 'Comment nous travaillons',
    'contact_how' => 'Envoyez votre cahier des charges, plan ou lien de référence — nos ingénieurs sourcing répondent avec prix, délais et conditions d\'expédition sous 24 heures. Des échantillons sont disponibles avant tout engagement et chaque expédition inclut une inspection AQL documentée par photos.',
    'contact_privacy_title' => 'Vos informations sont protégées',
    'contact_privacy' => 'Chaque demande est traitée par un ingénieur réel — jamais un robot. Vos fichiers restent confidentiels ; nous signons volontiers un NDA avant réception de vos plans.',
    'contact_hours_title' => 'Horaires et délai de réponse',
    'contact_hours' => 'Nous répondons du lundi au samedi, 9h–19h (GMT+8), sous 24 heures ouvrées. Projet urgent ? Écrivez-nous sur WhatsApp pour une réponse le jour même pendant les heures de travail.',
    'notfound' => [
        'title' => 'Page introuvable',
        'text' => 'La page que vous cherchez a peut-être été déplacée ou n\x27existe plus. Parcourez nos secteurs ou envoyez une demande — réponse sous 24 heures.',
        'home' => 'Retour à l\x27accueil',
    ],
    'footer_privacy' => 'Politique de Confidentialité',
    'footer_terms' => 'Conditions d\x27Utilisation',
    'footer' => [
        'about' => 'À propos',
        'links' => 'Liens rapides',
        'contact' => 'Contact',
        'copyright' => 'Tous droits réservés.',
    ],

    'pagination' => [
        'prev' => 'Précédent',
        'next' => 'Suivant',
    ],

    'whatsapp' => [
        'bubble' => "Discuter sur WhatsApp",
        'message' => "Bonjour ! Je souhaite recevoir un devis d'un fournisseur chinois.",
    ],
];
