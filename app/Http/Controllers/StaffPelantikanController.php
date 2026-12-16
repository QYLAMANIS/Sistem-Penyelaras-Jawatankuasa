<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratPelantikan;
use App\Models\Jawatankuasa;
use App\Models\KeahlianJawatankuasa; // Pastikan model ni ada
use Illuminate\Support\Facades\Auth;

class StaffPelantikanController extends Controller
{
    // ========== SENARAI JAWATANKUASA & SURAT STAFF ==========
    public function index()
    {
        $staffId = Auth::user()->staff_id;

        // 1. Ambil semua jawatankuasa yang staff ni aktif
        $jawatankuasas = Jawatankuasa::whereHas('staff', function ($query) use ($staffId) {
            $query->where('staff.id', $staffId)
                  ->where('jawatankuasa_staff.status', 'aktif');
        })->with(['staff' => function ($query) use ($staffId) {
            $query->where('staff.id', $staffId)
                  ->withPivot('peranan_dalam_jk', 'pemberat');
        }])->get();

        // 2. Ambil surat pelantikan untuk staff ni yang BUKAN DRAF (Diterbitkan / Ditandatangani)
        // Staff hanya boleh nampak surat yang dah diterbitkan!
        $suratPelantikan = SuratPelantikan::where('staff_id', $staffId)
            ->whereIn('status', ['diterbitkan', 'ditandatangani'])
            ->get();

        return view('staff.pelantikan.index', compact('jawatankuasas', 'suratPelantikan'));
    }

    // ========== VIEW SURAT DALAM MODAL (STAFF) ==========
    public function show($id)
    {
        $staffId = Auth::user()->staff_id;
        
        $surat = SuratPelantikan::with(['jawatankuasa', 'staff', 'pegawaiPengesah'])
            ->where('staff_id', $staffId)
            ->whereIn('status', ['diterbitkan', 'ditandatangani']) // Staff hanya boleh view yang dah terbit
            ->findOrFail($id);

        return view('staff.pelantikan._detail_modal', compact('surat'));
    }

    // ========== PRINT / PDF SURAT (STAFF) ==========
    public function print($id)
    {
        $staffId = Auth::user()->staff_id;
        
        $surat = SuratPelantikan::with(['jawatankuasa', 'staff', 'pegawaiPengesah'])
            ->where('staff_id', $staffId)
            ->whereIn('status', ['diterbitkan', 'ditandatangani'])
            ->findOrFail($id);

        return view('staff.pelantikan.print', compact('surat'));
    }
}