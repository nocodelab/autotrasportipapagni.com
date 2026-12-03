<?php

/*
| Home page (resources/views/site/home.blade.php).
| Same keys as lang/it/home.php.
*/

return [

    'meta' => [
        'title' => 'Autotrasporti Papagni — Distribution and freight transport since 1968',
        'description' => 'Autotrasporti Papagni Leonardo S.r.l.: logistics and palletised freight distribution across Italy, with particular efficiency in Puglia and Basilicata. International transport and a 5,000 m² warehouse in Molfetta (BA). Since 1968.',
        'og_title' => 'Autotrasporti Papagni — Distribution and freight transport since 1968',
        'og_description' => 'Logistics and palletised freight distribution across Italy, international transport and a warehouse in Molfetta (BA).',
    ],

    // used in the hero, in «Why choose us» and as the contact heading
    'quote' => 'Request a quote',

    'hero' => [
        'title' => 'Over 50 years<br>on the road.<br>The right one.',
        'lead' => 'Logistics and freight distribution across Italy and abroad, with an efficient organisation focused on service quality.',
        'track' => 'Track a shipment',
        'photo_alt' => 'Two Papagni articulated trucks on the main-road flyover, with the sea at Molfetta in the background',
    ],

    // figures in the hero and in the «Warehouses and facilities» band
    'stats' => [
        'founded' => 'Year founded',
        'area' => 'Total operational area',
        'area_value' => '16,000',
        'over' => 'over',
        'warehouse' => 'Warehouse for varied storage',
        'warehouse_value' => '5,000',
        'express' => 'Express service across Italy',
        'hours' => 'hours',
    ],

    'about' => [
        'title' => 'About us',
        'statement' => 'Autotrasporti Papagni Leonardo S.r.l. was founded in 1968 on the entrepreneurial vision of Leonardo Papagni, who laid the foundations of a company built on reliability, hard work and attention to the customer.',
        'history' => 'We have been working in transport for over 50 years, growing steadily while holding on to our original values. Over time we have broadened our services, modernised our facilities and invested in technology and vehicles, becoming a solid, well-established business.',
        'today' => 'Today we are a point of reference for companies that need freight distribution and transport services across Italy and abroad, with an efficient organisation focused on service quality.',
        'alt_building' => 'The Autotrasporti Papagni office building in Molfetta',
        'alt_phone' => 'A member of staff on the phone in the operations office',
        'alt_management' => 'The management at work in the headquarters offices',
    ],

    'distribution' => [
        'title' => 'Our core business: distribution',
        'statement' => 'Our company specialises in logistics and freight distribution, with a precise, structured organisation built around punctuality.',
        'text' => 'We guarantee reliable deliveries throughout Italy, with particular efficiency in Puglia and Basilicata. Our strength is express handling of palletised goods, backed by national and international logistics networks.',
        'offer_title' => 'This allows us to offer',
        'offer' => [
            'capillary' => 'Widespread, frequent distribution',
            'times' => 'Shorter delivery times',
            'costs' => 'Optimised costs',
            'standards' => 'Consistent operating standards',
        ],
        'alt_aisle' => 'A reach truck between the warehouse racks',
        'alt_loading' => 'Loading a semi-trailer from the loading dock',
        'alt_racking' => 'Pallets of goods on the racks',
        'alt_sorting' => 'The sorting area with goods ready for distribution',
    ],

    'services' => [
        'title' => 'Our services',
        'national' => [
            'title' => 'Distribution across Italy',
            'items' => [
                'capillary' => 'Widespread deliveries throughout Italy',
                'express' => 'Express service within 48 hours',
                'retail' => 'Deliveries to large retail chains and dedicated services',
                'groupage' => 'Groupage and full loads',
                'own_fleet' => 'Our own vehicles operating throughout Italy',
                'intermodal' => 'Intermodal transport',
            ],
            'alt' => 'A forklift at work inside a semi-trailer',
        ],
        'international' => [
            'title' => 'International transport',
            'items' => [
                'europe' => 'Connections to and from Europe',
                'tir' => 'TIR road haulage and intermodal services',
            ],
            'alt' => 'Papagni articulated trucks leaving the industrial area',
        ],
        'support' => [
            'title' => 'Operational support',
            'items' => [
                'storage' => 'Storage and goods handling',
                'orders' => 'Order preparation and handling',
                'customer_service' => 'Customer service on hand to deal with any urgent request or problem',
            ],
            'alt' => 'Customer service on the phone with a customer',
        ],
    ],

    'europe' => [
        'title' => 'Connections to and from Europe',
        'statement' => 'From Molfetta we connect businesses with the main destinations across the continent, with TIR road haulage and intermodal services.',
        'text' => 'For international transport we work with national and international logistics networks.',
        'routes' => 'Main routes',
        'map_label' => 'Map of Europe showing the routes from Molfetta to Madrid, Barcelona, Paris, London, Rotterdam, Munich, Hamburg, Berlin, Vienna, Warsaw, Bucharest and Athens',
        // city names: list and map (the keys are not the data-r values, which stay in Italian)
        'cities' => [
            'madrid' => 'Madrid',
            'barcelona' => 'Barcelona',
            'paris' => 'Paris',
            'london' => 'London',
            'rotterdam' => 'Rotterdam',
            'munich' => 'Munich',
            'hamburg' => 'Hamburg',
            'berlin' => 'Berlin',
            'vienna' => 'Vienna',
            'warsaw' => 'Warsaw',
            'bucharest' => 'Bucharest',
            'athens' => 'Athens',
        ],
    ],

    'facilities' => [
        'title' => 'Warehouses and<br>facilities',
        'lead' => 'Our premises are modern and well organised, designed to support every distribution activity efficiently.',
        'alt' => 'The Molfetta headquarters from above, with the warehouse and the yard',
        'offices' => 'Operations offices',
        'food' => 'Food area compliant with',
        'note' => 'We handle general, food and ADR goods. The layout is designed to optimise flows and cut loading, unloading and sorting times.',
    ],

    'fleet' => [
        'alt_rigid' => 'The fleet’s rigid trucks lined up in the yard',
        'alt_dock' => 'A Papagni articulated truck at the loading dock',
        'alt_yard' => 'Semi-trailers with the Papagni brand manoeuvring in the yard',
        'title' => 'Fleet',
        'statement' => 'Our service is backed by a modern, diverse fleet, constantly updated to ensure efficiency and safety.',
        'items' => [
            'trucks' => 'Trucks of different payloads',
            'trailers' => 'Trailers and containers',
            'adr' => 'Vehicles suitable for ADR transport',
            'haccp' => 'Vehicles suitable for HACCP transport',
        ],
        'text' => 'All vehicles undergo regular inspections and are driven by qualified drivers with professional certification.',
        'link' => 'Discover the fleet',
    ],

    'tech' => [
        'title' => 'Technology and control',
        'lead' => 'We support our distribution activities with advanced digital systems that ensure:',
        'items' => [
            'tracking' => 'Real-time tracking',
            'monitoring' => 'Continuous shipment monitoring',
            'paperwork' => 'Digital paperwork management',
            'support' => 'Constant customer support',
        ],
        'alt' => 'An operator following shipments in the management system',
        'tracking' => [
            'title' => 'Shipment tracking',
            'text' => 'Follow your goods at every moment, from pickup to delivery.',
            'link' => 'Open tracking',
        ],
        'fuel' => [
            'title' => 'Fuel surcharge',
            'text' => 'This month’s fuel surcharge, calculated on the national average prices recorded by the Italian Ministry.',
            'link' => 'View the table',
        ],
    ],

    'why' => [
        'title' => 'Why choose us',
        'statement' => 'Our goal is to give customers a professional, precise, fast and safe service, built around their real operational needs.',
        'text' => 'We invest continuously in vehicles, facilities and innovation to make distribution ever more efficient.',
        'items' => [
            'experience' => 'Over 50 years of experience',
            'specialisation' => 'Specialists in freight distribution and logistics',
            'pallets' => 'Strong expertise in palletised handling',
            'fleet' => 'A modern, diverse fleet',
            'facilities' => 'Efficient, well-organised facilities',
            'reliability' => 'Reliability, punctuality and safety',
        ],
    ],

    'contact' => [
        'lead' => 'Tell us what you are shipping, where from and where to: we will build the proposal around your real operational needs.',
        'headquarters' => 'Headquarters',
        'directions' => 'Get directions',
        'web' => 'Web',
        'shipments' => 'Shipments',
        'tracking' => 'Online tracking',
    ],

    // script texts: pre-filled message for visitors coming from the Fleet page with ?pallet=…&mezzo=…
    'js' => [
        'pallet' => 'Shipment of :n Euro pallet',
        'pallets' => 'Shipment of :n Euro pallets',
        'vehicle' => '(suggested vehicle: :vehicle)',
    ],

];
