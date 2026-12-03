<?php

/*
| Pagina Fuel Surcharge (resources/views/site/fuel-surcharge.blade.php), compresi i testi dello script.
| Ogni chiave deve esistere anche in lang/en/fuel-surcharge.php.
| Le stringhe con markup (<br>) si stampano con {!! !!}.
*/

return [

    'meta' => [
        'title' => 'Fuel Surcharge — Autotrasporti Papagni',
        'description' => 'Il Fuel Surcharge di Autotrasporti Papagni: il supplemento carburante del mese e tutti i valori dal 2011.',
        'og_title' => 'Fuel Surcharge — Autotrasporti Papagni',
        'og_description' => 'Il supplemento carburante del mese e lo storico dal 2011.',
    ],

    'hero' => [
        'title' => 'Il costo<br> della strada,<br> mese per mese.',
        'lead' => 'Il Fuel Surcharge, o supplemento carburante, è la percentuale che adegua le tariffe di trasporto al prezzo del gasolio.',
        'photo_alt' => 'Autoarticolati Papagni in uscita dalla zona industriale di Molfetta',
        'note' => 'Si applica alle sole voci di trasporto. Ogni valore è pubblicato con almeno un mese di anticipo.',
        'history_link' => 'Vedi lo storico',
    ],

    // etichette dei due valori in apertura: le scrive il server (FuelSurchargePage::hero) e le riscrive lo script
    'when' => [
        'current' => 'Mese in corso',
        'next' => 'Mese prossimo',
        'previous' => 'Mese scorso',
        'latest' => 'Ultimo valore pubblicato',
        'before_latest' => 'Mese precedente',
    ],

    'history' => [
        'title' => 'La strada<br> fatta fin qui.',
        'lead' => 'Tutti i valori del Fuel Surcharge dal :year, per mese di fatturazione.',
        'caption' => 'Fuel Surcharge per mese di fatturazione, valori in percentuale',
        'year' => 'Anno',
        'show_all' => 'Mostra tutti gli anni dal :year',
        'show_recent' => 'Mostra solo gli ultimi quattro anni',
        'unit_note' => 'Valori in percentuale.',
        // mesi mancanti nello storico: «Mancano il 2024, ottobre–dicembre 2023 e dicembre 2012: …»
        'missing' => 'Mancano :list: da ricevere dall’azienda.',
        'missing_list' => ':items e :last',
        'missing_year' => 'il :year',
    ],

    'contact' => [
        'title' => 'Un dubbio sul calcolo?',
        'lead' => 'L’ufficio commerciale è a vostra disposizione per qualsiasi chiarimento.',
        'office' => [
            'title' => 'Scrivi all’ufficio commerciale',
            'text' => 'Telefono ed e-mail di ogni ufficio, nella pagina Contatti.',
            'link' => 'Vai ai contatti',
        ],
        'quote' => [
            'title' => 'Richiedi un preventivo',
            'text' => 'Costruiamo la proposta sulle vostre reali esigenze operative.',
            'link' => 'Vai al modulo',
        ],
    ],

    // mesi: per titoli e intestazioni, abbreviati (tabella), dentro una frase
    'months' => [
        1 => 'Gennaio', 'Febbraio', 'Marzo', 'Aprile', 'Maggio', 'Giugno',
        'Luglio', 'Agosto', 'Settembre', 'Ottobre', 'Novembre', 'Dicembre',
    ],
    'months_short' => [
        1 => 'Gen', 'Feb', 'Mar', 'Apr', 'Mag', 'Giu', 'Lug', 'Ago', 'Set', 'Ott', 'Nov', 'Dic',
    ],
    'months_in_text' => [
        1 => 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno',
        'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre',
    ],

    // separatore dei decimali nelle percentuali (12,34)
    'decimal_point' => ',',

];
