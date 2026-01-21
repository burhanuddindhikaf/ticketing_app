<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipePembayaran extends Model
{
    use HasFactory;

    // Nama tabel (karena tidak jamak: tipe_pembayaran)
    protected $table = 'tipe_pembayaran';

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'nama',
    ];
}
