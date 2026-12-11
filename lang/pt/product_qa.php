<?php

// Product-page procurement Q&A (GEO/BLUF block). Injected 2026-12-03.
return [
    'title' => 'Perguntas de compra, respondidas em resumo',
    'moq_q' => 'Qual é a quantidade mínima de pedido (MOQ)?',
    'moq_a' => 'O MOQ é :moq. Pedidos de teste abaixo do MOQ são cotados caso a caso, normalmente com preço unitário mais alto.',
    'price_q' => 'Qual é a faixa de preço FOB?',
    'price_a' => 'O preço FOB é :currency :min-:max por unidade no MOQ. Moldes, amostras e embalagem personalizada são cotados separadamente.',
    'lead_q' => 'Qual é o prazo de produção?',
    'lead_a' => 'A produção leva :lead_time após o depósito e a aprovação da amostra. Pedidos repetidos costumam embarcar mais rápido.',
    'cert_q' => 'Quais certificações estão disponíveis?',
    'cert_a' => 'Documentação disponível: :cert. Os certificados são emitidos em nome do fabricante e fornecidos antes do embarque.',
    'qc_q' => 'Como é feito o controle de qualidade antes do embarque?',
    'qc_a' => 'A inspeção segue :aql, com plano AQL 2,5 para defeitos maiores e 4,0 para menores. Inspeção de terceiros (SGS, TÜV, BV) pode ser contratada por conta do comprador.',
    'port_q' => 'De qual porto sai a carga?',
    'port_a' => 'A mercadoria sai de :port. As condições FOB, CIF e DDP estão disponíveis; o frete DDP é cotado separadamente.',
];
