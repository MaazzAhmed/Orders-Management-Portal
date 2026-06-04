<?php

namespace App\Models;
use App\Models\Order;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;

class OrderRevision extends Model
{
    protected $fillable = [
        'order_id',
        'title',
        'description',
        'posted_date',
        'deadline',
        'status',
        'assigned_to',
        'created_by',
    ];

    protected $casts = [
        'posted_date' => 'datetime',
        'deadline'    => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
