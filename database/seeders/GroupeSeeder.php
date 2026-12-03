<?php

namespace Database\Seeders;

use App\Models\Groupe;
use Illuminate\Database\Seeder;

class GroupeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groupes = [
            'Chiens', 
            'Chats', 
            'Oiseaux', 
            'Poissons', 
            'Lapins',
            'Hamsters', 
            "Cochons d'Inde", 
            'Serpents', 
            'Furets', 
            'Souris'];

        foreach ($groupes as $nom) {
            Groupe::firstOrCreate(['nom' => $nom]);
        }
    }
}
