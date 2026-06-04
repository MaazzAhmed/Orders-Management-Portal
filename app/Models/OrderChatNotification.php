<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\OrderChat;
use App\Models\Order;
use App\Models\User;
class OrderChatNotification extends Model
{
    protected $fillable = [
        'order_chat_id',
        'order_id',
        'sender_id',
        'receiver_id',
        'is_seen',
        'seen_at',
    ];

    protected $casts = [
        'is_seen' => 'boolean',
        'seen_at' => 'datetime',
    ];

    public function chat()
    {
        return $this->belongsTo(OrderChat::class, 'order_chat_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
