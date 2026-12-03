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
        Schema::create('animal_rencontre', function (Blueprint $table) {
            $table->id();
            $table->foreignId('animal_id')->constrained('animaux')->cascadeOnDelete();
            $table->foreignId('rencontre_id')->constrained('rencontres')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['animal_id', 'rencontre_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animal_rencontre');
    }
};
