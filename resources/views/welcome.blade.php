<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Healthify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: linear-gradient(135deg, #f97316 0%, #facc15 30%, #34d399 80%);
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: 'Instrument Sans', sans-serif;
            color: white;
            text-align: center;
            position: relative;
        }

        .food {
            position: absolute;
            top: -10vh;
            font-size: 3.5rem;
            opacity: 0.9;
            animation: fall linear forwards;
            z-index: 1;
        }

        @keyframes fall {
            0% {
                transform: translateY(-10vh);
                opacity: 1;
            }
            100% {
                transform: translateY(110vh);
                opacity: 0;
            }
        }

        .card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border-radius: 1rem;
            padding: 2rem 3rem;
            max-width: 500px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            z-index: 10;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.35);
        }

        h1 {
            font-size: 2.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        p {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        a {
            background: white;
            color: #059669;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(255, 255, 255, 0.25);
        }

        a:hover {
            background: #fef3c7;
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(255, 255, 255, 0.3);
        }

        .logo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f97316;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: rotate(10deg) scale(1.1);
        }

        .stats {
            display: flex;
            justify-content: space-around;
            margin-top: 2rem;
            gap: 1rem;
        }

        .stat {
            text-align: center;
        }

        .stat h2 {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .stat span {
            font-size: 0.9rem;
            opacity: 0.8;
        }
    </style>
</head>

<body>
    {{-- 🍎 Floating food emojis --}}
    <div class="food">🥦</div>
    <div class="food">🥕</div>
    <div class="food">🍅</div>
    <div class="food">🍎</div>
    <div class="food">🥑</div>
    <div class="food">🍊</div>

    <div class="card">
        <div class="logo">💧</div>
        <h1>Welcome to <span class="text-yellow-200">Healthify</span></h1>
        <p>Track your calories, meals, water, and progress — all in one healthy place.</p>

        @auth
            <a href="{{ url('/dashboard') }}">Go to Dashboard</a>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" style="margin-left: 1rem; background: #f97316; color: white;">Register</a>
        @endauth

        <div class="stats">
            <div class="stat">
                <h2>120+</h2>
                <span>Healthy Foods</span>
            </div>
            <div class="stat">
                <h2>98%</h2>
                <span>Goal Success</span>
            </div>
        </div>
    </div>

    <script>
        const foods = document.querySelectorAll('.food');

        function dropFood(food) {
            const left = Math.random() * 100;
            const duration = 7 + Math.random() * 4;
            const delay = Math.random() * 2;
            const size = 3 + Math.random() * 1.5;

            food.style.left = left + '%';
            food.style.fontSize = size + 'rem';
            food.style.animationDuration = duration + 's';
            food.style.animationDelay = delay + 's';

            // Restart the animation after it ends
            food.style.animation = 'none';
            void food.offsetWidth; // reflow to restart
            food.style.animation = `fall ${duration}s linear forwards`;

            // When done, drop again
            setTimeout(() => dropFood(food), (duration + delay) * 1000);
        }

        foods.forEach(food => dropFood(food));
    </script>
</body>
</html>
