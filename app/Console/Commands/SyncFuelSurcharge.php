<?php

namespace App\Console\Commands;

use App\Mail\FuelSurchargeCalculated;
use App\Models\FuelSurcharge;
use App\Models\User;
use App\Services\FuelSurcharge\FuelSurchargeSync;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SyncFuelSurcharge extends Command
{
    public const LAST_SYNC_KEY = 'fuel-surcharge:last-sync';

    protected $signature = 'fuel-surcharge:sync';

    protected $description = 'Scarica i prezzi del gasolio dal MASE, aggiorna la formula e calcola i mesi nuovi del Fuel Surcharge';

    public function handle(FuelSurchargeSync $sync): int
    {
        try {
            $result = $sync->run();
        } catch (Throwable $e) {
            report($e);
            self::remember(false, $e->getMessage());
            $this->error('Sincronizzazione non riuscita: '.$e->getMessage());

            Notification::make()
                ->danger()
                ->title('Fuel Surcharge: sincronizzazione non riuscita')
                ->body($e->getMessage())
                ->sendToDatabase(User::all());

            return self::FAILURE;
        }

        self::remember(true, $result->summary());
        $this->info($result->summary());

        foreach ($result->created as $surcharge) {
            Notification::make()
                ->success()
                ->title("Fuel Surcharge di {$surcharge->label()}: {$surcharge::formatPercent($surcharge->value)}%")
                ->body('Calcolato sui prezzi MASE e pubblicato sul sito.')
                ->actions([
                    Action::make('apri')->label('Apri')->url(route('filament.admin.resources.fuel-surcharges.edit', $surcharge)),
                ])
                ->sendToDatabase(User::all());

            $this->mailCommunications($surcharge);
        }

        return self::SUCCESS;
    }

    /**
     * E-mail con il valore nuovo a chi ha la spunta «Ricevi comunicazioni».
     * Il mese è già salvato e pubblicato: se la posta non parte, la sincronizzazione resta riuscita.
     */
    private function mailCommunications(FuelSurcharge $surcharge): void
    {
        $recipients = User::receivingCommunications()->get();
        if ($recipients->isEmpty()) {
            return;
        }

        try {
            Mail::to($recipients)->send(new FuelSurchargeCalculated($surcharge));
        } catch (Throwable $e) {
            report($e);
            $this->warn("E-mail del Fuel Surcharge di {$surcharge->label()} non inviata: {$e->getMessage()}");
        }
    }

    /** Esito dell'ultima sincronizzazione, mostrato nel backend. */
    public static function remember(bool $ok, string $message): void
    {
        Cache::forever(self::LAST_SYNC_KEY, ['ok' => $ok, 'message' => $message, 'at' => now()->toIso8601String()]);
    }

    /** @return array{ok: bool, message: string, at: string}|null */
    public static function lastSync(): ?array
    {
        return Cache::get(self::LAST_SYNC_KEY);
    }
}
