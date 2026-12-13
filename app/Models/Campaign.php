<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_campaign',
        'gambar',
        'nama_produk',
        'platform',
        'durasi',
        'biaya',
    ];
}