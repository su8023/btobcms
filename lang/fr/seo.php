<?php

// 静态页 TDK 本地化模板（嵌套结构，与 config/site.php 对齐；Seo::page 回退链：后台设置 → 语言包 → 配置）

return [
    'home' => [
        'title' => 'Fabricant et Fournisseur Grossiste Fiable | {site}',
        'description' => 'Approvisionnement B2B direct usine : support OEM/ODM, contrôle qualité AQL et expédition mondiale. Devis sous 24 heures.',
    ],
    'products' => [
        'index' => [
            'title' => 'Produits en Gros de Chine | {site}',
            'description' => 'Parcourez le catalogue : prix grossistes usine, qualité vérifiée, MOQ flexible et support OEM/ODM pour acheteurs mondiaux.',
        ],
    ],
    'blog' => [
        'index' => [
            'title' => 'Guides d\'Approvisionnement | {site}',
            'description' => 'Guides pratiques et analyses sectorielles de notre équipe export pour importer de Chine en toute confiance.',
        ],
    ],
    'services' => [
        'index' => [
            'title' => 'Services OEM, ODM, QC et Logistique | {site}',
            'description' => 'Service complet de chaîne d\'approvisionnement : ingénierie OEM/ODM, contrôle qualité AQL, logistique mondiale et sourcing sur mesure — de la demande à la livraison.',
        ],
    ],
    'contact' => [
        'title' => 'Contact — Devis en 24h | {site}',
        'description' => 'Envoyez votre demande : devis, échantillons et coopération OEM/ODM. Réponse humaine sous 24 heures ouvrées.',
    ],
    'about' => [
        'title' => 'À Propos — +10 Ans d\'Export | {site}',
        'description' => 'Découvrez l\'équipe {site} : réseau d\'usines, contrôle qualité AQL et plus de 10 ans au service des acheteurs B2B.',
    ],
    'industries' => [
        'index' => [
            'title' => 'Secteurs Desservis — Sourcing de Chine | {site}',
            'description' => 'Fournissage direct usine dans 18 secteurs : construction, machines, médical, énergie et plus. Support OEM/ODM, contrôle AQL et expédition mondiale.',
        ],
    ],
    'privacy' => [
        'title' => 'Politique de Confidentialité | {site}',
        'description' => 'Comment nous collectons et protégeons vos données — droits RGPD et contact.',
    ],
    'terms' => [
        'title' => 'Conditions d\x27Utilisation | {site}',
        'description' => 'Fonctionnement des demandes, devis, commandes, paiement et réclamations qualité.',
    ],

    'faq' => [
        'title' => 'FAQ d\'Approvisionnement : MOQ, Contrôle AQL, Délais | {site}',
        'description' => 'Réponses aux questions les plus fréquentes des importateurs : commande minimum, inspection AQL 2.5, délai d\'échantillon, vérification d\'usine et conditions d\'expédition.',
    ],
    'tools' => [
        'index' => [
            'title' => 'Calculateurs d\'Approvisionnement et Outils QC (ISO 2859-1, DDP, CBM) | {site}',
            'description' => 'Outils gratuits pour les importateurs : calculateur d\'échantillon AQL 2.5 selon ISO 2859-1, calculateur de coût rendu DDP et calculateur de chargement CBM.',
        ],
    ],
    // === 模型页（产品/分类/文章）TDK 本地化模板 ===
    // 商品名本身保持工业级英文（跨境 B2B 通用术语），仅把周边模板本地化。
    'product' => [
        'title' => "{name} | Fabricant et Fournisseur | {site}",
        'description' => "Achetez {name} directement chez {site}: prix d'usine en gros, MOQ {moq}, services OEM/ODM. Demandez un devis aujourd'hui.",
    ],
    'category' => [
        'title' => "{name} | Fabricants et Fournisseurs | {site}",
        'description' => "Approvisionnez {name} auprès de fabricants vérifiés sur {site}. Prix de gros, contrôle qualité et support OEM.",
    ],
    'post' => [
        'title' => "{name} | {site}",
        'description' => "Guide expert de {site}: conseils d'approvisionnement, spécifications et recommandations pour les acheteurs B2B internationaux.",
    ],
];
