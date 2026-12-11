<?php

// 静态页 TDK 本地化模板（嵌套结构，与 config/site.php 对齐；Seo::page 回退链：后台设置 → 语言包 → 配置）

return [
    'home' => [
        'title' => 'Fabricante e Fornecedor Atacadista | {site}',
        'description' => 'Fornecimento B2B direto de fábrica: suporte OEM/ODM, controle de qualidade AQL e envio mundial. Orçamento em 24 horas.',
    ],
    'products' => [
        'index' => [
            'title' => 'Produtos por Atacado da China | {site}',
            'description' => 'Catálogo completo: preços de fábrica no atacado, qualidade verificada, MOQ flexível e suporte OEM/ODM para compradores globais.',
        ],
    ],
    'blog' => [
        'index' => [
            'title' => 'Guias de Fornecimento | {site}',
            'description' => 'Guias práticos de fornecimento e insights do setor da nossa equipe de exportação para importar da China com confiança.',
        ],
    ],
    'services' => [
        'index' => [
            'title' => 'Serviços OEM, ODM, QC e Logística | {site}',
            'description' => 'Serviço completo de cadeia de suprimentos: engenharia OEM/ODM, controle de qualidade AQL, logística global e fornecimento personalizado — do pedido à entrega.',
        ],
    ],
    'contact' => [
        'title' => 'Contato — Orçamento em 24h | {site}',
        'description' => 'Envie sua solicitação: orçamentos, amostras e cooperação OEM/ODM. Resposta real em até 24 horas úteis.',
    ],
    'about' => [
        'title' => 'Sobre Nós — +10 Anos em Exportação | {site}',
        'description' => 'Conheça a equipe da {site}: rede de fábricas, controle de qualidade AQL e mais de 10 anos atendendo compradores B2B.',
    ],
    'industries' => [
        'index' => [
            'title' => 'Setores que Atendemos — Sourcing da China | {site}',
            'description' => 'Fornecimento direto de fábrica em 18 setores: construção, maquinário, médico, energia e mais. Suporte OEM/ODM, controle AQL e envio mundial.',
        ],
    ],
    'privacy' => [
        'title' => 'Política de Privacidade | {site}',
        'description' => 'Como coletamos, usamos e protegemos seus dados pessoais — direitos e contato.',
    ],
    'terms' => [
        'title' => 'Termos de Serviço | {site}',
        'description' => 'Como funcionam solicitações, orçamentos, pedidos, pagamento e reclamações de qualidade.',
    ],

    'faq' => [
        'title' => 'Perguntas Frequentes de Fornecimento: MOQ, QC AQL, Prazos | {site}',
        'description' => 'Respostas às dúvidas mais comuns do importador: pedido mínimo, inspeção AQL 2.5, prazo de amostra, verificação de fábrica e condições de envio.',
    ],
    'tools' => [
        'index' => [
            'title' => 'Calculadoras de Fornecimento e Ferramentas QC (ISO 2859-1, DDP, CBM) | {site}',
            'description' => 'Ferramentas gratuitas para importadores: calculadora de amostra AQL 2.5 conforme ISO 2859-1, calculadora de custo até o destino DDP e calculadora de carga CBM.',
        ],
    ],
    // === 模型页（产品/分类/文章）TDK 本地化模板 ===
    // 商品名本身保持工业级英文（跨境 B2B 通用术语），仅把周边模板本地化。
    'product' => [
        'title' => "{name} | Fabricante e Fornecedor | {site}",
        'description' => "Compre {name} diretamente da {site}: preço de fábrica no atacado, MOQ {moq}, serviços OEM/ODM. Solicite orçamento hoje.",
    ],
    'category' => [
        'title' => "{name} | Fabricantes e Fornecedores | {site}",
        'description' => "Forneça {name} de fabricantes verificados na {site}. Preços atacados, inspeção de qualidade e suporte OEM.",
    ],
    'post' => [
        'title' => "{name} | {site}",
        'description' => "Guia especialista da {site}: dicas de fornecimento, especificações e recomendações para compradores B2B globais.",
    ],
];
