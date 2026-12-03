<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    public function index() {
        return view('admin.buku.index');
    }

    public function store(Request $request) {
        $bukus = DB::table('bukus')->get();
    }
}
