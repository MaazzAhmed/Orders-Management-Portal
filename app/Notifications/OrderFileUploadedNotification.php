<?php

namespace App\Notifications;

use App\Models\File;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderFileUploadedNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Order $order,
        protected File $file,
        protected string $recipientType = 'team_member'
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
{
    $subject = "New file uploaded in Order {$this->order->order_id}";

    return (new MailMessage)
        ->subject($subject)
        ->view('emails.order-file-uploaded', [
            'order'       => $this->order,
            'file'        => $this->file,
            'notifiable'  => $notifiable,
            'subjectText' => $subject,
            'introText'   => "A new file has been uploaded in this order.",
            'orderUrl'    => url('/orders/' . $this->order->id),
        ]);
}

    public function toDatabase($notifiable): array
    {
        return [
            'type'        => 'order_file_uploaded',
            'order_db_id' => $this->order->id,
            'file_id'     => $this->file->id,
            'order_ref'   => $this->order->order_id,
            'order_title' => $this->order->order_title,
            'file_name'   => $this->file->file_name_user ?: $this->file->file_name,
            'message'     => "New file uploaded in order {$this->order->order_id}: {$this->order->order_title}",
            'url'         => route('orders.show', $this->order->id),
            'icon'        => 'ri-file-upload-line',
            'color'       => 'info',
            'sound'       => true,
        ];
    }
}
