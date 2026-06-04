<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $fillable = [
        'file_name',
        'file_name_user',
        'uploaded_date',
        'order_id',
        'uploaded_user',
        'file_size',
        'file_description',
        'file_url',
    ];

    protected $casts = [
        'uploaded_date' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_user');
    }
}
