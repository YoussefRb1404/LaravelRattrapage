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
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('categorie');
            $table->string('origine');
            $table->decimal('prix', 8, 2);
            $table->string('image')->nullable();
            $table->enum('label', ['aucun', 'bio', 'local', 'equitable'])->default('aucun');
            $table->enum('statut', ['brouillon', 'publie'])->default('brouillon');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['label', 'categorie', 'statut']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
