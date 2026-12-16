<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Mesyuarat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratController extends Controller
{
    public function index()
    {
        $surats = Surat::with(['mesyuarat', 'creator'])
            ->latest()
            ->paginate(10);
            
        return view('surat.index', compact('surats'));
    }

    public function create()
    {
        $mesyuarat = Mesyuarat::with('jawatankuasa')
            ->orderBy('tarikh', 'desc')
            ->get();
            
        return view('surat.create', compact('mesyuarat'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'mesyuarat_id' => 'required|exists:mesyuaraat,id',
            'jenis_surat' => 'required|in:panggilan,minit,edaran,lain',
            'kandungan' => 'required|string|max:255',
            'catatan' => 'nullable|string',
            'include_agenda' => 'nullable|boolean',
            'include_attendance' => 'nullable|boolean',
            'include_minutes' => 'nullable|boolean',
        ]);

        $mesyuarat = Mesyuarat::with(['jawatankuasa', 'agendas', 'kehadirans.user'])
            ->findOrFail($request->mesyuarat_id);

        // Save surat record
        $surat = Surat::create([
            'mesyuarat_id' => $request->mesyuarat_id,
            'kandungan' => $request->kandungan,
            'jenis_surat' => $request->jenis_surat,
            'catatan' => $request->catatan,
            'include_agenda' => $request->has('include_agenda'),
            'include_attendance' => $request->has('include_attendance'),
            'include_minutes' => $request->has('include_minutes'),
            'tarikh_jana' => now(),  // <-- TAMBAH NI
            'created_by' => Auth::id(),
        ]);

        // Generate PDF
        $pdf = $this->generatePdf($surat, $mesyuarat);
        
        // Save PDF file
        $filename = 'surat_' . $surat->id . '_' . time() . '.pdf';
        $path = 'surats/' . $filename;
        Storage::put('public/' . $path, $pdf->output());
        
        // Update surat with file path
        $surat->update(['file_path' => $path]);

        return redirect()->route('surat.show', $surat->id)
            ->with('success', 'Surat berjaya dijana!');
    }

    /**
     * Generate PDF for surat
     */
    private function generatePdf(Surat $surat, Mesyuarat $mesyuarat)
    {
        $data = [
            'surat' => $surat,
            'mesyuarat' => $mesyuarat,
            'jenis_surat_label' => $surat->jenis_surat_label,
        ];

        // Load appropriate template based on letter type
        $view = 'surat.pdf.' . $surat->jenis_surat;
        
        return Pdf::loadView($view, $data)
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'defaultFont' => 'sans-serif',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);
    }

    public function show(Surat $surat)
    {
        $surat->load(['mesyuarat.jawatankuasa', 'creator']);
        return view('surat.show', compact('surat'));
    }

    public function download(Surat $surat)
    {
        if (!$surat->file_path || !Storage::exists('public/' . $surat->file_path)) {
            return back()->with('error', 'Fail PDF tidak dijumpai.');
        }

        return Storage::download('public/' . $surat->file_path, 
            $surat->kandungan . '.pdf');
    }

    public function destroy(Surat $surat)
    {
        // Delete PDF file
        if ($surat->file_path && Storage::exists('public/' . $surat->file_path)) {
            Storage::delete('public/' . $surat->file_path);
        }
        
        $surat->delete();
        
        return redirect()->route('surat.index')
            ->with('success', 'Surat berjaya dipadam.');
    }

    public function arkib()
    {
        $surat = Surat::with(['mesyuarat', 'creator'])
            ->where('status', 'arkib')
            ->latest()
            ->paginate(10);
        
        return view('surat.arkib', compact('surat'));
    }

    public function jana()
    {
        $mesyuarat = Mesyuarat::with('jawatankuasa')
            ->orderBy('tarikh', 'desc')
            ->get();
            
        return view('surat.jana', compact('mesyuarat'));
    }

    public function pilihJenis()
    {
        return view('surat.pilih');
    }
}