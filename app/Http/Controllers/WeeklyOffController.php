<?php

namespace App\Http\Controllers;

use App\Models\Labour;
use App\Models\WeeklyOff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WeeklyOffController extends Controller
{
    public function index(Request $request): View
    {
        $query = Labour::with('weeklyOff');

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($day = $request->input('off_day')) {
            $query->where('weekly_off_day', $day);
        }

        $labours = $query->orderBy('name')->get();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('weekly-offs.index', compact('labours', 'days'));
    }

    public function update(Request $request, Labour $labour): RedirectResponse
    {
        $validated = $request->validate([
            'off_day' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'details' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($labour, $validated) {
            $labour->update(['weekly_off_day' => $validated['off_day']]);
            WeeklyOff::updateOrCreate(
                ['labour_id' => $labour->id],
                [
                    'off_day' => $validated['off_day'],
                    'details' => $validated['details'] ?: 'Weekly Holiday',
                ]
            );
        });

        return back()->with('success', "Weekly off updated for {$labour->name}.");
    }
}
