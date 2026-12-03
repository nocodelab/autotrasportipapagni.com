<?php

/*
| Informativa privacy (art. 13 GDPR) — pagina /privacy.
| BOZZA da far validare a un legale o al DPO: i dati mancanti sono <span class="todo">.
| Descrive quello che il sito fa davvero: moduli (ContactRequest), reCAPTCHA, Google Analytics con consenso,
| mappa OpenStreetMap nella pagina Contatti, font serviti dal sito. Se cambia il sito, va aggiornata.
| Stesse chiavi in lang/en/privacy.php.
*/

return [

    'meta' => [
        'title' => 'Informativa privacy — Autotrasporti Papagni',
        'description' => 'Informativa sul trattamento dei dati personali degli utenti del sito di Autotrasporti Papagni Leonardo S.r.l., resa ai sensi dell’art. 13 del Regolamento (UE) 2016/679.',
    ],

    'title' => 'Informativa<br>privacy',
    'intro' => 'Informativa resa ai sensi dell’art. 13 del Regolamento (UE) 2016/679 (di seguito «GDPR») agli utenti che consultano il sito web di Autotrasporti Papagni Leonardo S.r.l. e ne utilizzano i servizi. L’informativa si riferisce esclusivamente al presente sito e non si estende ad altri siti web eventualmente raggiungibili tramite link. Le informazioni sull’utilizzo dei cookie sono riportate nella <a href=":cookie_url">Cookie policy</a>.',
    'updated' => 'Ultimo aggiornamento: 3 dicembre 2026',
    'toc' => 'Indice',

    'sections' => [
        [
            'id' => 'titolare',
            'title' => '1. Titolare del trattamento',
            'body' => '<p>Titolare del trattamento è <strong>Autotrasporti Papagni Leonardo S.r.l.</strong> (di seguito «Titolare»), con sede legale in Via dei Calafati, 1-1/A, 70056 Molfetta (BA), P. IVA 02582550725.</p>'
                .'<p>Il Titolare può essere contattato all’indirizzo e-mail <a href="mailto:info@autotrasportipapagni.com">info@autotrasportipapagni.com</a>.</p>',
        ],
        [
            'id' => 'dati',
            'title' => '2. Categorie di dati trattati',
            'body' => '<h3>a) Dati forniti volontariamente dall’utente</h3>'
                .'<p>Mediante il modulo di contatto e il modulo di richiesta di preventivo, il Titolare raccoglie:</p>'
                .'<ul><li>dati identificativi e di contatto: nome e cognome, indirizzo e-mail e, facoltativamente, ragione sociale e numero di telefono;</li>'
                .'<li>contenuto della richiesta: servizio di interesse e testo del messaggio;</li>'
                .'<li>dati relativi alla spedizione, limitatamente alle richieste di preventivo: località di ritiro e di consegna, tipologia di merce, numero di pallet o colli, peso, data di ritiro, frequenza, eventuale natura pericolosa (ADR) o alimentare (HACCP) della merce.</li></ul>'
                .'<p>Si invita l’utente a non inserire nei campi liberi dati non pertinenti alla richiesta e, in particolare, dati appartenenti alle categorie particolari di cui all’art. 9 GDPR.</p>'
                .'<h3>b) Dati tecnici associati all’invio</h3>'
                .'<p>Unitamente a ciascuna richiesta sono registrati l’indirizzo IP, il tipo di browser (user agent), la pagina di provenienza, la data e l’ora dell’invio, la lingua del sito, la data e l’ora di prestazione del consenso (per le richieste di preventivo) e, ove il servizio sia attivo, il punteggio attribuito dal sistema anti-spam Google reCAPTCHA.</p>'
                .'<h3>c) Dati di navigazione</h3>'
                .'<p>I sistemi informatici preposti al funzionamento del sito acquisiscono, nel corso del loro normale esercizio, alcuni dati la cui trasmissione è implicita nell’uso dei protocolli di comunicazione di Internet (ad esempio indirizzo IP, data e ora della richiesta, risorsa richiesta, codice di risposta). Tali dati sono utilizzati al solo fine di garantire il corretto funzionamento e la sicurezza del sito. Previo consenso dell’utente sono inoltre raccolti, tramite Google Analytics, dati statistici in forma aggregata, secondo quanto descritto nella <a href=":cookie_url">Cookie policy</a>.</p>',
        ],
        [
            'id' => 'finalita',
            'title' => '3. Finalità e basi giuridiche del trattamento',
            'body' => '<ul>'
                .'<li><strong>Gestione delle richieste di informazioni e di preventivo</strong> e, su richiesta dell’utente, instaurazione del rapporto contrattuale. Base giuridica: esecuzione di misure precontrattuali adottate su richiesta dell’interessato (art. 6, par. 1, lett. b) GDPR).</li>'
                .'<li><strong>Sicurezza del sito e prevenzione di abusi</strong>, mediante verifica anti-spam, registrazione dei dati tecnici dell’invio e limitazione degli invii ripetuti. Base giuridica: legittimo interesse del Titolare alla sicurezza dei propri sistemi (art. 6, par. 1, lett. f) GDPR).</li>'
                .'<li><strong>Analisi statistica in forma aggregata</strong> delle visite al sito tramite Google Analytics. Base giuridica: consenso dell’interessato (art. 6, par. 1, lett. a) GDPR), revocabile in qualsiasi momento tramite il link «Preferenze cookie» presente in calce a ogni pagina.</li>'
                .'<li><strong>Adempimento di obblighi di legge</strong> e accertamento, esercizio o difesa di un diritto in sede giudiziaria. Base giuridica: obbligo legale e legittimo interesse del Titolare (art. 6, par. 1, lett. c) e f) GDPR).</li>'
                .'</ul>'
                .'<p>I dati non sono trattati per finalità di marketing o di profilazione e non sono ceduti a terzi.</p>'
                .'<p>La verifica anti-spam avviene in modo automatizzato e può comportare il mancato inoltro di una richiesta. Tale verifica non produce effetti giuridici nei confronti dell’utente, che può in ogni caso rivolgersi al Titolare tramite i recapiti indicati nella pagina <a href=":contact_url">Contatti</a>.</p>',
        ],
        [
            'id' => 'conferimento',
            'title' => '4. Natura del conferimento',
            'body' => '<p>Il conferimento dei dati contrassegnati come obbligatori nei moduli è necessario per dare seguito alla richiesta: il mancato conferimento comporta l’impossibilità di evaderla. Il conferimento degli ulteriori dati è facoltativo. Il consenso al trattamento per finalità statistiche è facoltativo e il suo diniego non pregiudica la navigazione del sito.</p>',
        ],
        [
            'id' => 'conservazione',
            'title' => '5. Modalità del trattamento e periodo di conservazione',
            'body' => '<p>Il trattamento è effettuato con strumenti informatici, da personale autorizzato e istruito ai sensi dell’art. 29 GDPR e dell’art. 2-quaterdecies del D.Lgs. 196/2003, con l’adozione di misure tecniche e organizzative idonee a garantire un livello di sicurezza adeguato al rischio, tra cui la cifratura delle comunicazioni e l’accesso riservato all’area di gestione.</p>'
                .'<p>I dati sono conservati per i seguenti periodi:</p>'
                .'<ul>'
                .'<li><strong>richieste di contatto e di preventivo:</strong> 24 mesi dalla ricezione, decorsi i quali sono cancellate automaticamente dal sito; in caso di instaurazione del rapporto contrattuale, per la durata del rapporto e, successivamente, per il periodo previsto dalla normativa civilistica e fiscale (10 anni);</li>'
                .'<li><strong>log di sistema:</strong> 14 giorni;</li>'
                .'<li><strong>dati statistici di Google Analytics:</strong> 14 mesi.</li>'
                .'</ul>'
                .'<p>Decorsi tali termini, i dati sono cancellati o resi anonimi.</p>',
        ],
        [
            'id' => 'destinatari',
            'title' => '6. Destinatari dei dati',
            'body' => '<p>I dati sono trattati dal personale del Titolare autorizzato al trattamento. Possono inoltre essere trattati, in qualità di responsabili del trattamento ai sensi dell’art. 28 GDPR, dai seguenti soggetti:</p>'
                .'<ul>'
                .'<li>Hetzner Online GmbH (Germania), fornitore del server che ospita il sito;</li>'
                .'<li>Laravel Holdings Inc. (Stati Uniti), fornitore del servizio Laravel Forge per la gestione tecnica del server;</li>'
                .'<li>fornitore del servizio di posta elettronica: <span class="todo">da inserire</span>;</li>'
                .'<li>Google Ireland Limited, quale fornitore dei servizi Google reCAPTCHA e, previo consenso dell’utente, Google Analytics.</li>'
                .'</ul>'
                .'<p>I dati possono essere comunicati ad autorità pubbliche nei casi previsti dalla legge. I dati non sono oggetto di diffusione.</p>',
        ],
        [
            'id' => 'trasferimenti',
            'title' => '7. Trasferimento dei dati verso Paesi terzi',
            'body' => '<p>Alcuni dati possono essere trattati negli Stati Uniti da Google e, limitatamente alla gestione tecnica del server, da Laravel Holdings Inc. Per Google LLC, che aderisce all’EU-U.S. Data Privacy Framework, il trasferimento avviene sulla base della decisione di adeguatezza adottata dalla Commissione europea il 10 luglio 2023; negli altri casi e ove necessario, sulla base delle clausole contrattuali standard approvate dalla Commissione europea.</p>',
        ],
        [
            'id' => 'terzi',
            'title' => '8. Servizi di terze parti',
            'body' => '<ul>'
                .'<li><strong>Google reCAPTCHA:</strong> servizio di protezione dei moduli da invii automatizzati, caricato al primo utilizzo di un modulo. Si applicano l’<a href="https://policies.google.com/privacy" target="_blank" rel="noopener">informativa privacy</a> e i <a href="https://policies.google.com/terms" target="_blank" rel="noopener">termini di servizio</a> di Google.</li>'
                .'<li><strong>Mappa OpenStreetMap:</strong> nella pagina Contatti è incorporata una mappa fornita dalla OpenStreetMap Foundation, caricata al raggiungimento della relativa sezione. Il fornitore riceve l’indirizzo IP dell’utente (<a href="https://osmfoundation.org/wiki/Privacy_Policy" target="_blank" rel="noopener">informativa OSMF</a>).</li>'
                .'<li><strong>Tracciamento delle spedizioni:</strong> il link «Tracking» rimanda al servizio esterno gestito da ACO Informatica, soggetto alla relativa informativa.</li>'
                .'<li><strong>Indicazioni stradali:</strong> i link alle indicazioni stradali aprono Google Maps in una nuova finestra; nessun dato è trasmesso a Google prima del clic.</li>'
                .'</ul>'
                .'<p>I caratteri tipografici del sito sono ospitati sul server del Titolare e il loro utilizzo non comporta la trasmissione di dati a terzi.</p>',
        ],
        [
            'id' => 'diritti',
            'title' => '9. Diritti dell’interessato',
            'body' => '<p>L’interessato può esercitare in qualsiasi momento i diritti previsti dagli artt. 15–22 GDPR e, in particolare, il diritto di:</p>'
                .'<ul>'
                .'<li>accedere ai propri dati personali e ottenerne copia;</li>'
                .'<li>ottenerne la rettifica o l’integrazione;</li>'
                .'<li>ottenerne la cancellazione, nei casi previsti dall’art. 17 GDPR;</li>'
                .'<li>ottenere la limitazione del trattamento;</li>'
                .'<li>ricevere i dati in un formato strutturato, di uso comune e leggibile da dispositivo automatico (portabilità);</li>'
                .'<li>opporsi al trattamento fondato sul legittimo interesse del Titolare;</li>'
                .'<li>revocare il consenso prestato, senza pregiudizio per la liceità del trattamento basato sul consenso prima della revoca.</li>'
                .'</ul>'
                .'<p>Le richieste possono essere inviate all’indirizzo <a href="mailto:info@autotrasportipapagni.com">info@autotrasportipapagni.com</a>. Il Titolare fornisce riscontro senza ingiustificato ritardo e comunque entro un mese dal ricevimento della richiesta, termine prorogabile nei casi previsti dall’art. 12, par. 3, GDPR.</p>'
                .'<p>L’interessato ha inoltre il diritto di proporre reclamo al Garante per la protezione dei dati personali (<a href="https://www.garanteprivacy.it" target="_blank" rel="noopener">www.garanteprivacy.it</a>).</p>',
        ],
        [
            'id' => 'modifiche',
            'title' => '10. Modifiche all’informativa',
            'body' => '<p>Il Titolare si riserva di modificare o aggiornare la presente informativa, anche in conseguenza di variazioni della normativa applicabile o dei servizi offerti dal sito. Le modifiche sono pubblicate su questa pagina con indicazione della data di ultimo aggiornamento.</p>',
        ],
    ],

];
