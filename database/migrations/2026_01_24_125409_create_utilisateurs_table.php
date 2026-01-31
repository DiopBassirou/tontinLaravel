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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('telephone')->unique();
            $table->string('password');
            $table->string('email')->unique()->nullable();
            $table->enum('role',['admin','user'])->default('user');
            // indique si l'utilisateur est actif ou non
            $table->boolean('is_active')->default(false);
            //la date de la verification de l'email
            $table->timestamp('email_verified_at')->nullable();
            // le token de rappel
            $table->rememberToken();
            // les dates de creation et de mise a jour du compte
            $table->timestamps();
        });

    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');

    }
};
