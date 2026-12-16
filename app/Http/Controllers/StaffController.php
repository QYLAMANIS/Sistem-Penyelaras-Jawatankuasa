<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Department;
use App\Models\Jawatankuasa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StaffImport;
use App\Imports\StaffWithJawatankuasaImport;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
public function index(Request $request)
{
    $query = Staff::with('department', 'jawatankuasas');
    
    // Filter by department
    if ($request->filled('department_id')) {
        $query->where('department_id', $request->department_id);
    }
    
    // Filter by jenis_staff
    if ($request->filled('jenis_staff')) {
        $query->where('jenis_staff', $request->jenis_staff);
    }
    
    // Search
    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function($q) use ($search) {
            $q->where('nama_staff', 'LIKE', "%{$search}%")
              ->orWhere('staff_id', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('no_staf', 'LIKE', "%{$search}%");
        });
    }
    
    $query->where('status', 'aktif');
    $query->orderBy('nama_staff', 'asc');
    
    $staff = $query->paginate(12);
    
    // Preserve filters
    if ($request->filled('search')) {
        $staff->appends(['search' => $request->search]);
    }
    if ($request->filled('department_id')) {
        $staff->appends(['department_id' => $request->department_id]);
    }
    if ($request->filled('jenis_staff')) {
        $staff->appends(['jenis_staff' => $request->jenis_staff]);
    }
    
    // Get department name for filter badge
    $departmentName = null;
    if ($request->filled('department_id')) {
        $department = Department::find($request->department_id);
        $departmentName = $department->nama_department ?? null;
    }
    
    // Stats with jenis_staff breakdown
    $totalStaff = Staff::count();
    $staffAktif = Staff::where('status', 'aktif')->count();
    $staffAkademik = Staff::where('jenis_staff', 'akademik')->count();
    $staffSokongan = Staff::where('jenis_staff', 'sokongan')->count();
    $totalDepartments = Department::where('status', 'aktif')->count();
    
    // FIXED: Use 'nama_department' instead of 'nama_jabatan'
    $departments = Department::where('status', 'aktif')
        ->orderBy('nama_department')  // ← CHANGED THIS
        ->get();
    
    return view('staff.index', compact('staff', 'totalStaff', 'staffAktif', 'staffAkademik', 'staffSokongan', 'totalDepartments', 'departments', 'departmentName'));
}
    
public function create()
{
    $departments = Department::where('status', 'aktif')
        ->orderBy('nama_department', 'asc')  // ← Use 'nama_department'
        ->get(['id', 'nama_department', 'kod_department']);  // ← Use 'nama_department'
    
    return view('staff.create', compact('departments'));
}
    
public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'staff_id' => 'required|unique:staff,staff_id',
            'nama_staff' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'no_telefon' => 'nullable|string|max:20',
            'jawatan' => 'required|string|max:255',
            'gelaran' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,id',
            'bidang_kepakaran' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,cuti,resigned',
            'alamat' => 'nullable|string',
            'jenis_staff' => 'required|in:akademik,sokongan'
        ]);
        
        // Add required fields with default values
        $validated['no_staf'] = $request->staff_id;
        $validated['tarikh_mula_kerja'] = date('Y-m-d');
        
        // Also set 'nama' for backward compatibility
        $validated['nama'] = $request->nama_staff;
        
        $staff = Staff::create($validated);
        
        return redirect()->route('staff.index')
            ->with('success', 'Staff "' . $staff->nama_staff . '" berjaya ditambah!');
            
    } catch (\Exception $e) {
        return back()
            ->withInput()
            ->with('error', 'Error: ' . $e->getMessage());
    }
}

public function edit(Staff $staff)
{
    $departments = Department::where('status', 'aktif')
        ->orderBy('nama_department', 'asc')  // ← Use 'nama_department'
        ->get(['id', 'nama_department']);     // ← Use 'nama_department'
    
    return view('staff.edit', compact('staff', 'departments'));
}
    
public function update(Request $request, string $id): \Illuminate\Http\RedirectResponse
{
    $staff = Staff::findOrFail($id);
    
    $request->validate([
        'staff_id' => 'required|unique:staff,staff_id,' . $id,
        'no_staf' => 'required|unique:staff,no_staf,' . $id,
        'nama_staff' => 'required|string|max:255',
        'email' => 'required|email|unique:staff,email,' . $id,
        'no_telefon' => 'nullable|string|max:20',
        'jawatan' => 'required|string|max:255',
        'gelaran' => 'nullable|string|max:50',
        'department_id' => 'required|exists:departments,id',
        'bidang_kepakaran' => 'nullable|string|max:255',
        'status' => 'required|in:aktif,cuti,resigned',
        'tarikh_mula_kerja' => 'required|date',
        'alamat' => 'nullable|string'
    ]);
    
    try {
        $staff->update($request->all());
        
        return redirect()->route('staff.index')
            ->with('success', 'Staff "' . $staff->nama_staff . '" berjaya dikemaskini!');
            
    } catch (\Exception $e) {
        return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
    }
}
    
    public function destroy(Staff $staff)
    {
        $staff->delete();
        
        return redirect()->route('staff.index')
            ->with('success', 'Staff berjaya dihapus!');
    }
    
    public function search(Request $request)
    {
        $search = $request->input('q');
        
        $staff = Staff::where('status', 'aktif')
            ->where(function($query) use ($search) {
                $query->where('nama_staff', 'like', "%{$search}%")
                      ->orWhere('staff_id', 'like', "%{$search}%")
                      ->orWhere('no_staf', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy('nama_staff', 'asc')
            ->limit(10)
            ->get(['id', 'staff_id', 'no_staf', 'nama_staff', 'email', 'jenis_staff']);
        
        return response()->json($staff);
    }
    
    // IMPORT METHODS
    public function importForm()
    {
        return view('staff.import');
    }

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv'
    ]);
    
    try {
        Excel::import(new StaffImport, $request->file('file'));
        return redirect()->back()->with('success', 'Staff berjaya diimport!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Import gagal: ' . $e->getMessage());
    }
}
    
    public function downloadTemplate()
    {
        $departments = Department::where('status', 'aktif')->orderBy('nama_department')->get();
        $departmentList = $departments->pluck('nama_department')->implode(', ');
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_staff.csv"',
        ];
        
        $callback = function() use ($departments, $departmentList) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['# PENTING: Nama department mesti salah satu dari: ' . $departmentList]);
            fputcsv($file, ['# Jenis staff: akademik ATAU sokongan']);
            fputcsv($file, ['# Tarikh format: YYYY-MM-DD']);
            fputcsv($file, []);
            
            fputcsv($file, [
                'staff_id', 'nama', 'email', 'no_telefon', 'jawatan', 
                'jenis_staff', 'gelaran', 'department', 'bidang_kepakaran', 
                'status', 'tarikh_mula_kerja', 'alamat'
            ]);
            
            $firstDept = $departments->first();
            if ($firstDept) {
                fputcsv($file, [
                    'STF001', 
                    'Ahmad Bin Abdullah', 
                    'ahmad@uthm.edu.my', 
                    '0123456789',
                    'Pensyarah Kanan', 
                    'akademik',
                    'Dr.', 
                    $firstDept->nama_department, 
                    'Artificial Intelligence',
                    'aktif', 
                    '2020-01-15', 
                    'Parit Raja, Johor'
                ]);
                
                if ($departments->count() > 1) {
                    fputcsv($file, [
                        'STF002', 
                        'Siti Binti Ali', 
                        'siti@uthm.edu.my', 
                        '0123456790',
                        'Pembantu Tadbir', 
                        'sokongan',
                        'Puan', 
                        $departments[1]->nama_department, 
                        '',
                        'aktif', 
                        '2021-03-20', 
                        'Batu Pahat, Johor'
                    ]);
                }
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
 public function getJawatankuasa(int|string $id)
{
    try {
        $staff = Staff::with('department')->findOrFail($id);
        
        $assignedCommittees = DB::table('jawatankuasa_staff')
            ->join('jawatankuasas', 'jawatankuasa_staff.jawatankuasa_id', '=', 'jawatankuasas.id')
            ->where('jawatankuasa_staff.staff_id', $id)
            ->select(
                'jawatankuasas.id',
                'jawatankuasas.nama_jawatankuasa',
                'jawatankuasa_staff.pemberat',
                'jawatankuasa_staff.peranan_dalam_jk',
                'jawatankuasa_staff.tarikh_mula',
                'jawatankuasa_staff.status'
            )
            ->get();
        
        $jawatankuasas = $assignedCommittees->map(function($jk) {
            return [
                'id' => $jk->id,
                'nama_jawatankuasa' => $jk->nama_jawatankuasa,
                'pemberat' => $jk->pemberat ?? 1,
                'peranan' => $jk->peranan_dalam_jk,
                'tarikh_mula' => $jk->tarikh_mula,
                'status' => $jk->status
            ];
        });
        
        $totalWeight = DB::table('jawatankuasa_staff')
            ->where('staff_id', $id)
            ->sum('pemberat');
        
        $assignedIds = $assignedCommittees->pluck('id')->toArray();
        
        $availableCommittees = collect();
        if (class_exists('App\Models\Jawatankuasa')) {
            $availableCommittees = Jawatankuasa::where('status', 'aktif')
                ->whereNotIn('id', $assignedIds)
                ->select('id', 'nama_jawatankuasa', 'pemberat')
                ->orderBy('nama_jawatankuasa')
                ->get()
                ->map(function($jk) {
                    return [
                        'id' => $jk->id,
                        'nama_jawatankuasa' => $jk->nama_jawatankuasa,
                        'pemberat' => $jk->pemberat ?? 0
                    ];
                });
        }
        
        return response()->json([
            'success' => true,
            'id' => $staff->id,
            'nama' => $staff->nama_staff,  // Make sure this is set
            'staff_id' => $staff->staff_id,
            'department' => $staff->department->nama_department ?? '-',
            'total_weight' => $totalWeight,
            'jawatankuasas' => $jawatankuasas,
            'available_committees' => $availableCommittees
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

}