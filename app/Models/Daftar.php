<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; //! relasi ke tabel pasien based on id

class Daftar extends Model
{
    use HasFactory;
    protected $guarded = [];


    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class)->withDefault();
        /* Fungsi withDefault() digunakan pada model di Laravel 
        untuk menetapkan nilai default pada relasi yang mungkin 
        tidak ada. Ini sangat berguna untuk relasi belongsTo, 
        di mana jika relasi tidak ditemukan, Eloquent akan 
        mengembalikan model kosong dengan nilai default yang telah 
        ditentukan, bukan null.*/
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class)->withDefault();
    }
}
