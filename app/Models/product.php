<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product extends Model
{
     use HasFactory;

    // Nama tabel (opsional, kalau sama dengan nama model plural, ini bisa di-skip)
    protected $table = 'products';

    // Kolom yang boleh diisi (fillable)
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
    ];
}
