<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute les coordonnées géographiques optionnelles sur etapes_tracabilite.
     */
    public function up(): void
    {
        Schema::table('etapes_tracabilite', function (Blueprint $table): void {
            $table->decimal('latitude', 10, 7)->nullable()->after('lieu');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    /**
     * Supprime les colonnes latitude et longitude.
     */
    public function down(): void
    {
        Schema::table('etapes_tracabilite', function (Blueprint $table): void {
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};
