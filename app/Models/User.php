<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Mail\ResetPasswordMail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
 use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role_id',
        'department_id',
        'phone_number',
        'level',
        'client_company',
        'status',
        'suspend_reason',
        'gender',
        'bio',
        'profile_image',
        'last_login_at',
        'last_login_ip',
        'suspend_reason',
        'google2fa_secret',
        'google2fa_confirmed',
        'two_factor_code',
        'two_factor_expires_at',


    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'google2fa_secret',
    ];

    // Profile image ka full URL milega
    public function getProfileImageUrlAttribute(): string
    {
        return $this->profile_image
            ? asset('storage/' . $this->profile_image)
            : asset('assets/images/default-avatar.png');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at'         => 'datetime',
            'two_factor_expires_at' => 'datetime',
            'google2fa_confirmed'   => 'boolean',
        ];
    }
    public function sendPasswordResetNotification($token)
    {
        Mail::to($this->email)->send(new ResetPasswordMail($token, $this->email));
    }


    // public function role()
    // {
    //     return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'role_id');
    // }
    public function primaryRole()
{
    return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'role_id');
}

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function clientOrders()
    {
        return $this->hasMany(Order::class, 'client_id');
    }
}
