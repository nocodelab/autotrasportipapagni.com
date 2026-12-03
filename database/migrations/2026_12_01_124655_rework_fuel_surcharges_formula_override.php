<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fuel Surcharge: la verità è la formula, che l'admin può sovrascrivere.
 *
 *   prima: value (pubblicato) + origin (pubblicato|calcolato|manuale) + calculated_value + note
 *   dopo:  formula_value + override_value (facoltativo) + override_note; sul sito va override ?? formula
 *
 * Lo storico già presente diventa «sovrascritto» solo dove il valore pubblicato si scosta dalla formula
 * di almeno 0,05 punti (o la formula manca): i centesimi di arrotondamento passano alla formula.
 */
return new class extends Migration
{
    private const THRESHOLD = 0.05;

    public const IMPORT_NOTE = 'Valore pubblicato sul vecchio sito, diverso dalla formula.';

    public function up(): void
    {
        Schema::table('fuel_surcharges', function (Blueprint $table) {
            $table->decimal('override_value', 5, 2)->nullable()->after('calculated_value');
            $table->text('override_note')->nullable()->after('override_value');
        });

        DB::table('fuel_surcharges')->orderBy('id')->each(function ($row) {
            $formula = $row->calculated_value === null ? null : (float) $row->calculated_value;
            $value = (float) $row->value;
            $override = $row->origin === 'manuale'
                || $formula === null
                || abs($value - $formula) >= self::THRESHOLD;

            DB::table('fuel_surcharges')->where('id', $row->id)->update([
                'override_value' => $override ? $value : null,
                'override_note' => $override ? ($row->note ?: self::IMPORT_NOTE) : null,
            ]);
        });

        Schema::table('fuel_surcharges', function (Blueprint $table) {
            $table->dropIndex(['origin']);
        });
        Schema::table('fuel_surcharges', function (Blueprint $table) {
            $table->dropColumn(['value', 'origin', 'note']);
        });
        Schema::table('fuel_surcharges', function (Blueprint $table) {
            $table->renameColumn('calculated_value', 'formula_value');
        });
    }

    public function down(): void
    {
        Schema::table('fuel_surcharges', function (Blueprint $table) {
            $table->renameColumn('formula_value', 'calculated_value');
        });
        Schema::table('fuel_surcharges', function (Blueprint $table) {
            $table->decimal('value', 5, 2)->default(0)->after('month');
            $table->string('origin', 20)->default('calcolato')->index()->after('value');
            $table->text('note')->nullable();
        });
        DB::table('fuel_surcharges')->orderBy('id')->each(fn ($row) => DB::table('fuel_surcharges')->where('id', $row->id)->update([
            'value' => $row->override_value ?? $row->calculated_value ?? 0,
            'origin' => $row->override_value === null ? 'calcolato' : 'manuale',
            'note' => $row->override_note,
        ]));
        Schema::table('fuel_surcharges', function (Blueprint $table) {
            $table->dropColumn(['override_value', 'override_note']);
        });
    }
};
