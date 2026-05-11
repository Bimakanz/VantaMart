<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - VantaMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #000000;
            --surface: #111111;
            --primary: #a855f7;
            --accent: #00ff41;
            --text: #ffffff;
            --border: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Space Grotesk', sans-serif; }
        body { background-color: var(--bg); color: var(--text); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 280px;
            border-right: 4px solid var(--border);
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            gap: 40px;
            background: var(--bg);
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .logo {
            font-size: 2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: -2px;
            border-bottom: 4px solid var(--primary);
            padding-bottom: 10px;
        }

        .nav-link {
            font-size: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            color: var(--text);
            padding: 10px 15px;
            border: 3px solid transparent;
            transition: all 0.1s;
        }

        .nav-link:hover, .nav-link.active {
            border: 3px solid var(--border);
            box-shadow: 5px 5px 0px var(--primary);
            transform: translate(-3px, -3px);
        }

        /* Top Header */
        .top-header {
            position: absolute;
            top: 0;
            right: 0;
            left: 280px;
            padding: 30px 60px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            z-index: 100;
        }

        .profile-pfp {
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: #000;
            border: 3px solid #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 900;
            font-size: 1.5rem;
            box-shadow: 5px 5px 0px #fff;
            cursor: pointer;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 120px 60px 60px;
            overflow-y: auto;
        }

        .header h1 { font-size: 4rem; font-weight: 700; text-transform: uppercase; line-height: 0.9; margin-bottom: 40px; }

        /* Vanta Cards (for products etc) */
        .vanta-card {
            background: var(--surface);
            border: 4px solid var(--border);
            padding: 20px;
            box-shadow: 8px 8px 0px var(--primary);
            transition: all 0.2s;
        }
        .vanta-card:hover { transform: translate(-4px, -4px); box-shadow: 12px 12px 0px var(--primary); }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: var(--text);
            color: var(--bg);
            border: 3px solid var(--border);
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 4px 4px 0px var(--primary);
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 12px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border); border: 3px solid var(--bg); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">VantaMart</div>
        <nav style="display: flex; flex-direction: column; gap: 15px;">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Catalog</a>
            <a href="{{ route('history') }}" class="nav-link {{ request()->routeIs('history') ? 'active' : '' }}">History</a>
            <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">Profile</a>
        </nav>

        <form action="{{ route('admin.logout') }}" method="POST" style="margin-top: auto;" onsubmit="openLogoutModal(event)">
            @csrf
            <button type="submit" class="nav-link" style="background: none; width: 100%; text-align: left; cursor: pointer; color: var(--primary); border-color: var(--primary) !important;">Logout</button>
        </form>
    </div>

    <div class="top-header">
        <div style="display: flex; align-items: center; gap: 15px;">
            <span style="font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">{{ auth()->user()->name }}</span>
            <div class="profile-pfp">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </div>

    <div class="main-content">
        @yield('content')
    </div>

    <!-- Custom Brutalist Logout Modal -->
    <div id="logoutModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: #111; border: 4px solid #fff; padding: 40px; max-width: 450px; width: 90%; box-shadow: 15px 15px 0px var(--primary); position: relative;">
            <h2 style="font-size: 2.5rem; text-transform: uppercase; margin-bottom: 20px; line-height: 1;">Ready to<br>Leave?</h2>
            <p style="margin-bottom: 30px; opacity: 0.8; font-weight: 700;">Your session will end and you will need to login again.</p>
            <div style="display: flex; gap: 20px;">
                <button onclick="closeLogoutModal()" class="btn" style="flex: 1; margin: 0;">Cancel</button>
                <form action="{{ route('admin.logout') }}" method="POST" style="flex: 1;">
                    @csrf
                    <button type="submit" class="btn btn-accent" style="width: 100%; margin: 0; background: var(--primary); color: #000;">Yes, Logout</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openLogoutModal(e) {
            e.preventDefault();
            document.getElementById('logoutModal').style.display = 'flex';
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').style.display = 'none';
        }

        window.onclick = function(event) {
            let modal = document.getElementById('logoutModal');
            if (event.target == modal) {
                closeLogoutModal();
            }
        }
    </script>
</body>
</html>
