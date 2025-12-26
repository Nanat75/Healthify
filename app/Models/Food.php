<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    use HasFactory;

    // Explicit table name
    protected $table = 'foods';

    protected $fillable = ['name', 'calories', 'carbs', 'protein', 'fat'];

    public function mealLogs() {
        return $this->hasMany(MealLog::class);
    }
}
