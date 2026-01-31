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
        Schema::create('membres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_tontine')
                ->constrained('tontines')
                ->cascadeOnDelete();
            $table->foreignId('id_utilisateur')
                ->constrained('utilisateurs')
                ->cascadeOnDelete();
            $table->enum('role', ['membre', 'tresorier', 'gestionnaire'])
                ->default('membre');
            $table->integer('position')->nullable();
            $table->date('date_adhesion')->default(now());

            $table->unique(['id_tontine', 'id_utilisateur']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membres');
    }
};
