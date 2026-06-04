<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class HeaderChatNotifications extends Component
{
    public int $lastUnreadCount = 0;

    public function mount()
    {
        $this->lastUnreadCount = $this->unreadCount();
    }

    public function markAsRead($id)
    {
        DB::table('order_chat_notifications')
            ->where('id', $id)
            ->where('receiver_id', auth()->id())
            ->update([
                'is_seen' => 1,
                'seen_at' => now(),
                'updated_at' => now(),
            ]);
    }

    public function markAllAsRead()
    {
        DB::table('order_chat_notifications')
            ->where('receiver_id', auth()->id())
            ->where('is_seen', 0)
            ->update([
                'is_seen' => 1,
                'seen_at' => now(),
                'updated_at' => now(),
            ]);
    }

    private function unreadCount(): int
    {
        return DB::table('order_chat_notifications')
            ->where('receiver_id', auth()->id())
            ->where('is_seen', 0)
            ->count();
    }

    public function render()
    {
        $unreadCount = $this->unreadCount();

        if ($unreadCount > $this->lastUnreadCount) {
            $latest = DB::table('order_chat_notifications')
                ->leftJoin('users', 'users.id', '=', 'order_chat_notifications.sender_id')
                ->leftJoin('orders', 'orders.id', '=', 'order_chat_notifications.order_id')
                ->where('order_chat_notifications.receiver_id', auth()->id())
                ->where('order_chat_notifications.is_seen', 0)
                ->select(
                    'order_chat_notifications.*',
                    'users.username as sender_name',
                    'orders.order_id as order_ref',
                    'orders.order_title'
                )
                ->latest('order_chat_notifications.created_at')
                ->first();

            $this->dispatch('new-chat-notification', [
                'title' => 'New Chat Message',
                'message' => ($latest->sender_name ?? 'Someone') . ' sent a message in order ' . ($latest->order_ref ?? ''),
                'url' => $latest ? route('orders.show', $latest->order_id) : '#',
            ]);
        }

        $this->lastUnreadCount = $unreadCount;

        $notifications = DB::table('order_chat_notifications')
            ->leftJoin('users', 'users.id', '=', 'order_chat_notifications.sender_id')
            ->leftJoin('orders', 'orders.id', '=', 'order_chat_notifications.order_id')
            ->where('order_chat_notifications.receiver_id', auth()->id())
            ->select(
                'order_chat_notifications.*',
                'users.username as sender_name',
                'users.profile_image as sender_profile_image',
                'orders.order_id as order_ref',
                'orders.order_title'
            )
            ->latest('order_chat_notifications.created_at')
            ->take(10)
            ->get();

        return view('livewire.header-chat-notifications', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }
}
