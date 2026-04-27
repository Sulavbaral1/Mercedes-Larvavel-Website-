<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Mercedes Showroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            padding-top: 100px;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 18px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(10, 10, 10, 0.4);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            z-index: 1000;
            transition: 0.3s;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 3px;
            color: #c0c0c0;
        }

        .nav-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #ddd;
            font-weight: 500;
            transition: 0.3s;
            padding: 5px 0;
        }

        .nav-links a:hover {
            color: white;
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-btn {
            background: linear-gradient(135deg, #c0c0c0 0%, #a0a0a0 100%);
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            color: #000;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .profile-btn:hover {
            transform: translateY(-2px);
        }

        .logout-btn {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            margin-bottom: 40px;
        }

        h1 {
            font-size: 36px;
            color: #ffffff;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
        }

        .profile-card {
            background: rgba(20, 20, 20, 0.95);
            border: 1px solid rgba(192, 192, 192, 0.1);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 40px;
            padding-bottom: 40px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #c0c0c0 0%, #888 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: 700;
        }

        .user-info h2 {
            font-size: 28px;
            color: #ffffff;
            margin-bottom: 5px;
        }

        .user-info p {
            color: #888;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .profile-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 16px;
            color: #c0c0c0;
            font-weight: 600;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-box {
            background: rgba(10, 10, 10, 0.8);
            border: 1px solid rgba(192, 192, 192, 0.1);
            border-radius: 12px;
            padding: 20px;
        }

        .info-label {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 16px;
            color: #ffffff;
            font-weight: 600;
        }

        .action-section {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .action-btn {
            background: rgba(192, 192, 192, 0.1);
            border: 1px solid rgba(192, 192, 192, 0.2);
            color: #c0c0c0;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .action-btn:hover {
            background: rgba(192, 192, 192, 0.2);
            color: #fff;
        }

        .danger-btn {
            background: rgba(255, 107, 107, 0.15);
            border: 1px solid rgba(255, 107, 107, 0.3);
            color: #ff9999;
        }

        .danger-btn:hover {
            background: rgba(255, 107, 107, 0.25);
            color: #ffb3b3;
        }

        .badge {
            display: inline-block;
            background: rgba(76, 175, 80, 0.2);
            color: #4caf50;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 10px;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 20px;
        }

        .tab {
            background: transparent;
            border: none;
            color: #888;
            font-weight: 600;
            padding: 10px 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }

        .tab.active {
            color: #c0c0c0;
            border-bottom-color: #c0c0c0;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            .profile-card {
                padding: 20px;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <a href="/" class="logo">🚗 MERCEDES</a>
        <div class="nav-right">
            <div class="nav-links">
                <a href="/showroom">Showroom</a>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="header">
            <h1>👤 My Profile</h1>
            <p class="subtitle">View and manage your account information</p>
        </div>

        <div class="profile-card">
            <div class="profile-header">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-info">
                    <h2>{{ auth()->user()->name }}</h2>
                    <p>{{ auth()->user()->email }}</p>
                    <p>Member since {{ auth()->user()->created_at->format('M d, Y') }}</p>
                    <span class="badge">✓ Active</span>
                </div>
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <button class="tab active" onclick="switchTab('account')">Account Info</button>
                <button class="tab" onclick="switchTab('security')">Security</button>
                <button class="tab" onclick="switchTab('preferences')">Preferences</button>
            </div>

            <!-- Account Tab -->
            <div id="account" class="tab-content active">
                <div class="profile-section">
                    <div class="section-title">📋 Personal Information</div>
                    <div class="info-grid">
                        <div class="info-box">
                            <div class="info-label">Full Name</div>
                            <div class="info-value">{{ auth()->user()->name }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Email Address</div>
                            <div class="info-value">{{ auth()->user()->email }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Account Status</div>
                            <div class="info-value">
                                <span style="color: #4caf50;">✓ Active</span>
                            </div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Member Since</div>
                            <div class="info-value">{{ auth()->user()->created_at->format('M d, Y') }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Last Updated</div>
                            <div class="info-value">{{ auth()->user()->updated_at->format('M d, Y H:i') }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Account Type</div>
                            <div class="info-value">
                                @if(auth()->user()->role === 'admin')
                                    <span style="color: #ffc107;">👑 Admin</span>
                                @else
                                    <span style="color: #6496ff;">👤 User</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="profile-section">
                    <div class="section-title">⚙️ Quick Actions</div>
                    <div class="action-section">
                        <a href="{{ route('profile.edit') }}" class="action-btn">Edit Profile</a>
                        <a href="#" class="action-btn">Download Data</a>
                        <button type="button" class="action-btn danger-btn" onclick="if(confirm('Are you sure? This action cannot be undone.')) { document.getElementById('deleteForm').submit(); }">Delete Account</button>
                    </div>
                </div>
            </div>

            <!-- Security Tab -->
            <div id="security" class="tab-content">
                <div class="profile-section">
                    <div class="section-title">🔒 Security Settings</div>
                    <div class="info-grid">
                        <div class="info-box">
                            <div class="info-label">Password</div>
                            <div class="info-value">••••••••</div>
                            <a href="{{ route('password.request') }}" class="action-btn" style="display: inline-block; margin-top: 10px; font-size: 12px; padding: 6px 12px;">Change Password</a>
                        </div>
                        <div class="info-box">
                            <div class="info-label">Two-Factor Authentication</div>
                            <div class="info-value">Not Enabled</div>
                            <button class="action-btn" style="display: inline-block; margin-top: 10px; font-size: 12px; padding: 6px 12px;">Enable 2FA</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preferences Tab -->
            <div id="preferences" class="tab-content">
                <div class="profile-section">
                    <div class="section-title">⭐ Preferences</div>
                    <div class="info-box">
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" checked style="width: 20px; height: 20px; cursor: pointer;">
                            <span>Email me about new car models</span>
                        </label>
                    </div>
                    <div class="info-box" style="margin-top: 10px;">
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" checked style="width: 20px; height: 20px; cursor: pointer;">
                            <span>Receive promotional offers</span>
                        </label>
                    </div>
                    <div class="info-box" style="margin-top: 10px;">
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" style="width: 20px; height: 20px; cursor: pointer;">
                            <span>Newsletter subscription</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="deleteForm" method="POST" action="{{ route('profile.destroy') }}" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        function switchTab(tabName) {
            // Hide all tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));

            // Remove active class from all buttons
            const buttons = document.querySelectorAll('.tab');
            buttons.forEach(btn => btn.classList.remove('active'));

            // Show selected tab and mark button as active
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
