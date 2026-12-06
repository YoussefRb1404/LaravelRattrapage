<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crée la table analyses_greenwashing.
     */
    public function up(): void
    {
        Schema::create('analyses_greenwashing', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('produit_id')->constrained('produits')->cascadeOnDelete();
            $table->unsignedTinyInteger('score_risque')->default(0);
            $table->enum('niveau', ['faible', 'moyen', 'eleve'])->default('faible');
            $table->json('alertes')->nullable();
            $table->text('resume')->nullable();
            $table->timestamp('analyse_le')->nullable();
            $table->timestamps();
            $table->index(['produit_id', 'niveau']);
        });
    }

    /**
     * Supprime la table analyses_greenwashing.
     */
    public function down(): void
    {
        Schema::dropIfExists('analyses_greenwashing');
    }
};
