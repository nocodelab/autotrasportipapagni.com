# Autotrasporti Papagni — sito Laravel (versione D e D2)

Porting in Laravel dei prototipi statici `restyling/versione-d` e `versione-d2` (cartella «UI Inspirations» su iCloud).
Ambiente locale: Sail (`./vendor/bin/sail up -d`) → sito su http://localhost, Mailpit su http://localhost:8025, backend Filament su /admin.

## Pagine e varianti D / D2

- Le viste stanno in `resources/views/site/` (`layout`, `partials/header`, `partials/footer`, una vista per pagina con il suo CSS e JS inline, come nei prototipi).
- La **D2** (blu e bianco invertiti) **non ha viste sue**: le rotte `/d2/…` servono le stesse viste della D, ricolorate al volo dal middleware `ApplyD2Theme` con `App\Support\D2Theme` (porting PHP di `restyling/build-d2.py`). Si modifica solo la D; le eccezioni dello scambio di colori si correggono in `D2Theme` (tabelle `TOKENS`, `LITERALS`, `IMAGES` e blocco `CSS`), mai nelle viste.
- Link interni sempre con `site_url('pagina')`: resta nella variante corrente. Immagini con `asset('img/…')`, nel CSS `url(/img/…)`.

## Moduli contatti

- Due moduli: contatto rapido in home (`form=contatto`) e preventivo in Contatti (`form=preventivo`) → `POST /richieste` (`ContactRequestController`, regole in `ContactRequestStore`).
- Ogni richiesta si salva in `contact_requests` e parte un'e-mail a `CONTACT_MAIL_TO` (reply-to al cliente). Invio via fetch in `partials/contact-form`; senza JS funziona come POST classico.
- reCAPTCHA v3 (`App\Rules\Recaptcha`): attivo solo con `RECAPTCHA_SITE_KEY` e `RECAPTCHA_SECRET_KEY` nel `.env`; il badge è nascosto e sotto il modulo c'è la nota richiesta da Google (`partials/recaptcha-note`).

## Fuel Surcharge

- **La verità è la formula, sovrascrivibile dall'admin.** Tabella `fuel_surcharges`: `formula_value` (calcolata), `override_value` + `override_note` (facoltativi, motivo obbligatorio), `diesel_price` (€/l di M−2). Sul sito va `value` = override ?? formula (accessor nel modello). `diesel_prices`: medie mensili MASE.
- Regola e classi in `app/Services/FuelSurcharge` (porting di `restyling/fuel-surcharge`): FS(M) = 30% × (P(M−2) / 1,28638 − 1), 2 decimali, mai sotto zero.
- `fuel-surcharge:sync` (ogni giorno alle 7, Europe/Rome): scarica il CSV MASE, crea i mesi nuovi, aggiorna la formula **solo dei mesi non ancora cominciati** (un mese iniziato è bloccato: le revisioni del Ministero non cambiano valori in fattura). Non tocca mai le sovrascritture. I mesi non si creano a mano.
- Storico: `FuelSurchargeSeeder` (serve la rete: prima sincronizza i prezzi) importa `database/data/fuel-surcharge-storico.json`; diventano sovrascritture solo i valori pubblicati che si scostano dalla formula di almeno 0,05 punti (6 mesi).
- La pagina `/fuel-surcharge` legge dal DB tramite `FuelSurchargePage` (view composer in AppServiceProvider).
- In produzione serve il cron dello scheduler (`schedule:run` ogni minuto).

## Backend Filament

- Tema in `resources/css/filament/admin/theme.css` (dopo modifiche: `npm run build`), logo in `resources/views/filament/brand.blade.php`, font Mona Sans locale.
- Resources: Fuel Surcharge (valori mensili, prezzi del gasolio in sola lettura), Richieste di contatto (sola lettura, evasa/riapri, rispondi via mailto).

## Test

- `phpunit.xml` usa SQLite in memoria (`sail:install` lo aveva puntato al DB MySQL `testing`: riportato a SQLite di proposito). Prima dei test: `php artisan config:clear`.

<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>
