<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    protected $table = 'wisatas';

    protected $fillable = [
        'nama',
        'slug',
        'kategori',
        'lokasi',
        'harga',
        'deskripsi',
        'gambar',
    ];

    public function getHargaTiketAttribute(): int
    {
        $price = trim((string) $this->harga);
        $price = preg_replace('/^Rp\s*/i', '', $price);

        if (preg_match('/^(\d+)\.00$/', $price, $matches)) {
            return (int) $matches[1] * 1000;
        }

        $digits = preg_replace('/\D+/', '', $price);

        return $digits === '' ? 0 : (int) $digits;
    }
}
