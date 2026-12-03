<?php

/*
| Pagina Servizi (resources/views/site/servizi.blade.php).
| Ogni chiave deve esistere anche in lang/en/servizi.php.
| Le stringhe con markup (<br>, &nbsp;, :link) si stampano con {!! !!}.
*/

return [

    'meta' => [
        'title' => 'Servizi — Autotrasporti Papagni',
        'description' => 'I servizi di Autotrasporti Papagni Leonardo S.r.l.: distribuzione nazionale ordinaria ed espressa, groupage e carichi completi, trasporti internazionali e supporto operativo di magazzino, da Molfetta (BA).',
        'og_title' => 'Servizi — Autotrasporti Papagni',
        'og_description' => 'Distribuzione nazionale, trasporti internazionali e supporto operativo: i servizi di Autotrasporti Papagni Leonardo S.r.l.',
    ],

    'hero' => [
        'title' => 'Ogni merce<br>ha la sua<br>strada.',
        'lead' => 'Scegliamo il percorso con meno passaggi, perché la merce arrivi com’è partita.',
        'photo_alt' => 'Il piazzale della sede visto dall’alto, con gli autoarticolati Papagni in manovra',
        'jump_label' => 'Le aree di servizio',
        'jump_national' => 'Distribuzione nazionale',
        'jump_international' => 'Trasporti internazionali',
        'jump_support' => 'Supporto operativo',
    ],

    // frecce delle file di schede
    'row' => [
        'prev' => 'Voci precedenti',
        'next' => 'Voci successive',
    ],

    'national' => [
        'title' => 'Distribuzione nazionale',
        'standard' => [
            'alt' => 'Un autoarticolato Papagni alla ribalta di carico della sede',
            'title' => 'Ordinario nazionale',
            'text' => 'Distribuzione capillare in tutte le regioni d’Italia attraverso una rete di corrispondenti. In Puglia e Basilicata consegniamo interamente con mezzi nostri.',
        ],
        'express' => [
            'alt' => 'L’area di smistamento con la merce pronta per la distribuzione',
            'title' => 'Servizio espresso',
            'text' => 'Consegna entro 48 ore sul territorio nazionale.',
        ],
        'groupage' => [
            'alt' => 'Carrello elevatore al lavoro dentro un semirimorchio',
            'title' => 'Groupage e carichi completi',
            'text' => 'Da e per i maggiori centri d’Italia, con ritiri e consegne rapidi e sicuri.',
        ],
        'pallets' => [
            'alt' => 'Pallet di merce sulle scaffalature',
            'title' => 'Pallet e colli sfusi',
            'text' => 'Merce su pallet o in colli sfusi, con piani tariffari personalizzati.',
        ],
        'retail' => [
            'alt' => 'Le motrici della flotta Papagni allineate nel piazzale',
            'title' => 'GDO e servizi dedicati',
        ],
    ],

    'international' => [
        'photo_alt' => 'Autoarticolati Papagni in uscita dalla zona industriale di Molfetta',
        'title' => 'Trasporti<br>internazionali',
        'road' => [
            'title' => 'Europa su&nbsp;strada',
            'text' => 'Collegamenti da e per l’Europa con servizi TIR e intermodali.',
        ],
        'pallets' => [
            'title' => 'Bancali espresso in&nbsp;Europa',
        ],
        'sea' => [
            'title' => 'Marittimo',
            'text' => 'Spedizioni convenzionali, groupage e full container da e per i maggiori porti del mondo.',
        ],
        'air' => [
            'title' => 'Aereo',
            'text' => 'Spedizioni in import ed export tramite partner internazionali.',
        ],
        'map_link' => 'Guarda le direttrici sulla mappa',
    ],

    'support' => [
        'title' => 'Supporto operativo',
        'storage' => [
            'alt' => 'Carrello retrattile tra le scaffalature del magazzino',
            'title' => 'Deposito e gestione merci',
            'text' => 'Gli spazi sono descritti in :link.',
            'link' => 'Magazzini e infrastrutture',
        ],
        'picking' => [
            'alt' => 'Carico di un semirimorchio dalla ribalta',
            'title' => 'Preparazione ordini e movimentazione',
            'text' => 'Picking e movimentazione in magazzino, fino alla distribuzione.',
        ],
        'customer' => [
            'alt' => 'Un’operatrice segue le spedizioni dal gestionale',
            'title' => 'Customer service',
            'text' => 'A disposizione per gestire ogni urgenza o problematica.',
        ],
    ],

    'goods' => [
        'title' => 'Merce alimentare e&nbsp;ADR',
        'text' => 'Mezzi e magazzino per queste merci hanno ciascuno la propria sezione.',
        'fleet' => 'Parco mezzi',
        'facilities' => 'Magazzini e infrastrutture',
    ],

    'contact' => [
        'title' => 'Parliamo della vostra merce',
        'lead' => 'Diteci cosa spedite, da dove e verso dove.',
        'quote' => [
            'title' => 'Richiedi un preventivo',
            'text' => 'Costruiamo la proposta sulle vostre reali esigenze operative.',
            'link' => 'Vai al modulo',
        ],
        'tracking' => [
            'title' => 'Traccia una spedizione',
            'text' => 'Seguite la vostra merce in ogni momento, dal ritiro alla consegna.',
            'link' => 'Apri il tracking',
        ],
    ],

];
