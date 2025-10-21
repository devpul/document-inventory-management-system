<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Dokumen;
use App\Models\Hardware;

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
}
