<?php

return [

    // 站点品牌名（按语种本地化）。site_name() 优先读这里，缺失时回退 settings 的全局 site.name。
    'name' => "ChinaSupplier",
    'entity_full' => "ChinaSupplier — China Sourcing Agent",
    'brand_slogan' => "Source Any Product Direct from China's Top Factories",

    'nav' => [
        'industries' => 'Industries',
        'services' => 'Services',
        'catalog' => 'Product catalog',
        'home' => 'Home',
        'products' => 'Products',
        'blog' => 'Blog',
        'about' => 'About Us',
        'contact' => 'Contact',
        'tools' => 'Tools',
    ],

    'cta' => [
        'quote' => 'Get a Quote',
        'inquiry' => 'Send Inquiry',
        'band_title' => 'Tell us what you need — quote within 24 hours',
    ],

    'faq' => [
        'title' => 'Frequently Asked Questions',
        'items' => [
            ['q' => 'What is your minimum order quantity (MOQ)?', 'a' => 'MOQs vary by product, typically from 50 to 500 pieces per SKU. Trial orders and sample orders are accepted for most products.'],
            ['q' => 'Do you support OEM and ODM customization?', 'a' => 'Yes. We support custom specifications, private labeling, and custom packaging. Share your drawings or samples and our engineering team provides a feasibility review and quotation.'],
            ['q' => 'How do you control product quality?', 'a' => 'Every order passes raw material inspection, in-line inspection and AQL-standard pre-shipment inspection, with photo documentation sent to the buyer.'],
            ['q' => 'What shipping terms do you offer?', 'a' => 'EXW, FOB and CIF are available. We ship by sea, air and international express to major ports worldwide.'],
            ['q' => 'How fast do you respond to inquiries?', 'a' => 'Every inquiry receives a response within 24 hours on business days, including pricing and lead time.'],
        ],
    ],

    'hero' => [
        // 认证徽章（上线前替换为真实认证与编号）
        'certs' => [
            'ISO 9001:2015 Certified',
            'CE Compliant',
            'SGS Verified Supplier',
            'T/T · L/C · Trade Assurance',
        ],
    ],

    'home' => [
        'hero_title' => "Source Any Product Directly from China's Verified Factories",
        'hero_title_html' => "Source Any Product Directly <em>from China's Verified Factories</em>",
        'hero_sub' => "From consumer goods to industrial machinery. We match the right Chinese supplier for your product, inspect the goods, and negotiate factory-direct prices from China's leading manufacturing clusters in 48 hours.",
        'form_card_title' => 'Request a Factory Match (48h Quote)',
        'search_ph' => 'Search products, e.g. “earbuds”, “packaging box”…',
        'search_btn' => 'Search',
        'hot' => 'Hot:',
        'categories' => 'Product Categories',
        'categories_eyebrow' => 'Catalog',
        'products_eyebrow' => 'New arrivals',
        'blog_eyebrow' => 'Knowledge base',
        'why_eyebrow' => 'Why buyers choose us',
        'why_us' => 'Your Trusted Eyes & Hands on the Factory Floor',
        'why_sub' => "Direct access to 100+ verified Chinese suppliers across the leading manufacturing clusters, with strict audits, transparent prices, and pre-shipment quality control.",
        'latest_products' => 'Latest Products',
        'latest_posts' => 'Latest Sourcing Guides',
        'view_all' => 'View all',
        'guarantees_title' => 'Our guarantees',
        'guarantees' => [
            '3 Verified Factory Matches in 48h',
            'Factory-Direct Wholesale Pricing',
            'On-Site Audit & Inspection Reports',
            'Escrow & Safe Payment Protection',
        ],
        'industries_eyebrow' => 'Industries we serve',
        'industries_title' => 'Solutions for your industry',
        'industries_sub' => 'Tell us your application — our engineers match the right product and specification to your use case.',
        'industries' => [
    'Construction & Building',
    'Water Treatment & Plumbing',
    'Automotive & Machinery',
    'Agriculture & Irrigation',
    'Oil, Gas & Petrochemical',
    'HVAC & Utilities',
    'Packaging & Retail',
    'Medical & Laboratory',
    'Electrical & Electronics',
    'Lighting & LED',
    'Furniture & Office',
    'Textile & Apparel',
    'Food & Beverage Machinery',
    'Security & Protection',
    'Tools & Hardware',
    'Energy & Solar',
    'Transportation & Auto Parts',
    'Chemicals & New Materials',
        ],
        'cases_eyebrow' => 'Case studies',
        'cases_title' => 'Results our buyers achieved',
        'process_eyebrow' => 'Simple process',
        'process_title' => 'From inquiry to delivery in 5 steps',
        'process_sub' => 'A transparent, low-risk ordering process designed for first-time and repeat importers alike.',
        'process_steps' => [
            ['title' => 'Send Inquiry', 'text' => 'Tell us the product, quantity and specifications — response within 24 hours.'],
            ['title' => 'Get Quote', 'text' => 'Formal quotation with unit pricing, lead time and shipping terms (EXW/FOB/CIF).'],
            ['title' => 'Approve Sample', 'text' => 'Samples for quality approval before any bulk production commitment.'],
            ['title' => 'Production & QC', 'text' => 'Bulk production with AQL-standard inspection and photo reports at every stage.'],
            ['title' => 'Ship & Deliver', 'text' => 'Sea, air or express shipping with complete export documentation to your port.'],
        ],
    ],

    'stats' => [
        'years' => 'Years in export',
        'products' => 'Active SKUs',
        'industries' => 'Industries served',
        'countries' => 'Countries served',
        'response' => 'Quote response',
    ],

    'features' => [
        'factory_title' => 'Verified Source Factories',
        'factory_text' => 'We bypass trading markups to connect you directly with genuine manufacturers across Shenzhen, Yiwu, Ningbo, and industrial clusters.',
        'oem_title' => 'Full-Category OEM / ODM',
        'oem_text' => 'Custom molds, tailored packaging, logo branding, and technical drawing feasibility reviews handled by experienced engineers.',
        'qc_title' => 'Rigorous On-Site Inspection',
        'qc_text' => 'Full raw material, in-line, and AQL-standard pre-shipment inspections with high-res photos and video verification before dispatch.',
        'ship_title' => 'Global Shipping',
        'ship_text' => 'EXW / FOB / CIF terms by sea, air or express — to any major port.',
    ],

    'products' => [
        'title' => 'All Products',
        'subtitle' => 'Browse our full catalog of factory-direct products — wholesale pricing, OEM support and fast worldwide shipping.',
        'results_for' => 'Search results for',
        'showing' => 'Showing :count product|Showing :count products',
        'moq' => 'MOQ',
        'related' => 'Related Products',
        'specs' => 'Specifications',
        'from' => 'From',
        'search_ph' => 'Search products…',
        'no_results' => 'No products found.',
        'request_quote' => 'Request a quote for this product',
    ],

    'category' => [
        'products_in' => 'Product|Products',
        'filter' => 'Filter',
        'clear' => 'Clear filters',
        'subcategories' => 'Subcategories',
    ],

    'blog' => [
        'hub_title' => 'Buyer FAQ Hub: Factory Verification, Agent Fees, MOQ & QC',
        'hub_subtitle' => 'The questions every overseas buyer asks before wiring money to China — audit checklists, fee breakdowns and inspection workflows.',
        'hub_cta' => 'Request a Free Sourcing Quote (RFQ) →',
        'title' => 'Blog & Sourcing Guides',
        'subtitle' => 'Practical sourcing knowledge, factory insights and buying guides from our export team.',
        'read_more' => 'Read more',
        'back' => 'Back to blog',
    ],

    'basket' => [
        'title' => 'Inquiry Basket',
        'add' => '+ Basket',
        'remove' => '✓ Added',
        'empty' => 'Your inquiry basket is empty. Browse products and add items to request quotes together.',
        'submit_hint' => 'Submit one inquiry for all items above — we quote the full list together within 24 hours.',
    ],

    'form' => [

        'heading' => "Request a quote",
        'name' => 'Your Name',
        'email' => 'Email Address',
        'phone' => 'Phone / WhatsApp',
        'company' => 'Company',
        'country' => 'Country',
        'message' => 'Message',
        'message_ph' => "Describe the product you want to source, target specifications, estimated quantity (MOQ), required certifications (CE/FDA/ISO), and destination port... (e.g. 5,000 pcs custom silicone teethers / CNC aluminum parts / smart LED lights)",
        'submit' => 'Send Inquiry',
        'sending' => 'Sending…',
        'success' => 'Thank you! Your inquiry has been sent. We will reply within 24 hours.',
        'error' => 'Something went wrong. Please try again or email us directly.',
        'required_note' => 'Fields marked with * are required.',
        'reassure' => 'No spam, no obligation — a real quotation within 24 hours. Your information is never shared.',
    ],

    'contact_how_title' => 'How we work',
    'contact_how' => 'Send your specification, drawing or reference link — our sourcing engineers reply with pricing, lead time and shipping terms within 24 hours. Samples are available before any bulk commitment, and every order ships with photo-documented AQL inspection.',
    'contact_privacy_title' => 'Your information is safe',
    'contact_privacy' => 'Every inquiry is answered by a real engineer — never a bot. Your files and requirements stay confidential; we are happy to sign an NDA before you share drawings.',
    'contact_hours_title' => 'Working hours & response time',
    'contact_hours' => 'Our team replies Monday to Saturday, 9:00–19:00 (GMT+8), within 24 hours on business days. Urgent projects? Message us on WhatsApp for same-day responses during working hours.',
    'notfound' => [
        'title' => 'Page not found',
        'text' => 'The page you are looking for may have been moved or no longer exists. Browse our industries or send us an inquiry — we reply within 24 hours.',
        'home' => 'Back to Home',
    ],
    'footer_privacy' => 'Privacy Policy',
    'footer_terms' => 'Terms of Service',
    'footer' => [
        'about' => 'About Us',
        'links' => 'Quick Links',
        'contact' => 'Contact Us',
        'copyright' => 'All rights reserved.',
    ],

    'pagination' => [
        'prev' => 'Previous',
        'next' => 'Next',
    ],

    'whatsapp' => [
        'bubble' => "Chat on WhatsApp",
        'message' => "Hello! I would like to get a quote for a Chinese supplier.",
    ],
];
