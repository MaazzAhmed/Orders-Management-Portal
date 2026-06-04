<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FreelancerOrderAcceptedNotification extends Notification
{
    use Queueable;

    protected Order $order;
    protected User $freelancer;

    public function __construct(Order $order, User $freelancer)
    {
        $this->order = $order;
        $this->freelancer = $freelancer;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'        => 'freelancer_order_accepted',
            'order_db_id' => $this->order->id,
            'order_ref'   => $this->order->order_id,
            'order_title' => $this->order->order_title,
            'message'     => "{$this->freelancer->name} accepted order {$this->order->order_id}: {$this->order->order_title}",
            'url'         => route('orders.show', $this->order->id),
            'icon'        => 'ri-user-add-line',
            'color'       => 'success',
            'sound'       => true,
        ];
    }
}