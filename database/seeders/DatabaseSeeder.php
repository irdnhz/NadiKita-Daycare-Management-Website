<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Child;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate = only create if it does not exist yet
        $management = User::firstOrCreate(
            ['email' => 'management@nadikita.my'],
            ['name' => 'Puan Rohana', 'password' => 'demo1234', 'role' => 'Management']
        );
        User::firstOrCreate(
            ['email' => 'staff@nadikita.my'],
            ['name' => 'Cikgu Farah', 'password' => 'demo1234', 'role' => 'Staff']
        );

        $kids = [
            ['Aisyah Rahman', 'Infant', 'Settles well after naps', true],
            ['Daniel Lim', 'Toddler', 'Cries at drop-off', true],
            ['Nur Sofea', 'Toddler', null, true],
            ['Arjun Kumar', 'Preschool', 'Withdrawn this week', true],
            ['Zara Omar', 'Toddler', null, false],
        ];

        $children = [];
        foreach ($kids as [$name, $age, $behaviour, $active]) {
            $children[] = Child::firstOrCreate(
                ['name' => $name],
                ['age_group' => $age, 'behaviour' => $behaviour, 'is_active' => $active]
            );
        }

        // Today's check-ins for the first three children (Arjun has not arrived)
        foreach ([[0, 7, 45], [1, 8, 10], [2, 8, 30]] as [$i, $h, $m]) {
            Attendance::firstOrCreate(
                ['child_id' => $children[$i]->id, 'date' => now()->toDateString()],
                ['checked_in_at' => now()->setTime($h, $m), 'recorded_by' => $management->id]
            );
        }

        $this->call([CaregiverSeeder::class, AlertSeeder::class]);
    }
}