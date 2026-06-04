<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class NotificationPageController extends Controller
{
    public function system()
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(25);

        return view('notifications.index', compact('notifications'));
    }

    public function chat()
    {
        $notifications = DB::table('order_chat_notifications')
            ->leftJoin('order_chats', 'order_chats.id', '=', 'order_chat_notifications.order_chat_id')
            ->leftJoin('users', 'users.id', '=', 'order_chat_notifications.sender_id')
            ->leftJoin('orders', 'orders.id', '=', 'order_chat_notifications.order_id')
            ->where('order_chat_notifications.receiver_id', auth()->id())
            ->select(
                'order_chat_notifications.*',
                'order_chats.message as chat_message',
                'users.username as sender_name',
                'orders.order_id as order_ref',
                'orders.order_title'
            )
            ->latest('order_chat_notifications.created_at')
            ->paginate(25);

        return view('notifications.chat', compact('notifications'));
    }
}
