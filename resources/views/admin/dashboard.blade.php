<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Mercedes Showroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            color: white;
            padding: 20px;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(20, 20, 20, 0.95);
            padding: 15px 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid rgba(192, 192, 192, 0.1);
        }

        .navbar-brand {
            font-size: 20px;
            font-weight: 600;
            color: #c0c0c0;
        }

        .navbar-menu {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .navbar-menu a {
            color: #aaa;
            text-decoration: none;
            font-size: 13px;
            transition: color 0.3s;
        }

        .navbar-menu a:hover {
            color: #c0c0c0;
        }

        .logout-btn {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            color: white !important;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
        }

        .header {
            margin-bottom: 30px;
        }

        h1 {
            font-size: 32px;
            color: #ffffff;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(20, 20, 20, 0.95);
            padding: 25px;
            border-radius: 15px;
            border: 1px solid rgba(192, 192, 192, 0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: rgba(192, 192, 192, 0.3);
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #c0c0c0;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #888;
            font-size: 13px;
        }

        .main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: rgba(20, 20, 20, 0.95);
            padding: 25px;
            border-radius: 15px;
            border: 1px solid rgba(192, 192, 192, 0.1);
        }

        .card h3 {
            color: #ffffff;
            margin-bottom: 20px;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            text-align: left;
            font-size: 13px;
        }

        th {
            color: #c0c0c0;
            font-weight: 600;
        }

        td {
            color: #aaa;
        }

        tr:hover {
            background: rgba(192, 192, 192, 0.05);
        }

        .chart-container {
            position: relative;
            height: 300px;
            margin-bottom: 20px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-active {
            background: rgba(76, 175, 80, 0.2);
            color: #4caf50;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }

        .status-inactive {
            background: rgba(244, 67, 54, 0.2);
            color: #f44336;
        }

        .admin-badge {
            display: inline-block;
            background: rgba(63, 81, 181, 0.2);
            color: #3f51b5;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: 600;
        }

        .success-message {
            background: rgba(76, 175, 80, 0.1);
            border-left: 4px solid #4caf50;
            color: #4caf50;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            color: #666;
        }

        @media (max-width: 1024px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <div class="navbar-brand">🚗 Mercedes Admin Panel</div>
        <div class="navbar-menu">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="/admin/cars">Manage Cars</a>
            <a href="{{ route('admin.messages') }}">Messages</a>
            <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn" style="border: none; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%); color: white; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600; cursor: pointer;">Logout</button>
            </form>
        </div>
    </div>

    <div class="header">
        <h1>📊 Dashboard</h1>
        <p class="subtitle">System Analytics & Overview</p>
    </div>

    @if (session('success'))
        <div class="success-message">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🚗</div>
            <div class="stat-value">{{ $totalCars }}</div>
            <div class="stat-label">Total Cars in Inventory</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">Total Users Registered</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">💬</div>
            <div class="stat-value">{{ $totalMessages }}</div>
            <div class="stat-label">Contact Messages</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🔐</div>
            <div class="stat-value">{{ $adminUsers }}</div>
            <div class="stat-label">Admin Users</div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="main-grid">
        <!-- Recent Messages -->
        <div class="card">
            <h3>💬 Recent Messages</h3>
            @if ($recentMessages->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentMessages as $message)
                            <tr>
                                <td>{{ $message->name }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ $message->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">No messages yet</div>
            @endif
        </div>

        <!-- System Status -->
        <div class="card">
            <h3>⚙️ System Status</h3>
            <table style="margin-bottom: 20px;">
                <tr>
                    <td>Database</td>
                    <td><span class="status-badge status-active">✓ Online</span></td>
                </tr>
                <tr>
                    <td>API Server</td>
                    <td><span class="status-badge status-active">✓ Active</span></td>
                </tr>
                <tr>
                    <td>Storage</td>
                    <td><span class="status-badge status-active">✓ Healthy</span></td>
                </tr>
            </table>

            <h3 style="margin-top: 25px;">📈 Quick Stats</h3>
            <table>
                <tr>
                    <td>Your Role</td>
                    <td><span class="admin-badge">ADMIN</span></td>
                </tr>
                <tr>
                    <td>Session</td>
                    <td><span class="status-badge status-active">Active</span></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Charts and Additional Info -->
    <div class="card">
        <h3>📊 Overview Chart</h3>
        <div class="chart-container">
            <canvas id="overviewChart"></canvas>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="card" style="margin-top: 20px;">
        <h3>👥 Recent Users</h3>
        @if ($users->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->role === 'admin')
                                    <span class="admin-badge">ADMIN</span>
                                @else
                                    <span class="status-badge status-active">User</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">No users registered yet</div>
        @endif
    </div>

    <script>
        // Overview Chart
        const ctx = document.getElementById('overviewChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Cars', 'Users', 'Messages', 'Admins'],
                datasets: [{
                    label: 'System Statistics',
                    data: [{{ $totalCars }}, {{ $totalUsers }}, {{ $totalMessages }}, {{ $adminUsers }}],
                    backgroundColor: [
                        'rgba(192, 192, 192, 0.8)',
                        'rgba(100, 150, 255, 0.8)',
                        'rgba(76, 175, 80, 0.8)',
                        'rgba(255, 193, 7, 0.8)'
                    ],
                    borderColor: [
                        '#c0c0c0',
                        '#6496ff',
                        '#4caf50',
                        '#ffc107'
                    ],
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            color: '#aaa',
                            font: { size: 12 }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#666' },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    },
                    x: {
                        ticks: { color: '#666' },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    }
                }
            }
        });
    </script>
</body>
</html>
