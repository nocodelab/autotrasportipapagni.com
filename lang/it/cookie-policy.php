<?php

/*
| Cookie policy — pagina /cookie-policy. BOZZA da far validare a un legale o al DPO.
| Elenca i cookie che il sito usa davvero: sessione e XSRF di Laravel (config/session.php, 120 minuti),
| papagni_consent (config/site.php → consent), _GRECAPTCHA (reCAPTCHA, quando attivo), _ga e _ga_<ID>
| (Google Analytics, solo con consenso: partials/consent). Se cambiano, va aggiornata.
| Stesse chiavi in lang/en/cookie-policy.php.
*/

return [

    'meta' => [
        'title' => 'Cookie policy — Autotrasporti Papagni',
        'description' => 'Tipologie, finalità e durata dei cookie utilizzati dal sito di Autotrasporti Papagni Leonardo S.r.l. e modalità di gestione del consenso.',
    ],

    'title' => 'Cookie<br>policy',
    'intro' => 'La presente Cookie policy, resa ai sensi dell’art. 122 del D.Lgs. 196/2003 e delle Linee guida del Garante per la protezione dei dati personali del 10 giugno 2021, descrive le tipologie di cookie utilizzati dal sito di Autotrasporti Papagni Leonardo S.r.l., le relative finalità e le modalità con cui l’utente può prestare o revocare il proprio consenso. Costituisce parte integrante dell’<a href=":privacy_url">Informativa privacy</a>.',
    'updated' => 'Ultimo aggiornamento: 3 dicembre 2026',
    'toc' => 'Indice',

    'sections' => [
        [
            'id' => 'cosa-sono',
            'title' => '1. Definizioni',
            'body' => '<p>I cookie sono stringhe di testo che il sito visitato invia al terminale dell’utente, dove vengono memorizzate per essere ritrasmesse al medesimo sito in occasione delle visite successive.</p>'
                .'<p>Si distinguono in cookie tecnici, necessari al funzionamento del sito ed esenti dall’obbligo di consenso, e cookie analitici o di profilazione, il cui utilizzo è subordinato, salvo i casi previsti dalla legge, al consenso preventivo dell’utente. Il sito non utilizza cookie di profilazione né cookie per finalità pubblicitarie.</p>',
        ],
        [
            'id' => 'tecnici',
            'title' => '2. Cookie tecnici',
            'body' => '<p>I seguenti cookie sono necessari al funzionamento del sito e alla sicurezza dei moduli e non richiedono il consenso dell’utente.</p>'
                .'<table><thead><tr><th>Nome</th><th>Fornitore</th><th>Finalità</th><th>Durata</th></tr></thead><tbody>'
                .'<tr><td>autotrasporti-papagni-session</td><td>Autotrasporti Papagni</td><td>Gestione della sessione di navigazione, ad esempio per la visualizzazione dell’esito dell’invio di un modulo.</td><td>2 ore</td></tr>'
                .'<tr><td>XSRF-TOKEN</td><td>Autotrasporti Papagni</td><td>Protezione dei moduli da richieste contraffatte (CSRF).</td><td>2 ore</td></tr>'
                .'<tr><td>papagni_consent</td><td>Autotrasporti Papagni</td><td>Memorizzazione delle preferenze espresse dall’utente in merito ai cookie.</td><td>6 mesi</td></tr>'
                .'<tr><td>_GRECAPTCHA</td><td>Google</td><td>Protezione dei moduli da invii automatizzati (Google reCAPTCHA); impostato esclusivamente all’utilizzo di un modulo.</td><td>6 mesi</td></tr>'
                .'</tbody></table>',
        ],
        [
            'id' => 'analytics',
            'title' => '3. Cookie analitici di terze parti: Google Analytics',
            'body' => '<p>Previo consenso dell’utente, il sito utilizza Google Analytics 4, servizio di analisi statistica fornito da Google Ireland Limited, per rilevare in forma aggregata il numero di visite e le pagine consultate. In assenza di consenso, lo script di Google Analytics non viene caricato.</p>'
                .'<table><thead><tr><th>Nome</th><th>Fornitore</th><th>Finalità</th><th>Durata</th></tr></thead><tbody>'
                .'<tr><td>_ga</td><td>Google</td><td>Distinzione degli utenti mediante un identificativo generato casualmente.</td><td>2 anni</td></tr>'
                .'<tr><td>_ga_&lt;ID&gt;</td><td>Google</td><td>Mantenimento dello stato della sessione di navigazione.</td><td>2 anni</td></tr>'
                .'</tbody></table>'
                .'<p>Il servizio è configurato in modo da limitare il trattamento dei dati: Google Analytics 4 non registra né conserva gli indirizzi IP; le funzionalità Google Signals e di personalizzazione degli annunci sono disattivate; i dati non sono utilizzati per finalità pubblicitarie e sono conservati per 14 mesi. Per le informazioni relative al trasferimento dei dati negli Stati Uniti si rinvia all’<a href=":privacy_url#trasferimenti">Informativa privacy</a>.</p>',
        ],
        [
            'id' => 'scelta',
            'title' => '4. Gestione del consenso',
            'body' => '<p>Al primo accesso al sito è visualizzato un banner che consente di accettare o rifiutare i cookie analitici. La chiusura del banner mediante l’apposito pulsante equivale al rifiuto e comporta il mantenimento delle sole impostazioni predefinite. La scelta dell’utente è conservata per 6 mesi, decorsi i quali il banner viene nuovamente proposto.</p>'
                .'<p>L’utente può modificare o revocare in qualsiasi momento il consenso prestato tramite il link «Preferenze cookie» presente in calce a ogni pagina o mediante il pulsante seguente:</p>'
                .'<p><button class="btn" type="button" data-consent-open>Preferenze cookie <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></button></p>'
                .'<p>In caso di revoca, i cookie di Google Analytics sono rimossi dal browser. L’utente può inoltre gestire o eliminare i cookie tramite le impostazioni del proprio browser (<a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Chrome</a>, <a href="https://support.apple.com/it-it/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a>, <a href="https://support.mozilla.org/it/kb/protezione-antitracciamento-avanzata-firefox-desktop" target="_blank" rel="noopener">Firefox</a>, <a href="https://support.microsoft.com/it-it/microsoft-edge/eliminare-i-cookie-in-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" rel="noopener">Edge</a>); la disattivazione dei cookie tecnici può tuttavia compromettere il funzionamento dei moduli.</p>',
        ],
        [
            'id' => 'titolare',
            'title' => '5. Titolare del trattamento',
            'body' => '<p>Titolare del trattamento è Autotrasporti Papagni Leonardo S.r.l., con sede legale in Via dei Calafati, 1-1/A, 70056 Molfetta (BA). Per ogni richiesta relativa all’utilizzo dei cookie e per l’esercizio dei diritti di cui agli artt. 15–22 GDPR è possibile scrivere all’indirizzo <a href="mailto:info@autotrasportipapagni.com">info@autotrasportipapagni.com</a>. Per ulteriori informazioni si rinvia all’<a href=":privacy_url">Informativa privacy</a>.</p>',
        ],
    ],

];
