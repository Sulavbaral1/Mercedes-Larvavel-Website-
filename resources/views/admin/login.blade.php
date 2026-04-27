<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Mercedes Showroom</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: rgba(20, 20, 20, 0.95);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(192, 192, 192, 0.1);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo {
            font-size: 32px;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 24px;
            color: #ffffff;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .subtitle {
            font-size: 13px;
            color: #888;
            margin-top: 5px;
        }

        .system-info {
            background: rgba(255, 255, 255, 0.05);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 12px;
            color: #aaa;
            border-left: 3px solid #c0c0c0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #c0c0c0;
            font-weight: 500;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(10, 10, 10, 0.8);
            color: white;
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: rgba(192, 192, 192, 0.5);
            background: rgba(10, 10, 10, 1);
            box-shadow: 0 0 10px rgba(192, 192, 192, 0.1);
        }

        .error-message {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .errors {
            background: rgba(255, 107, 107, 0.1);
            border: 1px solid rgba(255, 107, 107, 0.3);
            color: #ff6b6b;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .errors ul {
            list-style: none;
            margin: 0;
        }

        .errors li {
            margin: 5px 0;
        }

        .errors li:first-child {
            margin-top: 0;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #c0c0c0 0%, #a0a0a0 100%);
            border: none;
            border-radius: 25px;
            color: #000;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(192, 192, 192, 0.2);
            background: linear-gradient(135deg, #d0d0d0 0%, #b0b0b0 100%);
        }

        button:active {
            transform: translateY(0);
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }

        .back-link {
            color: #888;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #c0c0c0;
        }

        .admin-badge {
            display: inline-block;
            background: rgba(192, 192, 192, 0.2);
            border: 1px solid rgba(192, 192, 192, 0.4);
            color: #c0c0c0;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 8px;
        }

        .success-message {
            background: rgba(76, 175, 80, 0.1);
            border: 1px solid rgba(76, 175, 80, 0.3);
            color: #4caf50;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #c0c0c0;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="header">
            <div class="logo">🔐</div>
            <h1>Admin Portal</h1>
            <p class="subtitle">Mercedes Showroom Management System</p>
            <div class="admin-badge">ADMIN ACCESS ONLY</div>
        </div>

        <div class="system-info">
            ℹ️ This is a restricted area. Only authorized administrators can access this panel.
        </div>

        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="success-message">
                ✓ {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf

            <div class="form-group">
                <label for="email">Admin Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="Enter admin email"
                    autofocus
                >
                @error('email')
                    <div class="error-message">
                        <span>✗</span> {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="Enter your password"
                >
                @error('password')
                    <div class="error-message">
                        <span>✗</span> {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin: 0;">Remember me</label>
            </div>

            <button type="submit">Sign In to Admin Panel</button>
        </form>

        <div class="footer">
            <a href="/" class="back-link">← Back to Showroom</a>
        </div>
    </div>
</body>
</html>
