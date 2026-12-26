<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Attendance;
use App\Models\Caregiver;
use App\Models\Child;
use App\Models\Concern;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RecordController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['act', 'stf', 'con']) ? $request->query('tab') : 'act';
        $isMgmt = auth()->user()->role === 'Management';

        // Management can look back at earlier days. Staff always work on today.
        $day = today();
        if ($isMgmt && $request->filled('date')) {
            try {
                $picked = Carbon::createFromFormat('Y-m-d', $request->query('date'))->startOfDay();
                if (!$picked->isFuture()) {
                    $day = $picked;
                }
            } catch (\Throwable $e) {
                // invalid date: keep today
            }
        }

        $rooms = config('nadikita.rooms');
        $caregivers = Caregiver::orderBy('id')->get();
        $children = Child::where('is_active', true)->orderBy('id')->get();

        // Entries for the chosen day, newest first
        $activities = Activity::with(['child', 'caregiver'])
            ->whereDate('recorded_at', $day)->latest('recorded_at')->get();
        $concerns = Concern::with(['child', 'caregiver'])
            ->whereDate('reported_at', $day)->latest('reported_at')->get();

        // Live occupancy is always "right now": children checked in and not yet checked out
        $presentIds = Attendance::where('date', today()->toDateString())
            ->whereNotNull('checked_in_at')->whereNull('checked_out_at')->pluck('child_id');

        $presentByRoom = Child::whereIn('id', $presentIds)->get()->groupBy('age_group')->map->count();
        $dutyByRoom = $caregivers->where('on_duty', true)->groupBy('room')->map->count();

        return view('records.index', compact(
            'tab',
            'isMgmt',
            'day',
            'rooms',
            'caregivers',
            'children',
            'activities',
            'concerns',
            'presentByRoom',
            'dutyByRoom'
        ));
    }

    public function storeActivity(Request $request)
    {
        $data = $request->validate([
            'child_id' => ['required', 'exists:children,id'],
            'caregiver_id' => ['required', 'exists:caregivers,id'],
            'activity' => ['required', 'string', 'max:150'],
            'meal' => ['nullable', 'string', 'max:150'],
            'nap' => ['nullable', 'string', 'max:50'],
        ]);

        Activity::create($data + ['recorded_at' => now()]);

        return back()->with('ok', 'Activity saved.');
    }

    public function storeConcern(Request $request)
    {
        $data = $request->validate([
            'child_id' => ['required', 'exists:children,id'],
            'caregiver_id' => ['required', 'exists:caregivers,id'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        Concern::create($data + ['reported_by' => auth()->id(), 'reported_at' => now()]);

        return back()->with('ok', 'Concern submitted.');
    }

    public function toggleDuty(Caregiver $caregiver)
    {
        $caregiver->update(['on_duty' => !$caregiver->on_duty]);

        return back();
    }

    public function setRoom(Request $request, Caregiver $caregiver)
    {
        $data = $request->validate(['room' => ['required', 'in:Infant,Toddler,Preschool']]);
        $caregiver->update($data);

        return back()->with('ok', 'Room assignment saved.');
    }
}