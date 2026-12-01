<?php

namespace App\Modules\Catalog\Database\Seeders;

use App\Modules\Catalog\Models\Experience;
use Database\Seeders\Concerns\SeedsTranslations;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    use SeedsTranslations;

    public function run(): void
    {
        $experiences = [
            ['de' => 'Sonnenuntergang', 'en' => 'Sunset Trip', 'it' => 'Tramonto'],
            ['de' => 'Baden & Schnorcheln', 'en' => 'Swimming & Snorkeling', 'it' => 'Nuoto e snorkeling'],
            ['de' => 'Aperitivo an Bord', 'en' => 'Aperitivo on Board', 'it' => 'Aperitivo a bordo'],
            ['de' => 'Sightseeing', 'en' => 'Sightseeing', 'it' => 'Visita panoramica'],
        ];

        foreach ($experiences as $experience) {
            Experience::updateOrCreate(
                ['name->en' => $experience['en']],
                ['name' => $this->tr($experience)]
            );
        }
    }
}
