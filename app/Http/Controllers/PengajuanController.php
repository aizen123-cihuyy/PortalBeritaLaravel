<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        return view('pengajuan.index');
    }
}
