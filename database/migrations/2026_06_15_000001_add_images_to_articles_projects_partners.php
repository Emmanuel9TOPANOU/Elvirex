<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->json('images')->nullable()->after('image');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->json('images')->nullable()->after('image');
            $table->json('site_links')->nullable()->after('images');
        });

        Schema::table('partners', function (Blueprint $table) {
            $table->json('images')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('images');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('site_links');
            $table->dropColumn('images');
        });

        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn('images');
        });
    }
};