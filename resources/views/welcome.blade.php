<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VantaMart - The Darkside</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #000000;
            --primary: #a855f7;
            --text: #ffffff;
            --border: #ffffff;
        }

        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Background Scroller */
        .bg-scroller {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: -2;
            display: flex;
            flex-direction: column;
            gap: 20px;
            opacity: 0.2;
            transform: rotate(-5deg) scale(1.3);
            pointer-events: none;
        }
        .scroll-row { display: flex; gap: 20px; white-space: nowrap; }
        .scroll-row div { display: flex; gap: 20px; }
        .bg-card {
            width: 300px; height: 180px;
            background-size: cover; background-position: center;
            border: 2px solid var(--border);
            filter: grayscale(100%) brightness(0.5);
        }
        .scroll-left { animation: scrollLeft 60s linear infinite; }
        .scroll-right { animation: scrollRight 65s linear infinite; }
        @keyframes scrollLeft { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        @keyframes scrollRight { from { transform: translateX(-50%); } to { transform: translateX(0); } }

        .overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle, transparent 10%, var(--bg) 90%);
            z-index: -1;
        }

        /* Intro Sequence */
        .content-wrapper {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .intro-text {
            font-size: 3rem;
            font-weight: 700;
            text-transform: uppercase;
            opacity: 0;
            display: none;
            max-width: 800px;
            line-height: 1.1;
        }

        .fade-in-out {
            animation: fadeInOut 4s forwards;
        }

        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateY(20px); }
            20% { opacity: 1; transform: translateY(0); }
            80% { opacity: 1; transform: translateY(0); }
            100% { opacity: 0; transform: translateY(-20px); }
        }

        /* Buttons Step */
        .action-step {
            display: none;
            opacity: 0;
            transition: opacity 1s;
        }

        .btn-container {
            display: flex;
            gap: 40px;
            margin-top: 40px;
        }

        .vanta-btn {
            padding: 20px 50px;
            font-size: 1.5rem;
            font-weight: 900;
            text-transform: uppercase;
            border: 4px solid #fff;
            background: transparent;
            color: #fff;
            cursor: pointer;
            box-shadow: 10px 10px 0px var(--primary);
            transition: all 0.1s;
            text-decoration: none;
        }

        .vanta-btn:hover {
            transform: translate(-5px, -5px);
            box-shadow: 15px 15px 0px var(--primary);
            background: #fff;
            color: #000;
        }

        /* Dark Transition Overlay */
        #transitionOverlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: #000;
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.8s;
        }

        #transitionText {
            font-size: 5rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -3px;
        }

        .stat-text {
            font-size: 1.8rem;
            line-height: 1.4;
            color: #ccc;
        }
    </style>
</head>
<body>
    <!-- Background -->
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

    <!-- Transition Layer -->
    <div id="transitionOverlay">
        <h1 id="transitionText"></h1>
    </div>

    <!-- Main Intro Content -->
    <div class="content-wrapper">
        <div id="step1" class="intro-text">Welcome to the darkside of internet.</div>
        
        <div id="step2" class="intro-text stat-text">
            It is estimated that over 50 million people globally are trapped in "Modern Slavery." <br>
            <span style="color: var(--primary)">Online markets facilitate this by acting as recruitment hubs for human trafficking.</span>
        </div>

        <div id="step3" class="intro-text stat-text">
            The "Transplant Tourism": Wealthy patients often travel to unregulated clinics in parts of Asia, Eastern Europe, or Africa... <br>
            <span style="color: var(--primary)">To receive these organs in clandestine surgeries.</span>
        </div>

        <div id="step4" class="action-step">
            <h1 style="font-size: 4rem; text-transform: uppercase;">Who are you?</h1>
            <div class="btn-container">
                <a href="{{ route('admin.login') }}" class="vanta-btn">Seller</a>
                <a href="javascript:void(0)" onclick="handleBuyerClick()" class="vanta-btn" style="box-shadow: 10px 10px 0px #fff;">Buyer</a>
            </div>
        </div>
    </div>

    <script>
        const steps = [
            { id: 'step1', duration: 4000 },
            { id: 'step2', duration: 6000 },
            { id: 'step3', duration: 6000 },
        ];

        async function runIntro() {
            for (let step of steps) {
                const el = document.getElementById(step.id);
                el.style.display = 'block';
                el.classList.add('fade-in-out');
                await new Promise(r => setTimeout(r, step.duration));
                el.style.display = 'none';
            }

            // Show final action step
            const actionStep = document.getElementById('step4');
            actionStep.style.display = 'block';
            setTimeout(() => { actionStep.style.opacity = '1'; }, 100);
        }

        function handleBuyerClick() {
            const overlay = document.getElementById('transitionOverlay');
            const text = document.getElementById('transitionText');
            
            overlay.style.display = 'flex';
            setTimeout(() => {
                overlay.style.opacity = '1';
                text.innerText = 'Thank you';
                
                setTimeout(() => {
                    window.location.href = "{{ route('register') }}";
                }, 2000);
            }, 50);
        }

        window.onload = runIntro;
    </script>
</body>
</html>
