<?php

/*
| Services page (resources/views/site/servizi.blade.php).
| Same keys as lang/it/servizi.php.
| Strings with markup (<br>, &nbsp;, :link) are output with {!! !!}.
*/

return [

    'meta' => [
        'title' => 'Services — Autotrasporti Papagni',
        'description' => 'The services of Autotrasporti Papagni Leonardo S.r.l.: standard and express distribution across Italy, groupage and full loads, international transport and warehouse operational support, from Molfetta (BA).',
        'og_title' => 'Services — Autotrasporti Papagni',
        'og_description' => 'Distribution across Italy, international transport and operational support: the services of Autotrasporti Papagni Leonardo S.r.l.',
    ],

    'hero' => [
        'title' => 'Every load<br>has its<br>own road.',
        'lead' => 'We choose the route with the fewest handovers, so that goods arrive just as they left.',
        'photo_alt' => 'The yard at our headquarters seen from above, with Papagni articulated trucks manoeuvring',
        'jump_label' => 'Service areas',
        'jump_national' => 'Distribution across Italy',
        'jump_international' => 'International transport',
        'jump_support' => 'Operational support',
    ],

    // arrows of the card rows
    'row' => [
        'prev' => 'Previous services',
        'next' => 'Next services',
    ],

    'national' => [
        'title' => 'Distribution across Italy',
        'standard' => [
            'alt' => 'A Papagni articulated truck at the loading dock of our headquarters',
            'title' => 'Standard service',
            'text' => 'Widespread distribution to every region of Italy through a network of partner carriers. In Apulia and Basilicata we deliver entirely with our own vehicles.',
        ],
        'express' => [
            'alt' => 'The sorting area with goods ready for distribution',
            'title' => 'Express service',
            'text' => 'Delivery within 48 hours anywhere in Italy.',
        ],
        'groupage' => [
            'alt' => 'A forklift at work inside a semi-trailer',
            'title' => 'Groupage and full loads',
            'text' => 'To and from Italy’s main cities, with fast, safe pickups and deliveries.',
        ],
        'pallets' => [
            'alt' => 'Pallets of goods on the racking',
            'title' => 'Pallets and loose packages',
            'text' => 'Goods on pallets or as loose packages, with tailored rate plans.',
        ],
        'retail' => [
            'alt' => 'Rigid trucks of the Papagni fleet lined up in the yard',
            'title' => 'Large-scale retail and dedicated services',
        ],
    ],

    'international' => [
        'photo_alt' => 'Papagni articulated trucks leaving the Molfetta industrial area',
        'title' => 'International<br>transport',
        'road' => [
            'title' => 'Europe by&nbsp;road',
            'text' => 'Connections to and from Europe with TIR and intermodal services.',
        ],
        'pallets' => [
            'title' => 'Express pallets across&nbsp;Europe',
        ],
        'sea' => [
            'title' => 'Sea freight',
            'text' => 'Conventional, groupage and full container shipments to and from the world’s major ports.',
        ],
        'air' => [
            'title' => 'Air freight',
            'text' => 'Import and export shipments through international partners.',
        ],
        'map_link' => 'See the routes on the map',
    ],

    'support' => [
        'title' => 'Operational support',
        'storage' => [
            'alt' => 'A reach truck between the warehouse racks',
            'title' => 'Storage and goods handling',
            'text' => 'Our spaces are described under :link.',
            'link' => 'Warehouses and facilities',
        ],
        'picking' => [
            'alt' => 'Loading a semi-trailer from the loading dock',
            'title' => 'Order picking and handling',
            'text' => 'Picking and handling in the warehouse, right through to distribution.',
        ],
        'customer' => [
            'alt' => 'An operator following shipments on the management system',
            'title' => 'Customer service',
            'text' => 'On hand to deal with any urgent matter or problem.',
        ],
    ],

    'goods' => [
        'title' => 'Food and ADR&nbsp;goods',
        'text' => 'The vehicles and the warehouse for these goods each have their own section.',
        'fleet' => 'Fleet',
        'facilities' => 'Warehouses and facilities',
    ],

    'contact' => [
        'title' => 'Let’s talk about your goods',
        'lead' => 'Tell us what you ship, where from and where to.',
        'quote' => [
            'title' => 'Request a quote',
            'text' => 'We build the proposal around your actual operational needs.',
            'link' => 'Go to the form',
        ],
        'tracking' => [
            'title' => 'Track a shipment',
            'text' => 'Follow your goods at every step, from pickup to delivery.',
            'link' => 'Open tracking',
        ],
    ],

];
