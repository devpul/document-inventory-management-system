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
        'device_type',
        'brand',
        'model',
        'serial_number',
        'purchase_date',
        'waranty_expiry',
        'status',
        'condition',
    ];

    public $timestamps = false;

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

    public function hardware_spec()
    {
        return $this->hasOne(HardwareSpec::class , 'hardware_id');
    }
}
