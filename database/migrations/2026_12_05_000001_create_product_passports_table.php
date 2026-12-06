<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_passports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('code', 32)->unique();
            $table->string('name');
            $table->string('category', 100);
            $table->string('producer');
            $table->string('region', 120);
            $table->unsignedInteger('distance_km');
            $table->decimal('carbon_kg', 6, 2);
            $table->string('carbon_unit', 40)->default('kg CO₂e / kg');
            $table->string('score_letter', 2)->default('A');
            $table->unsignedTinyInteger('score_numeric')->default(90);
            $table->string('agrement', 64);
            $table->unsignedSmallInteger('audit_year')->default(2026);
            $table->string('audit_org', 120)->default('Écocert France');
            $table->json('certifications');
            $table->string('parcel_coords');
            $table->string('harvest_date', 80);
            $table->unsignedTinyInteger('producer_share_percent')->default(65);
            $table->string('vague_claim_contrast');
            $table->json('carbon_breakdown');
            $table->json('journey');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_passports');
    }
};
