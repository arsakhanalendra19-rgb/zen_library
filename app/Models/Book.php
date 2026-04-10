<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    // PERBAIKAN: Ubah 'category' menjadi 'category_id'
    protected $fillable = [
        'title', 
        'author', 
        'category', // <-- Ini yang benar
        'stock', 
        'synopsis', 
        'cover'
    ];

    /**
     * Relasi ke Tabel Categories
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Relasi ke Tabel Transactions
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function wishlistedBy()
{
    return $this->belongsToMany(User::class, 'wishlists');
}
}