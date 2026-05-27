<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;
    
    // Secara default, Laravel mencari tabel 'schedules'
    protected $table = 'schedules'; 
    
    protected $primaryKey = 'Schedule_ID'; // Primary key sesuai skema [cite: 18]

    protected $fillable = [
        'Train_Number', 'Departure_Station', 'Arrival_Station', 'Departure_Time', 'Arrival_Time', 'Price_Per_Seat', 'Total_Seats'
    ];
}