<?php

namespace Database\Seeders;

use App\Models\Caregiver;
use Illuminate\Database\Seeder;

class CaregiverSeeder extends Seeder
{
    public function run(): void
    {
        $list = [
            ['Cikgu Salmah', 'Infant', true],
            ['Cikgu Farah', 'Toddler', true],
            ['Cikgu Nabil', 'Toddler', false],
            ['Cikgu Wong', 'Preschool', true],
        ];

        foreach ($list as [$name, $room, $duty]) {
            // looks for this name first, and only creates it if missing
            Caregiver::firstOrCreate(
                ['name' => $name],
                ['room' => $room, 'on_duty' => $duty]
            );
        }
    }
}