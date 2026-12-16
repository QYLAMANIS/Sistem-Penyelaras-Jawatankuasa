<?php

namespace App\Http\Controllers;

use App\Models\Fakulti;
use App\Models\Department;
use Illuminate\Http\Request;

class FakultiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        // Get FSKTM fakulti
        $fakulti = Fakulti::where('kod_fakulti', 'FSKTM')->first();
        
        // If no data, create default
        if (!$fakulti) {
            $fakulti = Fakulti::create([
                'kod_fakulti' => 'FSKTM',
                'nama_fakulti' => 'Fakulti Sains Komputer dan Teknologi Maklumat',
                'dekan' => 'Prof. Ts. Dr. Mohd. Farhan bin Md. Fudzee',
                'tahun_penubuhan' => 2002,
                'jumlah_pelajar' => 2500,
                'jumlah_staff_akademik' => 80,
                'jumlah_program' => 8,
                'visi' => 'Menjadi pusat kecemerlangan dalam bidang Teknologi Maklumat dan Komputer yang berteraskan nilai-nilai kemanusiaan pada peringkat antarabangsa.',
                'misi' => 'Melahirkan graduan yang berkualiti, berinovasi, dan berdaya saing dalam bidang ICT melalui pengajaran, penyelidikan, dan perkhidmatan yang cemerlang.',
                'program_sarjana_muda' => "Kejuruteraan Perisian\nSains Komputer\nTeknologi Maklumat\nKeselamatan Siber\nMultimedia",
                'program_siswazah' => "Sarjana Sains Komputer\nSarjana Teknologi Maklumat\nPhD (Doktor Falsafah)",
                'program_diploma' => "Diploma Teknologi Maklumat\nDiploma Sains Komputer",
                'email' => 'fsktm@uthm.edu.my',
                'telefon' => '+607-453 8000',
                'website' => 'fsktm.uthm.edu.my',
                'alamat' => 'Parit Raja, Johor',
                'status' => 'aktif'
            ]);
        }
        
        // Get departments
        $departments = Department::where('status', 'aktif')->get();
        
        return view('faculties', compact('fakulti', 'departments'));
    }
    
    // Optional: Edit fakulti
    public function edit()
    {
        $fakulti = Fakulti::where('kod_fakulti', 'FSKTM')->first();
        return view('fakulti.edit', compact('fakulti'));
    }
    
    // Optional: Update fakulti
public function update(Request $request)
{
    try {
        $fakulti = Fakulti::where('kod_fakulti', 'FSKTM')->first();
        
        if (!$fakulti) {
            return response()->json(['success' => false, 'message' => 'Fakulti not found']);
        }
        
        $fakulti->update([
            'nama_fakulti' => $request->nama_fakulti,
            'alamat' => $request->alamat,
            'tahun_penubuhan' => $request->tahun_penubuhan,
            'dekan' => $request->dekan,
            'email' => $request->email,
            'telefon' => $request->telefon,
            'website' => $request->website,
        ]);
        
        return response()->json([
            'success' => true,
            'nama_fakulti' => $fakulti->nama_fakulti,
            'alamat' => $fakulti->alamat,
            'tahun_penubuhan' => $fakulti->tahun_penubuhan,
            'message' => 'Update successful'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
    public function organisasi()
{
    $fakulti = Fakulti::where('kod_fakulti', 'FSKTM')->first();
    return view('fakulti.organisasi', compact('fakulti'));
}

}