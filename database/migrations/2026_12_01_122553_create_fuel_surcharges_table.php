<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fuel Surcharge per mese di fatturazione: il valore pubblicato sul sito e quello della formula.
     */
    public function up(): void
    {
        Schema::create('fuel_surcharges', function (Blueprint $table) {
            $table->id();
            $table->date('month')->unique();                       // mese di fatturazione (primo giorno)
            $table->decimal('value', 5, 2);                        // % pubblicata (quella fatturata)
            $table->string('origin', 20)->index();                 // pubblicato | calcolato | manuale
            $table->decimal('calculated_value', 5, 2)->nullable(); // % della formula con i prezzi MASE attuali
            $table->decimal('diesel_price', 7, 5)->nullable();     // €/l del mese M−2 usato dalla formula
            $table->text('note')->nullable();                      // motivo di una modifica manuale
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_surcharges');
    }
};
