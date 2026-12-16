<?php

namespace App\Http\Controllers;

use App\Models\Mesyuarat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class MesyuaratController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mesyuarats = Mesyuarat::latest()->paginate(10);
        return view('admin.mesyuarat.index', compact('mesyuarats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mesyuarat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tajuk' => 'required|string|max:255',
            'jenis' => 'required|in:biasa,agung,khas,jawatankuasa',
            'tarikh' => 'required|date|after_or_equal:today',
            'masa' => 'required',
            'tempat' => 'required|string|max:255',
            'status' => 'required|in:akan_datang,sedang_berlangsung,selesai,ditunda',
        ]);

        Mesyuarat::create($validated);

        return redirect()->route('mesyuarat.index')
                        ->with('success', 'Mesyuarat berjaya ditambah.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mesyuarat $mesyuarat)
    {
        return view('admin.mesyuarat.show', compact('mesyuarat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mesyuarat $mesyuarat)
    {
        return view('admin.mesyuarat.edit', compact('mesyuarat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mesyuarat $mesyuarat)
    {
        $validated = $request->validate([
            'tajuk' => 'required|string|max:255',
            'jenis' => 'required|in:biasa,agung,khas,jawatankuasa',
            'tarikh' => 'required|date',
            'masa' => 'required',
            'tempat' => 'required|string|max:255',
            'status' => 'required|in:akan_datang,sedang_berlangsung,selesai,ditunda',
        ]);

        $mesyuarat->update($validated);

        return redirect()->route('mesyuarat.index')
                        ->with('success', 'Mesyuarat berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mesyuarat $mesyuarat)
    {
        // Delete PDF if exists
        if ($mesyuarat->path_surat && Storage::exists($mesyuarat->path_surat)) {
            Storage::delete($mesyuarat->path_surat);
        }
        
        $mesyuarat->delete();

        return redirect()->route('mesyuarat.index')
                        ->with('success', 'Mesyuarat berjaya dipadam.');
    }

    /**
     * Generate Surat Jemputan PDF
     */
    public function generateSurat(Mesyuarat $mesyuarat)
    {
        $data = [
            'mesyuarat' => $mesyuarat,
            'tarikh_surat' => now()->format('d/m/Y'),
            'nama_pengerusi' => 'En. Ahmad Bin Abdullah', // Boleh ambil dari model/konfigurasi
            'jawatan_pengerusi' => 'Pengerusi Jawatankuasa',
        ];

        $pdf = PDF::loadView('admin.mesyuarat.surat_pdf', $data);
        $pdf->setPaper('A4', 'portrait');

        // Save PDF to storage
        $filename = 'surat_jemputan_' . $mesyuarat->id . '_' . date('Ymd_His') . '.pdf';
        $path = 'surat/' . $filename;
        Storage::put($path, $pdf->output());

        // Update path in database
        $mesyuarat->update(['path_surat' => $path]);

        // Download PDF
        return $pdf->download($filename);
    }

    /**
     * Preview Surat
     */
    public function previewSurat(Mesyuarat $mesyuarat)
    {
        $data = [
            'mesyuarat' => $mesyuarat,
            'tarikh_surat' => now()->format('d/m/Y'),
            'nama_pengerusi' => 'En. Ahmad Bin Abdullah',
            'jawatan_pengerusi' => 'Pengerusi Jawatankuasa',
        ];

        return view('admin.mesyuarat.surat_pdf', $data);
    }
}