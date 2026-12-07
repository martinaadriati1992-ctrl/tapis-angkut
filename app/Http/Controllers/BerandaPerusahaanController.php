<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaPerusahaanController extends Controller
{
    public function index()
    {
        return view('perusahaan.beranda_index');
    }
}
