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
        Schema::create('etapes_tracabilite', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained('produits')->cascadeOnDelete();
            $table->unsignedInteger('ordre');
            $table->enum('type', ['ferme', 'transformation', 'transport', 'distribution', 'magasin']);
            $table->string('lieu');
            $table->date('date_etape');
            $table->string('acteur');
            $table->text('description')->nullable();
            $table->decimal('distance_km', 8, 2)->default(0);
            $table->decimal('co2_kg', 8, 2)->default(0);
            $table->timestamps();
            $table->index(['produit_id', 'ordre']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etapes_tracabilite');
    }
};
