<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MealLog;

class MealLogController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'food_id' => 'required|exists:foods,id',
            'quantity' => 'required|numeric|min:1',
        ]);

        // Create meal log for authenticated user
        MealLog::create([
            'user_id' => auth()->id(),
            'food_id' => $request->food_id,
            'quantity' => $request->quantity,
            'date' => now()->toDateString(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Meal logged successfully!');
    }
}
