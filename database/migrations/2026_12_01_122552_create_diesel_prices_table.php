<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Prezzi medi mensili del gasolio auto (MASE), sincronizzati ogni giorno.
     */
    public function up(): void
    {
        Schema::create('diesel_prices', function (Blueprint $table) {
            $table->id();
            $table->date('month')->unique();        // primo giorno del mese
            $table->decimal('price', 7, 5);         // €/l, tasse incluse
            $table->timestamps();                   // updated_at = ultima volta che il Ministero lo ha cambiato
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diesel_prices');
    }
};
