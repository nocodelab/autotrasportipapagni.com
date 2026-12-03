<?php

/*
| Pagina iniziale (resources/views/site/home.blade.php).
| Ogni chiave deve esistere anche in lang/en/home.php.
*/

return [

    'meta' => [
        'title' => 'Autotrasporti Papagni — Distribuzione e trasporto merci dal 1968',
        'description' => 'Autotrasporti Papagni Leonardo S.r.l.: logistica e distribuzione merci su pallet in tutta Italia, con particolare efficienza in Puglia e Basilicata. Trasporti internazionali e magazzino di 5.000 m² a Molfetta (BA). Dal 1968.',
        'og_title' => 'Autotrasporti Papagni — Distribuzione e trasporto merci dal 1968',
        'og_description' => 'Logistica e distribuzione merci su pallet in tutta Italia, trasporti internazionali e magazzino a Molfetta (BA).',
    ],

    // usato nell'hero, in «Perché sceglierci» e come titolo dei contatti
    'quote' => 'Richiedi un preventivo',

    'hero' => [
        'title' => 'Oltre 50 anni<br>di strada.<br>Quella giusta.',
        'lead' => 'Logistica e distribuzione merci su scala nazionale e internazionale, con un’organizzazione efficiente e orientata alla qualità del servizio.',
        'track' => 'Traccia una spedizione',
        'photo_alt' => 'Due autoarticolati Papagni sul cavalcavia della statale, con il mare di Molfetta sullo sfondo',
    ],

    // numeri dell'hero e della fascia «Magazzini e infrastrutture»
    'stats' => [
        'founded' => 'Anno di fondazione',
        'area' => 'Area operativa complessiva',
        'area_value' => '16.000',
        'over' => 'oltre',
        'warehouse' => 'Magazzino per stoccaggi diversificati',
        'warehouse_value' => '5.000',
        'express' => 'Servizio espresso nazionale',
        'hours' => 'ore',
    ],

    'about' => [
        'title' => 'Chi siamo',
        'statement' => 'Autotrasporti Papagni Leonardo S.r.l. nasce nel 1968 dalla visione imprenditoriale di Leonardo Papagni, che ha posto le basi di un’azienda fondata su affidabilità, lavoro e attenzione al cliente.',
        'history' => 'Da oltre 50 anni operiamo nel settore dei trasporti, crescendo in modo costante e mantenendo saldi i valori originari. Nel tempo abbiamo ampliato i servizi, modernizzato le strutture e investito in tecnologie e mezzi, evolvendo in una realtà solida e riconosciuta.',
        'today' => 'Oggi siamo un punto di riferimento per le aziende che necessitano di servizi di distribuzione e trasporto merci su scala nazionale e internazionale, con un’organizzazione efficiente e orientata alla qualità del servizio.',
        'alt_building' => 'La palazzina uffici di Autotrasporti Papagni a Molfetta',
        'alt_phone' => 'Un’addetta al telefono negli uffici operativi',
        'alt_management' => 'La direzione al lavoro negli uffici della sede',
    ],

    'distribution' => [
        'title' => 'Il nostro core business: la&nbsp;distribuzione',
        'statement' => 'La nostra azienda è specializzata nella logistica e distribuzione merci, con un’organizzazione precisa, strutturata e orientata alla puntualità.',
        'text' => 'Garantiamo consegne affidabili su tutto il territorio nazionale, con particolare efficienza in Puglia e Basilicata. Il nostro punto di forza è la gestione espressa della merce su pallet, supportata da network logistici nazionali e internazionali.',
        'offer_title' => 'Questo ci consente di offrire',
        'offer' => [
            'capillary' => 'Distribuzione capillare e frequente',
            'times' => 'Riduzione dei tempi di consegna',
            'costs' => 'Ottimizzazione dei costi',
            'standards' => 'Standard operativi uniformi',
        ],
        'alt_aisle' => 'Carrello retrattile tra le scaffalature del magazzino',
        'alt_loading' => 'Carico di un semirimorchio dalla ribalta',
        'alt_racking' => 'Pallet di merce sulle scaffalature',
        'alt_sorting' => 'L’area di smistamento con la merce pronta per la distribuzione',
    ],

    'services' => [
        'title' => 'I nostri servizi',
        'national' => [
            'title' => 'Distribuzione nazionale',
            'items' => [
                'capillary' => 'Consegne capillari in tutta Italia',
                'express' => 'Servizio espresso entro 48 ore',
                'retail' => 'Consegne GDO e servizi dedicati',
                'groupage' => 'Groupage e carichi completi',
                'own_fleet' => 'Mezzi propri operativi su tutto il territorio nazionale',
                'intermodal' => 'Trasporto intermodale',
            ],
            'alt' => 'Carrello elevatore al lavoro dentro un semirimorchio',
        ],
        'international' => [
            'title' => 'Trasporti internazionali',
            'items' => [
                'europe' => 'Collegamenti da e per l’Europa',
                'tir' => 'Servizi TIR e intermodali',
            ],
            'alt' => 'Autoarticolati Papagni in uscita dalla zona industriale',
        ],
        'support' => [
            'title' => 'Supporto operativo',
            'items' => [
                'storage' => 'Deposito e gestione merci',
                'orders' => 'Preparazione ordini e movimentazione',
                'customer_service' => 'Customer service a disposizione per gestire ogni urgenza o problematica',
            ],
            'alt' => 'Il customer service al telefono con un cliente',
        ],
    ],

    'europe' => [
        'title' => 'Collegamenti da e per l’Europa',
        'statement' => 'Da Molfetta colleghiamo le aziende alle principali destinazioni del continente, con servizi TIR e intermodali.',
        'text' => 'Per i trasporti internazionali ci appoggiamo a network logistici nazionali e internazionali.',
        'routes' => 'Principali direttrici',
        'map_label' => 'Mappa dell’Europa con le direttrici da Molfetta verso Madrid, Barcellona, Parigi, Londra, Rotterdam, Monaco, Amburgo, Berlino, Vienna, Varsavia, Bucarest, Atene',
        // nomi delle città: lista e mappa (le chiavi non sono i data-r, che restano in italiano)
        'cities' => [
            'madrid' => 'Madrid',
            'barcelona' => 'Barcellona',
            'paris' => 'Parigi',
            'london' => 'Londra',
            'rotterdam' => 'Rotterdam',
            'munich' => 'Monaco',
            'hamburg' => 'Amburgo',
            'berlin' => 'Berlino',
            'vienna' => 'Vienna',
            'warsaw' => 'Varsavia',
            'bucharest' => 'Bucarest',
            'athens' => 'Atene',
        ],
    ],

    'facilities' => [
        'title' => 'Magazzini e<br>infrastrutture',
        'lead' => 'Disponiamo di una struttura moderna e organizzata, progettata per supportare in modo efficiente tutte le attività di distribuzione.',
        'alt' => 'La sede di Molfetta vista dall’alto, con il magazzino e il piazzale',
        'offices' => 'Uffici operativi',
        'food' => 'Area alimentare conforme al protocollo',
        'note' => 'Gestiamo merce ordinaria, alimentare e ADR. L’organizzazione degli spazi è studiata per ottimizzare i flussi e ridurre i tempi di carico, scarico e smistamento.',
    ],

    'fleet' => [
        'alt_rigid' => 'Le motrici della flotta schierate nel piazzale',
        'alt_dock' => 'Un autoarticolato Papagni alla ribalta di carico',
        'alt_yard' => 'Semirimorchi con il marchio Papagni in manovra nel piazzale',
        'title' => 'Parco mezzi',
        'statement' => 'Il servizio è supportato da una flotta moderna e diversificata, costantemente aggiornata per garantire efficienza e sicurezza.',
        'items' => [
            'trucks' => 'Autocarri di diversa portata',
            'trailers' => 'Rimorchi e container',
            'adr' => 'Mezzi idonei al trasporto ADR',
            'haccp' => 'Mezzi idonei al trasporto HACCP',
        ],
        'text' => 'Tutti i veicoli sono sottoposti a controlli periodici e operati da autisti qualificati con certificazione professionale.',
        'link' => 'Scopri il parco mezzi',
    ],

    'tech' => [
        'title' => 'Tecnologia e controllo',
        'lead' => 'Supportiamo le attività di distribuzione con sistemi digitali avanzati che garantiscono:',
        'items' => [
            'tracking' => 'Tracking in tempo reale',
            'monitoring' => 'Monitoraggio continuo delle spedizioni',
            'paperwork' => 'Gestione digitale delle pratiche',
            'support' => 'Assistenza clienti costante',
        ],
        'alt' => 'Un’operatrice segue le spedizioni dal gestionale',
        'tracking' => [
            'title' => 'Tracking delle spedizioni',
            'text' => 'Seguite la vostra merce in ogni momento, dal ritiro alla consegna.',
            'link' => 'Apri il tracking',
        ],
        'fuel' => [
            'title' => 'Fuel Surcharge',
            'text' => 'Il supplemento carburante del mese, calcolato sui prezzi medi nazionali rilevati dal Ministero.',
            'link' => 'Consulta la tabella',
        ],
    ],

    'why' => [
        'title' => 'Perché sceglierci',
        'statement' => 'Il nostro obiettivo è garantire ai clienti un servizio serio, preciso, rapido e sicuro, costruito sulle reali esigenze operative.',
        'text' => 'Investiamo continuamente in mezzi, infrastrutture e innovazione per rendere la distribuzione sempre più efficiente.',
        'items' => [
            'experience' => 'Oltre 50 anni di esperienza',
            'specialisation' => 'Specializzazione nella distribuzione e nella logistica delle merci',
            'pallets' => 'Forte competenza nella gestione palletizzata',
            'fleet' => 'Flotta moderna e diversificata',
            'facilities' => 'Strutture efficienti e organizzate',
            'reliability' => 'Affidabilità, puntualità e sicurezza',
        ],
    ],

    'contact' => [
        'lead' => 'Diteci cosa spedite, da dove e verso dove: costruiamo la proposta sulle vostre reali esigenze operative.',
        'headquarters' => 'Sede',
        'directions' => 'Apri le indicazioni',
        'web' => 'Web',
        'shipments' => 'Spedizioni',
        'tracking' => 'Tracking online',
    ],

    // testi dello script: messaggio precompilato per chi arriva dal Parco mezzi con ?pallet=…&mezzo=…
    'js' => [
        'pallet' => 'Spedizione di :n europallet',
        'pallets' => 'Spedizione di :n europallet',
        'vehicle' => '(mezzo indicativo: :vehicle)',
    ],

];
