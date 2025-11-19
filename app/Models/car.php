<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        // sesuaikan dengan kolom tabel cars Anda
        'nama_mobil', 'merk', 'plat_nomor', 'harga', 'status'
    ];
}