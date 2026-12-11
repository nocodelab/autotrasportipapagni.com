<?php

/*
| Pagina Azienda (resources/views/site/azienda.blade.php).
| Ogni chiave deve esistere anche in lang/en/azienda.php.
| Le stringhe con markup (<br>, &nbsp;) si stampano con {!! !!}.
*/

return [

    'meta' => [
        'title' => 'Azienda — Autotrasporti Papagni, dal 1968',
        'description' => 'La storia di Autotrasporti Papagni Leonardo S.r.l.: dall’attività avviata nel 1968 da Leonardo Papagni alla distribuzione e al trasporto merci su scala nazionale e internazionale, dalla sede di Molfetta (BA).',
        'og_title' => 'Azienda — Autotrasporti Papagni, dal 1968',
        'og_description' => 'La storia, i valori e le persone di Autotrasporti Papagni Leonardo S.r.l., a Molfetta dal 1968.',
    ],

    'hero' => [
        'title' => 'La strada<br>fatta fin qui.',
        'lead' => 'Dal 1968 trasportiamo merci per le aziende. Qui raccontiamo come ci siamo arrivati e chi siamo oggi.',
        'photo_alt' => 'La sede di Autotrasporti Papagni a Molfetta: la palazzina uffici con l’insegna e il magazzino',
    ],

    'story' => [
        'title' => 'La nostra storia',
        'start' => [
            'title' => 'L’inizio',
            'text' => 'Leonardo Papagni avvia l’attività di autotrasporto.',
        ],
        'company' => [
            'title' => 'La società',
            'text' => 'A novembre l’attività si costituisce in società.',
        ],
        'intermodal' => [
            'title' => 'L’intermodale',
            'text' => 'Arriva il trasporto combinato strada-rotaia e strada-nave, con casse mobili furgonate intercambiabili.',
        ],
        'today' => [
            'year' => 'Oggi',
            'title' => 'Da Molfetta all’Europa',
            'text' => 'Distribuzione e trasporto merci su scala nazionale e internazionale.',
        ],
    ],

    'offices' => [
        'desk_alt' => 'Un’impiegata degli uffici al telefono alla sua scrivania',
        'management_alt' => 'Il titolare al telefono nel suo ufficio',
        'meeting_alt' => 'Una riunione intorno al tavolo della direzione',
    ],

    'values' => [
        'title' => 'I nostri<br>valori',
        'reliability' => [
            'title' => 'Affidabilità',
            'text' => 'Consegne affidabili su tutto il territorio nazionale.',
        ],
        'work' => [
            'title' => 'Lavoro',
            'text' => 'Un’organizzazione precisa, strutturata e orientata alla puntualità.',
        ],
        'customer' => [
            'title' => 'Attenzione al&nbsp;cliente',
            'text' => 'Un servizio costruito sulle reali esigenze operative.',
        ],
    ],

    'people' => [
        'photo_documents_alt' => 'Le mani di un addetto ordinano i documenti di trasporto sulla scrivania',
        'photo_note_alt' => 'Un operatore controlla una bolla davanti al gestionale',
        'photo_copies_alt' => 'Un addetto separa le copie di un documento di trasporto',
        'photo_keyboard_alt' => 'Un’impiegata registra una spedizione al computer',
        'title' => 'Chi c’è dietro ogni spedizione',
        'statement' => 'Le donne e gli uomini di Papagni lavorano prima di tutto per pianificare al meglio il vostro trasporto, e per risolvere subito gli imprevisti che possono presentarsi lungo il viaggio.',
    ],

    'site' => [
        'photo_alt' => 'La sede di Molfetta vista dall’alto, con il magazzino e il piazzale',
        'title' => 'Dove la strada<br>comincia.',
        'directions' => 'Apri le indicazioni',
    ],

    'certifications' => [
        'title' => 'Iscrizioni e certificazioni',
        'text' => 'Le abilitazioni dei mezzi al trasporto ADR e HACCP sono nella pagina :link.',
        'link' => 'Parco mezzi',
        'hauliers' => 'Albo degli Autotrasportatori di cose per conto di terzi della Provincia di Bari',
        'forwarders' => 'Elenco Interprovinciale degli Spedizionieri della CCIAA di Bari',
        'iso' => 'Sistema di gestione per la qualità UNI EN ISO 9001, certificato da RINA',
    ],

    'cta' => [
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
