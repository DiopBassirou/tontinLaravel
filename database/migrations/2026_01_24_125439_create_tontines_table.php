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
        Schema::create('tontines', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            // la description de la tontine
            $table->text('description')->nullable();
            $table->integer('montant_cotisation');
            // la frequence des cotisations
            $table->enum('frequence', ['journalier', 'hebdomadaire', 'mensuel']);
            $table->enum('mode_rotation', ['ordre', 'aleatoire', 'priorite']);
            // l'utilisateur crateur de la tontine
            $table->foreignId('id_utilisateur')
                ->constrained('utilisateurs')
                ->cascadeOnDelete();
            // le nombre maximum de membre dans la tontine
            $table->integer('nombre_max_membres');
            // la date de demarrage de la tontine
            $table->date('date_demarrage');
            $table->date('date_fin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tontines');
    }
};
