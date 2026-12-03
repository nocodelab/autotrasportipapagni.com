<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

class ContactRequest extends Model
{
    use MassPrunable;

    /** mesi di conservazione dichiarati nell'informativa privacy (lang/{it,en}/privacy.php, sezione 5) */
    public const RETENTION_MONTHS = 24;

    public const TYPE_CONTACT = 'contatto';

    public const TYPE_QUOTE = 'preventivo';

    /** voci della select «Servizio» dei moduli */
    public const SERVICES = [
        'Distribuzione nazionale',
        'Servizio espresso entro 48 ore',
        'Groupage e carichi completi',
        'Trasporti internazionali',
        'Deposito e gestione merci',
        'Trasporto ADR',
        'Trasporto HACCP',
    ];

    /**
     * Voci della select «Servizio» nella lingua corrente: valore salvato (sempre in italiano) => etichetta.
     *
     * @return array<string, string>
     */
    public static function serviceOptions(): array
    {
        $labels = __('site.form.services');

        return collect(self::SERVICES)
            ->mapWithKeys(fn (string $s) => [$s => is_array($labels) ? ($labels[$s] ?? $s) : $s])
            ->all();
    }

    protected $fillable = [
        'type', 'locale', 'nome', 'azienda', 'email', 'telefono',
        'servizio', 'ritiro', 'consegna', 'merce', 'quantita', 'peso', 'data_ritiro', 'frequenza', 'adr', 'haccp', 'messaggio',
        'privacy_accepted_at', 'recaptcha_score', 'page_url', 'ip_address', 'user_agent', 'notified_at', 'handled_at',
    ];

    protected function casts(): array
    {
        return [
            'data_ritiro' => 'date',
            'adr' => 'boolean',
            'haccp' => 'boolean',
            'recaptcha_score' => 'float',
            'privacy_accepted_at' => 'datetime',
            'notified_at' => 'datetime',
            'handled_at' => 'datetime',
        ];
    }

    /** richieste oltre il periodo di conservazione: le cancella `model:prune` (routes/console.php) */
    public function prunable(): Builder
    {
        return static::where('created_at', '<', now()->subMonths(self::RETENTION_MONTHS));
    }

    public function isHandled(): bool
    {
        return $this->handled_at !== null;
    }

    /** lingua del sito da cui è partita la richiesta: "Italiano", "English" */
    public function localeLabel(): string
    {
        return config("site.supported_locales.{$this->locale}.name", strtoupper((string) $this->locale));
    }

    public function typeLabel(): string
    {
        return $this->isQuote() ? 'Preventivo' : 'Contatto';
    }

    /** "Molfetta → Milano" per i preventivi */
    public function route(): ?string
    {
        return $this->isQuote() ? "{$this->ritiro} → {$this->consegna}" : null;
    }

    public function isQuote(): bool
    {
        return $this->type === self::TYPE_QUOTE;
    }
}
