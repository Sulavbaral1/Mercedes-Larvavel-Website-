<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages - Admin Panel</title>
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

        .navbar-menu a.active {
            color: #c0c0c0;
            font-weight: 600;
            border-bottom: 2px solid #c0c0c0;
            padding-bottom: 2px;
        }

        .logout-btn {
            border: none;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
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

        .stats-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(20, 20, 20, 0.95);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(192, 192, 192, 0.1);
            text-align: center;
        }

        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #c0c0c0;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #888;
            font-size: 13px;
        }

        .main-container {
            background: rgba(20, 20, 20, 0.95);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(192, 192, 192, 0.1);
        }

        .messages-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .messages-header h2 {
            font-size: 22px;
            color: #ffffff;
        }

        .filter-box {
            display: flex;
            gap: 10px;
        }

        .filter-btn {
            background: rgba(192, 192, 192, 0.1);
            border: 1px solid rgba(192, 192, 192, 0.3);
            color: #aaa;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .filter-btn:hover {
            background: rgba(192, 192, 192, 0.2);
            color: #fff;
        }

        .messages-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .message-card {
            background: rgba(10, 10, 10, 0.8);
            border: 1px solid rgba(192, 192, 192, 0.1);
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .message-card:hover {
            border-color: rgba(192, 192, 192, 0.3);
            box-shadow: 0 5px 20px rgba(192, 192, 192, 0.1);
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .message-sender {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sender-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #c0c0c0 0%, #888 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #000;
        }

        .sender-info h3 {
            font-size: 14px;
            color: #ffffff;
            margin-bottom: 3px;
        }

        .sender-info p {
            font-size: 12px;
            color: #888;
        }

        .message-date {
            font-size: 12px;
            color: #666;
        }

        .message-subject {
            font-size: 15px;
            color: #c0c0c0;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .message-body {
            font-size: 14px;
            color: #aaa;
            line-height: 1.6;
            margin-bottom: 15px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.02);
            border-left: 3px solid #c0c0c0;
            border-radius: 4px;
        }

        .message-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .message-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            background: rgba(192, 192, 192, 0.1);
            border: 1px solid rgba(192, 192, 192, 0.2);
            color: #aaa;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 11px;
            transition: all 0.3s;
        }

        .action-btn:hover {
            background: rgba(192, 192, 192, 0.2);
            color: #fff;
        }

        .reply-btn {
            background: rgba(100, 150, 255, 0.2);
            border: 1px solid rgba(100, 150, 255, 0.3);
            color: #6496ff;
        }

        .reply-btn:hover {
            background: rgba(100, 150, 255, 0.3);
            color: #8bb3ff;
        }

        .delete-btn {
            background: rgba(255, 107, 107, 0.15);
            border: 1px solid rgba(255, 107, 107, 0.3);
            color: #ff9999;
        }

        .delete-btn:hover {
            background: rgba(255, 107, 107, 0.25);
            color: #ffb3b3;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-icon {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 14px;
            margin-top: 10px;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-new {
            background: rgba(76, 175, 80, 0.2);
            color: #4caf50;
        }

        .badge-read {
            background: rgba(100, 150, 255, 0.2);
            color: #6496ff;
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

        @media (max-width: 768px) {
            .message-header {
                flex-direction: column;
            }

            .messages-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filter-box {
                width: 100%;
                margin-top: 15px;
            }

            .message-card {
                padding: 15px;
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
            <a href="{{ route('admin.messages') }}" class="active">Messages</a>
            <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="header">
        <h1>💬 Messages</h1>
        <p class="subtitle">Manage and view user contact messages</p>
    </div>

    <!-- Stats -->
    <div class="stats-box">
        <div class="stat-card">
            <div class="stat-number">{{ $messages->count() }}</div>
            <div class="stat-label">Total Messages</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $messages->where('created_at', '>=', now()->subDays(7))->count() }}</div>
            <div class="stat-label">This Week</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $messages->where('created_at', '>=', now()->subDay())->count() }}</div>
            <div class="stat-label">Today</div>
        </div>
    </div>

    @if (session('success'))
        <div class="success-message">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- Main Content -->
    <div class="main-container">
        <div class="messages-header">
            <h2>📨 All Messages</h2>
            <div class="filter-box">
                <button class="filter-btn">All</button>
                <button class="filter-btn">This Week</button>
                <button class="filter-btn">Today</button>
            </div>
        </div>

        @if ($messages->count() > 0)
            <div class="messages-list">
                @foreach ($messages as $msg)
                    <div class="message-card">
                        <div class="message-header">
                            <div class="message-sender">
                                <div class="sender-avatar">
                                    {{ strtoupper(substr($msg->name, 0, 1)) }}
                                </div>
                                <div class="sender-info">
                                    <h3>{{ $msg->name }}</h3>
                                    <p>{{ $msg->email }}</p>
                                </div>
                            </div>
                            <div class="message-date">
                                {{ $msg->created_at->format('M d, Y • H:i') }}
                            </div>
                        </div>

                        @if ($msg->subject)
                            <div class="message-subject">
                                Subject: {{ $msg->subject }}
                            </div>
                        @endif

                        <div class="message-body">
                            {{ $msg->message }}
                        </div>

                        <div class="message-footer">
                            <div>
                                <span class="badge badge-new">New Message</span>
                            </div>
                            <div class="message-actions">
                                <button class="action-btn reply-btn" onclick="copyEmail('{{ $msg->email }}')">
                                    📧 Reply
                                </button>
                                <button class="action-btn delete-btn" onclick="if(confirm('Delete this message?')) { this.closest('.message-card').style.opacity='0.5'; }">
                                    🗑️ Delete
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p>No messages yet</p>
                <p style="color: #555; font-size: 12px;">Messages from users will appear here</p>
            </div>
        @endif
    </div>

    <script>
        function copyEmail(email) {
            navigator.clipboard.writeText(email).then(() => {
                alert('Email copied: ' + email + '\n\nYou can now compose a reply.');
            });
        }
    </script>
</body>
</html>
