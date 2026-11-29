<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Child;
use App\Support\Suggestions;

class AttendanceController extends Controller
{
    private function today(): string
    {
        return now()->toDateString();
    }

    // 1. Show today's attendance
    public function index()
    {
        $records = Attendance::where('date', $this->today())->get()->keyBy('child_id');

        $rows = Child::where('is_active', true)->orderBy('id')->get()->map(function ($child) use ($records) {
            $att = $records->get($child->id);
            $in = $att?->checked_in_at;
            $out = $att?->checked_out_at;

            // wait = not arrived, in = present now, out = picked up
            $state = !$in ? 'wait' : ($out ? 'out' : 'in');
            $hours = $in ? max(0, $in->diffInMinutes($out ?? now(), false) / 60) : 0;
            $mins = (int) round($hours * 60);

            return [
                'child' => $child,
                'att' => $att,
                'state' => $state,
                'dur' => intdiv($mins, 60) . 'h ' . str_pad($mins % 60, 2, '0', STR_PAD_LEFT) . 'm',
                'long' => $state === 'in' && $hours > Suggestions::LONG_STAY_HOURS,
                'pct' => min(100, $hours / Suggestions::LONG_STAY_HOURS * 100),
            ];
        });

        $stats = [
            'present' => $rows->where('state', 'in')->count(),
            'waiting' => $rows->where('state', 'wait')->count(),
            'left' => $rows->where('state', 'out')->count(),
        ];

        $suggestions = Suggestions::forToday();

        return view('attendance.index', compact('rows', 'stats', 'suggestions'));
    }

    // 2. Check in: stamp the arrival time
    public function checkIn(Child $child)
    {
        Attendance::updateOrCreate(
            ['child_id' => $child->id, 'date' => $this->today()],
            ['checked_in_at' => now(), 'checked_out_at' => null, 'recorded_by' => auth()->id()]
        );

        return back()->with('ok', $child->name . ' checked in at ' . now()->format('H:i') . '.');
    }

    // 3. Check out: stamp the pickup time
    public function checkOut(Child $child)
    {
        $att = Attendance::where('child_id', $child->id)
            ->where('date', $this->today())
            ->whereNotNull('checked_in_at')
            ->first();

        if (!$att) {
            return back()->withErrors(['attendance' => 'Please check the child in first.']);
        }

        $att->update(['checked_out_at' => now()]);

        return back()->with('ok', $child->name . ' checked out at ' . now()->format('H:i') . '.');
    }

    // 4. Undo the last action (for mistakes)
    public function undo(Child $child)
    {
        $att = Attendance::where('child_id', $child->id)->where('date', $this->today())->first();

        if ($att) {
            if ($att->checked_out_at) {
                $att->update(['checked_out_at' => null]);   // undo check-out
            } else {
                $att->delete();                              // undo check-in
            }
        }

        return back()->with('ok', 'Last action undone.');
    }
}