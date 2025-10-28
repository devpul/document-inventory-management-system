<?php

namespace App\Models;

use App\Models\Users;
use App\Models\Departemen;
use App\Models\LicenseRegistration;
use Illuminate\Database\Eloquent\Model;

class Software extends Model
{
    protected $table = 'softwares';

    protected $fillable = [
        'user_id',
        'owner',
        'software_name',
        'vendor_name',
        'category',
        'license_type',
        'edition',
        'version',
        'platform',
    ];

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(Users::class, 'user_id');
    }

    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'departemen_id');
    }

    public function license()
    {
        return $this->hasOne(LicenseRegistration::class, 'software_id');
    }
}
