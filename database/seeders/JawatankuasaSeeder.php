<?php

namespace App\Http\Controllers;

use App\Models\Jawatankuasa;
use Illuminate\Http\Request;

class JawatankuasaController extends Controller
{
    public function index()
    {
        // Ambil semua data jawatankuasa
        $jawatankuasas = Jawatankuasa::all();
        
        // Hantar ke view
        return view('jawatankuasa.index', compact('jawatankuasas'));
    }
}