<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;
use App\Models\MealLog;
use App\Models\WaterIntake;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $caloriesToday = $user->mealLogs()
            ->where('date', $today)
            ->join('foods', 'meal_logs.food_id', '=', 'foods.id')
            ->sum(\DB::raw('foods.calories * meal_logs.quantity'));

        $mealsCount = $user->mealLogs()
            ->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $foods = Food::all();
        $foodsCount = $foods->count();

        $weightHistory = $user->weights()->orderBy('date')->get();

        $waterToday = WaterIntake::where('user_id', $user->id)
            ->where('date', $today)
            ->sum('amount');

        // BMI
        $latestWeight = $weightHistory->last()->weight ?? null;
        $userHeight = $user->height ?? null;

        $bmi = null;
        $bmiStatus = null;

        if ($latestWeight && $userHeight) {
            $heightInMeters = $userHeight / 100;
            $bmi = round($latestWeight / ($heightInMeters ** 2), 1);

            if ($bmi < 18.5) $bmiStatus = 'Underweight';
            elseif ($bmi < 24.9) $bmiStatus = 'Normal range';
            elseif ($bmi < 29.9) $bmiStatus = 'Overweight';
            else $bmiStatus = 'Obese';
        }

        return view('dashboard', compact(
            'user',
            'caloriesToday',
            'mealsCount',
            'foods',        // <--- important
            'foodsCount',
            'weightHistory',
            'waterToday',
            'bmi',
            'bmiStatus'
        ));
    }

    public function updateHeight(Request $request)
    {
        $request->validate(['height' => 'required|numeric|min:100|max:250']);

        $user = auth()->user();
        $user->height = $request->height;
        $user->save();

        return back()->with('success', '✅ Height updated successfully!');
    }
}
