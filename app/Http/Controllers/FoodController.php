<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;

class FoodController extends Controller
{
public function store(Request $request)
{
    $validator = \Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'calories' => 'required|integer|min:0',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator, 'food')
            ->withInput();
    }

    Food::create($request->only('name', 'calories'));

    return redirect()->back()->with('food_success', 'New food added successfully!');
}
}
