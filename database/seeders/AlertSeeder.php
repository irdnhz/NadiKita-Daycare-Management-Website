<?php

namespace Database\Seeders;

use App\Models\Alert;
use App\Models\Child;
use App\Models\User;
use Illuminate\Database\Seeder;

class AlertSeeder extends Seeder
{
    public function run(): void
    {
        $mgmt = User::where('email', 'management@nadikita.my')->first();

        $rows = [
            [
                'A-104',
                'Daniel Lim',
                'Audio CNN + duration rule',
                'high',
                'New',
                'Distress audio flagged for 34 minutes (rule: over 30 minutes). Toddler Room.',
                now()->subMinutes(40)
            ],
            [
                'A-103',
                'Arjun Kumar',
                'Repeated concern rule',
                'moderate',
                'Under Review',
                '3 concerns logged for the same child in 5 days (unusual behaviour: withdrawn).',
                now()->subDay()
            ],
            [
                'A-102',
                'Aisyah Rahman',
                'Isolation Forest',
                'moderate',
                'New',
                'Low staffing with high occupancy in the Infant Room, 13:00 to 14:00.',
                now()->subHours(5)
            ],
            [
                'A-101',
                'Nur Sofea',
                'Audio CNN',
                'low',
                'Resolved',
                'Short cry episode of 6 minutes during nap time.',
                now()->subDays(6)
            ],
        ];

        foreach ($rows as [$ref, $childName, $source, $risk, $status, $details, $when]) {
            $alert = Alert::firstOrCreate(['reference' => $ref], [
                'child_id' => Child::where('name', $childName)->value('id'),
                'source' => $source,
                'risk' => $risk,
                'status' => $status,
                'details' => $details,
                'detected_at' => $when,
            ]);

            // Add the demo review history only the first time the alert is created
            if ($alert->wasRecentlyCreated && $ref === 'A-103') {
                $alert->reviews()->create([
                    'user_id' => $mgmt?->id,
                    'status' => 'Under Review',
                    'outcome' => 'Requires further monitoring',
                    'explanation' => 'Will speak to the parent at pick-up.',
                ]);
            }
            if ($alert->wasRecentlyCreated && $ref === 'A-101') {
                $alert->reviews()->create([
                    'user_id' => $mgmt?->id,
                    'status' => 'Resolved',
                    'outcome' => 'No basis found',
                    'explanation' => 'Child was teething.',
                    'follow_up' => 'Parent informed.',
                ]);
            }
        }
        $this->call(AlertSeeder::class);
    }
}