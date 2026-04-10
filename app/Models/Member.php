<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    // Tambahkan 'user_id' di sini bro!
    protected $fillable = [
        'user_id', 
        'name', 
        'email', 
        'phone', 
        'address'
    ];
    
    // ... sisa kode lainnya
}