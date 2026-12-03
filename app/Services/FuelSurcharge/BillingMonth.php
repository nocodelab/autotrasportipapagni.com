<?php

declare(strict_types=1);

namespace App\Services\FuelSurcharge;

use DateTimeInterface;
use InvalidArgumentException;

/**
 * Un mese di calendario (anno + mese). Serve sia per il mese di fatturazione sia per il mese dei prezzi.
 * La chiave testuale è "YYYY-MM", la stessa usata nello storico JSON.
 */
final readonly class BillingMonth
{
    public const NAMES = [
        1 => 'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno',
        'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre',
    ];

    public const SHORT_NAMES = [
        1 => 'Gen', 'Feb', 'Mar', 'Apr', 'Mag', 'Giu', 'Lug', 'Ago', 'Set', 'Ott', 'Nov', 'Dic',
    ];

    public function __construct(public int $year, public int $month)
    {
        if ($month < 1 || $month > 12) {
            throw new InvalidArgumentException("Mese non valido: {$month}");
        }
    }

    public static function fromKey(string $key): self
    {
        if (! preg_match('/^(\d{4})-(\d{2})$/', $key, $m)) {
            throw new InvalidArgumentException("Chiave mese non valida: {$key} (atteso YYYY-MM)");
        }

        return new self((int) $m[1], (int) $m[2]);
    }

    public static function fromDate(DateTimeInterface $date): self
    {
        return new self((int) $date->format('Y'), (int) $date->format('n'));
    }

    public function key(): string
    {
        return sprintf('%04d-%02d', $this->year, $this->month);
    }

    /** Numero progressivo del mese, comodo per confronti e cicli. */
    public function index(): int
    {
        return $this->year * 12 + $this->month - 1;
    }

    public function addMonths(int $n): self
    {
        $i = $this->index() + $n;

        return new self(intdiv($i, 12), $i % 12 + 1);
    }

    public function isBefore(self $other): bool
    {
        return $this->index() < $other->index();
    }

    public function equals(self $other): bool
    {
        return $this->index() === $other->index();
    }

    /** "Dicembre 2026" */
    public function label(): string
    {
        return ucfirst(self::NAMES[$this->month]).' '.$this->year;
    }
}
