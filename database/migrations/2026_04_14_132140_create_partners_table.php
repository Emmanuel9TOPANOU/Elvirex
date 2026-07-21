<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom de l'entreprise
            $table->string('image'); // Chemin de l'image (assets/images/...)
            $table->string('category'); // ex: Automobile & Mécanique
            $table->text('description'); // Description courte
            $table->string('stats_users')->default('0'); // ex: 2000 +
            $table->string('stats_experience')->default('0'); // ex: 15 ans
            $table->string('slug')->unique(); // Pour le bouton "Voir les détails"
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};