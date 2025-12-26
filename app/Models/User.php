<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password','age','height','weight',
        'activity_level','goal','target_calories'
    ];

    protected $hidden = ['password','remember_token'];
    protected $casts = ['password' => 'hashed','email_verified_at'=>'datetime'];

    public function mealLogs() { return $this->hasMany(MealLog::class); }
    public function weights()   { return $this->hasMany(Weight::class); }
}
