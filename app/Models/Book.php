<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama', 'jenis', 'penulis', 'tahun_terbit', 'kondisi', 'sinopsis', 'status'
    ];

    // Relasi: Satu buku bisa memiliki banyak riwayat peminjaman
    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }
}