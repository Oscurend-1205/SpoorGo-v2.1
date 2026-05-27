<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalStasiun extends Model
{
    use HasFactory;
    
    // Kita harus menentukan nama tabel karena tidak mengikuti konvensi (jadwal_stasiun bukan jadwal_stasiuns)
    protected $table = 'jadwal_stasiun'; 
    
    // Asumsi primary key-nya adalah 'id' sesuai skema [cite: 15]
    protected $primaryKey = 'id'; 
    
    protected $fillable = [
        'nama_kereta', 'stasiun_keberangkatan', 'stasiun_tujuan', 'jam_keberangkatan', 'jam_tiba', 'stasiun_disinggahi'
    ];
    
    // Nonaktifkan timestamps jika tabel ini tidak memiliki kolom created_at dan updated_at
    public $timestamps = false; 
}