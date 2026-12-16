<?php

namespace App\Http\Controllers;

use App\Models\SuratPelantikan;
use App\Models\Jawatankuasa;
use App\Models\Staff;
use App\Models\JawatankuasaStaff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SuratPelantikanController extends Controller
{
    // ========== INDEX ==========
    // ========== INDEX ==========
    public function index(Request $request)
    {
        $query = SuratPelantikan::with(['jawatankuasa', 'staff', 'pegawaiPengesah']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('tajuk', 'like', '%' . $request->search . '%')
                  ->orWhere('no_rujukan', 'like', '%' . $request->search . '%')
                  ->orWhere('peranan', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jawatankuasa_id')) {
            $query->where('jawatankuasa_id', $request->jawatankuasa_id);
        }

        $surat = $query->paginate(10);
        $statuses = ['draf', 'diterbitkan', 'ditandatangani'];

        // ========== AMBIL DATA STAFF YANG TELAH DIASSIGN ==========
        $jawatankuasas = Jawatankuasa::with(['staff' => function ($query) {
            $query->wherePivot('status', 'aktif')
                  ->withPivot('peranan_dalam_jk', 'pemberat', 'tarikh_mula', 'tarikh_tamat', 'catatan', 'status');
        }])->get();

        $allAssignments = DB::table('jawatankuasa_staff')
            ->join('jawatankuasas', 'jawatankuasa_staff.jawatankuasa_id', '=', 'jawatankuasas.id')
            ->join('staff', 'jawatankuasa_staff.staff_id', '=', 'staff.id')
            ->where('jawatankuasa_staff.status', 'aktif')
            ->select(
                'jawatankuasas.nama_jawatankuasa',
                'staff.nama_staff',
                'staff.staff_id',
                'jawatankuasa_staff.peranan_dalam_jk',
                'jawatankuasa_staff.pemberat',
                'jawatankuasa_staff.tarikh_mula',
                'jawatankuasa_staff.tarikh_tamat',
                'jawatankuasa_staff.status'
            )
            ->get();

        // 🔥 KIRAAN UNTUK STATS DI ATAS
        $totalDiterbitkan = SuratPelantikan::where('status', 'diterbitkan')->count();
        $totalDitandatangani = SuratPelantikan::where('status', 'ditandatangani')->count();

        // ✅ SATU RETURN VIEW SAHAJA (GABUNGKAN SEMUA VARIABLE)
        return view('surat-pelantikan.index', compact(
            'surat', 
            'statuses', 
            'jawatankuasas', 
            'allAssignments',
            'totalDiterbitkan',
            'totalDitandatangani'
        ));
    }

    // ========== RINGKASAN JAWATANKUASA ==========
    public function ringkasan($jawatankuasa)
    {
        try {
            $jawatankuasa = Jawatankuasa::with(['staff' => function ($query) {
                $query->wherePivot('status', 'aktif')
                      ->withPivot('peranan_dalam_jk', 'pemberat', 'tarikh_mula', 'tarikh_tamat', 'status');
            }])->findOrFail($jawatankuasa);

            $totalAhli = $jawatankuasa->staff->count();

            // Ambil SEMUA surat pelantikan sedia ada utk JK ini,
            // index by staff_id supaya senang cari (tanpa query berulang dalam loop)
// 🔥 HANYA ambil surat yang berstatus 'diterbitkan' atau 'ditandatangani'
$suratByStaff = SuratPelantikan::where('jawatankuasa_id', $jawatankuasa->id)
    ->whereIn('status', ['diterbitkan', 'ditandatangani'])  // <--- TAMBAH FILTER
    ->get()
    ->keyBy('staff_id');

            $totalSurat = $suratByStaff->count();

            $perananStats = [
                'pengerusi' => $jawatankuasa->staff->filter(function ($staff) {
                    return stripos($staff->pivot->peranan_dalam_jk ?? '', 'pengerusi') !== false;
                })->count(),
                'timbalan' => $jawatankuasa->staff->filter(function ($staff) {
                    return stripos($staff->pivot->peranan_dalam_jk ?? '', 'timbalan') !== false;
                })->count(),
                'setiausaha' => $jawatankuasa->staff->filter(function ($staff) {
                    return stripos($staff->pivot->peranan_dalam_jk ?? '', 'setiausaha') !== false;
                })->count(),
                'ahli' => $jawatankuasa->staff->filter(function ($staff) {
                    return stripos($staff->pivot->peranan_dalam_jk ?? '', 'ahli') !== false;
                })->count(),
            ];

            $data = [
                'id'                => $jawatankuasa->id,
                'nama_jawatankuasa' => $jawatankuasa->nama_jawatankuasa,
                'kod'               => $jawatankuasa->kod ?? '-',
                'status'            => $jawatankuasa->status,
                'total_ahli'        => $totalAhli,
                'total_surat'       => $totalSurat,
                'peranan_stats'     => $perananStats,
                'ahli_list'         => $jawatankuasa->staff->map(function ($staff) use ($suratByStaff) {
                    $surat = $suratByStaff->get($staff->id);
                    return [
                        'id'           => $staff->id,
                        'nama'         => $staff->nama_staff,
                        'peranan'      => $staff->pivot->peranan_dalam_jk ?? 'Ahli',
                        'pemberat'     => $staff->pivot->pemberat ?? 0,
                        'status'       => $staff->pivot->status,
                        'surat_id'     => $surat->id ?? null,
                        'status_surat' => $surat->status ?? null,
                    ];
                }),
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat memuatkan data: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========== STORE ==========
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jawatankuasa_id' => 'required|exists:jawatankuasas,id',
            'staff_id' => 'required|exists:staff,id',
            'peranan' => 'required|string|max:100',
            'tarikh_lantikan' => 'required|date',
            'tarikh_tamat' => 'nullable|date|after_or_equal:tarikh_lantikan',
            'ditandatangani_oleh' => 'nullable|exists:staff,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $staff = Staff::find($request->staff_id);
        $jawatankuasa = Jawatankuasa::find($request->jawatankuasa_id);

        // ✅ AMBIL TARIKH DARI PIVOT TABLE (jawatankuasa_staff) — SUMBER KEBENARAN
        $pivot = JawatankuasaStaff::where('jawatankuasa_id', $request->jawatankuasa_id)
            ->where('staff_id', $request->staff_id)
            ->first();

        $tarikhLantikan = $pivot && $pivot->tarikh_mula
            ? $pivot->tarikh_mula
            : $request->tarikh_lantikan;

        $tarikhTamat = $pivot && $pivot->tarikh_tamat
            ? $pivot->tarikh_tamat
            : $request->tarikh_tamat;

        $ahliBiasa = [];
        if ($request->filled('ahli_biasa_text')) {
            $ahliBiasa = array_filter(array_map('trim', explode("\n", $request->ahli_biasa_text)));
        }

        $ahliEksekutif = [];
        if ($request->filled('ahli_eksekutif_text')) {
            $ahliEksekutif = array_filter(array_map('trim', explode("\n", $request->ahli_eksekutif_text)));
        }

        $surat = SuratPelantikan::create([
            'no_rujukan' => $this->generateNoRujukan($jawatankuasa, $staff),
            'tajuk' => 'Surat Pelantikan ' . $request->peranan . ' ' . ($jawatankuasa->nama_jawatankuasa ?? ''),
            'jawatankuasa_id' => $request->jawatankuasa_id,
            'staff_id' => $request->staff_id,
            'peranan' => $request->peranan,
            'pengerusi' => $staff->nama_staff ?? $staff->nama ?? '',
            'setiausaha' => $request->setiausaha ?? '',
            'timbalan_pengerusi' => $request->timbalan_pengerusi ?? '',
            'ahli_biasa' => $ahliBiasa,
            'ahli_eksekutif' => $ahliEksekutif,
            'tarikh_lantikan' => $tarikhLantikan,
            'tarikh_tamat' => $tarikhTamat,
            'tempat' => $request->tempat,
            'keterangan' => $request->keterangan,
            'ditandatangani_oleh' => $request->ditandatangani_oleh,
            'status' => 'draf'
        ]);

return redirect()->route('surat-pelantikan.index')
                 ->with('success', 'Surat pelantikan berjaya dicipta!')
                 ->with('auto_view_surat_id', $surat->id); // Hantar ID surat
    }

public function show(SuratPelantikan $suratPelantikan)
{
    $suratPelantikan->load(['jawatankuasa', 'staff', 'pegawaiPengesah']);
    return view('surat-pelantikan.show', compact('suratPelantikan'));
}
    // ========== EDIT FORM ==========
    public function editForm(SuratPelantikan $suratPelantikan)
    {
        $suratPelantikan->load(['jawatankuasa', 'staff', 'pegawaiPengesah']);
        $jawatankuasas = Jawatankuasa::where('status', 'aktif')->get();
        $staff = Staff::where('status', 'aktif')->get();

        return view('surat-pelantikan._edit_form', compact('suratPelantikan', 'jawatankuasas', 'staff'));
    }

    // ========== UPDATE ==========
    public function update(Request $request, SuratPelantikan $suratPelantikan)
    {
        $validator = Validator::make($request->all(), [
            'jawatankuasa_id' => 'required|exists:jawatankuasas,id',
            'staff_id' => 'required|exists:staff,id',
            'peranan' => 'required|string|max:100',
            'tarikh_lantikan' => 'required|date',
            'tarikh_tamat' => 'nullable|date|after_or_equal:tarikh_lantikan',
            'ditandatangani_oleh' => 'nullable|exists:staff,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $staff = Staff::find($request->staff_id);

        // ✅ AMBIL TARIKH DARI PIVOT TABLE
        $pivot = JawatankuasaStaff::where('jawatankuasa_id', $request->jawatankuasa_id)
            ->where('staff_id', $request->staff_id)
            ->first();

        $tarikhLantikan = $pivot && $pivot->tarikh_mula
            ? $pivot->tarikh_mula
            : $request->tarikh_lantikan;

        $tarikhTamat = $pivot && $pivot->tarikh_tamat
            ? $pivot->tarikh_tamat
            : $request->tarikh_tamat;

        $ahliBiasa = [];
        if ($request->filled('ahli_biasa_text')) {
            $ahliBiasa = array_filter(array_map('trim', explode("\n", $request->ahli_biasa_text)));
        }

        $ahliEksekutif = [];
        if ($request->filled('ahli_eksekutif_text')) {
            $ahliEksekutif = array_filter(array_map('trim', explode("\n", $request->ahli_eksekutif_text)));
        }

        $suratPelantikan->update([
            'jawatankuasa_id' => $request->jawatankuasa_id,
            'staff_id' => $request->staff_id,
            'peranan' => $request->peranan,
            'pengerusi' => $staff->nama_staff ?? $staff->nama ?? '',
            'setiausaha' => $request->setiausaha ?? '',
            'timbalan_pengerusi' => $request->timbalan_pengerusi ?? '',
            'ahli_biasa' => $ahliBiasa,
            'ahli_eksekutif' => $ahliEksekutif,
            'tarikh_lantikan' => $tarikhLantikan,
            'tarikh_tamat' => $tarikhTamat,
            'tempat' => $request->tempat,
            'keterangan' => $request->keterangan,
            'status' => $request->status ?? 'draf',
            'ditandatangani_oleh' => $request->ditandatangani_oleh
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Surat pelantikan berjaya dikemas kini!',
            'surat' => $suratPelantikan->load(['jawatankuasa', 'staff', 'pegawaiPengesah'])
        ]);
    }

    // ========== DESTROY ==========
    public function destroy(SuratPelantikan $suratPelantikan)
    {
        $suratPelantikan->delete();
        return response()->json([
            'success' => true,
            'message' => 'Surat pelantikan berjaya dipadam!'
        ]);
    }

    // ========== PRINT ==========
    public function print(SuratPelantikan $suratPelantikan)
    {
        $suratPelantikan->load(['jawatankuasa', 'staff', 'pegawaiPengesah']);
        return view('surat-pelantikan.print', compact('suratPelantikan'));
    }

    // ========== EXPORT PDF ==========
    public function exportPdf(SuratPelantikan $suratPelantikan)
    {
        $suratPelantikan->load(['jawatankuasa', 'staff', 'pegawaiPengesah']);
        $pdf = Pdf::loadView('surat-pelantikan.print', compact('suratPelantikan'));
        return $pdf->download('surat-pelantikan-' . $suratPelantikan->no_rujukan . '.pdf');
    }

    // ========== GENERATE NO RUJUKAN ==========
    private function generateNoRujukan($jawatankuasa = null, $ahli = null)
    {
        $year = date('Y');
        $month = date('m');
        $last = SuratPelantikan::latest()->first();

        if ($last && $last->no_rujukan) {
            $lastNumber = (int) substr($last->no_rujukan, -3);
            $sequence = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $sequence = '001';
        }

        // Jika ada jawatankuasa dan ahli, buat no rujukan yang lebih spesifik
        if ($jawatankuasa && $ahli) {
            $jkCode = strtoupper(substr($jawatankuasa->nama_jawatankuasa ?? 'JK', 0, 3));
            $staffId = $ahli->staff_id ?? '000';
            return "SP/{$jkCode}/{$staffId}/{$year}/{$month}/{$sequence}";
        }

        return "SP/FSKTM/{$year}/{$month}/{$sequence}";
    }

    // ========== QUICK CREATE ==========
public function createQuick(Request $request)
{
    $staff = Staff::find($request->staff_id);
    $jawatankuasa = Jawatankuasa::find($request->jawatankuasa_id);
    $peranan = $request->peranan;
    
    // ✅ AMBIL TARIKH DARI PIVOT TABLE
    $pivot = DB::table('jawatankuasa_staff')
        ->where('jawatankuasa_id', $jawatankuasa->id)
        ->where('staff_id', $staff->id)
        ->first();
    
    $tarikhLantikan = $pivot && $pivot->tarikh_mula 
        ? $pivot->tarikh_mula 
        : now()->format('Y-m-d');
    
    $tarikhTamat = $pivot && $pivot->tarikh_tamat 
        ? $pivot->tarikh_tamat 
        : null;
    
    $dekan = Staff::where('nama_staff', 'LIKE', '%Farhan%')
                  ->orWhere('staff_id', '1364')
                  ->first();

    // ✅ PASTIKAN SEMUA VARIABLE DIHANTAR
    return view('surat-pelantikan._quick_form', compact(
        'staff', 
        'jawatankuasa', 
        'peranan', 
        'dekan',
        'tarikhLantikan',
        'tarikhTamat'
    ));
}
    public function terbitkanSemua(Jawatankuasa $jawatankuasa)
{
    $jawatankuasa->load(['staff' => function ($q) {
        $q->wherePivot('status', 'aktif');
    }]);

    $bilTerbit = 0;
    $bilLangkau = 0;
    $bilUpdate = 0;

    foreach ($jawatankuasa->staff as $ahli) {
        // Cari surat sedia ada untuk ahli ini
        $surat = SuratPelantikan::where('jawatankuasa_id', $jawatankuasa->id)
            ->where('staff_id', $ahli->id)
            ->first();

        if ($surat) {
            // 🔥 Jika surat berstatus 'draf', update ke 'diterbitkan'
            if ($surat->status === 'draf') {
                $surat->update([
                    'status' => 'diterbitkan',
                    'tarikh_lantikan' => $ahli->pivot->tarikh_mula ?? now(),
                    'tarikh_tamat' => $ahli->pivot->tarikh_tamat ?? null,
                    'no_rujukan' => $this->generateNoRujukan($jawatankuasa, $ahli),
                ]);
                $bilUpdate++;
            } else {
                $bilLangkau++;
            }
            continue;
        }

        // Tiada surat - buat baru
        SuratPelantikan::create([
            'jawatankuasa_id' => $jawatankuasa->id,
            'staff_id'        => $ahli->id,
            'peranan'         => $ahli->pivot->peranan_dalam_jk ?? 'Ahli',
            'tarikh_lantikan' => $ahli->pivot->tarikh_mula ?? now(),
            'tarikh_tamat'    => $ahli->pivot->tarikh_tamat ?? null,
            'status'          => 'diterbitkan',
            'no_rujukan'      => $this->generateNoRujukan($jawatankuasa, $ahli),
        ]);

        $bilTerbit++;
    }

    return response()->json([
        'success' => true,
        'message' => "{$bilTerbit} surat baru diterbitkan, {$bilUpdate} surat draf dikemaskini ke diterbitkan."
            . ($bilLangkau > 0 ? " {$bilLangkau} ahli dilangkau (sudah diterbitkan/ditandatangani)." : ''),
        'bil_terbit'  => $bilTerbit,
        'bil_update'  => $bilUpdate,
        'bil_langkau' => $bilLangkau,
    ]);
}
    // ========== TERBITKAN SURAT INDIVIDU ==========
public function terbitkan($id)
{
    $surat = SuratPelantikan::findOrFail($id);
    
    if ($surat->status !== 'draf') {
        return response()->json([
            'success' => false,
            'message' => 'Surat ini sudah diterbitkan atau ditandatangani.'
        ], 422);
    }
    
    $surat->update([
        'status' => 'diterbitkan',
        'no_rujukan' => $this->generateNoRujukan(
            $surat->jawatankuasa, 
            $surat->staff
        )
    ]);
    
    return response()->json([
        'success' => true,
        'message' => 'Surat pelantikan berjaya diterbitkan!',
        'surat' => $surat->load(['jawatankuasa', 'staff'])
    ]);
}
    public function showAjax($id)
{
    $surat = SuratPelantikan::with(['staff', 'jawatankuasa'])->findOrFail($id);
    return view('surat-pelantikan._ajax_content', compact('surat'));
}

// ========== TINDAKAN PANTAS (FLAT VIEW MERENTASI SEMUA JK) ==========
public function tindakanPantas(Request $request)
{
    $statusFilter = $request->input('status', '');
    $jkFilter = $request->input('jawatankuasa_id', '');

    $assignmentsQuery = DB::table('jawatankuasa_staff')
        ->join('jawatankuasas', 'jawatankuasa_staff.jawatankuasa_id', '=', 'jawatankuasas.id')
        ->join('staff', 'jawatankuasa_staff.staff_id', '=', 'staff.id')
        ->leftJoin('surat_pelantikans', function ($join) {
            $join->on('surat_pelantikans.jawatankuasa_id', '=', 'jawatankuasa_staff.jawatankuasa_id')
                 ->on('surat_pelantikans.staff_id', '=', 'jawatankuasa_staff.staff_id');
        })
        ->where('jawatankuasa_staff.status', 'aktif')
        ->select(
            'jawatankuasa_staff.jawatankuasa_id',
            'jawatankuasa_staff.staff_id',
            'jawatankuasas.nama_jawatankuasa',
            'staff.nama_staff',
            'jawatankuasa_staff.peranan_dalam_jk',
            'surat_pelantikans.id as surat_id',
            'surat_pelantikans.status as status_surat',
            'surat_pelantikans.no_rujukan'
        );

    if ($jkFilter) {
        $assignmentsQuery->where('jawatankuasa_staff.jawatankuasa_id', $jkFilter);
    }

    $assignments = $assignmentsQuery
        ->orderBy('jawatankuasas.nama_jawatankuasa')
        ->orderBy('staff.nama_staff')
        ->get();

    if ($statusFilter) {
        $assignments = $assignments->filter(function ($a) use ($statusFilter) {
            $s = $a->status_surat ?? 'tiada';
            return $s === $statusFilter;
        })->values();
    }

    $allJawatankuasa = Jawatankuasa::where('status', 'aktif')
        ->orderBy('nama_jawatankuasa')
        ->get();

    return view('surat-pelantikan.tindakan-pantas', compact(
        'assignments', 'allJawatankuasa', 'statusFilter', 'jkFilter'
    ));
}

// ========== TERBIT BULK (LINTAS JK, IKUT PILIHAN CHECKBOX) ==========
public function terbitBulk(Request $request)
{
    $request->validate([
        'items' => 'required|array',
        'items.*.jawatankuasa_id' => 'required|exists:jawatankuasas,id',
        'items.*.staff_id' => 'required|exists:staff,id',
    ]);

    $bilTerbit = 0;
    $bilUpdate = 0;
    $bilLangkau = 0;

    foreach ($request->items as $item) {
        $jkId = $item['jawatankuasa_id'];
        $staffId = $item['staff_id'];

        $pivot = DB::table('jawatankuasa_staff')
            ->where('jawatankuasa_id', $jkId)
            ->where('staff_id', $staffId)
            ->first();

        $jawatankuasa = Jawatankuasa::find($jkId);
        $staff = Staff::find($staffId);

        $surat = SuratPelantikan::where('jawatankuasa_id', $jkId)
            ->where('staff_id', $staffId)
            ->first();

        if ($surat) {
            if ($surat->status === 'draf') {
                $surat->update([
                    'status' => 'diterbitkan',
                    'no_rujukan' => $this->generateNoRujukan($jawatankuasa, $staff),
                ]);
                $bilUpdate++;
            } else {
                $bilLangkau++;
            }
            continue;
        }

        SuratPelantikan::create([
            'jawatankuasa_id' => $jkId,
            'staff_id' => $staffId,
            'peranan' => $pivot->peranan_dalam_jk ?? 'Ahli',
            'tarikh_lantikan' => $pivot->tarikh_mula ?? now(),
            'tarikh_tamat' => $pivot->tarikh_tamat ?? null,
            'status' => 'diterbitkan',
            'no_rujukan' => $this->generateNoRujukan($jawatankuasa, $staff),
        ]);
        $bilTerbit++;
    }

    return response()->json([
        'success' => true,
        'message' => "{$bilTerbit} surat baru diterbitkan, {$bilUpdate} draf dikemaskini, {$bilLangkau} dilangkau (sudah diterbitkan/ditandatangani).",
    ]);
}

// ========== CETAK BULK (GABUNG BEBERAPA SURAT DALAM SATU PAPARAN) ==========
public function cetakBulk(Request $request)
{
    $ids = array_filter(explode(',', $request->input('ids', '')));

    $suratList = SuratPelantikan::with(['jawatankuasa', 'staff', 'pegawaiPengesah'])
        ->whereIn('id', $ids)
        ->orderBy('jawatankuasa_id')
        ->get();

    return view('surat-pelantikan.print-bulk', compact('suratList'));
}


}