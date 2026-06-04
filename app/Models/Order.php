<?php

namespace App\Models;

use App\Models\User;
use App\Models\OrderRevision;
use App\Models\OrderChat;
use App\Models\File;
use App\Models\Task;
use App\Models\Department;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderQa;

class Order extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'order_id',
        'order_title',
        // 'client_department_id',
        'progress',
        'status',
        'open_to_freelancers',
        'start_date',
        'deadline',
        'writer_deadline',
        'service_type',
        'product_type',
        'number_of_pages',
        'academic_level',
        'subject_area',
        'referencing_style',
        'number_of_references',
        'preferred_language_style',
        'description',
        'signed',
        'order_country',
        'user_id',
        'department_id',
    ];

    protected $casts = [
        'start_date'     => 'datetime',
        'deadline'       => 'datetime',
        'writer_deadline' => 'datetime',
        'deleted_at'     => 'datetime',
    ];
    // public function client()
    // {
    //     return $this->belongsTo(User::class, 'client_id');
    // }
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // public function logs()
    // {
    //     return $this->hasMany(OrderLog::class);
    // }

    public function teamMembers()
    {
        return $this->belongsToMany(User::class, 'order_team_members')
            ->withPivot('assigned_role', 'status')
            ->withTimestamps();
    }
    public function chats()
    {
        return $this->hasMany(OrderChat::class);
    }
    public function revisions()
    {
        return $this->hasMany(OrderRevision::class);
    }

    public function qas()
    {
        return $this->hasMany(OrderQa::class);
    }
    // ─── Helpers ─────────────────────────────────────────────────────────────

    /**
     * Generate next sequential order ID: #00001, #00002, #00003 ...
     * Last order ka number nikaalte hain aur +1 karte hain.
     */
    public static function generateOrderId(): string
    {
        // Last order_id dhundo (soft deleted bhi include karo taky number skip na ho)
        $last = self::withTrashed()
            ->whereNotNull('order_id')
            ->orderByDesc('id')
            ->value('order_id');

        if ($last) {
            $number = (int) ltrim(str_replace('#', '', $last), '0');
            $next   = $number + 1;
        } else {
            $next = 1;
        }

        return '#' . str_pad($next, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Google Drive folder path for this order: YEAR/MONTH/ORDER_ID
     */
    public function driveFolderPath(): string
    {
        $created = $this->created_at ?? now();
        return $created->format('Y') . '/' . $created->format('F') . '/' . $this->id;
    }
}
