<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Animaux;
use App\Models\Commentaire;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(GroupeSeeder::class);
        
        $user = User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'administrateur@admin.com'
        ]);

        Animaux::factory()
            ->count(12)
            ->has(Commentaire::factory()->count(2), 'comments')
            ->create(['user_id' => $user->id]);

        Animaux::factory()->nonPublie()->create(['user_id' => $user->id]);        
    }
}
