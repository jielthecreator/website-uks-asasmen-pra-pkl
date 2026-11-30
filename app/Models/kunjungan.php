<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kunjungan extends Model
{
    protected $fillable = ['siswa_id', 
    'obat_id', 
    'tanggal_kunjungan', 
    'keluhan',
     'jumlah_obat'];
}
