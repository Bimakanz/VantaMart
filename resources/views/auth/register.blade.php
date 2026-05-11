<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join VantaMart - Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #000000;
            --primary: #a855f7;
            --text: #ffffff;
            --border: #ffffff;
            --shadow: #7e22ce;
        }

        html, body {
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
            font-family: 'Space Grotesk', sans-serif;
        }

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
            opacity: 0.3;
            transform: rotate(5deg) scale(1.3);
            pointer-events: none;
        }

        .scroll-row { display: flex; gap: 20px; white-space: nowrap; }
        .scroll-row div { display: flex; gap: 20px; }
        .bg-card {
            width: 300px;
            height: 180px;
            background-size: cover;
            background-position: center;
            border: 2px solid var(--border);
            filter: grayscale(100%);
            opacity: 0.5;
        }

        .scroll-left { animation: scrollLeft 50s linear infinite; }
        .scroll-right { animation: scrollRight 55s linear infinite; }
        @keyframes scrollLeft { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        @keyframes scrollRight { from { transform: translateX(-50%); } to { transform: translateX(0); } }

        .overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle, transparent 20%, var(--bg) 90%);
            z-index: -1;
        }

        /* Registration Badge */
        .reg-badge {
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary);
            color: #000;
            padding: 10px 30px;
            font-weight: 900;
            text-transform: uppercase;
            border: 3px solid var(--border);
            z-index: 10;
            white-space: nowrap;
            box-shadow: 8px 8px 0px #fff;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 50px 40px 40px;
            border: 4px solid var(--border);
            background: rgba(0, 0, 0, 0.85);
            box-shadow: 15px 15px 0px var(--shadow);
            position: relative;
            backdrop-filter: blur(10px);
        }

        h1 { font-size: 2.5rem; text-transform: uppercase; margin-bottom: 2rem; line-height: 0.9; }

        .form-group { margin-bottom: 1.2rem; }
        label { display: block; font-weight: 700; text-transform: uppercase; margin-bottom: 0.5rem; font-size: 0.8rem; }
        input {
            width: 100%; padding: 12px; background: #111; border: 3px solid var(--border);
            color: var(--text); font-weight: 700; outline: none;
        }
        input:focus { border-color: var(--primary); }

        button {
            width: 100%; padding: 15px; background: var(--primary); color: #000;
            border: 3px solid var(--border); font-size: 1.2rem; font-weight: 700;
            text-transform: uppercase; cursor: pointer; box-shadow: 6px 6px 0px #fff;
            margin-top: 10px;
        }
        
        .footer-link {
            display: block; text-align: center; margin-top: 20px; color: var(--text);
            text-decoration: none; font-weight: 700; text-transform: uppercase; font-size: 0.8rem;
        }
        .footer-link:hover { color: var(--primary); }

        .vanta-bg {
            position: absolute; bottom: -20px; left: -20px; font-size: 6rem;
            opacity: 0.1; font-weight: 900; pointer-events: none; z-index: -1; color: var(--primary);
        }
    </style>
</head>
<body>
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
                    @foreach($images as $img) <div class="bg-card" style="background-image: url('{{ $img }}')"></div> @endforeach
                    @foreach($images as $img) <div class="bg-card" style="background-image: url('{{ $img }}')"></div> @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="overlay"></div>
    
    <div class="login-container">
        <div class="reg-badge">NEW MEMBER ACCESS</div>
        <div class="vanta-bg">JOIN</div>
        <h1>Create<br>Account</h1>
        
        <form action="{{ route('register.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            @if($errors->any())
                <div style="color: var(--primary); font-weight: 700; margin-bottom: 1rem; font-size: 0.8rem; text-transform: uppercase;">
                    {{ $errors->first() }}
                </div>
            @endif

            <button type="submit">Register Now</button>
            <a href="{{ route('login') }}" class="footer-link">Already have an account? Login</a>
        </form>
    </div>
</body>
</html>
