<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthify - Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #ec4899 0%, #f97316 40%, #facc15 80%);
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Instrument Sans', sans-serif;
            position: relative;
            margin: 0;
        }

        /* 🍹 Floating smoothie sparkles */
        .sparkle {
            position: absolute;
            bottom: -5vh;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.7);
            animation: floatUp linear forwards;
            opacity: 0.8;
            z-index: 1;
        }

        @keyframes floatUp {
            0% { transform: translateY(0) scale(0.8); opacity: 0.8; }
            100% { transform: translateY(-120vh) scale(1.2); opacity: 0; }
        }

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
            background: #ec4899;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #f472b6;
            transform: scale(1.05);
        }

        .login-link {
            color: white;
            opacity: 0.8;
            font-size: 0.875rem;
        }

        .login-link:hover {
            text-decoration: underline;
            opacity: 1;
        }
    </style>
</head>
<body>
    {{-- 🍹 Smoothie Sparkles Effect --}}
    <div class="card">
        <div class="logo">🍓</div>
        <h1>Join <span class="text-yellow-200">Healthify</span> Today!</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4 text-left">
            @csrf

            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full text-black"
                              type="text" name="name" :value="old('name')" required autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-200" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full text-black"
                              type="email" name="email" :value="old('email')" required />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-200" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full text-black"
                              type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-200" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full text-black"
                              type="password" name="password_confirmation" required />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-200" />
            </div>

            <div class="flex justify-center mt-6">
                <button type="submit">Create Account</button>
            </div>
        </form>

        <p class="text-sm text-white mt-4 opacity-80">
            Already have an account?
            <a href="{{ route('login') }}" class="underline text-yellow-200 hover:text-yellow-100">Log In</a>
        </p>
    </div>

    <script>
        // 🍓 Floating smoothie sparkles animation
        function createSparkle() {
            const sparkle = document.createElement('div');
            sparkle.classList.add('sparkle');
            sparkle.style.left = Math.random() * 100 + '%';
            sparkle.style.background = `hsl(${Math.random() * 50 + 330}, 90%, 70%)`; // pink-orange range
            const size = 8 + Math.random() * 10;
            sparkle.style.width = sparkle.style.height = `${size}px`;
            sparkle.style.animationDuration = 6 + Math.random() * 4 + 's';
            document.body.appendChild(sparkle);
            setTimeout(() => sparkle.remove(), 10000);
        }

        // spawn sparkles continuously
        setInterval(createSparkle, 300);
    </script>
</body>
</html>
