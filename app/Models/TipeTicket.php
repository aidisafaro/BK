<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeTicket extends Model
{
    protected $table = 'tipe_tikets';
    
    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }
}
