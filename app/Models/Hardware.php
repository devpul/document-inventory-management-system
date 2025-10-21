<?php

namespace App\Models;

use App\Models\Users;
use Illuminate\Database\Eloquent\Model;

use App\Models\Departemen;

class Hardware extends Model
{
    protected $table = 'hardware';

    protected $fillable = [
        'user_id',
        'departemen_id',
        'ip_address',
        'nama_pc',
        'memori',
        'model',
        'merk',
        'kondisi',
        'tipe_monitor',
        'jenis',
    ];

    // hardware belongs to user
    public function user()
    {
        return $this->belongsTo(Users::class, 'user_id');
    }

    // hardware belongs to departemen
    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'departemen_id');
    }
}
