<?php

namespace App\Notifications;

use App\Models\OrderRevision;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RevisionAssignedNotification extends Notification implements ShouldQueue
{


    /**
     * Queue safety properties.
     * Laravel queued notifications in some versions directly read these.
     */
    public ?string $connection = null;
    public ?string $queue = 'emails';
    public $delay = null;

    protected OrderRevision $revision;

    public function __construct(OrderRevision $revision)
    {
        $this->revision = $revision->loadMissing(['order', 'assignee', 'creator']);
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $order = $this->revision->order;

        $subjectText = "Revision Assigned for Order {$order->order_id}";
        $introText   = "A new revision has been assigned to you.";
        $orderUrl    = route('orders.show', $order->id);

        return (new MailMessage)
            ->subject($subjectText)
            ->view('emails.revision-assigned', [
                'notifiable'        => $notifiable,
                'order'             => $order,
                'revision'          => $this->revision,
                'subjectText'       => $subjectText,
                'introText'         => $introText,
                'orderUrl'          => $orderUrl,
                'showFinalDeadline' => false,
            ]);
    }

    public function toDatabase($notifiable): array
    {
        $order = $this->revision->order;

        return [
            'type'        => 'revision_assigned',
            'order_db_id' => $order->id,
            'order_ref'   => $order->order_id,
            'order_title' => $order->order_title,
            'revision_id' => $this->revision->id,
            'message'     => "New revision assigned: {$this->revision->title}",
            'url'         => route('orders.show', $order->id),
            'icon'        => 'ri-refresh-line',
            'color'       => 'info',
            'sound'       => true,
        ];
    }
}
