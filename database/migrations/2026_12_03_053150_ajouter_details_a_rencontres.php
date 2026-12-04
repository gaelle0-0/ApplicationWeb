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
        Schema::table('rencontres', function (Blueprint $table) {
        $table->string('titre', 100)->after('id');
        $table->text('description')->nullable()->after('lieu');
        $table->unsignedSmallInteger('places')->after('description');
        $table->foreignId('user_id')->after('places')
              ->constrained()->cascadeOnDelete();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rencontres', function (Blueprint $table) {
        $table->dropConstrainedForeignId('user_id');
        $table->dropColumn(['titre', 'description', 'places']);
    });
    }
};
