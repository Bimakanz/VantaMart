<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Login - VantaMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #000000;
            --primary: #a855f7;
            --text: #ffffff;
            --border: #ffffff;
            --shadow: #7e22ce;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Space Grotesk', sans-serif;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            position: relative;
        }

        /* Animated Background */
        .bg-scroller {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: -2;
            display: flex;
            flex-direction: column;
            gap: 20px;
            opacity: 0.4;
            transform: rotate(-5deg) scale(1.3);
            pointer-events: none;
        }

        .scroll-row {
            display: flex;
            gap: 20px;
            white-space: nowrap;
        }

        .scroll-row div {
            display: flex;
            gap: 20px;
        }

        .bg-card {
            width: 300px;
            height: 180px;
            background-size: cover;
            background-position: center;
            border: 2px solid var(--border);
            filter: grayscale(100%) contrast(1.2) brightness(0.6);
            transition: all 0.5s;
        }

        .bg-card:hover {
            filter: grayscale(0%) contrast(1) brightness(0.8);
            border-color: var(--primary);
        }

        .scroll-left {
            animation: scrollLeft 40s linear infinite;
        }

        .scroll-right {
            animation: scrollRight 45s linear infinite;
        }

        @keyframes scrollLeft {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        @keyframes scrollRight {
            from {
                transform: translateX(-50%);
            }

            to {
                transform: translateX(0);
            }
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, transparent 20%, var(--bg) 80%);
            z-index: -1;
        }

        /* Login Container */
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border: 4px solid var(--border);
            background: rgba(0, 0, 0, 0.9);
            box-shadow: 12px 12px 0px var(--shadow);
            position: relative;
            backdrop-filter: blur(5px);
        }

        h1 {
            font-size: 3rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 2rem;
            line-height: 0.9;
            letter-spacing: -2px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        input {
            width: 100%;
            padding: 12px;
            background: #1a1a1a;
            border: 3px solid var(--border);
            color: var(--text);
            font-size: 1rem;
            font-weight: 700;
            outline: none;
        }

        input:focus {
            background: #2a2a2a;
            border-color: var(--primary);
        }

        button {
            width: 100%;
            padding: 15px;
            background: var(--primary);
            color: #000;
            border: 3px solid var(--border);
            font-size: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 6px 6px 0px var(--text);
            transition: all 0.1s;
        }

        button:active {
            box-shadow: 0px 0px 0px var(--text);
            transform: translate(6px, 6px);
        }

        .error-msg {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 1rem;
            text-transform: uppercase;
            font-size: 0.8rem;
            text-align: center;
        }

        .footer-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--text);
            text-decoration: none;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .footer-link:hover {
            color: var(--primary);
        }

        .vanta-bg {
            position: absolute;
            top: -30px;
            right: -30px;
            font-size: 8rem;
            opacity: 0.1;
            font-weight: 900;
            pointer-events: none;
            z-index: 1;
            color: var(--primary);
        }
    </style>
</head>

<body>
    <!-- Animated Background -->
    <div class="bg-scroller">
        @php
            $images = [
                'https://i.pinimg.com/736x/b3/4a/d4/b34ad4fd5bcbced41d7f340c539cd4d7.jpg',
                'https://i.pinimg.com/736x/36/bc/97/36bc9749dbd62a2aae7c766ff3f3b893.jpg',
                'https://i.pinimg.com/736x/da/68/6d/da686def018aa9dc373e39b40ac0d601.jpg',
                'https://i.pinimg.com/736x/cd/4a/7a/cd4a7a685ae90b1440a21905d8380599.jpg',
                'https://i.pinimg.com/736x/cf/6c/2e/cf6c2e8361a72541dd0f41eb7323125b.jpg'
            ];
        @endphp

        @foreach(range(1, 6) as $row)
            <div class="scroll-row {{ $row % 2 == 0 ? 'scroll-right' : 'scroll-left' }}">
                <div>
                    @foreach($images as $img)
                        <div class="bg-card" style="background-image: url('{{ $img }}')"></div>
                    @endforeach
                    @foreach($images as $img)
                        <div class="bg-card" style="background-image: url('{{ $img }}')"></div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="overlay"></div>

    @if(session('registered'))
        <div id="noComingBack"
            style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #000; z-index: 10000; display: flex; justify-content: center; align-items: center; animation: fadeOutLayer 3s forwards;">
            <h1
                style="font-size: 5rem; font-weight: 900; text-transform: uppercase; letter-spacing: -3px; color: #fff; text-align: center;">
                There's no<br>coming back</h1>
        </div>
        <style>
            @keyframes fadeOutLayer {
                0% {
                    opacity: 1;
                    visibility: visible;
                }

                70% {
                    opacity: 1;
                }

                100% {
                    opacity: 0;
                    visibility: hidden;
                }
            }
        </style>
    @endif

    <div class="login-container">
        <div class="vanta-bg">VANTA</div>
        <h1>{{ request()->is('admin*') ? 'Seller' : 'Buyer' }}<br>Access</h1>

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>

            @if($errors->any())
                <div class="error-msg">
                    {{ $errors->first() }}
                </div>
            @endif

            <button type="submit">Enter Vantamart</button>
            
            @if(!request()->is('admin/*'))
                <a href="{{ route('register') }}" class="footer-link">Don't have an account? Sign Up</a>
            @endif
        </form>
    </div>
</body>

</html>