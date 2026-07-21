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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');            // Titre de l'article
            $table->string('slug')->unique();   // URL simplifiée (ex: mon-article-web)
            $table->string('category');         // Catégorie (Conseils, Actualités, etc.)
            $table->string('author')->default('Elvirex'); // Auteur
            $table->string('image');            // Image de couverture
            $table->text('excerpt');            // Résumé pour la liste du blog
            $table->longText('content');        // Contenu complet (HTML possible)
            $table->boolean('is_published')->default(true); // Statut de publication
            $table->timestamps();               // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};