<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'Order_ID';

    protected $fillable = [
        'User_ID', 'Schedule_ID', 'Seat_ID', 'Order_Date', 'Total_Amount', 'Status'
    ];
}
