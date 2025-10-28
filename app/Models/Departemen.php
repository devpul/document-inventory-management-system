<?php

namespace App\Models;

use App\Models\Dokumen;
use App\Models\Hardware;
use App\Models\Software;
use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    protected $table = 'departemen';

    public $timestamps = false; // gada timestamps

    protected $fillable = [
        'nama_departemen',
        'deskripsi',
    ];

    // relasi dng dokumen
    public function dokumen()
    {
        return $this->hasOne(Dokumen::class, 'departemen_id');
    }

    // departemen hasMany Hardware
    public function hardware()
    {
        return $this->hasMany(Hardware::class, 'departemen_id');
    }

    // departemen hasOne software
    public function software()
    {
        return $this->hasOne(Software::class, 'software_id');
    }
}
