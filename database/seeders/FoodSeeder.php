<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Food;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        $foods = [
            ['name' => 'Sayur Bening', 'calories' => 80, 'carbs' => 12, 'protein' => 3, 'fat' => 2],
            ['name' => 'Oseng Kangkung', 'calories' => 100, 'carbs' => 10, 'protein' => 4, 'fat' => 5],
            ['name' => 'Cap Cay', 'calories' => 120, 'carbs' => 15, 'protein' => 5, 'fat' => 6],
            ['name' => 'Oseng Bayam', 'calories' => 90, 'carbs' => 8, 'protein' => 4, 'fat' => 3],
            ['name' => 'Oseng Sawi Putih', 'calories' => 85, 'carbs' => 9, 'protein' => 3, 'fat' => 2],
            ['name' => 'Sayur Sop Sopan', 'calories' => 100, 'carbs' => 14, 'protein' => 4, 'fat' => 3],
            ['name' => 'Sayur Pecel', 'calories' => 180, 'carbs' => 20, 'protein' => 6, 'fat' => 8],
            ['name' => 'Telur Rebus', 'calories' => 78, 'carbs' => 1, 'protein' => 6, 'fat' => 5],
            ['name' => 'Ayam Goreng', 'calories' => 250, 'carbs' => 5, 'protein' => 20, 'fat' => 15],
            ['name' => 'Ayam Kentucky', 'calories' => 320, 'carbs' => 15, 'protein' => 25, 'fat' => 18],
            ['name' => 'Ikan Goreng', 'calories' => 220, 'carbs' => 0, 'protein' => 22, 'fat' => 12],
            ['name' => 'Tempe Goreng', 'calories' => 150, 'carbs' => 8, 'protein' => 10, 'fat' => 8],
            ['name' => 'Bakwan', 'calories' => 120, 'carbs' => 14, 'protein' => 3, 'fat' => 6],
            ['name' => 'Mie Instan Indomie', 'calories' => 350, 'carbs' => 54, 'protein' => 7, 'fat' => 14],
            ['name' => 'Bakso', 'calories' => 200, 'carbs' => 20, 'protein' => 12, 'fat' => 8],
            ['name' => 'Roti Tawar', 'calories' => 80, 'carbs' => 15, 'protein' => 3, 'fat' => 1],
            ['name' => 'Singkong Kukus', 'calories' => 150, 'carbs' => 36, 'protein' => 2, 'fat' => 0],
            ['name' => 'Pisang', 'calories' => 100, 'carbs' => 27, 'protein' => 1, 'fat' => 0],
            ['name' => 'Ubi Kukus', 'calories' => 130, 'carbs' => 30, 'protein' => 2, 'fat' => 0],
            ['name' => 'Mie Gelas', 'calories' => 280, 'carbs' => 45, 'protein' => 5, 'fat' => 10],
            ['name' => 'Tape Singkong', 'calories' => 200, 'carbs' => 46, 'protein' => 1, 'fat' => 0],
            ['name' => 'Roti Kemasan', 'calories' => 150, 'carbs' => 25, 'protein' => 4, 'fat' => 5],
        ];

        foreach ($foods as $food) {
            Food::create($food);
        }
    }
}
