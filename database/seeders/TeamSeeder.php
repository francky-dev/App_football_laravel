<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        Team::create([
            'name' => 'FC Barcelone',
            'logo' => 'Fcbarcelone.jpg',
            'description' => 'Le club catalan légendaire.',
        ]);

        Team::create([
            'name' => 'Real Madrid',
            'logo' => 'real madrid.png',
            'description' => 'Les Merengue, rois d\'Europe.',
        ]);

        Team::create([
            'name' => 'Manchester City',
            'logo' => 'manchester-city.png',
            'description' => 'Les Sky Blues de Guardiola.',
        ]);

        Team::create([
            'name' => 'PSG',
            'logo' => 'Paris_Saint-Germain.png',
            'description' => 'Le plus grand club français.',
        ]);

        Team::create([
            'name' => 'Bayern Munich',
            'logo' => 'bayern.png',
            'description' => 'Le géant allemand.',
        ]);

        Team::create([
            'name' => 'Juventus',
            'logo' => 'juventus.png',
            'description' => 'La Vieille Dame d’Italie.',
        ]);

        Team::create([
            'name' => 'Chelsea',
            'logo' => 'chelsea.png',
            'description' => 'Les Blues de Londres.',
        ]);

        Team::create([
            'name' => 'Liverpool',
            'logo' => 'liverpool.png',
            'description' => 'Les Reds d’Anfield.',
        ]);

        

    }
}
