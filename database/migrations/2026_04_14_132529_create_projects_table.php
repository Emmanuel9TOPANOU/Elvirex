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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Titre du projet
            $table->string('category'); // GRAPHISME, WEB, EVENEMENTIEL
            $table->string('image'); // Chemin vers l'image du projet
            $table->string('client')->nullable(); // Nom du client
            $table->text('description'); // Description détaillée
            $table->text('results')->nullable(); // Liste des résultats (stockée en texte ou JSON)
            $table->string('tags')->nullable(); // Tags/Outils utilisés
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};