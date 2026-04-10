<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // Kode harus di dalam sini
    protected $fillable = ['title', 'author', 'category', 'stock', 'cover'];
}