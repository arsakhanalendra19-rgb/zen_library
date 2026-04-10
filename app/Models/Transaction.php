<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi (mass assignable)
  protected $fillable = [
    'book_id',
    'member_id', // Gunakan member_id sesuai database kamu
    'status',
    'borrow_date',
    'return_date'   
];

    /**
     * Relasi ke model Book
     * Satu transaksi memiliki satu buku
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Relasi ke model User
     * Satu transaksi dilakukan oleh satu user (siswa)
     */
 public function member() // Ubah nama fungsi dari user jadi member
{
    return $this->belongsTo(Member::class, 'member_id');
}
}