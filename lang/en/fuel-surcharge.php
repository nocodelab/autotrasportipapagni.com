<?php

/*
| Fuel Surcharge page (resources/views/site/fuel-surcharge.blade.php), including the script texts.
| Same keys as lang/it/fuel-surcharge.php.
| Strings with markup (<br>) are printed with {!! !!}.
*/

return [

    'meta' => [
        'title' => 'Fuel Surcharge — Autotrasporti Papagni',
        'description' => 'The Autotrasporti Papagni Fuel Surcharge: this month’s fuel surcharge and every value since 2011.',
        'og_title' => 'Fuel Surcharge — Autotrasporti Papagni',
        'og_description' => 'This month’s fuel surcharge and the full history since 2011.',
    ],

    'hero' => [
        'title' => 'The cost<br> of the road,<br> month by month.',
        'lead' => 'The Fuel Surcharge is the percentage that adjusts transport rates to the price of diesel.',
        'photo_alt' => 'Papagni articulated trucks leaving the Molfetta industrial area',
        'note' => 'It applies to transport charges only. Each value is published at least one month in advance.',
        'history_link' => 'See the history',
    ],

    // labels of the two opening values: written by the server (FuelSurchargePage::hero), rewritten by the script
    'when' => [
        'current' => 'This month',
        'next' => 'Next month',
        'previous' => 'Last month',
        'latest' => 'Latest published value',
        'before_latest' => 'Previous month',
    ],

    'history' => [
        'title' => 'Fuel Surcharge<br> history',
        'lead' => 'Every Fuel Surcharge value since :year, by billing month.',
        'caption' => 'Fuel Surcharge by billing month, values in per cent',
        'year' => 'Year',
        'show_all' => 'Show all years since :year',
        'show_recent' => 'Show only the last four years',
        'unit_note' => 'Values in per cent.',
        // months missing from the history: «Missing values for 2024, October–December 2023 and December 2012: …»
        'missing' => 'Missing values for :list: to be supplied by the company.',
        'missing_list' => ':items and :last',
        'missing_year' => ':year',
    ],

    'contact' => [
        'title' => 'A question about the calculation?',
        'lead' => 'Our sales office is happy to clarify anything you need.',
        'office' => [
            'title' => 'Write to our sales office',
            'text' => 'Phone numbers and e-mail addresses for every office, on the Contact page.',
            'link' => 'Go to Contact',
        ],
        'quote' => [
            'title' => 'Request a quote',
            'text' => 'We build the proposal around your actual operational needs.',
            'link' => 'Go to the form',
        ],
    ],

    // months: for headings, abbreviated (table), inside a sentence
    'months' => [
        1 => 'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December',
    ],
    'months_short' => [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
    ],
    'months_in_text' => [
        1 => 'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December',
    ],

    // decimal separator of the percentages (12.34)
    'decimal_point' => '.',

];
