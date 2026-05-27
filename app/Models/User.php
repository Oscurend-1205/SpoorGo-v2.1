<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    const CREATED_AT = 'Created_At';
    const UPDATED_AT = 'Updated_At';

    protected $table = 'users';
    protected $primaryKey = 'User_ID';
    public $timestamps = true; // Laravel handled timestamps

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'Username',
        'Full_Name',
        'Email',
        'Phone',
        'PASSWORD',
        'role',
        'membership_type',
        'Is_Active',
        'google_id',
        'avatar',
        'Email_Verified_At',
        'balance',
    ];

    /**
     * Get all top up history records for the user.
     */
    public function topUpHistories()
    {
        return $this->hasMany(TopUpHistory::class, 'user_id', 'User_ID');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'PASSWORD',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'Is_Active' => 'boolean',
        ];
    }

    /**
     * Laravel searches for 'password' column by default.
     * Overriding to use 'PASSWORD'.
     */
    public function getAuthPassword()
    {
        return $this->PASSWORD;
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isCustomer()
    {
        return $this->role === 'customer';
    }
}