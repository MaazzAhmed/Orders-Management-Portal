<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Reset Your Password – MMECLOUD</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f0f4ff;
            padding: 40px 16px;
            -webkit-font-smoothing: antialiased;
        }

        .wrapper {
            max-width: 580px;
            margin: 0 auto;
        }

        /* Header Logo Bar */
        .header {
            text-align: center;
            margin-bottom: 28px;
        }

        .logo-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #1a1f5e;
            color: #fff;
            padding: 10px 22px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .logo-badge .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #4f8ef7;
        }

        /* Card */
        .card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 40px rgba(30, 40, 120, 0.10);
        }

        /* Card Top Banner */
        .card-banner {
            background: linear-gradient(135deg, #1a1f5e 0%, #2c3494 60%, #4f8ef7 100%);
            padding: 48px 40px 36px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .card-banner::before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -80px;
            right: -60px;
        }

        .card-banner::after {
            content: '';
            position: absolute;
            width: 180px;
            height: 180px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -60px;
            left: -40px;
        }

        .icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 72px;
            height: 72px;
            background: rgba(255,255,255,0.15);
            border: 2px solid rgba(255,255,255,0.25);
            border-radius: 18px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .icon-wrap svg {
            width: 36px;
            height: 36px;
            fill: none;
            stroke: #ffffff;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .card-banner h1 {
            color: #ffffff;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.3px;
            position: relative;
            z-index: 1;
            margin-bottom: 8px;
        }

        .card-banner p {
            color: rgba(255,255,255,0.72);
            font-size: 14px;
            position: relative;
            z-index: 1;
        }

        /* Card Body */
        .card-body {
            padding: 40px 44px;
        }

        .greeting {
            font-size: 16px;
            color: #1a1f5e;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .message {
            font-size: 15px;
            color: #5a6480;
            line-height: 1.75;
            margin-bottom: 32px;
        }

        /* CTA Button */
        .btn-wrap {
            text-align: center;
            margin-bottom: 32px;
        }

        .btn-reset {
            display: inline-block;
            background: linear-gradient(135deg, #1a1f5e, #4f8ef7);
            color: #ffffff !important;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            padding: 16px 44px;
            border-radius: 12px;
            letter-spacing: 0.3px;
            box-shadow: 0 6px 20px rgba(79, 142, 247, 0.35);
        }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid #eef0f8;
            margin: 28px 0;
        }

        /* URL fallback */
        .url-fallback {
            background: #f5f7ff;
            border: 1px solid #dde3f5;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 28px;
        }

        .url-fallback p {
            font-size: 13px;
            color: #7b86a8;
            margin-bottom: 8px;
        }

        .url-fallback a {
            font-size: 12.5px;
            color: #4f8ef7;
            word-break: break-all;
            line-height: 1.5;
        }

        /* Expiry notice */
        .expiry-notice {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #fff8ec;
            border: 1px solid #ffdfa0;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 28px;
        }

        .expiry-notice svg {
            flex-shrink: 0;
            margin-top: 1px;
            width: 18px;
            height: 18px;
            stroke: #d97706;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .expiry-notice p {
            font-size: 13px;
            color: #92620a;
            line-height: 1.6;
        }

        /* Security note */
        .security-note {
            font-size: 13.5px;
            color: #8a93b0;
            line-height: 1.7;
        }

        .security-note strong {
            color: #5a6480;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 28px 20px 10px;
        }

        .footer p {
            font-size: 12.5px;
            color: #a0a8c0;
            line-height: 1.7;
        }

        .footer a {
            color: #4f8ef7;
            text-decoration: none;
        }

        .footer .separator {
            display: inline-block;
            margin: 0 6px;
            color: #d0d4e8;
        }

        @media (max-width: 600px) {
            .card-body { padding: 28px 24px; }
            .card-banner { padding: 36px 24px 28px; }
            .card-banner h1 { font-size: 22px; }
        }
    </style>
</head>
<body>
    <div class="wrapper">

        <!-- Logo -->
        <div class="header">
            <div class="logo-badge">
                <span class="dot"></span>
                MMECLOUD.TECH
            </div>
        </div>

        <div class="card">

            <!-- Banner -->
            <div class="card-banner">
                <div class="icon-wrap">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
                <h1>Password Reset Request</h1>
                <p>We received a request to reset your account password</p>
            </div>

            <!-- Body -->
            <div class="card-body">

                <p class="greeting">Hello,</p>

                <p class="message">
                    You are receiving this email because we received a password reset request for your
                    <strong>MMECLOUD</strong> account. Click the button below to reset your password.
                    If you did not make this request, no action is needed.
                </p>

                <!-- CTA -->
                <div class="btn-wrap">
                    <a href="{{ $resetUrl }}" class="btn-reset">
                        Reset My Password
                    </a>
                </div>

                <!-- Expiry Warning -->
                <div class="expiry-notice">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <p>This password reset link will <strong>expire in 60 minutes</strong>. Please reset your password before the link expires.</p>
                </div>

                <hr class="divider">

                <!-- Fallback URL -->
                <div class="url-fallback">
                    <p>If the button above doesn't work, copy and paste this link into your browser:</p>
                    <a href="{{ $resetUrl }}">{{ $resetUrl }}</a>
                </div>

                <!-- Security Note -->
                <p class="security-note">
                    <strong>Didn't request this?</strong> If you did not request a password reset, please ignore
                    this email or contact our support team immediately at
                    <a href="mailto:support@mmecloud.tech" style="color:#4f8ef7;">support@mmecloud.tech</a>
                    if you believe your account may be at risk.
                </p>

            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                &copy; {{ date('Y') }} MMECLOUD.TECH — All rights reserved.<br>
                <a href="#">Privacy Policy</a>
                <span class="separator">·</span>
                <a href="#">Terms of Service</a>
                <span class="separator">·</span>
                <a href="#">Support</a>
            </p>
        </div>

    </div>
</body>
</html>