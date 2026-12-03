<?php

/*
| Cookie policy — page /en/cookie-policy. DRAFT to be reviewed by a lawyer or the DPO.
| Same keys as lang/it/cookie-policy.php.
*/

return [

    'meta' => [
        'title' => 'Cookie policy — Autotrasporti Papagni',
        'description' => 'Types, purposes and duration of the cookies used by the Autotrasporti Papagni Leonardo S.r.l. website, and how consent is managed.',
    ],

    'title' => 'Cookie<br>policy',
    'intro' => 'This Cookie policy, provided under article 122 of Italian Legislative Decree 196/2003 and the Guidelines of the Italian Data Protection Authority of 10 June 2021, describes the types of cookies used by the website of Autotrasporti Papagni Leonardo S.r.l., their purposes and how users can give or withdraw their consent. It forms an integral part of the <a href=":privacy_url">Privacy policy</a>.',
    'updated' => 'Last updated: 3 December 2026',
    'toc' => 'Contents',

    'sections' => [
        [
            'id' => 'cosa-sono',
            'title' => '1. Definitions',
            'body' => '<p>Cookies are strings of text that the website visited sends to the user’s device, where they are stored in order to be sent back to the same website on subsequent visits.</p>'
                .'<p>They are divided into technical cookies, which are necessary for the website to function and are exempt from the consent requirement, and analytics or profiling cookies, the use of which is subject, save as provided by law, to the user’s prior consent. The website does not use profiling cookies or cookies for advertising purposes.</p>',
        ],
        [
            'id' => 'tecnici',
            'title' => '2. Technical cookies',
            'body' => '<p>The following cookies are necessary for the website to function and for the security of the forms, and do not require the user’s consent.</p>'
                .'<table><thead><tr><th>Name</th><th>Provider</th><th>Purpose</th><th>Duration</th></tr></thead><tbody>'
                .'<tr><td>autotrasporti-papagni-session</td><td>Autotrasporti Papagni</td><td>Management of the browsing session, for example to display the outcome of a form submission.</td><td>2 hours</td></tr>'
                .'<tr><td>XSRF-TOKEN</td><td>Autotrasporti Papagni</td><td>Protection of the forms against cross-site request forgery (CSRF).</td><td>2 hours</td></tr>'
                .'<tr><td>papagni_consent</td><td>Autotrasporti Papagni</td><td>Storage of the preferences expressed by the user regarding cookies.</td><td>6 months</td></tr>'
                .'<tr><td>_GRECAPTCHA</td><td>Google</td><td>Protection of the forms against automated submissions (Google reCAPTCHA); set only when a form is used.</td><td>6 months</td></tr>'
                .'</tbody></table>',
        ],
        [
            'id' => 'analytics',
            'title' => '3. Third-party analytics cookies: Google Analytics',
            'body' => '<p>Subject to the user’s consent, the website uses Google Analytics 4, a statistical analysis service provided by Google Ireland Limited, to measure in aggregate form the number of visits and the pages viewed. Without consent, the Google Analytics script is not loaded.</p>'
                .'<table><thead><tr><th>Name</th><th>Provider</th><th>Purpose</th><th>Duration</th></tr></thead><tbody>'
                .'<tr><td>_ga</td><td>Google</td><td>Distinguishing users by means of a randomly generated identifier.</td><td>2 years</td></tr>'
                .'<tr><td>_ga_&lt;ID&gt;</td><td>Google</td><td>Maintaining the state of the browsing session.</td><td>2 years</td></tr>'
                .'</tbody></table>'
                .'<p>The service is configured to limit the processing of data: Google Analytics 4 does not log or store IP addresses; the Google Signals and ad personalisation features are disabled; the data are not used for advertising purposes and are retained for 14 months. For information on the transfer of data to the United States, please refer to the <a href=":privacy_url#trasferimenti">Privacy policy</a>.</p>',
        ],
        [
            'id' => 'scelta',
            'title' => '4. Managing consent',
            'body' => '<p>On the first visit to the website, a banner is displayed allowing the user to accept or reject analytics cookies. Closing the banner using the relevant button is equivalent to rejecting them and leaves the default settings unchanged. The user’s choice is stored for 6 months, after which the banner is displayed again.</p>'
                .'<p>The user may change or withdraw consent at any time through the “Cookie settings” link at the bottom of every page or by using the following button:</p>'
                .'<p><button class="btn" type="button" data-consent-open>Cookie settings <svg class="ar" aria-hidden="true"><use href="#ar"/></svg></button></p>'
                .'<p>If consent is withdrawn, the Google Analytics cookies are removed from the browser. Users may also manage or delete cookies through their browser settings (<a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Chrome</a>, <a href="https://support.apple.com/en-gb/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a>, <a href="https://support.mozilla.org/en-US/kb/enhanced-tracking-protection-firefox-desktop" target="_blank" rel="noopener">Firefox</a>, <a href="https://support.microsoft.com/en-gb/microsoft-edge/delete-cookies-in-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" rel="noopener">Edge</a>); disabling technical cookies may, however, affect the functioning of the forms.</p>',
        ],
        [
            'id' => 'titolare',
            'title' => '5. Data controller',
            'body' => '<p>The data controller is Autotrasporti Papagni Leonardo S.r.l., with registered office at Via dei Calafati, 1-1/A, 70056 Molfetta (BA), Italy. Any request concerning the use of cookies or the exercise of the rights under articles 15–22 GDPR may be sent to <a href="mailto:info@autotrasportipapagni.com">info@autotrasportipapagni.com</a>. For further information, please refer to the <a href=":privacy_url">Privacy policy</a>.</p>',
        ],
    ],

];
