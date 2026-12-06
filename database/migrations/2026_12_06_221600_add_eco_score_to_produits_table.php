<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute les colonnes eco_score et eco_grade à la table produits.
     */
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table): void {
            $table->unsignedTinyInteger('eco_score')->nullable()->after('statut');
            $table->char('eco_grade', 1)->nullable()->after('eco_score');
        });
    }

    /**
     * Supprime les colonnes eco_score et eco_grade.
     */
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table): void {
            $table->dropColumn(['eco_score', 'eco_grade']);
        });
    }
};
