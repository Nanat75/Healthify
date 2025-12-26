<!DOCTYPE html>
<html lang="en" class="transition-colors duration-300">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Healthify Dashboard</title>
  @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 dark:bg-gradient-to-br dark:from-gray-900 dark:to-gray-800 font-sans text-gray-800 dark:text-gray-200">

<div class="flex h-screen">

  <!-- Sidebar -->
  <div class="h-screen w-64 bg-gradient-to-b from-green-700 to-orange-600 text-white p-6 space-y-4 dark:from-green-800 dark:to-orange-700">
      <h1 class="text-2xl font-bold tracking-wide">🌿 Healthify</h1>
      
      <nav class="mt-8 space-y-2">
          <button onclick="showSection('dashboard')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-green-600/40 transition">🏠 Dashboard</button>
          <button onclick="showSection('meals')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-green-600/40 transition">🍽️ Meals</button>
          <button onclick="showSection('weight')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-green-600/40 transition">⚖️ Weight</button>
          <button onclick="showSection('progress')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-green-600/40 transition">📊 Progress</button>
          <button onclick="showSection('goals')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-green-600/40 transition">📝 Goals</button>
          <button onclick="showSection('tips')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-green-600/40 transition">⚡ Quick Tips</button>
      </nav>
  </div>

  <!-- Main Content -->
  <div id="main-content" class="flex-1 flex flex-col">
    
   <!-- Top Header -->
<header class="bg-white dark:bg-gray-800 shadow px-6 py-4 flex justify-between items-center border-b dark:border-gray-700">
    <h1 id="page-title" class="text-xl font-bold text-gray-800 dark:text-gray-200">Dashboard</h1>
    
    <div class="flex items-center gap-3">
        <!-- Dark Mode Toggle -->
        <button onclick="toggleDarkMode()" 
          class="px-3 py-1 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600 transition">
          🌙 / ☀️
        </button>

        <!-- Exit / Logout Button -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
              class="px-3 py-1 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
              🚪 Exit
            </button>
        </form>
    </div>
</header>

    <!-- Dashboard Section -->
    <div id="dashboard-section" class="content-section p-6">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

          <!-- Calories Today -->
          <div class="bg-gradient-to-r from-green-400 to-green-600 text-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition">
              <h3 class="font-bold text-lg flex items-center gap-2">
                  🔥 Calories Today
              </h3>
              <p class="mt-4 text-3xl font-extrabold">{{ $caloriesToday }} kcal</p>
          </div>

          <!-- Meals Logged -->
          <div class="bg-gradient-to-r from-orange-400 to-orange-600 text-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition">
              <h3 class="font-bold text-lg flex items-center gap-2">
                  🍽️ Meals Logged
              </h3>
              <p class="mt-4 text-3xl font-extrabold">{{ $mealsCount }}</p>
              <p class="text-sm mt-1">so far this week</p>
          </div>

          <!-- Foods Added -->
          <div class="bg-gradient-to-r from-yellow-400 to-amber-500 text-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition">
              <h3 class="font-bold text-lg flex items-center gap-2">
                  🥗 Foods Added
              </h3>
              <p class="mt-4 text-3xl font-extrabold">{{ $foodsCount }}</p>
          </div>

          <!-- Latest Weight -->
          <div class="bg-gradient-to-r from-lime-400 to-green-500 text-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition">
              <h3 class="font-bold text-lg flex items-center gap-2">
                  ⚖️ Latest Weight
              </h3>
              <p class="mt-4 text-3xl font-extrabold">
                  {{ $weightHistory->last()->weight ?? '—' }} kg
              </p>
              <p class="text-sm mt-1">{{ $weightHistory->last()->date ?? 'No data' }}</p>
          </div>

                <!-- Hydration Tracker -->
          <div class="bg-gradient-to-r from-blue-400 to-blue-600 text-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition">
              <h3 class="font-bold text-lg flex items-center gap-2">💧 Water Intake</h3>
              <p class="mt-4 text-3xl font-extrabold">
    {{ round(($waterToday ?? 0) / 250, 1) }} / 8 cups
</p>
<p class="text-sm mt-1">({{ $waterToday ?? 0 }} ml / 2000 ml goal)</p>

          </div>

  <!-- 📏 BMI -->
<div class="bg-gradient-to-r from-purple-400 to-purple-600 text-white rounded-2xl shadow-lg p-6 
            transform hover:scale-105 hover:shadow-2xl transition">
    <h3 class="font-bold text-lg flex items-center gap-2">📏 BMI</h3>

    @if($bmi)
        <p class="mt-4 text-3xl font-extrabold">{{ $bmi }}</p>
        <p class="text-sm mt-1">{{ $bmiStatus }}</p>
        <p class="text-xs mt-1 opacity-80">Based on {{ $user->height ?? '—' }} cm height</p>
    @else
        <p class="mt-4 text-lg">Enter your height to calculate BMI</p>
        <form method="POST" action="{{ route('user.updateHeight') }}" class="mt-3 space-y-2">
            @csrf
            <input type="number" name="height" placeholder="Height (cm)" min="100" max="250"
                class="w-full rounded-lg border-gray-300 text-gray-900 px-3 py-2 focus:ring-purple-500 focus:border-purple-500">
            <button type="submit" 
                class="w-full mt-2 px-4 py-2 bg-purple-700 text-white rounded-lg hover:bg-purple-800 transition">
                ➕ Save Height
            </button>
        </form>
    @endif
</div>

    </div>
    </div>
    <!-- Meals Section -->
    <div id="meals-section" class="content-section hidden p-6">
        <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Meal Logging Form -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border dark:border-gray-700 hover:shadow-xl transition">
                <h3 class="font-bold text-lg flex items-center gap-2">
                    🍽️ Log a Meal
                </h3>
                <form method="POST" action="{{ route('meal_logs.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="food_id" class="block font-medium text-gray-700 dark:text-gray-300">Food</label>
                        <select name="food_id" id="food_id" 
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-gray-200">
                            @foreach($foods as $food)
                                <option value="{{ $food->id }}">{{ $food->name }} ({{ $food->calories }} cal)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="quantity" class="block font-medium text-gray-700 dark:text-gray-300">Quantity</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <button type="submit" 
                         class="w-full mt-2 px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
                        ➕ Add Meal
                    </button>
                </form>
            </div>

            <!-- Add New Food -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border dark:border-gray-700 hover:shadow-xl transition">
                <h3 class="font-bold text-lg flex items-center gap-2">
                    🥗 Add New Food
                </h3>
                <form method="POST" action="{{ route('foods.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block font-medium text-gray-700 dark:text-gray-300">Food Name</label>
                        <input type="text" name="name" id="name" required
                            class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label for="calories" class="block font-medium text-gray-700 dark:text-gray-300">Calories (per unit)</label>
                        <input type="number" name="calories" id="calories" required
                            class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <button type="submit" 
                         class="w-full mt-2 px-4 py-2 bg-orange-600 text-white rounded-lg shadow hover:bg-orange-700 transition">
                        ➕ Add Food
                    </button>
                </form>
            </div>

<!-- Water Intake -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border dark:border-gray-700 hover:shadow-xl transition">
    <h3 class="font-bold text-lg flex items-center gap-2 text-cyan-600 dark:text-cyan-400">
        💧 Water Intake
    </h3>

    <p class="mt-4 text-4xl font-extrabold text-cyan-700 dark:text-cyan-300">
        {{ $waterToday ?? 0 }} ml
    </p>
    <p class="text-sm text-gray-600 dark:text-gray-400">Goal: 2000 ml</p>

    <form method="POST" action="{{ route('water_intake.store') }}" class="mt-4 space-y-4">
        @csrf
        <input type="hidden" name="date" value="{{ now()->toDateString() }}">
        
        <div>
            <label for="amount" class="block font-medium text-gray-700 dark:text-gray-300">
                Amount (ml)
            </label>
            <input 
                type="number" 
                name="amount" 
                id="amount"
                placeholder="Enter amount" 
                min="50" 
                max="5000"
                required
                class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-cyan-500 focus:border-cyan-500 dark:bg-gray-700 dark:text-gray-200"
            >
        </div>

        <button 
            type="submit" 
            class="w-full mt-2 px-4 py-2 bg-cyan-600 text-white rounded-lg shadow hover:bg-cyan-700 transition"
        >
            ➕ Add Water
        </button>
    </form>
</div>
        </div>
    </div>

    <!-- Weight Section -->
    <div id="weight-section" class="content-section hidden p-6">
        <div class="max-w-md mx-auto">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border dark:border-gray-700 hover:shadow-xl transition">
                <h3 class="font-bold text-lg flex items-center gap-2">
                    ⚖️ Weight History
                </h3>
                <form method="POST" action="{{ route('weights.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date</label>
                        <input type="date" name="date" id="date" required
                            class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label for="weight" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Weight (kg)</label>
                        <input type="number" step="0.1" name="weight" id="weight" required
                            class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <button type="submit" 
                        class="w-full mt-2 px-4 py-2 bg-yellow-500 text-white rounded-lg shadow hover:bg-yellow-600 transition">
                        ➕ Add Weight
                    </button>
                </form>

                <!-- Weight List -->
                @if($weightHistory->count() > 0)
                    <ul class="mt-6 space-y-2 text-gray-700 dark:text-gray-300">
                        @foreach($weightHistory as $w)
                            <li class="flex justify-between border-b dark:border-gray-700 pb-1">
                                <span>{{ $w->date }}</span>
                                <span class="font-semibold">{{ $w->weight }} kg</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-6 text-gray-500 dark:text-gray-400">No weight data yet.</p>
                @endif
            </div>
        </div>
    </div>

<!-- Progress Section -->
<div id="progress-section" class="content-section hidden p-6">
    <h3 class="font-bold text-xl mb-6 flex items-center gap-2">
        📊 Progress Overview
    </h3>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- 🧍 Weight Progress -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border dark:border-gray-700 
                    transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:border-cyan-400/50">
            <h4 class="font-semibold text-lg mb-3">⚖️ Weight Trend</h4>

            @if($weightHistory->count() > 1)
                <div class="space-y-2">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        From {{ $weightHistory->first()->weight }} kg → 
                        {{ $weightHistory->last()->weight }} kg
                    </p>

                    <!-- Bar visualization -->
                    <div class="w-full bg-gray-300 dark:bg-gray-700 rounded-full h-4 overflow-hidden">
                        @php
                            $start = $weightHistory->first()->weight;
                            $end = $weightHistory->last()->weight;
                            $goal = 48; // example goal
                            $progress = max(0, min(100, (1 - ($end - $goal) / ($start - $goal)) * 100));
                        @endphp
                        <div class="h-4 bg-gradient-to-r from-green-400 to-green-600 rounded-full transition-all duration-700" 
                            style="width: {{ $progress }}%;">
                        </div>
                    </div>
                    <p class="text-sm mt-1">{{ round($progress, 1) }}% toward goal ({{ $goal }} kg)</p>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400">Not enough data yet to show progress.</p>
            @endif
        </div>

        <!-- 💧 Hydration Progress -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border dark:border-gray-700 
                    transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:border-cyan-400/50">
            <h4 class="font-semibold text-lg mb-3">💧 Hydration Progress</h4>

            @php
                $goal = 2000;
                $current = $waterToday ?? 0;
                $waterProgress = min(100, ($current / $goal) * 100);
            @endphp

            <div class="w-full bg-gray-300 dark:bg-gray-700 rounded-full h-4 overflow-hidden">
                <div class="h-4 bg-gradient-to-r from-cyan-400 to-blue-500 rounded-full transition-all duration-700"
                    style="width: {{ $waterProgress }}%;">
                </div>
            </div>

            <p class="text-sm mt-2">
                {{ $current }} ml / {{ $goal }} ml ({{ round($waterProgress, 1) }}%)
            </p>
        </div>

      <!-- 🔥 Calorie Progress -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border dark:border-gray-700 lg:col-span-2
            transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:border-orange-400/50">
    <h4 class="font-semibold text-lg mb-3">🔥 Calorie Intake</h4>
    @php
        $calorieGoal = 2000;
        $calorieProgress = min(100, ($caloriesToday / $calorieGoal) * 100);
    @endphp
    <div class="w-full bg-gray-300 dark:bg-gray-700 rounded-full h-4 overflow-hidden">
        <div class="h-4 bg-gradient-to-r from-orange-400 to-red-500 rounded-full transition-all duration-700"
            style="width: {{ $calorieProgress }}%;">
        </div>
    </div>
    <p class="text-sm mt-2">
        {{ $caloriesToday }} / {{ $calorieGoal }} kcal ({{ round($calorieProgress, 1) }}%)
    </p>
</div>

<!-- ⚖️ BMI Progress -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border dark:border-gray-700 mt-6 
            transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:border-blue-400/50">
    <h4 class="font-semibold text-lg mb-3">🧬 BMI Status</h4>

    @if($bmi)
        @php
            $bmiGoalMin = 18.5;
            $bmiGoalMax = 24.9;

            if ($bmi < $bmiGoalMin) {
                $bmiColor = 'from-blue-400 to-blue-600';
                $bmiLabel = 'Underweight';
            } elseif ($bmi <= $bmiGoalMax) {
                $bmiColor = 'from-green-400 to-green-600';
                $bmiLabel = 'Healthy';
            } elseif ($bmi <= 29.9) {
                $bmiColor = 'from-yellow-400 to-orange-500';
                $bmiLabel = 'Overweight';
            } else {
                $bmiColor = 'from-red-400 to-red-600';
                $bmiLabel = 'Obese';
            }

            $bmiMin = 15;
            $bmiMax = 35;
            $bmiProgress = min(100, max(0, (($bmi - $bmiMin) / ($bmiMax - $bmiMin)) * 100));
        @endphp

        <div class="w-full bg-gray-300 dark:bg-gray-700 rounded-full h-4 overflow-hidden">
            <div class="h-4 bg-gradient-to-r {{ $bmiColor }} rounded-full transition-all duration-700" 
                style="width: {{ $bmiProgress }}%;">
            </div>
        </div>

        <p class="text-sm mt-3">
            BMI: <span class="font-bold">{{ $bmi }}</span> ({{ $bmiLabel }})
        </p>

        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
            Ideal range: 18.5 – 24.9
        </p>
    @else
        <p class="text-gray-500 dark:text-gray-400">BMI data unavailable — update your height or weight.</p>
    @endif
</div>
</div>
</div>

    <!-- Goals Section -->
    <div id="goals-section" class="content-section hidden p-6">
        <h3 class="font-bold text-lg mb-4">📝 Set Your Goals</h3>
        <form class="space-y-4">
            <input type="number" placeholder="Target Weight (kg)" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700">
            <input type="number" placeholder="Daily Calorie Goal" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700">
            <button class="px-4 py-2 bg-green-600 text-white rounded-lg">Save Goals</button>
        </form>
    </div>

    <!-- Quick Tips Section -->
    <div id="tips-section" class="content-section hidden p-6">
        <h3 class="font-bold text-lg mb-4">⚡ Health Tips</h3>
        <ul class="list-disc pl-6 space-y-2">
            <li>Drink at least 8 cups of water daily.</li>
            <li>Don’t skip breakfast 🍳.</li>
            <li>Bitch move that phat ah of yours.</li>
        </ul>
  
  </div>
</div>


<script>
function showSection(section) {
    document.querySelectorAll('.content-section').forEach(s => s.classList.add('hidden'));
    document.getElementById(section + '-section').classList.remove('hidden');
    document.getElementById('page-title').textContent = {
        dashboard: "Dashboard",
        meals: "Meals",
        weight: "Weight History",
        progress: "Progress",
        goals: "Goals",
        tips: "Quick Tips"
    }[section];
    localStorage.setItem('activeSection', section);
}

const savedSection = localStorage.getItem('activeSection') || 'dashboard';
showSection(savedSection);

function toggleDarkMode() {
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme',
        document.documentElement.classList.contains('dark') ? 'dark' : 'light'
    );
}
if (localStorage.getItem('theme') === 'dark') {
    document.documentElement.classList.add('dark');
}
</script>



</body>
</html>
