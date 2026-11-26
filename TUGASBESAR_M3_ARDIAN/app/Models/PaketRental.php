<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketRental extends Model
{

    public const JENIS     = ['Lepas Kunci', 'All-in', 'Luar Kota'];
    public const FASILITAS = ['Sopir', 'BBM', 'Tol & Parkir', 'Asuransi'];

    protected $fillable = [
        'nama_paket',
        'jenis_paket',
        'durasi',
        'harga',
        'fasilitas',
        'ketentuan',
    ];

    protected $casts = [
        'durasi'    => 'integer',
        'harga'     => 'integer',
        'fasilitas' => 'array',   
    ];
}
