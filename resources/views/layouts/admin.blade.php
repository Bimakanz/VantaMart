<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - VantaAdmin</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #000000;
            --surface: #111111;
            --primary: #a855f7;
            --text: #ffffff;
            --border: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Space Grotesk', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            border-right: 4px solid var(--border);
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            gap: 40px;
            background: var(--bg);
        }

        .logo {
            font-size: 2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: -2px;
            border-bottom: 4px solid var(--primary);
            padding-bottom: 10px;
            margin-bottom: 20px;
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

        .logout-btn {
            margin-top: auto;
            color: var(--primary);
            border-color: var(--primary) !important;
            box-shadow: 5px 5px 0px var(--text) !important;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 60px;
            overflow-y: auto;
        }

        .header {
            margin-bottom: 60px;
        }

        .header h1 {
            font-size: 4rem;
            font-weight: 700;
            text-transform: uppercase;
            line-height: 0.9;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .stat-card {
            background: var(--surface);
            border: 4px solid var(--border);
            padding: 30px;
            box-shadow: 10px 10px 0px var(--primary);
        }

        .stat-card h3 {
            font-size: 1rem;
            text-transform: uppercase;
            margin-bottom: 10px;
            opacity: 0.7;
        }

        .stat-card .value {
            font-size: 3rem;
            font-weight: 700;
        }

        /* Tables & Lists */
        .vanta-card {
            background: var(--surface);
            border: 4px solid var(--border);
            padding: 40px;
            box-shadow: 10px 10px 0px var(--primary);
            margin-bottom: 40px;
        }

        .vanta-card h2 {
            font-size: 2rem;
            text-transform: uppercase;
            margin-bottom: 30px;
            border-bottom: 4px solid var(--border);
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            text-transform: uppercase;
            padding: 15px;
            border-bottom: 4px solid var(--border);
            font-size: 1.1rem;
        }

        td {
            padding: 20px 15px;
            border-bottom: 1px solid #333;
        }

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
            transition: all 0.1s;
            margin-right: 10px;
        }

        .btn:active {
            box-shadow: 0px 0px 0px var(--primary);
            transform: translate(4px, 4px);
        }

        .btn-primary {
            background: var(--primary);
            box-shadow: 4px 4px 0px var(--text);
        }

        .status-badge {
            padding: 5px 10px;
            border: 2px solid var(--border);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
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
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.products') }}" class="nav-link {{ request()->routeIs('admin.products') ? 'active' : '' }}">Products</a>
            <a href="{{ route('admin.orders') }}" class="nav-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}">Orders</a>
        </nav>

        <form action="{{ route('admin.logout') }}" method="POST" style="margin-top: auto;" onsubmit="openLogoutModal(event)">
            @csrf
            <button type="submit" class="nav-link logout-btn" style="background: none; width: 100%; text-align: left; cursor: pointer;">Logout</button>
        </form>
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
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin: 0; background: var(--primary);">Yes, Logout</button>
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

        // Close modal when clicking outside
        window.onclick = function(event) {
            let modal = document.getElementById('logoutModal');
            if (event.target == modal) {
                closeLogoutModal();
            }
        }
    </script>
    <script>
        // Smart Polling System - 100% Reliable without WebSocket connectivity issues
        let lastUpdate = "{{ \App\Models\Transaction::max('updated_at') }}";

        setInterval(() => {
            fetch('/api/admin/last-update')
                .then(response => response.text())
                .then(newUpdate => {
                    // Jika ada pembaruan transaksi (baru/diupdate) dan berbeda dengan data awal kita
                    if (newUpdate && newUpdate !== lastUpdate) {
                        console.log('New data detected! Refreshing...');
                        // Hanya refresh jika kita sedang berada di halaman yang berhubungan dengan orders
                        if(window.location.pathname.includes('/admin/orders') || window.location.pathname === '/admin/dashboard') {
                            window.location.reload();
                        } else {
                            // Update referensi waktu meskipun kita di halaman lain agar tidak refresh terus menerus saat kembali
                            lastUpdate = newUpdate; 
                        }
                    }
                })
                .catch(err => console.error("Polling error:", err));
        }, 3000); // Check every 3 seconds
    </script>
</body>
</html>
