<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Alert;
use App\Models\Attendance;
use App\Models\Caregiver;
use App\Models\Child;
use App\Models\Concern;
use App\Support\Suggestions;

class DashboardController extends Controller
{
    public function index()
    {
        $rooms = config('nadikita.rooms');
        $isMgmt = auth()->user()->role === 'Management';

        // Children present right now (checked in, not yet checked out)
        $presentIds = Attendance::where('date', today()->toDateString())
            ->whereNotNull('checked_in_at')->whereNull('checked_out_at')->pluck('child_id');
        $presentByRoom = Child::whereIn('id', $presentIds)->get()->groupBy('age_group')->map->count();

        $onDutyStaff = Caregiver::where('on_duty', true)->get();
        $dutyByRoom = $onDutyStaff->groupBy('room')->map->count();

        $present = $presentIds->count();
        $staffOn = $onDutyStaff->count();
        $activeKids = Child::where('is_active', true)->count();

        // Alert numbers are for Management only
        $urgent = collect();
        $latestAlerts = collect();
        $newAlerts = $inReview = 0;

        if ($isMgmt) {
            $urgent = Alert::with('child')->where('risk', 'high')->where('status', '!=', 'Resolved')
                ->latest('detected_at')->get();
            $newAlerts = Alert::where('status', 'New')->count();
            $inReview = Alert::where('status', 'Under Review')->count();

            $latestAlerts = Alert::with('child')
                ->orderByRaw("status = 'Resolved'")
                ->orderByRaw("FIELD(risk, 'high', 'moderate', 'low')")
                ->latest('detected_at')->take(3)->get();
        }

        $concerns = Concern::with(['child', 'caregiver'])
            ->whereDate('reported_at', today())->latest('reported_at')->get();
        $activitiesToday = Activity::whereDate('recorded_at', today())->count();

        $suggestions = Suggestions::forToday();

        return view('dashboard', compact(
            'rooms',
            'isMgmt',
            'present',
            'staffOn',
            'activeKids',
            'presentByRoom',
            'dutyByRoom',
            'urgent',
            'latestAlerts',
            'newAlerts',
            'inReview',
            'concerns',
            'activitiesToday',
            'suggestions'
        ));
    }
}