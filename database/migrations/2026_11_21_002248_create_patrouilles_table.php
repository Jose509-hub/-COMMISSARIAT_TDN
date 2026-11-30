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
        Schema::create('patrouilles', function (Blueprint $table) {
            $table->id();
            $table->string('numero_mission')->unique();
            $table->foreignId('commissaire_id')->constrained('personnels');
            $table->string('secteur');
            $table->dateTime('date_heure_debut');
            $table->dateTime('date_heure_fin');
            $table->text('rapport')->nullable();
            $table->enum('statut', ['PLANIFIEE', 'EN_COURS', 'TERMINEE'])->default('PLANIFIEE');
            $table->timestamps();
        });

        Schema::create('equipement_patrouille', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patrouille_id')->constrained()->cascadeOnDelete();
            $table->foreignId('equipement_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patrouilles');
    }
};
