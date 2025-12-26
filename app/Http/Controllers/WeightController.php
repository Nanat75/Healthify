<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Weight;

class WeightController extends Controller
{
public function store(Request $request)
{
    $validator = \Validator::make($request->all(), [
        'date' => 'required|date',
        'weight' => 'required|numeric|min:1',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator, 'weight')
            ->withInput();
    }

    $request->user()->weights()->create($request->only('date','weight'));

    return redirect()->back()->with('weight_success', 'New weight entry added!');
}

}
