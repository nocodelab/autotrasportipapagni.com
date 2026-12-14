<?php

namespace App\Providers;

use App\Services\FuelSurcharge\BillingMonth;
use App\Services\FuelSurcharge\FuelSurchargePage;
use Filament\Tables\Table;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // in produzione il sito è solo HTTPS: URL sempre in https://, anche se il proxy non lo dice
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // tabelle del backend: 25 righe per pagina, filtri applicati subito
        Table::configureUsing(fn (Table $table) => $table
            ->defaultPaginationPageOption(25)
            ->paginated([10, 25, 50, 100])
            ->deferFilters(false));

        // pagina Fuel Surcharge del sito: valori dal database
        View::composer('site.fuel-surcharge', fn ($view) => $view->with([
            'fs' => new FuelSurchargePage,
            'today' => BillingMonth::fromDate(now()),
        ]));

        // moduli del sito: al massimo 5 invii al minuto e 20 all'ora per indirizzo IP
        RateLimiter::for('contact', fn (Request $request) => [
            Limit::perMinute(5)->by($request->ip()),
            Limit::perHour(20)->by($request->ip()),
        ]);
    }
}
