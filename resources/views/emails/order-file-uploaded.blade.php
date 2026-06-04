<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectText }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f0f4ff;
            padding: 40px 16px;
            -webkit-font-smoothing: antialiased;
        }

        .wrapper { max-width: 620px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 28px; }

        .logo-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #1a1f5e;
            color: #ffffff;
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

        .card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 40px rgba(30, 40, 120, 0.10);
        }

        .card-banner {
            background: linear-gradient(135deg, #1a1f5e 0%, #2c3494 60%, #4f8ef7 100%);
            padding: 46px 40px 34px;
            text-align: center;
            position: relative;
            overflow: hidden;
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
            margin-bottom: 8px;
        }

        .card-banner p {
            color: rgba(255,255,255,0.78);
            font-size: 14px;
        }

        .card-body { padding: 40px 44px; }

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
            margin-bottom: 28px;
        }

        .order-box {
            background: #f7f9ff;
            border: 1px solid #dde3f5;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .order-box-header {
            background: #eef3ff;
            padding: 16px 20px;
            border-bottom: 1px solid #dde3f5;
        }

        .order-box-header h2 {
            color: #1a1f5e;
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        .order-row {
            display: table;
            width: 100%;
            border-bottom: 1px solid #e8ecf8;
        }

        .order-row:last-child { border-bottom: none; }

        .order-label,
        .order-value {
            display: table-cell;
            padding: 14px 20px;
            font-size: 14px;
            vertical-align: top;
        }

        .order-label {
            width: 42%;
            color: #7b86a8;
            font-weight: 600;
            background: #fbfcff;
        }

        .order-value {
            color: #263153;
            font-weight: 600;
        }

        .btn-wrap {
            text-align: center;
            margin-bottom: 30px;
        }

        .btn-view {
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

        .divider {
            border: none;
            border-top: 1px solid #eef0f8;
            margin: 28px 0;
        }

        .note {
            font-size: 13.5px;
            color: #8a93b0;
            line-height: 1.7;
        }

        .note strong { color: #5a6480; }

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

        .separator {
            display: inline-block;
            margin: 0 6px;
            color: #d0d4e8;
        }

        @media (max-width: 600px) {
            body { padding: 24px 12px; }
            .card-body { padding: 28px 24px; }
            .card-banner { padding: 36px 24px 28px; }
            .card-banner h1 { font-size: 22px; }

            .order-label,
            .order-value {
                display: block;
                width: 100%;
                padding: 10px 16px;
            }

            .order-label { padding-bottom: 4px; }
            .order-value { padding-top: 4px; }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="header">
            <div class="logo-badge">
                <span class="dot"></span>
                MMECLOUD.TECH
            </div>
        </div>

        <div class="card">
            <div class="card-banner">
                <div class="icon-wrap">
                    <svg viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="12" y1="18" x2="12" y2="12"/>
                        <polyline points="9 15 12 12 15 15"/>
                    </svg>
                </div>

                <h1>New File Uploaded</h1>
                <p>{{ $subjectText }}</p>
            </div>

            <div class="card-body">
                <p class="greeting">
                    Hello {{ $notifiable->name ?? $notifiable->username ?? 'User' }},
                </p>

                <p class="message">
                    {{ $introText }} Please review the uploaded file details below and login to the CRM for complete information.
                </p>

                <div class="order-box">
                    <div class="order-box-header">
                        <h2>Uploaded File Details</h2>
                    </div>

                    <div class="order-row">
                        <div class="order-label">Order ID</div>
                        <div class="order-value">{{ $order->order_id }}</div>
                    </div>

                    <div class="order-row">
                        <div class="order-label">Order Title</div>
                        <div class="order-value">{{ $order->order_title }}</div>
                    </div>

                    <div class="order-row">
                        <div class="order-label">File Name</div>
                        <div class="order-value">{{ $file->file_name_user ?: $file->file_name }}</div>
                    </div>

                    <div class="order-row">
                        <div class="order-label">Description</div>
                        <div class="order-value">{{ $file->file_description ?? 'N/A' }}</div>
                    </div>

                    <div class="order-row">
                        <div class="order-label">Uploaded Date</div>
                        <div class="order-value">
                            {{ optional($file->uploaded_date)->format('d M Y h:i A') ?? optional($file->created_at)->format('d M Y h:i A') }}
                        </div>
                    </div>
                </div>

                <div class="btn-wrap">
                    <a href="{{ $orderUrl }}" class="btn-view">
                        View Order
                    </a>
                </div>

                <hr class="divider">

                <p class="note">
                    <strong>Note:</strong> This is an automated CRM notification. Please do not reply to this email.
                    Login to your account to view the full order details and related files.
                </p>
            </div>
        </div>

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
