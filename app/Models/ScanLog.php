<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScanLog extends Model
{
    use HasFactory;

    protected $table = 'scan_logs';
    
    // Timestamps are now true (default), but explicit declaration is good
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'image_path',
        'qr_result',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
