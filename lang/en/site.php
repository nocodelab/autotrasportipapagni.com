<?php

/*
| Shared parts of the site: header, menu, footer and contact forms.
| Same keys as lang/it/site.php.
*/

return [

    'skip' => 'Skip to content',
    'logo_home' => 'Autotrasporti Papagni, home page',
    'language' => 'Lingua / Language',

    'not_found' => [
        'title' => 'Page not found',
        'heading' => 'This road<br>leads<br>nowhere.',
        'lead' => 'The page you are looking for doesn’t exist or has moved. Start again from the home page, or write to us: we’ll point you the right way.',
        'home' => 'Back to the home page',
        'contact' => 'Write to us',
    ],

    'nav' => [
        'label' => 'Main navigation',
        'home' => 'Home',
        'company' => 'Company',
        'about' => 'About us',
        'fleet' => 'Fleet',
        'services' => 'Services',
        'fuel_surcharge' => 'Fuel surcharge',
        'tracking' => 'Tracking',
        'contact' => 'Contact',
        'quote' => 'Request a quote',
        'menu' => 'Menu',
        'close' => 'Close',
    ],

    'footer' => [
        'company' => 'Company',
        'about' => 'About us',
        'facilities' => 'Warehouses and facilities',
        'fleet' => 'Fleet',
        'why' => 'Why choose us',
        'services' => 'Services',
        'distribution' => 'Distribution',
        'national' => 'Distribution across Italy',
        'international' => 'International transport',
        'support' => 'Operational support',
        'clients' => 'Customers',
        'tracking' => 'Tracking',
        'fuel_surcharge' => 'Fuel Surcharge',
        'quotes' => 'Quotes',
        'vat' => 'VAT no.',
        'privacy' => 'Privacy',
        'cookies' => 'Cookie policy',
        'cookie_settings' => 'Cookie settings',
    ],

    'consent' => [
        'label' => 'Use of cookies',
        'text' => 'This website uses technical cookies necessary for its operation and, subject to the user’s consent, third-party analytics cookies (Google Analytics) to produce aggregate statistics. Consent may be changed or withdrawn at any time through the “Cookie settings” link at the bottom of every page. For further information, please refer to the :link.',
        'link' => 'Cookie policy',
        'accept' => 'Accept',
        'reject' => 'Reject',
        'close' => 'Close without accepting',
    ],

    'photos' => [
        'band_home' => 'Photos: our people, headquarters and vehicles',
        'band_team' => 'Photos: the people of Autotrasporti Papagni',
        'sede_drone' => 'Aerial view of the Autotrasporti Papagni headquarters, with the yard and semi-trailers at the loading bays',
        'bilico_ribalte' => 'An articulated lorry with a Papagni semi-trailer in front of the warehouse loading bays',
        'magazzino_alto' => 'The warehouse seen from above, with pallets ready for distribution',
        'direzione_scrivania' => 'The owner at work in the office',
        'ufficio_bolle' => 'A clerk filling in and checking transport documents',
        'traffico_telefono' => 'A traffic office operator on the phone',
        'traffico_pc' => 'An operator following shipments on the computer',
        'gestionale' => 'The company management software on a workstation screen',
        'ufficio_confronto' => 'Two colleagues reviewing a file together at the desk',
        'amministrazione' => 'An administration employee at the computer',
        'amministrazione_telefono' => 'An administration employee on the phone with a customer',
        'camion_strada' => 'A Papagni articulated lorry on the road near the flyover, seen from above',
        'camion_curva' => 'A Papagni semi-trailer taking a bend out of the roundabout',
        'camion_rotatoria' => 'Three Papagni vehicles on the roundabout by the flyover, with the sea in the background',
        'operativo_telefono' => 'A traffic office operator on the phone with a customer',
    ],

    'form' => [
        'group_you' => 'Your details',
        'group_shipment' => 'The shipment',
        'name' => 'Full name',
        'company' => 'Company',
        'email' => 'Email',
        'phone' => 'Phone',
        'service' => 'Service',
        'message' => 'Message',
        'notes' => 'Notes',
        'pickup' => 'Pickup: town or postcode',
        'delivery' => 'Delivery: town or postcode',
        'goods' => 'Type of goods',
        'quantity' => 'Pallets or packages',
        'weight' => 'Weight in kg',
        'date' => 'Pickup date',
        'frequency' => 'Frequency',
        'single' => 'One-off shipment',
        'recurring' => 'Recurring',
        'adr' => 'Dangerous goods (ADR)',
        'haccp' => 'Food products (HACCP)',
        'privacy' => 'I have read the :link and consent to the processing of my data in order to receive the quote.',
        'privacy_link' => 'privacy policy',
        'privacy_note' => 'We will only use your details to reply to your request: read our :link.',
        'submit' => 'Send request',
        'thanks' => 'Thank you: we have received your request and will get back to you as soon as possible.',

        // options of the «Service» select: the key is the value stored in the database (ContactRequest::SERVICES)
        'services' => [
            'Distribuzione nazionale' => 'Distribution across Italy',
            'Servizio espresso entro 48 ore' => 'Express service within 48 hours',
            'Groupage e carichi completi' => 'Groupage and full loads',
            'Trasporti internazionali' => 'International transport',
            'Deposito e gestione merci' => 'Storage and goods handling',
            'Trasporto ADR' => 'ADR transport',
            'Trasporto HACCP' => 'HACCP transport',
        ],

        'errors' => [
            'name' => 'Please enter your name.',
            'email' => 'Please enter a valid email address.',
            'message' => 'Please write a few lines about the shipment.',
            'pickup' => 'Please tell us where the goods leave from.',
            'delivery' => 'Please tell us where they need to arrive.',
            'date' => 'Please enter a valid date.',
            'privacy' => 'We need your consent to send the request.',
            'too_long' => 'This text is too long.',
            'service' => 'Please choose a service from the list.',
            'invalid' => 'Invalid value. Please reload the page and try again.',
            'recaptcha' => 'Spam check failed. Please reload the page and try again.',
        ],

        'status' => [
            'sending' => 'Sending…',
            'fail' => 'Sending failed: please check your connection and try again.',
            'error' => 'Sending failed. Please try again in a few minutes.',
            'expired' => 'This page has been open for a long time: please reload it and try again.',
            'too_many' => 'Too many requests in a short time: please try again in a few minutes.',
        ],

        'recaptcha' => 'This form is protected by reCAPTCHA: Google’s :privacy and :terms apply.',
        'recaptcha_privacy' => 'Privacy Policy',
        'recaptcha_terms' => 'Terms of Service',
    ],

];
