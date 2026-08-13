<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Maintenance</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #6C3EF4, #4A1FB8);
        }
        .maintenance-box {
            text-align: center;
            padding: 50px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.15);
            max-width: 500px;
            color: #fff;
        }
        .maintenance-box .icon {
            font-size: 72px;
            margin-bottom: 20px;
        }
        .maintenance-box h1 {
            font-size: 32px;
            margin-bottom: 12px;
        }
        .maintenance-box p {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.7;
        }
        .maintenance-box .status {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 50px;
            font-size: 14px;
        }
        .maintenance-box .status-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            background: #4CAF50;
            border-radius: 50%;
            margin-right: 8px;
            animation: blink 1.5s infinite;
        }
        @keyframes blink {
            50% { opacity: 0.3; }
        }
        .maintenance-box .admin-link {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #fff;
            color: #6C3EF4;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
        }
        .maintenance-box .admin-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .maintenance-box .home-link {
            display: inline-block;
            margin-top: 10px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .maintenance-box .home-link:hover {
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="maintenance-box">
        <div class="icon">🔧</div>
        <h1>Under Maintenance</h1>
        <p>We are currently performing scheduled maintenance to improve your learning experience.</p>
        <p style="font-size:14px; opacity:0.7; margin-top:8px;">Please check back soon!</p>
        <div class="status">
            <span class="status-dot"></span> Maintenance in progress
        </div>
        <br>
        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="admin-link">
                <i class="fas fa-arrow-left"></i> Go to Admin Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="admin-link">
                <i class="fas fa-user-shield"></i> Admin Login
            </a>
        @endif
        <br>    
        <a href="{{ route('home') }}" class="home-link">
            <i class="fas fa-home"></i> Refresh to check status
        </a>
    </div>
</body>
</html>