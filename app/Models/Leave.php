<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk diisi (Mass Assignment).
     */
    protected $fillable = [
        'user_id',
        'reason',
        'start_date',
        'end_date',
        'status',
    ];

    /**
     * Relasi: Satu pengajuan cuti dimiliki oleh satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
