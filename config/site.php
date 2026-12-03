<?php

/*
| Lingue e indirizzi delle pagine del sito.
|
| L'italiano è la lingua principale e non ha prefisso (/azienda); le altre lingue stanno sotto il
| proprio prefisso con gli indirizzi tradotti (/en/company). La D2 aggiunge /d2 davanti a tutto
| (/d2/azienda, /d2/en/company).
*/

$supported = [
    'it' => ['name' => 'Italiano', 'flag' => 'img/flag-it.svg', 'og' => 'it_IT'],
    'en' => ['name' => 'English', 'flag' => 'img/flag-en.svg', 'og' => 'en_GB'],
];

// lingue pubblicate: una lingua non elencata in SITE_LOCALES non ha rotte (404), così si
// può tenere spento l'inglese in produzione finché le traduzioni non sono complete
$enabled = array_values(array_intersect(
    array_keys($supported),
    array_map('trim', explode(',', (string) env('SITE_LOCALES', 'it'))),
));

return [

    'default_locale' => 'it',

    'supported_locales' => $supported,

    'locales' => $enabled ?: ['it'],

    /*
    | Le pagine, con il loro indirizzo in ogni lingua. La chiave è il nome della pagina (e della
    | vista resources/views/site/{nome}.blade.php) e resta uguale in tutte le lingue.
    */
    'pages' => [
        'home' => ['it' => '/', 'en' => '/'],
        'azienda' => ['it' => 'azienda', 'en' => 'company'],
        'parco-mezzi' => ['it' => 'parco-mezzi', 'en' => 'fleet'],
        'servizi' => ['it' => 'servizi', 'en' => 'services'],
        'fuel-surcharge' => ['it' => 'fuel-surcharge', 'en' => 'fuel-surcharge'],
        'contatti' => ['it' => 'contatti', 'en' => 'contact'],
        'privacy' => ['it' => 'privacy', 'en' => 'privacy'],
        'cookie-policy' => ['it' => 'cookie-policy', 'en' => 'cookie-policy'],
    ],

    /*
    | Consenso ai cookie non tecnici (oggi solo Google Analytics): la scelta del banner resta in un
    | cookie tecnico per 6 mesi, come chiedono le linee guida del Garante (10 giugno 2021).
    */
    'consent' => [
        'cookie' => 'papagni_consent',
        'days' => 180,
    ],

];
