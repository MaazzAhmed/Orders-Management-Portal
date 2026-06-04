<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;
class OrderQa extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'user_id',
        'description',
        'posted_date',
    ];

    protected $casts = [
        'posted_date' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
