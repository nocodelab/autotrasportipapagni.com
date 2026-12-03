<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_requests', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->index();            // contatto (home) | preventivo (pagina Contatti)

            // i vostri dati
            $table->string('nome');
            $table->string('azienda')->nullable();
            $table->string('email');
            $table->string('telefono', 50)->nullable();

            // la spedizione
            $table->string('servizio')->nullable();
            $table->string('ritiro')->nullable();
            $table->string('consegna')->nullable();
            $table->string('merce')->nullable();
            $table->string('quantita', 50)->nullable();
            $table->string('peso', 50)->nullable();
            $table->date('data_ritiro')->nullable();
            $table->string('frequenza', 20)->nullable();
            $table->boolean('adr')->default(false);
            $table->boolean('haccp')->default(false);
            $table->text('messaggio')->nullable();

            // tracciabilità
            $table->timestamp('privacy_accepted_at')->nullable();
            $table->decimal('recaptcha_score', 3, 2)->nullable();
            $table->string('page_url', 500)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('notified_at')->nullable();   // e-mail all'azienda partita
            $table->timestamp('handled_at')->nullable();    // richiesta evasa (da gestire nel backend)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_requests');
    }
};
