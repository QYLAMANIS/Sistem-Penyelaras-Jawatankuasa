<?php

namespace App\Http\Controllers;

use App\Models\Jawatankuasa;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\JawatankuasaImport;
use App\Models\Peranan; 
use App\Models\JawatanTersedia;
use App\Models\Keahlian;
use App\Models\User;
use App\Models\JenisJawatan; 
use App\Models\Jawatan;  
use App\Models\PerananJawatankuasa;  

class JawatankuasaController extends Controller
{

public function assign(Jawatankuasa $jawatankuasa)
{
    // Get all positions (jawatan)
    $jawatanList = Jawatan::orderBy('nama_jawatan', 'asc')->get();
    
    // Get peranan options
    $perananOptions = collect([
        (object) ['nama_peranan' => 'Pengerusi', 'default_pemberat' => 5],
        (object) ['nama_peranan' => 'Timbalan Pengerusi', 'default_pemberat' => 4],
        (object) ['nama_peranan' => 'Setiausaha', 'default_pemberat' => 4],
        (object) ['nama_peranan' => 'AJK', 'default_pemberat' => 3],
        (object) ['nama_peranan' => 'Ahli', 'default_pemberat' => 2],
        (object) ['nama_peranan' => 'Penyelaras', 'default_pemberat' => 3],
        (object) ['nama_peranan' => 'Felo', 'default_pemberat' => 2],
        (object) ['nama_peranan' => 'Ex-Officio', 'default_pemberat' => 1],
    ]);
    
    // Get ALL active staff
    $allStaff = Staff::where('status', 'aktif')
        ->orderBy('nama_staff')
        ->get();
    
    // Get assigned staff IDs for this committee (using DB to avoid ambiguity)
    $assignedStaffIds = DB::table('jawatankuasa_staff')
        ->where('jawatankuasa_id', $jawatankuasa->id)
        ->where('status', 'aktif')
        ->pluck('staff_id')
        ->toArray();
    
    // Prepare staff list with assignment status
    $availableStaff = $allStaff->map(function($staff) use ($assignedStaffIds, $jawatankuasa) {
        $isAssigned = in_array($staff->id, $assignedStaffIds);
        
        // Get current roles using DB (explicit table names)
        $currentRoles = DB::table('jawatankuasa_staff')
            ->where('jawatankuasa_id', $jawatankuasa->id)
            ->where('staff_id', $staff->id)
            ->where('status', 'aktif')
            ->pluck('peranan_dalam_jk')
            ->implode(', ');
        
        return (object) [
            'id' => $staff->id,
            'nama_staff' => $staff->nama_staff,
            'staff_id' => $staff->staff_id,
            'jawatan' => $staff->jawatan ?? 'Staff',
            'is_assigned' => $isAssigned,
            'current_roles' => $currentRoles,
            'department' => $staff->department->name ?? ''
        ];
    });
    
    // Get assigned staff with pivot data for table display
    $assignedStaffWithPivot = $jawatankuasa->staff()
        ->wherePivot('status', 'aktif')
        ->get();
    
    return view('jawatankuasas.assign', compact(
        'jawatankuasa', 
        'jawatanList', 
        'availableStaff',
        'assignedStaffWithPivot',
        'perananOptions'
    ));
}
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        // Get filter parameters
        $groupFilter = $request->input('group');
        $searchTerm = $request->input('search');
        
        // Build query for jawatankuasas - dengan eager load staff count
        $query = Jawatankuasa::withCount('staff');
        
        // Apply group filter if exists
        if ($groupFilter) {
            $query->where('group', $groupFilter);
        }
        
        // Apply search filter if exists
        if ($searchTerm) {
            $query->where(function($q) use ($searchTerm) {
                $q->where('nama_jawatankuasa', 'LIKE', '%' . $searchTerm . '%')
                    ->orWhere('kod_jawatankuasa', 'LIKE', '%' . $searchTerm . '%');
            });
        }
        
        // Get paginated results
        $jawatankuasas = $query->orderBy('sort_order')
            ->orderBy('nama_jawatankuasa')
            ->paginate(12);
            
        // Get all groups with count for dropdown - STANDARDIZE GROUP NAMES
        $groups = Jawatankuasa::where('status', 'aktif')
                    ->select('group', DB::raw('count(*) as total'))
                    ->whereNotNull('group')
                    ->groupBy('group')
                    ->orderBy('group')
                    ->get()
                    ->map(function($item) {
                        // Standardize group names for display
                        $standardGroup = $this->standardizeGroupName($item->group);
                        return (object)[
                            'original' => $item->group,
                            'display' => $standardGroup,
                            'total' => $item->total
                        ];
                    });
            
        // Get unique standardized groups for filter dropdown
        $uniqueGroups = $groups->unique('display')->values();
        
        // Total all active jawatankuasa (with search filter applied)
        $totalQuery = Jawatankuasa::where('status', 'aktif');
        if ($searchTerm) {
            $totalQuery->where(function($q) use ($searchTerm) {
                $q->where('nama_jawatankuasa', 'LIKE', '%' . $searchTerm . '%')
                    ->orWhere('kod_jawatankuasa', 'LIKE', '%' . $searchTerm . '%');
            });
        }
        $totalJawatankuasas = $totalQuery->count();
  
        $totalJawatankuasa = Jawatankuasa::where('group', 'Jawatankuasa')->count();
        $totalAkademik = Jawatankuasa::where('group', 'Akademik')->count();
        
      return view('jawatankuasas.index', compact('jawatankuasas', 'uniqueGroups', 'totalJawatankuasas', 'groupFilter', 'searchTerm', 'totalJawatankuasa', 'totalAkademik'));
    }
    
    // Helper function to standardize group names
    private function standardizeGroupName(?string $group): string
    {
        if ($group === null || $group === '') {
            return 'Lain-lain';
        }
        
        $mapping = [
            'TIMBALAN DEKAN HEPA (HEP)' => 'TIMBALAN DEKAN HEPA (HEP)',
            'TIMBALAN DEKAN HEPA (HEPA)' => 'TIMBALAN DEKAN HEPA (HEP)',
            'TIMBALAN DEKAN HEPA' => 'TIMBALAN DEKAN HEPA (HEP)',
            'TIMBALAN DEKAN (HEP)' => 'TIMBALAN DEKAN HEPA (HEP)',
            'TIMBALAN DEKAN (Akademik & Antarabangsa)' => 'TIMBALAN DEKAN (Akademik & Antarabangsa)',
            'TIMBALAN DEKAN AA' => 'TIMBALAN DEKAN (Akademik & Antarabangsa)',
            'TIMBALAN DEKAN (Penyelidikan & Perkongsian)' => 'TIMBALAN DEKAN (Penyelidikan & Perkongsian)',
            'TIMBALAN DEKAN PPP' => 'TIMBALAN DEKAN (Penyelidikan & Perkongsian)',
            'JK Pengurusan' => 'JK Pengurusan',
            'JK Akademik' => 'JK Akademik',
            'JK Siswazah' => 'JK Siswazah',
            'JK Pemeriksa' => 'JK Pemeriksa',
            'JK Staf' => 'JK Staf',
            'JK Aset' => 'JK Aset',
            'JK Keselamatan' => 'JK Keselamatan',
            'JK Teknikal' => 'JK Teknikal',
            'JK Risiko' => 'JK Risiko',
            'JK Tenaga' => 'JK Tenaga',
            'JK HEPA' => 'JK HEPA',
            'JK EKSA' => 'JK EKSA',
            'JK Kurikulum' => 'JK Kurikulum',
            'JK Jadual' => 'JK Jadual',
            'JK Pelajar' => 'JK Pelajar',
            'JK Kualiti' => 'JK Kualiti',
            'Academy' => 'Academy',
            'JK Pembelajaran' => 'JK Pembelajaran',
            'JK Projek' => 'JK Projek',
            'JK STEM' => 'JK STEM',
            'JK Industri' => 'JK Industri',
            'JK Promosi' => 'JK Promosi',
            'JK Inovasi' => 'JK Inovasi',
            'JK Penerbitan' => 'JK Penerbitan',
            'JK Audit' => 'JK Audit',
            'JK Pembangunan' => 'JK Pembangunan',
            'JK Penyelidikan' => 'JK Penyelidikan',
            'Research Center' => 'Research Center',
            'Research Group' => 'Research Group',
        ];
        
        return $mapping[$group] ?? $group;
    }
    
    public function create()
    {
        return view('jawatankuasas.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'kod_jawatankuasa' => 'required|unique:jawatankuasas',
            'nama_jawatankuasa' => 'required',
            'group' => 'required',
            'peringkat_jawatankuasa' => 'nullable|string',
            'pemberat_jawatankuasa' => 'nullable|integer|min:1|max:10',
            'tarikh_penubuhan' => 'nullable|date',
            'status' => 'required|in:aktif,tidak_aktif',
            'bidang_tugas' => 'nullable|string'
        ]);
        
        try {
            Jawatankuasa::create([
                'kod_jawatankuasa' => $request->kod_jawatankuasa,
                'nama_jawatankuasa' => $request->nama_jawatankuasa,
                'group' => $request->group,
                'peringkat_jawatankuasa' => $request->peringkat_jawatankuasa,
                'pemberat_jawatankuasa' => $request->pemberat_jawatankuasa ?? 1,
                'tarikh_penubuhan' => $request->tarikh_penubuhan,
                'status' => $request->status,
                'bidang_tugas' => $request->bidang_tugas
            ]);
            
            return redirect()->route('jawatankuasas.index')
                ->with('success', 'Jawatankuasa berjaya ditambah!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }
    
    public function show(Jawatankuasa $jawatankuasa)
    {
        $jawatankuasa->load('staff');
        $availableStaff = Staff::where('status', 'aktif')->get();
        
        return view('jawatankuasas.show', compact('jawatankuasa', 'availableStaff'));
    }
    
    public function edit(string $id)
    {
        $jawatankuasa = Jawatankuasa::findOrFail($id);
        return view('jawatankuasas.edit', compact('jawatankuasa'));
    }
    
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kod_jawatankuasa' => 'required',
            'nama_jawatankuasa' => 'required',
            'group' => 'required',
            'peringkat_jawatankuasa' => 'nullable|string',
            'pemberat_jawatankuasa' => 'nullable|integer|min:1|max:10',
            'bidang_tugas' => 'nullable',
            'status' => 'nullable'
        ]);

        $jawatankuasa = Jawatankuasa::findOrFail($id);
        
        $jawatankuasa->update([
            'kod_jawatankuasa' => $request->kod_jawatankuasa,
            'nama_jawatankuasa' => $request->nama_jawatankuasa,
            'group' => $request->group,
            'peringkat_jawatankuasa' => $request->peringkat_jawatankuasa,
            'pemberat_jawatankuasa' => $request->pemberat_jawatankuasa ?? 1,
            'status' => $request->status ?? 'aktif',
            'bidang_tugas' => $request->bidang_tugas
        ]);
        
        return redirect()->route('jawatankuasas.index')->with('success', 'Jawatankuasa berhasil dikemaskini');
    }
    
    public function destroy(Jawatankuasa $jawatankuasa)
    {
        $jawatankuasa->delete();
        
        return redirect()->route('jawatankuasas.index')
            ->with('success', 'Jawatankuasa berjaya dihapus!');
    }
    
public function assignForm(Jawatankuasa $jawatankuasa)
{
    $jawatankuasa->load('staff');
    $assignedStaffIds = $jawatankuasa->staff->pluck('id')->toArray();
    
    $availableStaff = Staff::where('status', 'aktif')
                        ->whereNotIn('id', $assignedStaffIds)
                        ->orderBy('nama_staff', 'asc')
                        ->get();
    
    $assignedStaff = $jawatankuasa->staff()
        ->orderBy('jawatankuasa_staff.id', 'asc')
        ->get()
        ->map(function($staff) {
            $staff->catatan_text = $staff->pivot->catatan ?? '';
            return $staff;
        });

    // Get peranan options - GUNA JenisJawatan
    $perananOptions = JenisJawatan::orderBy('nama_peranan')->get();
    
    // Get all jawatan for dropdown
    $jawatanList = Jawatan::orderBy('nama_jawatan')->get();
    
    return view('jawatankuasas.assign', compact(
        'jawatankuasa', 
        'availableStaff', 
        'assignedStaff', 
        'perananOptions',
        'jawatanList'  // <-- TAMBAH INI
    ));
}
public function assignStore(Request $request, Jawatankuasa $jawatankuasa)
{
    $request->validate([
        'staff_id' => 'required|exists:staff,id',
        'peranan_dalam_jk' => 'required|string',
        'pemberat' => 'required|integer|min:1|max:6',
        'tarikh_mula' => 'required|date',
        'tarikh_tamat' => 'nullable|date',
        'catatan' => 'nullable|string'
    ]);
    
    // ===== UBAH: Benarkan staff ada multiple roles =====
    // Check if staff already has THIS SAME ROLE in this committee
    $exists = $jawatankuasa->staff()
        ->where('jawatankuasa_staff.staff_id', $request->staff_id)
        ->where('jawatankuasa_staff.peranan_dalam_jk', $request->peranan_dalam_jk)
        ->where('jawatankuasa_staff.status', 'aktif')
        ->exists();
    
    if ($exists) {
        return back()->with('error', 'Staff ini sudah memegang peranan "' . $request->peranan_dalam_jk . '" dalam jawatankuasa ini!');
    }
    
    // Check total weight doesn't exceed 20
    $currentTotal = $jawatankuasa->staff()
        ->where('jawatankuasa_staff.staff_id', $request->staff_id)
        ->where('jawatankuasa_staff.status', 'aktif')
        ->sum('jawatankuasa_staff.pemberat');
    
    $newTotal = $currentTotal + $request->pemberat;
    
    if ($newTotal > 20) {
        return back()->with('error', 'Beban tugas staff ini melebihi 20! (Semasa: ' . $currentTotal . ', Tambah: ' . $request->pemberat . ')');
    }
    
    // Assign staff with the new role
    $jawatankuasa->staff()->attach($request->staff_id, [
        'peranan_dalam_jk' => $request->peranan_dalam_jk,
        'pemberat' => $request->pemberat,
        'tarikh_mula' => $request->tarikh_mula,
        'tarikh_tamat' => $request->tarikh_tamat,
        'status' => 'aktif',
        'catatan' => $request->catatan,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    return redirect()->route('jawatankuasas.assign', $jawatankuasa->id)
        ->with('success', 'Staff berjaya diassign dengan peranan "' . $request->peranan_dalam_jk . '"!');
}
    
    public function assignUpdate(Request $request, Jawatankuasa $jawatankuasa, Staff $staff)
    {
        $request->validate([
            'peranan_dalam_jk' => 'required|string',
            'pemberat' => 'required|integer|min:1|max:6',
            'tarikh_mula' => 'required|date',
            'tarikh_tamat' => 'nullable|date',
            'status' => 'required|in:aktif,tamat',
            'catatan' => 'nullable|string'
        ]);
        
        $jawatankuasa->staff()->updateExistingPivot($staff->id, [
            'peranan_dalam_jk' => $request->peranan_dalam_jk,
            'pemberat' => $request->pemberat,
            'tarikh_mula' => $request->tarikh_mula,
            'tarikh_tamat' => $request->tarikh_tamat,
            'status' => $request->status,
            'catatan' => $request->catatan,
            'updated_at' => now()
        ]);
        
        return redirect()->route('jawatankuasas.assign', $jawatankuasa->id)
            ->with('success', 'Assignment berjaya dikemaskini!');
    }
    
    public function assignRemove(Jawatankuasa $jawatankuasa, Staff $staff)
    {
        $jawatankuasa->staff()->detach($staff->id);
        
        return redirect()->route('jawatankuasas.assign', $jawatankuasa->id)
            ->with('success', 'Staff berjaya dibuang dari jawatankuasa ini!');
    }
    
    public function getAssignmentData(Jawatankuasa $jawatankuasa, Staff $staff)
    {
        $assignment = $jawatankuasa->staff()
            ->where('jawatankuasa_staff.staff_id', $staff->id)
            ->first();
        
        if (!$assignment) {
            return response()->json(['error' => 'Assignment not found'], 404);
        }
        
        // Format tempoh perlantikan
        $tempoh = '';
        if ($assignment->pivot->tarikh_mula) {
            $mula = date('d-M-y', strtotime($assignment->pivot->tarikh_mula));
            $tamat = $assignment->pivot->tarikh_tamat ? date('d-M-y', strtotime($assignment->pivot->tarikh_tamat)) : '';
            $tempoh = $mula . ($tamat ? '-' . $tamat : '');
        }
        
        return response()->json([
            'peranan_dalam_jk' => $assignment->pivot->peranan_dalam_jk,
            'pemberat' => $assignment->pivot->pemberat,
            'tempoh_perlantikan' => $tempoh,
            'tarikh_mula' => $assignment->pivot->tarikh_mula,
            'tarikh_tamat' => $assignment->pivot->tarikh_tamat,
            'status' => $assignment->pivot->status,
            'catatan' => $assignment->pivot->catatan
        ]);
    }
    
    // Get all peranan for dropdown
    private function getPerananOptions()
    {
        return Peranan::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('nama_peranan')
            ->get()
            ->groupBy('kategori');
    }
    
    // Add new peranan
public function addPeranan(Request $request)
{
    try {
        $request->validate([
            'nama_peranan' => 'required|string|max:255'
        ]);
        
        // Check if peranan already exists in JenisJawatan
        $existing = JenisJawatan::where('nama_peranan', $request->nama_peranan)->first();
        
        if ($existing) {
            return response()->json([
                'success' => true,
                'id' => $existing->id,
                'nama_peranan' => $existing->nama_peranan,
                'default_pemberat' => $existing->default_pemberat,
                'message' => 'Peranan already exists'
            ]);
        }
        
        // Create new peranan in JenisJawatan
        $peranan = JenisJawatan::create([
            'nama_peranan' => $request->nama_peranan,
            'kategori' => 'Jawatankuasa',
            'default_pemberat' => 1
        ]);
        
        return response()->json([
            'success' => true,
            'id' => $peranan->id,
            'nama_peranan' => $peranan->nama_peranan,
            'default_pemberat' => $peranan->default_pemberat
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}
    
    // Add this method for AJAX staff detail
    public function getStaffJawatankuasa(int $staffId)
    {
        try {
            $staff = Staff::findOrFail($staffId);
            
            // Get staff's current committees with weights - FIX: Only get aktif records
            $jawatankuasas = DB::table('jawatankuasa_staff')
                ->join('jawatankuasas', 'jawatankuasa_staff.jawatankuasa_id', '=', 'jawatankuasas.id')
                ->where('jawatankuasa_staff.staff_id', $staffId)
                ->where('jawatankuasa_staff.status', 'aktif')
                ->select(
                    'jawatankuasas.*', 
                    'jawatankuasa_staff.pemberat', 
                    'jawatankuasa_staff.peranan_dalam_jk',
                    'jawatankuasa_staff.status as assignment_status'
                )
                ->get();
            
            // Calculate total weight - SUM all pemberat
            $totalWeight = $jawatankuasas->sum('pemberat');
            
            // Get available committees (not assigned to this staff with aktif status)
            $assignedIds = $jawatankuasas->pluck('id')->toArray();
            $availableCommittees = Jawatankuasa::where('status', 'aktif')
                ->whereNotIn('id', $assignedIds)
                ->orderBy('nama_jawatankuasa')
                ->get(['id', 'nama_jawatankuasa', 'pemberat', 'kod_jawatankuasa']);
            
            // Get department name
            $department = DB::table('departments')->where('id', $staff->department_id)->value('nama_department');
            
            return response()->json([
                'id' => $staff->id,
                'nama' => $staff->nama,
                'staff_id' => $staff->staff_id,
                'department' => $department,
                'total_weight' => $totalWeight,
                'jawatankuasas' => $jawatankuasas,
                'available_committees' => $availableCommittees
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting staff jawatankuasa: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    // Add this method for AJAX assign
    public function assignJawatankuasaApi(Request $request, int $jkId)
    {
        try {
            $request->validate([
                'staff_id' => 'required|exists:staff,id',
                'peranan_dalam_jk' => 'required|string',
                'pemberat' => 'required|integer|min:1|max:6',
                'tempoh_perlantikan' => 'required|string'
            ]);
            
            $staffId = $request->staff_id;
            
            // Check if already assigned
            $exists = DB::table('jawatankuasa_staff')
                ->where('jawatankuasa_id', $jkId)
                ->where('staff_id', $staffId)
                ->where('status', 'aktif')
                ->exists();
                
            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Staff already assigned to this jawatan'
                ], 400);
            }
            
            // Parse tempoh perlantikan
            $tempohParts = explode('-', $request->tempoh_perlantikan);
            $tarikh_mula = null;
            $tarikh_tamat = null;
            
            if (count($tempohParts) == 6) {
                $tarikh_mula = date('Y-m-d', strtotime($tempohParts[0] . ' ' . $tempohParts[1] . ' ' . $tempohParts[2]));
                $tarikh_tamat = date('Y-m-d', strtotime($tempohParts[3] . ' ' . $tempohParts[4] . ' ' . $tempohParts[5]));
            }
            
            // Check capacity (max 20) - GUNA pemberat dari request
            $currentTotal = DB::table('jawatankuasa_staff')
                ->where('staff_id', $staffId)
                ->where('status', 'aktif')
                ->sum('pemberat');
                
            if (($currentTotal + $request->pemberat) > 20) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot assign. Staff would exceed 20 units capacity. Current: {$currentTotal}/20, Need: {$request->pemberat} more"
                ], 400);
            }
            
            // Assign the staff
            DB::table('jawatankuasa_staff')->insert([
                'jawatankuasa_id' => $jkId,
                'staff_id' => $staffId,
                'peranan_dalam_jk' => $request->peranan_dalam_jk,
                'pemberat' => $request->pemberat,
                'tarikh_mula' => $tarikh_mula,
                'tarikh_tamat' => $tarikh_tamat,
                'status' => 'aktif',
                'catatan' => $request->catatan,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Jawatan berjaya ditetapkan'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Assign error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Add this method for AJAX remove
    public function removeJawatankuasaApi(int $jkId, int $staffId)
    {
        try {
            // Check if assignment exists
            $assignment = DB::table('jawatankuasa_staff')
                ->where('jawatankuasa_id', $jkId)
                ->where('staff_id', $staffId)
                ->first();
                
            if (!$assignment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Assignment not found'
                ], 404);
            }
            
            // Delete the assignment
            DB::table('jawatankuasa_staff')
                ->where('jawatankuasa_id', $jkId)
                ->where('staff_id', $staffId)
                ->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Jawatan berjaya dibuang'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Remove error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function assignStaffApi(Request $request) { /* existing code */ }
    public function removeStaffApi(Request $request) { /* existing code */ }
    
    public function importForm()
    {
        return view('jawatankuasas.import');
    }
    
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);
        
        try {
            Log::info('=== IMPORT STARTED ===');
            
            $import = new JawatankuasaImport();
            Excel::import($import, $request->file('file'));
            
            $count = Jawatankuasa::count();
            Log::info("Import completed. Total committees: " . $count);
            
            return redirect()->route('jawatankuasas.index')
                ->with('success', "Berjaya import! Jumlah jawatankuasa dalam sistem: " . $count);
                
        } catch (\Exception $e) {
            Log::error('Import error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return redirect()->back()
                ->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }
    
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_jawatankuasa.csv"',
        ];

        $columns = ['kod_jawatankuasa', 'nama_jawatankuasa', 'group', 'kategori', 'status'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns);
            fputcsv($file, ['JK001', 'JK Pengurusan Fakulti', 'Fakulti', 'Tetap', 'aktif']);
            fputcsv($file, ['JK002', 'JK Akademik Fakulti', 'Fakulti', 'Tetap', 'aktif']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


    public function suratPelantikanBulk(Request $request)
{
    $jawatankuasaId = $request->input('jawatankuasa');

    $allJawatankuasa = Jawatankuasa::where('status', 'aktif')
                        ->orderBy('nama_jawatankuasa')
                        ->get();

    $selectedJk = null;
    $staffList = collect();

    if ($jawatankuasaId) {
        $selectedJk = Jawatankuasa::findOrFail($jawatankuasaId);
        $staffList = $selectedJk->staff()
                        ->wherePivot('status', 'aktif')
                        ->orderBy('jawatankuasa_staff.pemberat', 'desc')
                        ->get();
    }

    return view('jawatankuasas.surat-bulk', compact('allJawatankuasa', 'selectedJk', 'staffList'));
}


public function getStaffByJawatan(Request $request)
{
    $jawatanId = $request->jawatan_id;
    $jawatankuasaId = $request->jawatankuasa_id;
    
    if (!$jawatanId) {
        return response()->json([]);
    }
    
    $staff = Staff::where('jawatan_id', $jawatanId)
        ->whereDoesntHave('jawatankuasas', function($q) use ($jawatankuasaId) {
            $q->where('jawatankuasa_id', $jawatankuasaId);
        })
        ->get(['id', 'nama_staff', 'staff_id']);
    
    return response()->json($staff);
}


}