<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\OrderChat;
use App\Models\User;
class OrderChatMention extends Model
{
    protected $fillable = ['order_chat_id', 'user_id'];

    public function chat()
    {
        return $this->belongsTo(OrderChat::class, 'order_chat_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
