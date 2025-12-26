<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WaterIntake;
use Illuminate\Support\Facades\Auth;

class WaterIntakeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'amount' => 'required|integer|min:50|max:5000', // 50ml–5L range
        ]);

        // Create new intake record
        WaterIntake::create([
            'user_id' => Auth::id(),
            'date' => $request->date,
            'amount' => $request->amount,
        ]);

        // Calculate total intake for the current date
        $totalToday = WaterIntake::where('user_id', Auth::id())
            ->where('date', $request->date)
            ->sum('amount');

        // Example: daily goal = 2000 ml
        $goal = 2000;
        $progress = min(round(($totalToday / $goal) * 100, 1), 100);

        // Redirect back with success message + data
        return back()->with([
            'success' => '💧 Water intake added successfully!',
            'totalToday' => $totalToday,
            'progress' => $progress,
        ]);
    }
}
