<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlertController extends Controller
{
    private const STATUSES = ['New', 'Under Review', 'Resolved'];

    private const OUTCOMES = [
        'Not yet decided',
        'No basis found',
        'Requires further monitoring',
        'Escalated for follow-up',
    ];

    // 1. List: unresolved first, then high to low risk, then newest
    public function index(Request $request)
    {
        $filter = in_array($request->query('status'), self::STATUSES) ? $request->query('status') : 'All';

        $alerts = Alert::with('child')
            ->when($filter !== 'All', fn($q) => $q->where('status', $filter))
            ->orderByRaw("status = 'Resolved'")
            ->orderByRaw("FIELD(risk, 'high', 'moderate', 'low')")
            ->latest('detected_at')
            ->get();

        return view('alerts.index', compact('alerts', 'filter'));
    }

    // 2. One alert with its history and the review form
    public function show(Alert $alert)
    {
        $alert->load(['child', 'reviews.user']);

        return view('alerts.show', [
            'alert' => $alert,
            'statuses' => self::STATUSES,
            'outcomes' => self::OUTCOMES,
        ]);
    }

    // 3. Save a review. The original alert is never edited, a new review row is added.
    public function review(Request $request, Alert $alert)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', self::STATUSES)],
            'outcome' => ['required', 'in:' . implode(',', self::OUTCOMES)],
            'explanation' => ['required', 'string', 'max:1000'],
            'follow_up' => ['nullable', 'string', 'max:1000'],
        ]);

        // Either both changes happen, or neither does
        DB::transaction(function () use ($alert, $data) {
            $alert->reviews()->create($data + ['user_id' => auth()->id()]);
            $alert->update(['status' => $data['status']]);
        });

        return redirect()->route('alerts.show', $alert)->with('ok', 'Review saved.');
    }
}