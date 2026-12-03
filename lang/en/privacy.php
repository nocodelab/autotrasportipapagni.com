<?php

/*
| Privacy policy (art. 13 GDPR) — page /en/privacy.
| DRAFT to be reviewed by a lawyer or the DPO: missing data are <span class="todo">.
| Same keys as lang/it/privacy.php.
*/

return [

    'meta' => [
        'title' => 'Privacy policy — Autotrasporti Papagni',
        'description' => 'Information on the processing of personal data of users of the Autotrasporti Papagni Leonardo S.r.l. website, provided under article 13 of Regulation (EU) 2016/679.',
    ],

    'title' => 'Privacy<br>policy',
    'intro' => 'Information provided under article 13 of Regulation (EU) 2016/679 (the “GDPR”) to users who visit the website of Autotrasporti Papagni Leonardo S.r.l. and use its services. This policy applies solely to this website and does not extend to other websites that may be reached through links. Information on the use of cookies is set out in the <a href=":cookie_url">Cookie policy</a>.',
    'updated' => 'Last updated: 3 December 2026',
    'toc' => 'Contents',

    'sections' => [
        [
            'id' => 'titolare',
            'title' => '1. Data controller',
            'body' => '<p>The data controller is <strong>Autotrasporti Papagni Leonardo S.r.l.</strong> (the “Controller”), with registered office at Via dei Calafati, 1-1/A, 70056 Molfetta (BA), Italy, VAT no. IT02582550725.</p>'
                .'<p>The Controller can be contacted by email at <a href="mailto:info@autotrasportipapagni.com">info@autotrasportipapagni.com</a>.</p>',
        ],
        [
            'id' => 'dati',
            'title' => '2. Categories of data processed',
            'body' => '<h3>a) Data provided voluntarily by the user</h3>'
                .'<p>Through the contact form and the quote request form, the Controller collects:</p>'
                .'<ul><li>identification and contact data: full name, email address and, optionally, company name and telephone number;</li>'
                .'<li>content of the request: service of interest and text of the message;</li>'
                .'<li>shipment data, for quote requests only: pickup and delivery locations, type of goods, number of pallets or packages, weight, pickup date, frequency, and whether the goods are dangerous (ADR) or food products (HACCP).</li></ul>'
                .'<p>Users are asked not to enter in free-text fields any data that are not relevant to the request and, in particular, data belonging to the special categories referred to in article 9 GDPR.</p>'
                .'<h3>b) Technical data associated with the submission</h3>'
                .'<p>Each request is recorded together with the IP address, browser type (user agent), referring page, date and time of submission, language of the site, date and time at which consent was given (for quote requests) and, where the service is active, the score assigned by the Google reCAPTCHA anti-spam system.</p>'
                .'<h3>c) Browsing data</h3>'
                .'<p>The IT systems that operate the website acquire, in the course of their normal operation, certain data whose transmission is implicit in the use of Internet communication protocols (for example IP address, date and time of the request, resource requested, response code). These data are used solely to ensure the proper functioning and security of the website. Subject to the user’s consent, aggregate statistical data are also collected through Google Analytics, as described in the <a href=":cookie_url">Cookie policy</a>.</p>',
        ],
        [
            'id' => 'finalita',
            'title' => '3. Purposes and legal bases of processing',
            'body' => '<ul>'
                .'<li><strong>Handling requests for information and quotes</strong> and, at the user’s request, entering into a contract. Legal basis: steps taken at the request of the data subject prior to entering into a contract (article 6(1)(b) GDPR).</li>'
                .'<li><strong>Website security and prevention of abuse</strong>, through anti-spam checks, recording of the technical data of submissions and limits on repeated submissions. Legal basis: the Controller’s legitimate interest in the security of its systems (article 6(1)(f) GDPR).</li>'
                .'<li><strong>Aggregate statistical analysis</strong> of visits to the website through Google Analytics. Legal basis: the data subject’s consent (article 6(1)(a) GDPR), which may be withdrawn at any time through the “Cookie settings” link at the bottom of every page.</li>'
                .'<li><strong>Compliance with legal obligations</strong> and the establishment, exercise or defence of legal claims. Legal basis: legal obligation and the Controller’s legitimate interest (article 6(1)(c) and (f) GDPR).</li>'
                .'</ul>'
                .'<p>The data are not processed for marketing or profiling purposes and are not sold or transferred to third parties.</p>'
                .'<p>The anti-spam check is automated and may result in a request not being forwarded. This check does not produce legal effects concerning the user, who may in any case contact the Controller using the details provided on the <a href=":contact_url">Contact</a> page.</p>',
        ],
        [
            'id' => 'conferimento',
            'title' => '4. Provision of data',
            'body' => '<p>Providing the data marked as required in the forms is necessary in order to follow up on the request; failure to provide them will make it impossible to process the request. Providing any further data is optional. Consent to processing for statistical purposes is optional and refusing it does not affect the use of the website.</p>',
        ],
        [
            'id' => 'conservazione',
            'title' => '5. Processing methods and retention period',
            'body' => '<p>Processing is carried out electronically, by staff who are authorised and instructed pursuant to article 29 GDPR and article 2-quaterdecies of Italian Legislative Decree 196/2003, with technical and organisational measures ensuring a level of security appropriate to the risk, including encrypted communications and restricted access to the management area.</p>'
                .'<p>The data are retained for the following periods:</p>'
                .'<ul>'
                .'<li><strong>contact and quote requests:</strong> 24 months from receipt, after which they are automatically deleted from the website; where a contract is entered into, for the duration of the contractual relationship and thereafter for the period required by civil and tax law (10 years);</li>'
                .'<li><strong>system logs:</strong> 14 days;</li>'
                .'<li><strong>Google Analytics statistical data:</strong> 14 months.</li>'
                .'</ul>'
                .'<p>At the end of these periods, the data are deleted or anonymised.</p>',
        ],
        [
            'id' => 'destinatari',
            'title' => '6. Recipients of the data',
            'body' => '<p>The data are processed by the Controller’s staff authorised to do so. They may also be processed, as data processors pursuant to article 28 GDPR, by the following parties:</p>'
                .'<ul>'
                .'<li>Hetzner Online GmbH (Germany), provider of the server hosting the website;</li>'
                .'<li>Laravel Holdings Inc. (United States), provider of the Laravel Forge service used for the technical management of the server;</li>'
                .'<li>email service provider: <span class="todo">to be added</span>;</li>'
                .'<li>Google Ireland Limited, as provider of the Google reCAPTCHA service and, subject to the user’s consent, Google Analytics.</li>'
                .'</ul>'
                .'<p>The data may be disclosed to public authorities where required by law. The data are not disseminated.</p>',
        ],
        [
            'id' => 'trasferimenti',
            'title' => '7. Transfers to third countries',
            'body' => '<p>Some data may be processed in the United States by Google and, solely for the technical management of the server, by Laravel Holdings Inc. For Google LLC, which participates in the EU-U.S. Data Privacy Framework, transfers are based on the adequacy decision adopted by the European Commission on 10 July 2023; in other cases and where necessary, they are based on the standard contractual clauses approved by the European Commission.</p>',
        ],
        [
            'id' => 'terzi',
            'title' => '8. Third-party services',
            'body' => '<ul>'
                .'<li><strong>Google reCAPTCHA:</strong> a service protecting the forms against automated submissions, loaded when a form is first used. Google’s <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">privacy policy</a> and <a href="https://policies.google.com/terms" target="_blank" rel="noopener">terms of service</a> apply.</li>'
                .'<li><strong>OpenStreetMap map:</strong> the Contact page embeds a map provided by the OpenStreetMap Foundation, loaded when the relevant section is reached. The provider receives the user’s IP address (<a href="https://osmfoundation.org/wiki/Privacy_Policy" target="_blank" rel="noopener">OSMF privacy policy</a>).</li>'
                .'<li><strong>Shipment tracking:</strong> the “Tracking” link leads to an external service operated by ACO Informatica, which is subject to its own privacy policy.</li>'
                .'<li><strong>Directions:</strong> the links to directions open Google Maps in a new window; no data are transmitted to Google before the link is clicked.</li>'
                .'</ul>'
                .'<p>The website’s typefaces are hosted on the Controller’s server and their use does not involve the transmission of data to third parties.</p>',
        ],
        [
            'id' => 'diritti',
            'title' => '9. Rights of the data subject',
            'body' => '<p>The data subject may at any time exercise the rights provided for by articles 15–22 GDPR, and in particular the right to:</p>'
                .'<ul>'
                .'<li>access their personal data and obtain a copy;</li>'
                .'<li>obtain their rectification or completion;</li>'
                .'<li>obtain their erasure, in the cases provided for by article 17 GDPR;</li>'
                .'<li>obtain restriction of processing;</li>'
                .'<li>receive the data in a structured, commonly used and machine-readable format (portability);</li>'
                .'<li>object to processing based on the Controller’s legitimate interest;</li>'
                .'<li>withdraw consent, without affecting the lawfulness of processing based on consent before its withdrawal.</li>'
                .'</ul>'
                .'<p>Requests may be sent to <a href="mailto:info@autotrasportipapagni.com">info@autotrasportipapagni.com</a>. The Controller will respond without undue delay and in any event within one month of receipt of the request, a period that may be extended in the cases provided for by article 12(3) GDPR.</p>'
                .'<p>The data subject also has the right to lodge a complaint with the Italian Data Protection Authority, the Garante per la protezione dei dati personali (<a href="https://www.garanteprivacy.it" target="_blank" rel="noopener">www.garanteprivacy.it</a>).</p>',
        ],
        [
            'id' => 'modifiche',
            'title' => '10. Changes to this policy',
            'body' => '<p>The Controller reserves the right to amend or update this policy, including as a result of changes in applicable law or in the services offered by the website. Changes are published on this page, together with the date of the latest update.</p>',
        ],
    ],

];
