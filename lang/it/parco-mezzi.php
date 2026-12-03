<?php

/*
| Pagina Parco mezzi (resources/views/site/parco-mezzi.blade.php).
| Ogni chiave deve esistere anche in lang/en/parco-mezzi.php.
| Le stringhe con markup (<br>, &nbsp;, <small>) si stampano con {!! !!}.
*/

return [

    'meta' => [
        'title' => 'Parco mezzi — Autotrasporti Papagni',
        'description' => 'Il parco mezzi di Autotrasporti Papagni Leonardo S.r.l.: motrici, autoarticolati, autotreni e portacontainer, con mezzi idonei al trasporto ADR e HACCP.',
        'og_title' => 'Parco mezzi — Autotrasporti Papagni',
        'og_description' => 'Motrici, autoarticolati, autotreni e portacontainer: i mezzi di Autotrasporti Papagni Leonardo S.r.l.',
    ],

    'hero' => [
        'title' => 'La strada<br>la facciamo noi.',
        'text' => 'Dalla motrice all’autotreno: per ogni spedizione il mezzo della misura giusta.',
    ],

    // etichette comuni alle schede dei mezzi
    'fleet' => [
        'aria' => ':name: profilo e pianta del piano di carico',
        'length' => 'Lunghezza utile',
        'units' => 'Unità di carico',
        'pallets' => 'Europallet 80×120',
        'payload' => 'Portata',
        'note' => 'Misure e portate sono indicative e cambiano da mezzo a mezzo.',
    ],

    // i sei mezzi, nello stesso ordine della pagina. name = nome semplice (aria-label, script, link al modulo);
    // title = nome nella linguetta; size e payload = valori della scheda; dims = quote del disegno (script)
    'vehicles' => [
        'rigid_2' => [
            'name' => 'Motrice 2 assi',
            'title' => 'Motrice 2&nbsp;assi',
            'text' => 'Con sponda idraulica: distribuzione quotidiana e scarico anche dove non c’è una ribalta.',
            'size' => '7,2 m',
            'payload' => '6–9 t',
            'dims' => ['7,2 m'],
        ],
        'rigid_3' => [
            'name' => 'Motrice 3 assi',
            'title' => 'Motrice 3&nbsp;assi',
            'text' => 'Distribuzione pesante e giri con più consegne.',
            'size' => '9,6 m',
            'payload' => '<small>circa</small>14 t',
            'dims' => ['9,6 m'],
        ],
        'artic_curtain' => [
            'name' => 'Autoarticolato centinato',
            'title' => 'Autoarticolato centinato',
            'text' => 'Carichi completi e groupage, con carico anche laterale.',
            'size' => '13,6 m',
            'payload' => '<small>circa</small>24 t',
            'dims' => ['13,6 m'],
        ],
        'artic_box' => [
            'name' => 'Autoarticolato furgonato',
            'title' => 'Autoarticolato furgonato',
            'text' => 'Furgonato o isotermico, per l’alimentare e la merce da proteggere.',
            'size' => '13,6 m',
            'payload' => '22–24 t',
            'dims' => ['13,6 m'],
        ],
        'road_train' => [
            'name' => 'Autotreno',
            'title' => 'Autotreno',
            'text' => 'Motrice e rimorchio: due unità di carico per la merce voluminosa.',
            'size' => '2 × 7,7 m',
            'payload' => '<small>circa</small>22 t',
            'dims' => ['7,7 m', '7,7 m'],
        ],
        'container' => [
            'name' => 'Portacontainer',
            'title' => 'Portacontainer',
            'text' => 'Container e casse mobili per l’intermodale strada-rotaia e strada-nave.',
            'size' => '20′ · 40′ · 45′',
            'payload' => '<small>secondo l’unità</small>',
            'dims' => ['40′ · 12,2 m'],
        ],
    ],

    // barra fissa del carico; cap si usa anche nello script (:n = posti del mezzo)
    'load' => [
        'aria' => 'Quanti europallet dovete spedire',
        'question' => 'Quanti europallet dovete spedire?',
        'question_short' => 'Pallet',
        'cap' => 'su :n posti',
        'quote' => 'Richiedi un preventivo',
        'quote_short' => 'Preventivo',
    ],

    'checks' => [
        'img_alt' => 'Le motrici della flotta Papagni allineate nel piazzale',
        'title' => 'Prima di ogni<br>partenza.',
        'inspections' => [
            'title' => 'Controlli periodici',
            'text' => 'Tutti i veicoli sono sottoposti a controlli periodici.',
        ],
        'drivers' => [
            'title' => 'Autisti qualificati',
            'text' => 'I mezzi sono operati da autisti qualificati con certificazione professionale.',
        ],
        'adr' => [
            'title' => 'Merci pericolose',
            'text' => 'Gli automezzi sono equipaggiati per il trasporto di merci pericolose sottoposte a normativa ADR e gli autisti sono muniti di relativo certificato di formazione professionale.',
        ],
        'food' => [
            'title' => 'Merce alimentare',
            'text' => 'Mezzi idonei al trasporto HACCP. In magazzino c’è un’:link dedicata.',
            'link' => 'area alimentare',
        ],
    ],

    'contact' => [
        'title' => 'Parliamo della vostra merce',
        'lead' => 'Diteci cosa spedite, da dove e verso dove.',
        'quote' => [
            'title' => 'Richiedi un preventivo',
            'text' => 'Costruiamo la proposta sulle vostre reali esigenze operative.',
            'link' => 'Vai al modulo',
        ],
        'services' => [
            'title' => 'I nostri servizi',
            'text' => 'Distribuzione nazionale, trasporti internazionali e supporto operativo.',
            'link' => 'Scopri i servizi',
        ],
    ],

];
