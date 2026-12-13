<?php

return [

    // 站点品牌名（按语种本地化）。site_name() 优先读这里，缺失时回退 settings 的全局 site.name。
    'name' => "ChinaSupplier",
    'entity_full' => "ChinaSupplier — Agente de compras en China",
    'brand_slogan' => 'Abastecimiento directo de cualquier producto desde las mejores fábricas de China',

    'nav' => [
        'industries' => 'Industrias',
        'services' => 'Servicios',
        'catalog' => 'Catálogo',
        'home' => 'Inicio',
        'products' => 'Productos',
        'blog' => 'Blog',
        'about' => 'Sobre nosotros',
        'contact' => 'Contacto',
        'tools' => 'Herramientas',
    ],

    'cta' => [
        'quote' => 'Solicitar presupuesto',
        'inquiry' => 'Enviar consulta',
        'band_title' => 'Cuéntenos qué necesita — presupuesto en 24 horas',
    ],

    'faq' => [
        'title' => 'Preguntas frecuentes',
        'items' => [
            ['q' => '¿Cuál es su cantidad mínima de pedido (MOQ)?', 'a' => 'La MOQ varía según el producto, normalmente de 50 a 500 piezas por referencia. Aceptamos pedidos de prueba y muestras en la mayoría de los productos.'],
            ['q' => '¿Apoyan la personalización OEM y ODM?', 'a' => 'Sí. Ofrecemos especificaciones personalizadas, marca privada y embalaje a medida. Envíenos sus planos o muestras y nuestro equipo técnico le dará una revisión de viabilidad y cotización.'],
            ['q' => '¿Cómo controlan la calidad del producto?', 'a' => 'Cada pedido pasa por inspección de materia prima, inspección en línea e inspección previa al embarque según norma AQL, con documentación fotográfica para el comprador.'],
            ['q' => '¿Qué términos de envío ofrecen?', 'a' => 'Disponibles EXW, FOB y CIF. Enviamos por mar, aire y exprés internacional a los principales puertos del mundo.'],
            ['q' => '¿Qué tan rápido responden a las consultas?', 'a' => 'Cada consulta recibe respuesta en un máximo de 24 horas en días hábiles, incluyendo precios y plazos de entrega.'],
        ],
    ],

    'hero' => [
        'certs' => [
            'Certificación ISO 9001:2015',
            'Conforme CE',
            'Proveedor verificado SGS',
            'T/T · L/C · Trade Assurance',
        ],
    ],

    'home' => [
        'hero_title' => 'Abastezca cualquier producto directamente de fábricas verificadas en China',
        'hero_title_html' => 'Abastezca cualquier producto directamente <em>de fábricas verificadas en China</em>',
        'hero_sub' => "Desde bienes de consumo hasta maquinaria industrial. Localizamos el proveedor chino adecuado para su producto, inspeccionamos la mercancía y negociamos precios directos de fábrica en los principales clústeres industriales de China en 48 horas.",
        'form_card_title' => 'Solicite una coincidencia de fábrica (cotización en 48 h)',
        'results_for' => 'Resultados de búsqueda para',

        'showing' => 'Mostrando :count producto|Mostrando :count productos',

        'search_ph' => 'Buscar productos, p. ej. «auriculares», «cajas de embalaje»…',
        'search_btn' => 'Buscar',
        'hot' => 'Popular:',
        'categories' => 'Categorías de productos',
        'categories_eyebrow' => 'Catálogo',
        'products_eyebrow' => 'Novedades',
        'blog_eyebrow' => 'Centro de conocimiento',
        'why_eyebrow' => 'Por qué eligen compradores',
        'why_us' => 'Sus ojos y manos de confianza en la planta',
        'why_sub' => "Acceso directo a más de 100 proveedores chinos verificados en los principales clústeres industriales, con auditorías estrictas, precios transparentes y control de calidad antes del envío.",
        'latest_products' => 'Últimos productos',
        'latest_posts' => 'Últimas guías de compra',
        'view_all' => 'Ver todo',
        'guarantees_title' => 'Nuestras garantías',
        'guarantees' => [
            '3 fábricas verificadas en 48 h',
            'Precios mayoristas directos de fábrica',
            'Informes de auditoría e inspección en sitio',
            'Protección de pago segura mediante escrow',
        ],
        'industries_eyebrow' => 'Industrias que servimos',
        'industries_title' => 'Soluciones para su industria',
        'industries_sub' => 'Cuéntenos su aplicación — nuestros ingenieros le recomiendan el producto y la especificación adecuados.',
        'industries' => [
    'Construcción y edificación',
    'Tratamiento de agua y fontanería',
    'Automoción y maquinaria',
    'Agricultura y riego',
    'Petróleo, gas y petroquímica',
    'Climatización y servicios',
    'Envases y retail',
    'Médico y laboratorio',
    'Eléctrico y electrónica',
    'Iluminación y LED',
    'Muebles y oficina',
    'Textil y confección',
    'Maquinaria de alimentos y bebidas',
    'Seguridad y protección',
    'Herramientas y ferretería',
    'Energía y solar',
    'Transporte y repuestos',
    'Química y nuevos materiales',
        ],
        'cases_eyebrow' => 'Casos de éxito',
        'cases_title' => 'Resultados que lograron nuestros clientes',
        'process_eyebrow' => 'Proceso simple',
        'process_title' => 'De la consulta a la entrega en 5 pasos',
        'process_sub' => 'Un proceso de pedido transparente y de bajo riesgo, para compradores nuevos y recurrentes.',
        'process_steps' => [
            ['title' => 'Enviar consulta', 'text' => 'Indíquenos producto, cantidad y especificaciones — respuesta en 24 horas.'],
            ['title' => 'Recibir presupuesto', 'text' => 'Cotización formal con precios unitarios, plazos y términos de envío (EXW/FOB/CIF).'],
            ['title' => 'Aprobar muestra', 'text' => 'Muestras para aprobar la calidad antes de comprometer la producción en serie.'],
            ['title' => 'Producción y control', 'text' => 'Producción con inspección estándar AQL e informes fotográficos en cada etapa.'],
            ['title' => 'Embarque y entrega', 'text' => 'Envío marítimo, aéreo o exprés con documentación de exportación completa.'],
        ],
    ],

    'stats' => [
        'years' => 'Años exportando',
        'products' => 'Productos activos',
        'industries' => 'Industrias atendidas',
        'countries' => 'Países atendidos',
        'response' => 'Respuesta de cotización',
    ],

    'features' => [
        'factory_title' => 'Fábricas de origen verificadas',
        'factory_text' => 'Eliminamos los intermediarios para conectarle directamente con fabricantes genuinos en Shenzhen, Yiwu, Ningbo y el resto de clusters industriales.',
        'oem_title' => 'OEM / ODM para todas las categorías',
        'oem_text' => 'Moldeado personalizado, embalajes a medida, aplicación de su logotipo y revisiones de viabilidad de planos técnicos a cargo de ingenieros con experiencia.',
        'qc_title' => 'Inspección rigurosa en sitio',
        'qc_text' => 'Inspecciones completas de materia prima, en línea y previas al embarque conforme a la norma AQL, con fotografías de alta resolución y verificación en vídeo antes del envío.',
        'ship_title' => 'Envío global',
        'ship_text' => 'Términos EXW / FOB / CIF por mar, aire o exprés — a cualquier puerto principal.',
    ],

    'products' => [
        'title' => 'Todos los productos',
        'subtitle' => 'Explore nuestro catálogo completo de productos directos de fábrica — precios al por mayor, soporte OEM y envío rápido mundial.',
        'moq' => 'Cantidad mínima',
        'related' => 'Productos relacionados',
        'specs' => 'Especificaciones',
        'from' => 'Desde',
        'search_ph' => 'Buscar productos…',
        'no_results' => 'No se encontraron productos.',
        'request_quote' => 'Solicitar presupuesto para este producto',
    ],

    'category' => [
        'products_in' => 'Producto|Productos',
        'filter' => 'Filtrar',
        'clear' => 'Limpiar filtros',
        'subcategories' => 'Subcategorías',
    ],

    'blog' => [
        'hub_title' => 'Centro de preguntas para compradores: verificación de fábrica, honorarios de agente, MOQ y control de calidad',
        'hub_subtitle' => 'Las preguntas que todo comprador internacional se hace antes de transferir dinero a China: listas de auditoría, desglose de honorarios y flujos de inspección.',
        'hub_cta' => 'Solicite una cotización de sourcing gratuita (RFQ) →',
        'title' => 'Blog y guías de compra',
        'subtitle' => 'Conocimiento práctico de abastecimiento e información de fábrica de nuestro equipo de exportación.',
        'read_more' => 'Leer más',
        'back' => 'Volver al blog',
    ],

    'basket' => [
        'title' => 'Cesta de consultas',
        'add' => '+ Cesta',
        'remove' => '✓ Añadido',
        'empty' => 'Su cesta de consultas está vacía. Explore los productos y añada artículos para solicitar presupuestos juntos.',
        'submit_hint' => 'Envíe una sola consulta para todos los artículos — cotizamos la lista completa en 24 horas.',
    ],

    'form' => [

        'heading' => "Solicitar una cotización",
        'name' => 'Nombre',
        'email' => 'Correo electrónico',
        'phone' => 'Teléfono / WhatsApp',
        'company' => 'Empresa',
        'country' => 'País',
        'message' => 'Mensaje',
        'message_ph' => 'Describa el producto que desea abastecer, las especificaciones objetivo, la cantidad estimada (MOQ), las certificaciones requeridas (CE/FDA/ISO) y el puerto de destino... (p. ej. 5.000 uds. de cepillos de dientes de silicona personalizados / piezas de aluminio CNC / luces LED inteligentes)',
        'submit' => 'Enviar consulta',
        'sending' => 'Enviando…',
        'success' => '¡Gracias! Su consulta ha sido enviada. Responderemos en 24 horas.',
        'error' => 'Algo salió mal. Inténtelo de nuevo o escríbanos directamente.',
        'required_note' => 'Los campos marcados con * son obligatorios.',
        'reassure' => 'Sin spam ni compromiso — presupuesto real en 24 horas. Nunca compartimos sus datos.',
    ],

    'contact_how_title' => 'Cómo trabajamos',
    'contact_how' => 'Envíe su especificación, plano o enlace de referencia: nuestros ingenieros de abastecimiento responden con precios, plazos y condiciones de envío en 24 horas. Hay muestras antes de cualquier pedido grande y cada envío incluye inspección AQL documentada con fotos.',
    'contact_privacy_title' => 'Su información está segura',
    'contact_privacy' => 'Cada consulta la responde un ingeniero real, nunca un bot. Sus archivos y requisitos son confidenciales; con gusto firmamos un NDA antes de recibir sus planos.',
    'contact_hours_title' => 'Horario y tiempo de respuesta',
    'contact_hours' => 'Respondemos de lunes a sábado, 9:00–19:00 (GMT+8), dentro de 24 horas en días laborables. ¿Proyecto urgente? Escríbanos por WhatsApp para respuesta el mismo día en horario laboral.',
    'notfound' => [
        'title' => 'Página no encontrada',
        'text' => 'La página que busca pudo haberse movido o ya no existe. Explore nuestras industrias o envíe una consulta — respondemos en 24 horas.',
        'home' => 'Volver al inicio',
    ],
    'footer_privacy' => 'Política de Privacidad',
    'footer_terms' => 'Términos del Servicio',
    'footer' => [
        'about' => 'Sobre nosotros',
        'links' => 'Enlaces rápidos',
        'contact' => 'Contacto',
        'copyright' => 'Todos los derechos reservados.',
    ],

    'pagination' => [
        'prev' => 'Anterior',
        'next' => 'Siguiente',
    ],

    'whatsapp' => [
        'bubble' => "Chatear por WhatsApp",
        'message' => "¡Hola! Me gustaría recibir una cotización de un proveedor chino.",
    ],
];
