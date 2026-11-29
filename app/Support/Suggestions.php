<?php

namespace App\Support;

use App\Models\Attendance;
use App\Models\Caregiver;

class Suggestions
{
    // Prototype settings. Adjust them to match the guidelines you cite in Chapter 2.
    public const LONG_STAY_HOURS = 9;
    public const LATE_ARRIVAL = '10:00';

    private static function duration(float $hours): string
    {
        $m = (int) round($hours * 60);

        return intdiv($m, 60) . 'h ' . str_pad($m % 60, 2, '0', STR_PAD_LEFT) . 'm';
    }

    // Simple rules. They only suggest, and people make the decision.
    public static function forToday(): array
    {
        $out = [];

        $records = Attendance::with('child')
            ->where('date', today()->toDateString())
            ->whereNotNull('checked_in_at')
            ->get();

        $present = $records->whereNull('checked_out_at');

        // 1. Staffing in each room
        $onDuty = Caregiver::where('on_duty', true)->get()->groupBy('room')->map->count();

        foreach (config('nadikita.rooms') as $key => $room) {
            $n = $present->filter(fn($r) => $r->child->age_group === $key)->count();
            $d = $onDuty->get($key, 0);

            if ($n > 0 && $d === 0) {
                $out[] = [
                    'lvl' => 'alertx',
                    'txt' => "{$room['name']} has {$n} " . ($n > 1 ? 'children' : 'child') . ' but no staff on duty. Consider assigning a staff member.'
                ];
            } elseif ($d > 0 && $n / $d > $room['max_ratio']) {
                $need = (int) ceil($n / $room['max_ratio']) - $d;
                $out[] = [
                    'lvl' => 'warn',
                    'txt' => "{$room['name']} is at 1 : " . number_format($n / $d, 1) . ", above the target of 1 : {$room['max_ratio']}. Consider adding {$need} more staff."
                ];
            }
        }

        // 2. Long stays
        foreach ($present as $r) {
            $hours = max(0, $r->checked_in_at->diffInMinutes(now(), false) / 60);

            if ($hours > self::LONG_STAY_HOURS) {
                $out[] = [
                    'lvl' => 'warn',
                    'txt' => "{$r->child->name} has been at the centre for " . self::duration($hours) . '. Consider confirming the pickup time with the parent.'
                ];
            }
        }

        // 3. Not arrived after the cut-off time
        if (now()->gt(now()->setTimeFromTimeString(self::LATE_ARRIVAL))) {
            $missing = \App\Models\Child::where('is_active', true)
                ->whereNotIn('id', $records->pluck('child_id'))
                ->pluck('name');

            if ($missing->isNotEmpty()) {
                $verb = $missing->count() > 1 ? 'have' : 'has';
                $out[] = [
                    'lvl' => '',
                    'txt' => $missing->implode(', ') . " {$verb} not arrived yet. Consider confirming the absence with the parent."
                ];
            }
        }

        return $out;
    }
}