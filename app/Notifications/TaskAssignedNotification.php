<?php

namespace App\Notifications;

use App\Models\Task;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
{


    public ?string $connection = null;
    public ?string $queue = 'emails';
    public $delay = null;

    protected Task $task;

    public function __construct(Task $task)
    {
        $this->task = $task->loadMissing(['order', 'assignee', 'creator']);
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $order = $this->task->order;

        return (new MailMessage)
            ->subject("Task Assigned for Order {$order->order_id}")
            ->view('emails.task-assigned', [
                'notifiable'  => $notifiable,
                'order'       => $order,
                'task'        => $this->task,
                'subjectText' => "Task Assigned for Order {$order->order_id}",
                'introText'   => "A new task has been assigned to you.",
                'orderUrl'    => route('orders.show', $order->id),
            ]);
    }

    public function toDatabase($notifiable): array
    {
        $order = $this->task->order;

        return [
            'type'        => 'task_assigned',
            'order_db_id' => $order->id,
            'order_ref'   => $order->order_id,
            'order_title' => $order->order_title,
            'task_id'     => $this->task->id,
            'message'     => "New task assigned: {$this->task->task_name}",
            'url'         => route('orders.show', $order->id),
            'icon'        => 'ri-task-line',
            'color'       => 'primary',
            'sound'       => true,
        ];
    }
}
