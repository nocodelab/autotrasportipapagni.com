<?php

/*
| Parti comuni del sito: header, menu, footer e moduli di contatto.
| Ogni chiave deve esistere anche in lang/en/site.php.
*/

return [

    'skip' => 'Vai al contenuto',
    'logo_home' => 'Autotrasporti Papagni, pagina iniziale',
    'language' => 'Lingua / Language',

    'not_found' => [
        'title' => 'Pagina non trovata',
        'heading' => 'Questa strada<br>non porta<br>da nessuna parte.',
        'lead' => 'La pagina che cercate non esiste o è stata spostata. Ripartite dalla home, oppure scriveteci: la strada giusta ve la indichiamo noi.',
        'home' => 'Torna alla home',
        'contact' => 'Scriveteci',
    ],

    'nav' => [
        'label' => 'Navigazione principale',
        'home' => 'Home',
        'company' => 'Azienda',
        'about' => 'Chi siamo',
        'fleet' => 'Parco mezzi',
        'services' => 'Servizi',
        'fuel_surcharge' => 'Fuel surcharge',
        'tracking' => 'Tracking',
        'contact' => 'Contatti',
        'quote' => 'Richiedi un preventivo',
        'menu' => 'Menu',
        'close' => 'Chiudi',
    ],

    'footer' => [
        'company' => 'Azienda',
        'about' => 'Chi siamo',
        'facilities' => 'Magazzini e infrastrutture',
        'fleet' => 'Parco mezzi',
        'why' => 'Perché sceglierci',
        'services' => 'Servizi',
        'distribution' => 'Distribuzione',
        'national' => 'Distribuzione nazionale',
        'international' => 'Trasporti internazionali',
        'support' => 'Supporto operativo',
        'clients' => 'Clienti',
        'tracking' => 'Tracking',
        'fuel_surcharge' => 'Fuel Surcharge',
        'quotes' => 'Preventivi',
        'vat' => 'P. IVA',
        'privacy' => 'Privacy',
        'cookies' => 'Cookie policy',
        'cookie_settings' => 'Preferenze cookie',
    ],

    // banner dei cookie (partials/consent): compare solo se Google Analytics è configurato
    'consent' => [
        'label' => 'Utilizzo dei cookie',
        'text' => 'Questo sito utilizza cookie tecnici necessari al suo funzionamento e, previo consenso dell’utente, cookie analitici di terze parti (Google Analytics) per l’elaborazione di statistiche in forma aggregata. Il consenso può essere modificato o revocato in qualsiasi momento tramite il link «Preferenze cookie» in calce a ogni pagina. Per maggiori informazioni si rinvia alla :link.',
        'link' => 'Cookie policy',
        'accept' => 'Accetta',
        'reject' => 'Rifiuta',
        'close' => 'Chiudi senza accettare',
    ],

    // testi alternativi delle foto del servizio fotografico (fasce di foto di Home e Azienda e altre pagine)
    'photos' => [
        'band_home' => 'Foto: le persone, la sede e i mezzi',
        'band_team' => 'Foto: le persone di Autotrasporti Papagni',
        'sede_drone' => 'La sede di Autotrasporti Papagni vista dall’alto, con il piazzale e i semirimorchi alle ribalte',
        'bilico_ribalte' => 'Un bilico con il semirimorchio Papagni davanti alle ribalte del magazzino',
        'magazzino_alto' => 'Il magazzino visto dall’alto, con i bancali pronti per la distribuzione',
        'direzione_scrivania' => 'Il titolare al lavoro nel suo ufficio',
        'ufficio_bolle' => 'Un addetto compila e controlla i documenti di trasporto',
        'traffico_telefono' => 'Un operatore dell’ufficio traffico al telefono',
        'traffico_pc' => 'Un operatore segue le spedizioni al computer',
        'gestionale' => 'Il gestionale aziendale sullo schermo di una postazione',
        'ufficio_confronto' => 'Due colleghi controllano insieme una pratica alla scrivania',
        'amministrazione' => 'Un’impiegata dell’amministrazione al computer',
        'amministrazione_telefono' => 'Un’impiegata dell’amministrazione al telefono con un cliente',
        'camion_strada' => 'Un bilico Papagni sulla strada vicino al cavalcavia, visto dall’alto',
        'camion_curva' => 'Un semirimorchio Papagni affronta una curva in uscita dalla rotatoria',
        'camion_rotatoria' => 'Tre mezzi Papagni sulla rotatoria accanto al cavalcavia, con il mare sullo sfondo',
        'operativo_telefono' => 'Un’operatrice dell’ufficio traffico al telefono',
    ],

    'form' => [
        'group_you' => 'I vostri dati',
        'group_shipment' => 'La spedizione',
        'name' => 'Nome e cognome',
        'company' => 'Azienda',
        'email' => 'E-mail',
        'phone' => 'Telefono',
        'service' => 'Servizio',
        'message' => 'Messaggio',
        'notes' => 'Note',
        'pickup' => 'Ritiro: località o CAP',
        'delivery' => 'Consegna: località o CAP',
        'goods' => 'Tipo di merce',
        'quantity' => 'Pallet o colli',
        'weight' => 'Peso in kg',
        'date' => 'Data di ritiro',
        'frequency' => 'Frequenza',
        'single' => 'Spedizione singola',
        'recurring' => 'Ricorrente',
        'adr' => 'Merce pericolosa (ADR)',
        'haccp' => 'Merce alimentare (HACCP)',
        'privacy' => 'Ho letto l’:link e acconsento al trattamento dei dati per ricevere il preventivo.',
        'privacy_link' => 'informativa sulla privacy',
        'privacy_note' => 'Useremo i dati solo per rispondere alla richiesta: leggete l’:link.',
        'submit' => 'Invia la richiesta',
        'thanks' => 'Grazie: abbiamo ricevuto la richiesta. Vi rispondiamo al più presto.',

        // voci della select «Servizio»: la chiave è il valore salvato nel database (ContactRequest::SERVICES)
        'services' => [
            'Distribuzione nazionale' => 'Distribuzione nazionale',
            'Servizio espresso entro 48 ore' => 'Servizio espresso entro 48 ore',
            'Groupage e carichi completi' => 'Groupage e carichi completi',
            'Trasporti internazionali' => 'Trasporti internazionali',
            'Deposito e gestione merci' => 'Deposito e gestione merci',
            'Trasporto ADR' => 'Trasporto ADR',
            'Trasporto HACCP' => 'Trasporto HACCP',
        ],

        'errors' => [
            'name' => 'Inserite il vostro nome.',
            'email' => 'Inserite un indirizzo e-mail valido.',
            'message' => 'Scrivete due righe sulla spedizione.',
            'pickup' => 'Indicate da dove parte la merce.',
            'delivery' => 'Indicate dove deve arrivare.',
            'date' => 'Indicate una data valida.',
            'privacy' => 'Per inviare la richiesta serve il consenso.',
            'too_long' => 'Il testo è troppo lungo.',
            'service' => 'Scegliete un servizio dall’elenco.',
            'invalid' => 'Valore non valido. Ricaricate la pagina e riprovate.',
            'recaptcha' => 'Verifica anti-spam non riuscita. Ricaricate la pagina e riprovate.',
        ],

        // messaggi dello script di invio, nella riga di stato sotto il pulsante
        'status' => [
            'sending' => 'Invio in corso…',
            'fail' => 'Invio non riuscito: controllate la connessione e riprovate.',
            'error' => 'Invio non riuscito. Riprovate fra qualche minuto.',
            'expired' => 'La pagina è rimasta aperta a lungo: ricaricatela e riprovate.',
            'too_many' => 'Troppi invii ravvicinati: riprovate fra qualche minuto.',
        ],

        'recaptcha' => 'Il modulo è protetto da reCAPTCHA: valgono le :privacy e i :terms di Google.',
        'recaptcha_privacy' => 'norme sulla privacy',
        'recaptcha_terms' => 'termini di servizio',
    ],

];
