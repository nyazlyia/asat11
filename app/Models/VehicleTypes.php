<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleTypes extends Model
{
    protected $fillable = [
        'type',
        'perjam_pertama',
        'perjam_berikutnya',
        'max_perhari'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'id_jenis');
    }
}
