<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HardwareSpec extends Model
{
    protected $table = 'hardware_spec';

    protected $fillable = [
        'hardware_id',
        'cpu',
        'memory',
        'storage',
        'os_version',
        'gpu',
        'ip_address',
        'mac_address',
    ];

    public $timestamps = false;

    public function hardware()
    {
        return $this->belongsTo(Hardware::class, 'hardware_id');
    }
}
