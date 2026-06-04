<?php

namespace App\Models;

use App\Models\Order;
// use App\Models\OrderChat;
use App\Models\OrderChatAttachment;
use App\Models\OrderChatMention;
use App\Models\OrderChatNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class OrderChat extends Model
{
    protected $fillable = [
        'order_id',
        'sender_id',
        'message',
        'reply_to_id',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function attachments()
    {
        return $this->hasMany(OrderChatAttachment::class);
    }

    public function receipts()
    {
        return $this->hasMany(OrderChatNotification::class);
    }

    public function seenReceipts()
    {
        return $this->hasMany(OrderChatNotification::class)
            ->where('is_seen', true)
            ->with('receiver');
    }

        public function replyTo()
    {
        return $this->belongsTo(OrderChat::class, 'reply_to_id')
            ->with(['sender', 'attachments']);
    }
    public function mentions()
    {
        return $this->hasMany(OrderChatMention::class);
    }

}
