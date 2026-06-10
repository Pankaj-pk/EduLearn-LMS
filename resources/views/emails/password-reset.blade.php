<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password | EduLearn</title>
    <style>
        /* Basic reset for email clients */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', 'Poppins', 'Roboto', Arial, sans-serif;
            background-color: #f6f9fc;
        }
        .email-container {
            max-width: 560px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.1);
        }
        /* Header with gradient */
        .email-header {
            background: linear-gradient(135deg, #6c3ef4 0%, #9b6bff 100%);
            padding: 32px 24px;
            text-align: center;
        }
        .logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.15);
            padding: 10px 24px;
            border-radius: 60px;
            backdrop-filter: blur(4px);
        }
        .logo-icon {
            font-size: 28px;
            font-weight: 700;
        }
        .logo-text {
            font-size: 24px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }
        .logo-text span {
            color: #FFD966;
        }
        .email-header h2 {
            color: white;
            font-size: 26px;
            margin: 24px 0 8px;
            font-weight: 700;
        }
        .email-header p {
            color: rgba(255,255,255,0.85);
            font-size: 15px;
            margin: 0;
        }
        /* Body content */
        .email-body {
            padding: 40px 32px 32px;
        }
        .greeting {
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 16px;
        }
        .message {
            color: #334155;
            line-height: 1.6;
            font-size: 16px;
            margin-bottom: 28px;
        }
        .btn-reset {
            display: inline-block;
            background: linear-gradient(135deg, #6c3ef4 0%, #9b6bff 100%);
            color: #ffffff !important;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            padding: 14px 32px;
            border-radius: 40px;
            margin: 10px 0 20px;
            box-shadow: 0 8px 18px rgba(108,62,244,0.25);
            transition: all 0.2s ease;
        }
        .btn-reset:hover {
            background: linear-gradient(135deg, #5a2ed4 0%, #8559e0 100%);
            box-shadow: 0 10px 22px rgba(108,62,244,0.35);
        }
        .info-note {
            background-color: #f8fafc;
            padding: 16px 20px;
            border-radius: 16px;
            margin: 28px 0 20px;
            border-left: 4px solid #6c3ef4;
            font-size: 14px;
            color: #475569;
        }
        .expiry {
            font-size: 13px;
            color: #64748b;
            text-align: center;
            margin-top: 20px;
        }
        /* Footer */
        .email-footer {
            background-color: #f9fafb;
            padding: 24px 32px;
            text-align: center;
            border-top: 1px solid #eef2ff;
            font-size: 12px;
            color: #6b7280;
        }
        .footer-links a {
            color: #6c3ef4;
            text-decoration: none;
            margin: 0 8px;
        }
        hr {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 16px 0;
        }
        @media only screen and (max-width: 600px) {
            .email-body {
                padding: 28px 20px;
            }
            .btn-reset {
                display: block;
                text-align: center;
            }
        }
    </style>
</head>
<body style="margin:0; padding:30px 20px; background-color:#f0f4f9; font-family:'Segoe UI','Poppins',Arial,sans-serif;">
    <div class="email-container" style="max-width:560px; margin:0 auto; background:#ffffff; border-radius:24px; overflow:hidden; box-shadow:0 20px 35px -10px rgba(0,0,0,0.1);">
        
        <!-- Header with LMS branding -->
        <div class="email-header" style="background:linear-gradient(135deg, #6c3ef4 0%, #9b6bff 100%); padding:32px 24px; text-align:center;">
            <div class="logo" style="display:inline-flex; align-items:center; gap:10px; background:rgba(255,255,255,0.15); padding:10px 24px; border-radius:60px;">
                <span class="logo-icon" style="font-size:28px; font-weight:700;">🎓</span>
                <span class="logo-text" style="font-size:24px; font-weight:800; color:#ffffff; letter-spacing:-0.5px;">Edu<span style="color:#FFD966;">Learn</span></span>
            </div>
            <h2 style="color:white; font-size:26px; margin:24px 0 8px; font-weight:700;">Reset Your Password</h2>
            <p style="color:rgba(255,255,255,0.85); font-size:15px; margin:0;">Secure & fast recovery</p>
        </div>

        <!-- Body -->
        <div class="email-body" style="padding:40px 32px 32px;">
            <div class="greeting" style="font-size:20px; font-weight:600; color:#1e293b; margin-bottom:16px;">
                Hello {{ $userName }},
            </div>
            <div class="message" style="color:#334155; line-height:1.6; font-size:16px; margin-bottom:28px;">
                We received a request to reset your password for your <strong>EduLearn</strong> account. Click the button below to create a new password.
            </div>

            <!-- Reset button -->
            <div style="text-align:center;">
                <a href="{{ $resetUrl }}" class="btn-reset" style="display:inline-block; background:linear-gradient(135deg, #6c3ef4 0%, #9b6bff 100%); color:#ffffff !important; text-decoration:none; font-weight:600; font-size:16px; padding:14px 32px; border-radius:40px; margin:10px 0 20px; box-shadow:0 8px 18px rgba(108,62,244,0.25);">
                    🔐 Reset Password
                </a>
            </div>

            <div class="info-note" style="background-color:#f8fafc; padding:16px 20px; border-radius:16px; margin:28px 0 20px; border-left:4px solid #6c3ef4; font-size:14px; color:#475569;">
                <strong>💡 Security tip:</strong> Use a strong password (min. 8 characters) with letters, numbers, and symbols. Never share this link with anyone.
            </div>

            <div class="expiry" style="font-size:13px; color:#64748b; text-align:center; margin-top:20px;">
                ⏱️ This reset link will expire in <strong>60 minutes</strong>.
            </div>
            <div class="expiry" style="margin-top:8px;">
                Didn't request this? You can safely ignore this email.
            </div>
        </div>

        <!-- Footer -->
        <div class="email-footer" style="background-color:#f9fafb; padding:24px 32px; text-align:center; border-top:1px solid #eef2ff; font-size:12px; color:#6b7280;">
            <div style="margin-bottom:12px;">
                <span style="margin:0 6px;">📧 support@edulearn.com</span> |
                <span style="margin:0 6px;">🌐 edulearn.com</span>
            </div>
            <div class="footer-links" style="margin-bottom:12px;">
                <a href="#" style="color:#6c3ef4; text-decoration:none; margin:0 8px;">Privacy Policy</a> |
                <a href="#" style="color:#6c3ef4; text-decoration:none; margin:0 8px;">Terms of Use</a> |
                <a href="#" style="color:#6c3ef4; text-decoration:none; margin:0 8px;">Help Center</a>
            </div>
            <hr style="border:none; border-top:1px solid #e2e8f0; margin:16px 0;">
            <div>© {{ date('Y') }} EduLearn – Learn Without Limits. All rights reserved.</div>
            <div style="margin-top:8px;">123 Learning Ave, Knowledge City, ED 10101</div>
        </div>
    </div>
</body>
</html>