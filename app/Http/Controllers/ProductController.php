<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // เพิ่มฟังก์ชันนี้เข้าไป
    public function create()
    {
        return view('products.form');
    }
}
