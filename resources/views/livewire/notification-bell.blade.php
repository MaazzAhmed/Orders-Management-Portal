<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class OrderCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Order $order;
    protected string $recipientType; // team_member | department | manager

    public function __construct(Order $order, string $recipientType = 'team_member')
    {
        $this->order = $order;
        $this->recipientType = $recipientType;
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $order = $this->order;

        $subject = match ($this->recipientType) {
            'team_member' => "You have been assigned to Order {$order->order_id}",
            'manager'     => "New Order {$order->order_id} in your department",
            default       => "New Order Created: {$order->order_id}",
        };

        $intro = match ($this->recipientType) {
            'team_member' => "You have been added as a team member to this order.",
            'manager'     => "A new order has been created in your department.",
            default       => "A new order has been created.",
        };

        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject($subject)
            ->view('emails.order-created', [
                'order'                => $order,
                'notifiable'           => $notifiable,
                'subjectText'          => $subject,
                'introText'            => $intro,
                'recipientType'        => $this->recipientType,
                'showFinalDeadline'    => $this->canSeeFinalDeadline($notifiable),
                'orderUrl'             => url('/orders/' . $order->id),
            ]);
    }

    protected function canSeeFinalDeadline($notifiable): bool
    {
        /*
         * Final Deadline sirf Client aur Admin ko show hogi.
         * Agar aapke role ka name "Super Admin" hai to niche array me add kar dena.
         */
        if (method_exists($notifiable, 'hasAnyRole')) {
            return $notifiable->hasAnyRole(['Client', 'Admin']);
        }

        if (method_exists($notifiable, 'hasRole')) {
            return $notifiable->hasRole('Client') || $notifiable->hasRole('Admin');
        }

        return false;
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'          => 'order_created',
            'order_db_id'   => $this->order->id,
            'order_ref'     => $this->order->order_id,
            'order_title'   => $this->order->order_title,
            'message'       => $this->buildMessage($notifiable),
            'url'           => route('orders.show', $this->order->id),
            'icon'          => 'ri-file-list-3-line',
            'color'         => 'primary',
            'sound'         => true,
        ];
    }

    protected function buildMessage($notifiable): string
    {
        return match ($this->recipientType) {
            'team_member' => "You were assigned to order {$this->order->order_id}: {$this->order->order_title}",
            'manager'     => "New order {$this->order->order_id} created in your department",
            default       => "New order {$this->order->order_id} has been created",
        };
    }
}