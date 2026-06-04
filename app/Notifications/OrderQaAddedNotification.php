<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\OrderQa;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderQaAddedNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Order $order,
        protected OrderQa $qa
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'        => 'order_qa_added',
            'order_db_id' => $this->order->id,
            'qa_id'       => $this->qa->id,
            'order_ref'   => $this->order->order_id,
            'order_title' => $this->order->order_title,
            'message'     => "QA revision added for order {$this->order->order_id}: {$this->order->order_title}",
            'url'         => route('orders.show', $this->order->id),
            'icon'        => 'ri-error-warning-line',
            'color'       => 'warning',
            'sound'       => true,
        ];
    }
}
