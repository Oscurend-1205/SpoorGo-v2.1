<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopUpHistory extends Model
{
    protected $table = 'top_up_histories';

    protected $fillable = [
        'user_id',
        'amount',
        'payment_method',
        'status',
    ];

    /**
     * Get the user that owns the top up history.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'User_ID');
    }
}
