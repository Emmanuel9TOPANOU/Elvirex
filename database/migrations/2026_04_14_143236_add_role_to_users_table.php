<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $column) {
            // On ajoute le champ role après l'email
            // Par défaut, on met 'user', mais toi tu seras 'admin'
            $column->string('role')->after('email')->default('user');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $column) {
            $column->dropColumn('role');
        });
    }
};