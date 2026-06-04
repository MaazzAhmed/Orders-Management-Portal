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

        .wrapper {
            max-width: 620px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 28px;
        }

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
            color: rgba(255,255,255,0.78);
            font-size: 14px;
            position: relative;
            z-index: 1;
        }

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
            padding: 0;
            border-bottom: 1px solid #e8ecf8;
        }

        .order-row:last-child {
            border-bottom: none;
        }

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

        .deadline-box {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #fff8ec;
            border: 1px solid #ffdfa0;
            border-radius: 12px;
            padding: 15px 18px;
            margin-bottom: 28px;
        }

        .deadline-box svg {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            margin-top: 2px;
            stroke: #d97706;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .deadline-box p {
            font-size: 13.5px;
            color: #92620a;
            line-height: 1.6;
            margin: 0;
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

        .note strong {
            color: #5a6480;
        }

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
            .order-label {
                padding-bottom: 4px;
            }
            .order-value {
                padding-top: 4px;
            }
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
                        <path d="M9 11l3 3L22 4"/>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                </div>

                <h1>New Order Notification</h1>
                <p>{{ $subjectText }}</p>
            </div>

            <div class="card-body">

                <p class="greeting">Hello {{ $notifiable->name ?? 'User' }},</p>

                <p class="message">
                    {{ $introText }} Please review the order details below and login to the CRM for complete information.
                </p>

                <div class="order-box">
                    <div class="order-box-header">
                        <h2>Order Details</h2>
                    </div>

                    <div class="order-row">
                        <div class="order-label">Order ID</div>
                        <div class="order-value">{{ $order->order_id }}</div>
                    </div>

                    <div class="order-row">
                        <div class="order-label">Title</div>
                        <div class="order-value">{{ $order->order_title }}</div>
                    </div>

                    <div class="order-row">
                        <div class="order-label">Service</div>
                        <div class="order-value">{{ $order->service_type ?? 'N/A' }}</div>
                    </div>

                    <div class="order-row">
                        <div class="order-label">Product Type</div>
                        <div class="order-value">{{ $order->product_type ?? 'N/A' }}</div>
                    </div>

                    <div class="order-row">
                        <div class="order-label">Academic Level</div>
                        <div class="order-value">{{ $order->academic_level ?? 'N/A' }}</div>
                    </div>

                    <div class="order-row">
                        <div class="order-label">Subject Area</div>
                        <div class="order-value">{{ $order->subject_area ?? 'N/A' }}</div>
                    </div>

                    @if($showFinalDeadline)
                        <div class="order-row">
                            <div class="order-label">Final Deadline</div>
                            <div class="order-value">
                                {{ optional($order->deadline)->format('d M Y h:i A') ?? 'N/A' }}
                            </div>
                        </div>
                    @endif

                    <div class="order-row">
                        <div class="order-label">Writer Deadline</div>
                        <div class="order-value">
                            {{ optional($order->writer_deadline)->format('d M Y h:i A') ?? 'N/A' }}
                        </div>
                    </div>
                </div>

                <div class="deadline-box">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>

                    <p>
                        @if($showFinalDeadline)
                            This email includes the final deadline because your role has permission to view it.
                        @else
                            This email only includes the writer deadline. Please login to the CRM for allowed order details.
                        @endif
                    </p>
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