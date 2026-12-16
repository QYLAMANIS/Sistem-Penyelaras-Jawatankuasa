<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mesyuarat;
use App\Models\Surat;
use App\Models\KeahlianJawatankuasa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Jawatankuasa;
use App\Models\SuratPelantikan;

class StaffSuratController extends Controller
{

 public function index()
    {
        $staffId = Auth::user()->staff_id;
        
        // ===== 1. AMBIL JAWATANKUASA STAFF =====
        $jawatankuasas = Jawatankuasa::whereHas('staff', function($q) use ($staffId) {
            $q->where('staff.id', $staffId)
              ->where('jawatankuasa_staff.status', 'aktif');
        })->with(['staff' => function($q) use ($staffId) {
            $q->where('staff.id', $staffId)->withPivot('peranan_dalam_jk', 'pemberat');
        }])->get();

        // ===== 2. AMBIL SURAT PELANTIKAN YANG TELAH DITERBITKAN / DITANDATANGANI =====
        // Logic ni penting: Staff hanya nampak surat yang bukan Draf
        $suratPelantikan = SuratPelantikan::where('staff_id', $staffId)
            ->whereIn('status', ['diterbitkan', 'ditandatangani'])
            ->get();

        return view('staff.pelantikan.index', compact('jawatankuasas', 'suratPelantikan'));
    }

    /**
     * Show form to generate letter for staff's committees
     */
    public function jana()
    {
        $staffId = Auth::user()->staff_id;
        
        $committeeIds = KeahlianJawatankuasa::where('staff_id', $staffId)
            ->pluck('jawatankuasa_id')
            ->toArray();
        
        $mesyuarat = Mesyuarat::with(['jawatankuasa'])
            ->whereIn('jawatankuasa_id', $committeeIds)
            ->where('status', '!=', 'batal')
            ->orderBy('tarikh', 'desc')
            ->get();
        
        return view('staff.surat.jana', compact('mesyuarat'));
    }
    
    /**
     * Preview letter before generating PDF
     */
    public function janaSurat($mesyuarat_id)
    {
        $staffId = Auth::user()->staff_id;
        
        $mesyuarat = Mesyuarat::with([
            'jawatankuasa',
            'jawatankuasa.ahli.staff'
        ])->findOrFail($mesyuarat_id);
        
        // Check access
        $isMember = KeahlianJawatankuasa::where('staff_id', $staffId)
            ->where('jawatankuasa_id', $mesyuarat->jawatankuasa_id)
            ->exists();
        
        if (!$isMember) {
            abort(403, 'Anda tidak mempunyai akses ke mesyuarat ini.');
        }
        
        return view('staff.surat.preview', compact('mesyuarat'));
    }
    
    /**
     * Generate PDF letter for staff
     */
    public function generatePDF(Request $request)
    {
        $request->validate([
            'mesyuarat_id' => 'required|exists:mesyuarat,id',
            'jenis_surat' => 'required|in:panggilan,notis,minit,keputusan'
        ]);
        
        $staffId = Auth::user()->staff_id;
        
        $mesyuarat = Mesyuarat::with([
            'jawatankuasa',
            'jawatankuasa.ahli.staff'
        ])->findOrFail($request->mesyuarat_id);
        
        // Check access
        $isMember = KeahlianJawatankuasa::where('staff_id', $staffId)
            ->where('jawatankuasa_id', $mesyuarat->jawatankuasa_id)
            ->exists();
        
        if (!$isMember) {
            abort(403, 'Anda tidak mempunyai akses ke mesyuarat ini.');
        }
        
        $data = [
            'mesyuarat' => $mesyuarat,
            'jenis' => $request->jenis_surat,
            'tarikh_jana' => now()->format('d/m/Y H:i'),
            'jenis_label' => $this->getJenisLabel($request->jenis_surat)
        ];
        
        // Generate PDF
        $pdf = Pdf::loadView('staff.surat.template', $data);
        $pdf->setPaper('A4', 'portrait');
        
        // Create filename
        $nama_fail = 'Surat_' . 
            $this->getJenisLabel($request->jenis_surat) . '_' . 
            str_replace('/', '-', $mesyuarat->bil) . '_' . 
            date('Ymd_His') . '.pdf';
        
        // Save PDF to storage
        $path = 'surat/' . $nama_fail;
        Storage::disk('public')->put($path, $pdf->output());
        
        // Save to database
        $surat = Surat::create([
            'mesyuarat_id' => $mesyuarat->id,
            'jenis_surat' => $request->jenis_surat,
            'kandungan' => 'PDF generated',
            'tarikh_jana' => now(),
            'nama_fail' => $nama_fail,
            'path' => $path,
            'created_by' => Auth::id()
        ]);
        
        return $pdf->download($nama_fail);
    }
    
    /**
     * Display archived letters for staff
     */
    public function arkib()
    {
        $staffId = Auth::user()->staff_id;
        
        $committeeIds = KeahlianJawatankuasa::where('staff_id', $staffId)
            ->pluck('jawatankuasa_id')
            ->toArray();
        
        $surat = Surat::with(['mesyuarat.jawatankuasa'])
            ->whereHas('mesyuarat', function($query) use ($committeeIds) {
                $query->whereIn('jawatankuasa_id', $committeeIds);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('staff.surat.arkib', compact('surat'));
    }
    
    /**
     * Download letter file for staff
     */
    public function download($id)
    {
        $staffId = Auth::user()->staff_id;
        
        $surat = Surat::with(['mesyuarat'])->findOrFail($id);
        
        // Check access
        $committeeIds = KeahlianJawatankuasa::where('staff_id', $staffId)
            ->pluck('jawatankuasa_id')
            ->toArray();
        
        if (!in_array($surat->mesyuarat->jawatankuasa_id, $committeeIds)) {
            abort(403, 'Anda tidak mempunyai akses ke surat ini.');
        }
        
        if (!Storage::disk('public')->exists($surat->path)) {
            return back()->with('error', 'Fail surat tidak dijumpai.');
        }
        
        return response()->download(storage_path('app/public/' . $surat->path), $surat->nama_fail);
    }
    
    /**
     * Get label for letter type
     */
    private function getJenisLabel($jenis)
    {
        $labels = [
            'panggilan' => 'Panggilan Mesyuarat',
            'notis' => 'Notis Mesyuarat',
            'minit' => 'Minit Mesyuarat',
            'keputusan' => 'Keputusan Mesyuarat'
        ];
        
        return $labels[$jenis] ?? $jenis;
    }

        // ===== VIEW SURAT PELANTIKAN DALAM MODAL (STAFF) =====
    // ===== VIEW SURAT PELANTIKAN (UNTUK STAFF) =====
    public function showPelantikan($id)
    {
        $staffId = Auth::user()->staff_id;
        
        // Pastikan staff ni hanya boleh view surat dia sendiri & status dah diterbitkan/ditandatangani
        $surat = SuratPelantikan::with(['jawatankuasa', 'staff', 'pegawaiPengesah'])
            ->where('staff_id', $staffId)
            ->whereIn('status', ['diterbitkan', 'ditandatangani'])
            ->findOrFail($id);

        // Return view yang sama (modal content)
        return view('staff.pelantikan._detail_modal', compact('surat'));
    }

    // ===== PRINT SURAT PELANTIKAN (STAFF) =====
    public function printPelantikan($id)
    {
        $staffId = Auth::user()->staff_id;
        
        $surat = SuratPelantikan::with(['jawatankuasa', 'staff', 'pegawaiPengesah'])
            ->where('staff_id', $staffId)
            ->whereIn('status', ['diterbitkan', 'ditandatangani'])
            ->findOrFail($id);

        return view('staff.pelantikan.print', compact('surat'));
    }

}