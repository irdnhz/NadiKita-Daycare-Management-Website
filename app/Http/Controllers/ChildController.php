<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Illuminate\Http\Request;

class ChildController extends Controller
{
    // Rules shared by "add" and "edit"
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'age_group' => ['required', 'in:Infant,Toddler,Preschool'],
            'behaviour' => ['nullable', 'string', 'max:500'],
        ];
    }

    // 1. Show the list (with optional search)
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $children = Child::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%");

                    // also let people search by code, e.g. "C002"
                    if (preg_match('/^c0*(\d+)$/i', $q, $m)) {
                        $w->orWhere('id', $m[1]);
                    }
                });
            })
            ->orderBy('id')
            ->get();

        return view('children.index', compact('children', 'q'));
    }

    // 2. Save a new child
    public function store(Request $request)
    {
        Child::create($request->validate($this->rules()));

        return back()->with('ok', 'Child added.');
    }

    // 3. Save changes to an existing child
    public function update(Request $request, Child $child)
    {
        $child->update($request->validate($this->rules()));

        return back()->with('ok', 'Child updated.');
    }

    // 4. Deactivate or reactivate (the row is kept, never deleted)
    public function toggle(Child $child)
    {
        $child->update(['is_active' => !$child->is_active]);

        return back()->with('ok', $child->name . ($child->is_active ? ' reactivated.' : ' deactivated.'));
    }
}