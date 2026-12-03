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
        Schema::table('animaux', function (Blueprint $table) {
            $table->foreignId('groupe_id')->nullable()
                ->constrained('groupes')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('animaux', function (Blueprint $table) {
            $table->dropConstrainedForeignId('groupe_id');
        });
    }
};
