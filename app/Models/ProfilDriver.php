<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilDriver extends Model
{
    protected $table = 'profil_driver';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nama',
        'nomor_sim',
        'status',
        'kontak',
    ];
}