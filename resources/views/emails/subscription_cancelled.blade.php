<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Subscription Cancelled</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #EF4444, #B91C1C); padding: 30px; text-align: center; color: #fff; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; }
        .plan-name { font-size: 28px; font-weight: bold; color: #EF4444; text-align: center; margin: 20px 0; }
        .button { display: inline-block; background: #6C3EF4; color: #fff; padding: 12px 24px; text-decoration: none; border-radius: 8px; margin-top: 20px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>❌ Subscription Cancelled</h1>
        </div>
        <div class="content">
            <p>Dear <strong>{{ $user->name }}</strong>,</p>
            <p>Your <strong>{{ $plan->name }}</strong> plan subscription has been successfully cancelled.</p>
            <div class="plan-name">{{ $plan->name }} Plan</div>
            <p>You will continue to have access to your enrolled courses until the end of your billing period. After that, you will be downgraded to the Free plan (limited to 2 courses).</p>
            <p>If you change your mind, you can always resubscribe to any plan from your dashboard.</p>
            <a href="{{ url('/student/subscription') }}" class="button">View Subscription Plans</a>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>We're sad to see you go. Feedback? Reply to this email.</p>
        </div>
    </div>
</body>
</html>