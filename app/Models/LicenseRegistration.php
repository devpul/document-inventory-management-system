<?php

namespace App\Models;

use App\Models\Software;
use Illuminate\Database\Eloquent\Model;

class LicenseRegistration extends Model
{
    protected $table = 'license_registration';

    protected $fillable = [
        'software_id',
        'license_key',
        'qty_purchased',
        'qty_assigned',
        'start_date',
        'expire_date',
        'cost',
        'status',
    ];

    public $timestamps = false;

    // license hasOne software
    public function license()
    {
        return $this->belongsTo(Software::class, 'software_id');
    }
}

