<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Account Approved</title>
    <head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #1a1a2e;
            background: #f0f2f5;
            padding: 20px;
        }
        .container {
            max-width: 580px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #28a745, #1e7e34);
            padding: 40px 30px 30px;
            text-align: center;
            position: relative;
        }
        .header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #FF6B6B, #FFB74D, #4CAF50, #28a745);
        }
        .logo-wrapper {
            width: 64px;
            height: 64px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .logo-wrapper i {
            font-size: 28px;
            color: #ffffff;
        }
        .header h1 {
            color: #ffffff;
            font-size: 26px;
            font-weight: 800;
            margin: 0 0 6px;
            letter-spacing: -0.5px;
        }
        .header p {
            color: rgba(255,255,255,0.85);
            font-size: 15px;
            margin: 0;
        }
        .badge-success {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            color: #ffffff;
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
            border: 1px solid rgba(255,255,255,0.3);
        }
        .content {
            padding: 30px 30px 20px;
        }
        .greeting {
            font-size: 16px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 8px;
        }
        .greeting span {
            color: #28a745;
        }
        .sub-text {
            color: #666;
            font-size: 14px;
            margin-bottom: 24px;
        }
        .success-box {
            background: #E8F5E9;
            border-radius: 16px;
            padding: 20px 24px;
            text-align: center;
            margin-bottom: 24px;
            border: 1px solid #A5D6A7;
        }
        .success-box .icon {
            font-size: 40px;
            color: #28a745;
            margin-bottom: 8px;
        }
        .success-box h3 {
            color: #1e7e34;
            font-size: 18px;
            margin: 0 0 4px;
        }
        .success-box p {
            color: #2E7D32;
            font-size: 14px;
            margin: 0;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 24px;
        }
        .info-card {
            background: #F8FAFC;
            border-radius: 12px;
            padding: 14px 16px;
            border: 1px solid #f0f0f0;
        }
        .info-card.full {
            grid-column: 1 / -1;
        }
        .info-card .label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #999;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .info-card .value {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a2e;
        }
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .feature-list li {
            padding: 10px 14px;
            background: #F8FAFC;
            border-radius: 10px;
            font-size: 14px;
            color: #1a1a2e;
            border: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .feature-list li i {
            color: #28a745;
            font-size: 16px;
        }
        .btn-wrapper {
            text-align: center;
            padding: 8px 0 4px;
        }
        .btn-primary {
            display: inline-block;
            padding: 14px 40px;
            background: linear-gradient(135deg, #28a745, #1e7e34);
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.35);
            border: none;
            cursor: pointer;
            letter-spacing: 0.3px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.45);
        }
        .btn-primary i {
            margin-right: 8px;
        }
        .footer {
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #f0f0f0;
            background: #FAFBFC;
        }
        .footer p {
            font-size: 12px;
            color: #999;
            margin: 0;
        }
        .footer p:first-child {
            margin-bottom: 4px;
        }
        .footer .brand {
            color: #28a745;
            font-weight: 700;
        }
        @media (max-width: 480px) {
            .header {
                padding: 30px 20px 24px;
            }
            .header h1 {
                font-size: 22px;
            }
            .content {
                padding: 20px;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .feature-list {
                grid-template-columns: 1fr;
            }
            .btn-primary {
                padding: 12px 28px;
                font-size: 14px;
                display: block;
                width: 100%;
            }
            .container {
                border-radius: 12px;
            }
        }
    </style>
</head>
<body>

    <div class="container">

        <!-- Header -->
        <div class="header">
            <div class="logo-wrapper">
                <i class="fas fa-check"></i>
            </div>
            <h1>Account Approved! 🎉</h1>
            <p>Your instructor account has been approved on <strong>{{ config('app.name') }}</strong></p>
            <span class="badge-success">✅ Approved</span>
        </div>

        <!-- Content -->
        <div class="content">

            <p class="greeting">Dear <span>{{ $instructor->name }}</span>,</p>
            <p class="sub-text">We are happy to inform you that your instructor application has been approved!</p>

            <!-- Success Box -->
            <div class="success-box">
                <div class="icon">🎊</div>
                <h3>Welcome to the Instructor Community!</h3>
                <p>You can now start creating courses and teaching students.</p>
            </div>

            <!-- Info Grid -->
            <div class="info-grid">
                <div class="info-card full">
                    <div class="label">👤 Account Details</div>
                    <div class="value">{{ $instructor->name }}</div>
                    <div class="value" style="font-weight:400; color:#666; font-size:14px;">{{ $instructor->email }}</div>
                </div>
                <div class="info-card">
                    <div class="label">📅 Approved On</div>
                    <div class="value">{{ now()->format('F d, Y h:i A') }}</div>
                </div>
                <div class="info-card">
                    <div class="label">📊 Status</div>
                    <div class="value" style="color:#28a745;">✅ Active</div>
                </div>
            </div>

            <!-- Features -->
            <p style="font-size:14px; font-weight:600; margin-bottom:10px;">✨ What you can do now:</p>
            <ul class="feature-list">
                <li><i class="fas fa-plus-circle"></i> Create Courses</li>
                <li><i class="fas fa-users"></i> Manage Students</li>
                <li><i class="fas fa-chart-line"></i> Track Earnings</li>
                <li><i class="fas fa-tachometer-alt"></i> Instructor Dashboard</li>
            </ul>

            <!-- Button -->
            <div class="btn-wrapper">
                <a href="{{ route('login') }}" class="btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Login to Dashboard
                </a>
            </div>

        </div>

        <!-- Footer -->
        <div class="footer">
            <p>We look forward to having you as a part of our instructor community!</p>
            <p>This is an automated notification from <span class="brand">{{ config('app.name') }}</span>. &copy; {{ date('Y') }}</p>
        </div>

    </div>

</body>
</html>