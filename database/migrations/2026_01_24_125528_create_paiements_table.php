<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            // la tontine pour laquelle le paiement est effectue
            $table->foreignId('id_tontine')
                ->constrained('tontines')
                ->cascadeOnDelete();
            // l'utilisateur qui effectue le paiement
            $table->foreignId('id_utilisateur')
                ->constrained('utilisateurs')
                ->cascadeOnDelete();

            // le montant paye
            $table->integer('montant');
            // la periode concerne par le paiement
            $table->integer('periode');

            //le mode de paiement utilise
            $table->enum('mode_paiement', [
                'wave',
                'orange_money',
                'free_money',
                'cash'
            ]);

            // la date du versement
            $table->timestamp('date_versement')->useCurrent();

            // les dates de creation et de mise a jour du paiement
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
