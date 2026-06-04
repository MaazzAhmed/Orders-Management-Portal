<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $subjectText }}</title>
</head>
<body style="margin:0; padding:0; background:#f0f4ff; font-family:Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f4ff; padding:40px 15px;">
        <tr>
            <td align="center">
                <table width="620" cellpadding="0" cellspacing="0" style="max-width:620px; background:#ffffff; border-radius:18px; overflow:hidden; box-shadow:0 4px 35px rgba(30,40,120,.12);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#1a1f5e,#4f8ef7); padding:40px 30px; text-align:center;">
                            <h1 style="color:#fff; margin:0; font-size:26px;">Task Assigned</h1>
                            <p style="color:rgba(255,255,255,.8); margin:8px 0 0;">{{ $subjectText }}</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:35px 40px;">
                            <p style="font-size:16px; color:#1a1f5e; font-weight:700;">
                                Hello {{ $notifiable->name ?? 'User' }},
                            </p>

                            <p style="font-size:15px; color:#5a6480; line-height:1.7;">
                                {{ $introText }} Please login to the CRM and review the task details.
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #dde3f5; border-radius:12px; overflow:hidden; margin:25px 0;">
                                <tr>
                                    <td colspan="2" style="background:#eef3ff; padding:15px 18px; font-weight:700; color:#1a1f5e;">
                                        Task Details
                                    </td>
                                </tr>

                                @php
                                    $rows = [
                                        'Order ID' => $order->order_id,
                                        'Order Title' => $order->order_title,
                                        'Task Name' => $task->task_name,
                                        'Task Status' => $task->status,
                                        'Priority' => $task->priority,
                                        'Due Date' => optional($task->due_date)->format('d M Y h:i A') ?? 'N/A',
                                        'Created By' => optional($task->creator)->name ?? 'N/A',
                                    ];
                                @endphp

                                @foreach($rows as $label => $value)
                                    <tr>
                                        <td style="width:40%; padding:13px 18px; color:#7b86a8; font-weight:700; border-bottom:1px solid #e8ecf8; background:#fbfcff;">
                                            {{ $label }}
                                        </td>
                                        <td style="padding:13px 18px; color:#263153; font-weight:600; border-bottom:1px solid #e8ecf8;">
                                            {{ $value }}
                                        </td>
                                    </tr>
                                @endforeach

                                <tr>
                                    <td style="width:40%; padding:13px 18px; color:#7b86a8; font-weight:700; background:#fbfcff;">
                                        Description
                                    </td>
                                    <td style="padding:13px 18px; color:#263153; font-weight:600;">
                                        {{ $task->task_description ?? 'N/A' }}
                                    </td>
                                </tr>
                            </table>

                            <div style="text-align:center; margin:30px 0;">
                                <a href="{{ $orderUrl }}" style="background:linear-gradient(135deg,#1a1f5e,#4f8ef7); color:#fff; padding:15px 38px; border-radius:10px; text-decoration:none; font-weight:700; display:inline-block;">
                                    View Order
                                </a>
                            </div>

                            <p style="font-size:13px; color:#8a93b0; line-height:1.7;">
                                This is an automated CRM notification. Please do not reply to this email.
                            </p>
                        </td>
                    </tr>
                </table>

                <p style="font-size:12px; color:#a0a8c0; margin-top:20px;">
                    &copy; {{ date('Y') }} MMECLOUD.TECH
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
