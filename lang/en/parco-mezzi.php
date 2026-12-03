<?php

/*
| Fleet page (resources/views/site/parco-mezzi.blade.php).
| Same keys as lang/it/parco-mezzi.php.
| Strings with markup (<br>, &nbsp;, <small>) are printed with {!! !!}.
*/

return [

    'meta' => [
        'title' => 'Fleet — Autotrasporti Papagni',
        'description' => 'The fleet of Autotrasporti Papagni Leonardo S.r.l.: rigid trucks, articulated trucks, trucks and trailers and container carriers, with vehicles suitable for ADR and HACCP transport.',
        'og_title' => 'Fleet — Autotrasporti Papagni',
        'og_description' => 'Rigid trucks, articulated trucks, trucks and trailers and container carriers: the vehicles of Autotrasporti Papagni Leonardo S.r.l.',
    ],

    'hero' => [
        'title' => 'The road<br>is our job.',
        'text' => 'From rigid truck to truck and trailer: the right size of vehicle for every shipment.',
    ],

    // labels shared by the vehicle cards
    'fleet' => [
        'aria' => ':name: side view and load floor plan',
        'length' => 'Usable length',
        'units' => 'Load units',
        'pallets' => 'Euro pallets 80×120',
        'payload' => 'Payload',
        'note' => 'Dimensions and payloads are indicative and vary from vehicle to vehicle.',
    ],

    // the six vehicles, in page order. name = plain name (aria-label, script, link to the form);
    // title = name on the tab; size and payload = card values; dims = drawing dimensions (script)
    'vehicles' => [
        'rigid_2' => [
            'name' => '2-axle rigid truck',
            'title' => '2-axle rigid&nbsp;truck',
            'text' => 'With a tail lift: daily distribution, and unloading even where there is no loading dock.',
            'size' => '7.2 m',
            'payload' => '6–9 t',
            'dims' => ['7.2 m'],
        ],
        'rigid_3' => [
            'name' => '3-axle rigid truck',
            'title' => '3-axle rigid&nbsp;truck',
            'text' => 'Heavy distribution and multi-drop rounds.',
            'size' => '9.6 m',
            'payload' => '<small>approx.</small>14 t',
            'dims' => ['9.6 m'],
        ],
        'artic_curtain' => [
            'name' => 'Curtainsider articulated truck',
            'title' => 'Curtainsider articulated truck',
            'text' => 'Full loads and groupage, with side loading as well.',
            'size' => '13.6 m',
            'payload' => '<small>approx.</small>24 t',
            'dims' => ['13.6 m'],
        ],
        'artic_box' => [
            'name' => 'Box-body articulated truck',
            'title' => 'Box-body articulated truck',
            'text' => 'Box body or insulated, for food and goods that need protecting.',
            'size' => '13.6 m',
            'payload' => '22–24 t',
            'dims' => ['13.6 m'],
        ],
        'road_train' => [
            'name' => 'Truck and trailer',
            'title' => 'Truck and trailer',
            'text' => 'Rigid truck plus trailer: two load units for bulky goods.',
            'size' => '2 × 7.7 m',
            'payload' => '<small>approx.</small>22 t',
            'dims' => ['7.7 m', '7.7 m'],
        ],
        'container' => [
            'name' => 'Container carrier',
            'title' => 'Container carrier',
            'text' => 'Containers and swap bodies for road–rail and road–sea intermodal transport.',
            'size' => '20′ · 40′ · 45′',
            'payload' => '<small>depends on the unit</small>',
            'dims' => ['40′ · 12.2 m'],
        ],
    ],

    // fixed load bar; cap is also used by the script (:n = the vehicle's pallet spaces)
    'load' => [
        'aria' => 'How many Euro pallets do you need to ship',
        'question' => 'How many Euro pallets do you need to ship?',
        'question_short' => 'Pallets',
        'cap' => 'of :n spaces',
        'quote' => 'Request a quote',
        'quote_short' => 'Quote',
    ],

    'checks' => [
        'img_alt' => 'Rigid trucks from the Papagni fleet lined up in the yard',
        'title' => 'Before every<br>departure.',
        'inspections' => [
            'title' => 'Regular inspections',
            'text' => 'All our vehicles undergo regular inspections.',
        ],
        'drivers' => [
            'title' => 'Qualified drivers',
            'text' => 'Our vehicles are driven by qualified drivers with professional certification.',
        ],
        'adr' => [
            'title' => 'Dangerous goods',
            'text' => 'Our vehicles are equipped to carry dangerous goods subject to ADR regulations, and our drivers hold the corresponding professional training certificate.',
        ],
        'food' => [
            'title' => 'Food products',
            'text' => 'Vehicles suitable for HACCP transport. Our warehouse has a dedicated :link.',
            'link' => 'food area',
        ],
    ],

    'contact' => [
        'title' => 'Let’s talk about your goods',
        'lead' => 'Tell us what you ship, where from and where to.',
        'quote' => [
            'title' => 'Request a quote',
            'text' => 'We build our proposal around your actual operational needs.',
            'link' => 'Go to the form',
        ],
        'services' => [
            'title' => 'Our services',
            'text' => 'Distribution across Italy, international transport and operational support.',
            'link' => 'Explore our services',
        ],
    ],

];
