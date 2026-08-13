<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Instructor Registration</title>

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
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #6C3EF4, #4A1FB8);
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
            background: linear-gradient(90deg, #FF6B6B, #FFB74D, #4CAF50, #6C3EF4);
        }

        .logo-wrapper {
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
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
            color: rgba(255, 255, 255, 0.85);
            font-size: 15px;
            margin: 0;
        }

        .badge-pending {
            display: inline-block;
            background: rgba(255, 193, 7, 0.2);
            color: #FFC107;
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        /* Content */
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
            color: #6C3EF4;
        }

        .sub-text {
            color: #666;
            font-size: 14px;
            margin-bottom: 24px;
        }

        /* Info Cards */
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
            word-break: break-word;
        }

        .info-card .value .email {
            font-weight: 400;
            color: #6C3EF4;
        }

        /* Button */
        .btn-wrapper {
            text-align: center;
            padding: 8px 0 4px;
        }

        .btn-primary {
            display: inline-block;
            padding: 14px 40px;
            background: linear-gradient(135deg, #6C3EF4, #4A1FB8);
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(108, 62, 244, 0.35);
            border: none;
            cursor: pointer;
            letter-spacing: 0.3px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 62, 244, 0.45);
        }

        .btn-primary i {
            margin-right: 8px;
        }

        /* Footer Note */
        .footer-note {
            background: #FFF8E1;
            border-radius: 12px;
            padding: 14px 18px;
            margin-top: 20px;
            border-left: 4px solid #FFC107;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .footer-note i {
            color: #FFC107;
            font-size: 18px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .footer-note p {
            font-size: 13px;
            color: #666;
            margin: 0;
            line-height: 1.5;
        }

        .footer-note strong {
            color: #1a1a2e;
        }

        /* Footer */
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
            color: #6C3EF4;
            font-weight: 700;
        }

        /* Responsive */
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
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h1>New Instructor Registration</h1>
            <p>A new instructor has registered on <strong>{{ config('app.name') }}</strong></p>
            <span class="badge-pending">⏳ Pending Approval</span>
        </div>

        <!-- Content -->
        <div class="content">

            <p class="greeting">Hello <span>Admin</span> 👋</p>
            <p class="sub-text">A new instructor has registered and is waiting for your approval.</p>

            <!-- Info Grid -->
            <div class="info-grid">
                <div class="info-card full">
                    <div class="label">👤 Instructor Name</div>
                    <div class="value">{{ $instructor->name }}</div>
                </div>
                <div class="info-card full">
                    <div class="label">📧 Email Address</div>
                    <div class="value"><span class="email">{{ $instructor->email }}</span></div>
                </div>
                <div class="info-card">
                    <div class="label">📅 Registered On</div>
                    <div class="value">{{ $instructor->created_at->format('F d, Y h:i A') }}</div>
                </div>
                <div class="info-card">
                    <div class="label">📊 Status</div>
                    <div class="value" style="color:#FFC107;">⏳ Pending Approval</div>
                </div>
            </div>

            <!-- Button -->
            <div class="btn-wrapper">
                <a href="{{ route('admin.instructors.index') }}" class="btn-primary">
                    <i class="fas fa-user-check"></i> Review & Approve
                </a>
            </div>

            <!-- Footer Note -->
            <div class="footer-note">
                <i class="fas fa-info-circle"></i>
                <p>
                    <strong>Action Required:</strong> Please review the instructor's credentials and
                    <strong>approve</strong> or <strong>reject</strong> the application from the admin panel.
                </p>
            </div>

        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an automated notification from <span class="brand">{{ config('app.name') }}</span>.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>

    </div>

</body>

</html>
