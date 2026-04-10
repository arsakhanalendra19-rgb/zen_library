<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        // Kita buat data dummy dulu agar halaman bisa terbuka
        $members = [
            (object)[ 'id' => 1, 'name' => 'Jennie Ruby', 'email' => 'jennie@zen.com', 'phone' => '08123456', 'address' => 'Seoul' ],
        ];

        return view('admin.members', compact('members'));
    }
}