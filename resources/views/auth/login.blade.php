{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthify - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #22d3ee 0%, #38bdf8 40%, #a5f3fc 90%);
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Instrument Sans', sans-serif;
            position: relative;
            margin: 0;
        }

        /* 🌊 Soft animated waves at the bottom */
        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            height: 150px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 100%;
            animation: waveMove 8s linear infinite;
            z-index: 1;
        }

        .wave:nth-child(2) {
            animation-delay: -4s;
            opacity: 0.3;
        }

        @keyframes waveMove {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* 🫧 Floating bubbles */
        .bubble {
            position: absolute;
            bottom: -5vh;
            width: 25px;
            height: 25px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            animation: floatUp linear forwards;
        }

        @keyframes floatUp {
            0% { transform: translateY(0) scale(1); opacity: 1; }
            100% { transform: translateY(-110vh) scale(1.2); opacity: 0; }
        }

        /* 💧 Card styling */
        .card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border-radius: 1rem;
            padding: 2rem 2.5rem;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            text-align: center;
            z-index: 10;
        }

        .logo {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }

        h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
        }

        label {
            color: white;
            font-weight: 500;
        }

        input {
            border-radius: 0.5rem;
            padding: 0.75rem;
        }

        button {
            background: #0284c7;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #0ea5e9;
            transform: scale(1.05);
        }

        .forgot {
            color: white;
            opacity: 0.8;
            font-size: 0.875rem;
        }

        .forgot:hover {
            text-decoration: underline;
            opacity: 1;
        }
    </style>
</head>
<body>
    {{-- 🌊 Waves --}}
    <div class="wave"></div>
    <div class="wave"></div>

    {{-- 🫧 Random bubbles --}}
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>

    <div class="card">
        <div class="logo">💧</div>
        <h1>Welcome Back to <span class="text-sky-200">Healthify</span></h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-4 text-left">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full text-black"
                              type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-200" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full text-black"
                              type="password" name="password" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-200" />
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center text-white text-sm">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-sky-500 focus:ring-sky-400" name="remember">
                    <span class="ms-2">Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="forgot" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <div class="flex justify-center mt-6">
                <button type="submit">Log In</button>
            </div>
        </form>

        <p class="text-sm text-white mt-4 opacity-80">
            Don’t have an account? <a href="{{ route('register') }}" class="underline text-sky-200 hover:text-sky-100">Register</a>
        </p>
    </div>

    <script>
        // Randomized floating bubble animation
        const bubbles = document.querySelectorAll('.bubble');
        function floatBubble(bubble) {
            const left = Math.random() * 100;
            const size = 15 + Math.random() * 25;
            const duration = 6 + Math.random() * 4;
            const delay = Math.random() * 2;

            bubble.style.left = left + '%';
            bubble.style.width = size + 'px';
            bubble.style.height = size + 'px';
            bubble.style.animationDuration = duration + 's';
            bubble.style.animationDelay = delay + 's';
            bubble.style.animation = 'none';
            void bubble.offsetWidth;
            bubble.style.animation = `floatUp ${duration}s linear forwards`;
            setTimeout(() => floatBubble(bubble), (duration + delay) * 1000);
        }
        bubbles.forEach(bubble => floatBubble(bubble));
    </script>
</body>
</html>
