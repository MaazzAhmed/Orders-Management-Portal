<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\OrderChat;
class OrderChatAttachment extends Model
{
    protected $fillable = [
        'order_chat_id',
        'file_name',
        'file_name_user',
        'mime_type',
        'file_size',
        'file_url',
        'file_path',
        'drive_file_id',
    ];

    public function chat()
    {
        return $this->belongsTo(OrderChat::class, 'order_chat_id');
    }
}
