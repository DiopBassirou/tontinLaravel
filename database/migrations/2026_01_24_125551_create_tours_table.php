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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            // la tontine concerne par le tour
            $table->foreignId('id_tontine')
                ->constrained('tontines')
                ->cascadeOnDelete();
            // l'utilisateur qui recoit dans ce tour
            $table->foreignId('id_utilisateur')
                ->constrained('utilisateurs')
                ->cascadeOnDelete();
            $table->date('date_prevue');

            $table->enum('statut',['planifie','execute'])->default('planifie');
            // la periode du tour
            $table->integer('periode');
            // le montant recu par l'utilisateur dans ce tour
            $table->integer('montant_recu');
            // la date de reception du montant
            $table->timestamp('date_reception')->nullable();
            // les dates de creation et de mise a jour du tour
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
