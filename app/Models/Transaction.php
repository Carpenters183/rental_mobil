<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'laptop_id',
        'user_id',
        'nama',
        'hp',
        'jumlah',
        'durasi',
        'durasi_type',
        'total_price',
        'denda',
        'status',
        'tgl_mulai',
        'tgl_selesai',
        'tgl_pengembalian',
        'kondisi_barang',
        'catatan_pengembalian',
        'ktp_path',
        'catatan',
        'foto_pengembalian',
        'rating', // Tambahkan ini
        'komentar', // Tambahkan ini
        'admin_reply_rating' // Tambahkan ini
    ];

    public function laptop() {
        return $this->belongsTo(Laptop::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    // Scope untuk transaksi yang memiliki rating
    public function scopeHasRating($query)
    {
        return $query->whereNotNull('rating')
                    ->whereNotNull('komentar')
                    ->where('rating', '>', 0);
    }

    // Scope untuk transaksi yang belum dibalas admin
    public function scopeUnreplied($query)
    {
        return $query->hasRating()
                    ->whereNull('admin_reply_rating');
    }

    // Accessor untuk menampilkan bintang rating
    public function getStarsAttribute()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->rating) {
                $stars .= '★';
            } else {
                $stars .= '☆';
            }
        }
        return $stars;
    }
}