<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $groupes = [
        'Chiens', 'Chats', 'Oiseaux', 'Poissons', 'Lapins',
        'Hamsters', "Cochons d'Inde", 'Reptiles', 'Furets', 'Rats et souris',
    ];

    public function up(): void
    {
        foreach ($this->groupes as $nom) {
            DB::table('groupes')->updateOrInsert(
                ['nom' => $nom],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        DB::table('groupes')->whereIn('nom', $this->groupes)->delete();
    }
};