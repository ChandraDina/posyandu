<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }


    public function admin() {
    // 1. Ambil semua data user dari database
    $users = User::all(); 

    // 2. Berikan variabel $users tersebut ke halaman auth.admin
    return view('auth.admin', compact('users')); 
}
}
