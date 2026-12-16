<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;  // TAMBAH INI
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PositionImport;
use App\Exports\PositionExport;

class PositionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $positions = Position::withCount('staff')->orderBy('created_at', 'desc')->paginate(10);
        $totalPositions = Position::count();
        $activePositions = Position::where('status', 'aktif')->count();
        $totalStaffAssign = DB::table('position_staff')->count();  // SEKARANG OK
        
        return view('positions.index', compact('positions', 'totalPositions', 'activePositions', 'totalStaffAssign'));
    }
    
public function create()
{
    $availableStaff = Staff::where('status', 'aktif')->orderBy('nama')->get();
    return view('positions.create', compact('availableStaff'));
}
    
   public function store(Request $request)
{
    $request->validate([
        'kod_jawatan' => 'required|unique:positions',
        'nama_jawatan' => 'required',
        'kategori' => 'required',
        'pemberat' => 'required|integer|min:0|max:200',
        'deskripsi_tugas' => 'nullable',
        'kelayakan' => 'nullable',
        'status' => 'required|in:aktif,tidak_aktif',
        'staff_ids' => 'nullable|array',
        'staff_ids.*' => 'exists:staff,id'
    ]);
    
    $position = Position::create($request->except('staff_ids'));
    
    // Assign staff to position
    if ($request->has('staff_ids')) {
        foreach ($request->staff_ids as $staffId) {
            $position->staff()->attach($staffId, [
                'tarikh_mula' => now(),
                'status' => 'aktif'
            ]);
        }
    }
    
    return redirect()->route('positions.index')
        ->with('success', 'Jawatan berjaya ditambah!');
}
    
    public function show(Position $position)
    {
        $position->load('staff');
        $availableStaff = Staff::where('status', 'aktif')->get();
        
        return view('positions.show', compact('position', 'availableStaff'));
    }
    
public function edit(Position $position)
{
    $availableStaff = Staff::where('status', 'aktif')->orderBy('nama')->get();
    return view('positions.edit', compact('position', 'availableStaff'));
}
    
   public function update(Request $request, Position $position)
{
    $request->validate([
        'kod_jawatan' => 'required|unique:positions,kod_jawatan,' . $position->id,
        'nama_jawatan' => 'required',
        'kategori' => 'required',
        'pemberat' => 'required|integer|min:0|max:200',
        'deskripsi_tugas' => 'nullable',
        'kelayakan' => 'nullable',
        'status' => 'required|in:aktif,tidak_aktif',
        'staff_ids' => 'nullable|array',
        'staff_ids.*' => 'exists:staff,id'
    ]);
    
    $position->update($request->except('staff_ids'));
    
    // Sync staff assignments
    if ($request->has('staff_ids')) {
        $position->staff()->sync($request->staff_ids);
    } else {
        $position->staff()->detach();
    }
    
    return redirect()->route('positions.index')
        ->with('success', 'Jawatan berjaya dikemaskini!');
}
    
    public function destroy(Position $position)
    {
        $position->delete();
        
        return redirect()->route('positions.index')
            ->with('success', 'Jawatan berjaya dihapus!');
    }
    
    // Assign staff to position
    public function assignStaff(Request $request, Position $position)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'tarikh_mula' => 'required|date'
        ]);
        
        // Check if already assigned
        if ($position->staff()->where('staff_id', $request->staff_id)->exists()) {
            return back()->with('error', 'Staff ini sudah pun diassign ke jawatan ini!');
        }
        
        $position->staff()->attach($request->staff_id, [
            'tarikh_mula' => $request->tarikh_mula,
            'status' => 'aktif',
            'catatan' => $request->catatan
        ]);
        
        return redirect()->route('positions.show', $position)
            ->with('success', 'Staff berjaya diassign ke jawatan!');
    }
    
    // Remove staff from position
    public function removeStaff(Position $position, Staff $staff)
    {
        $position->staff()->detach($staff->id);
        
        return redirect()->route('positions.show', $position)
            ->with('success', 'Staff berjaya dikeluarkan dari jawatan!');
    }

    public function management()
{
    // Statistics
    $totalPositions = Position::count();
    $avgWeight = Position::avg('pemberat');
    $maxWeight = Position::max('pemberat');
    $totalAssignments = DB::table('position_staff')->count();
    
    // Get all positions with staff count
    $positions = Position::withCount('staff')
        ->orderBy('kategori')
        ->orderBy('nama_jawatan')
        ->get();
    
    // Group by category
    $groupedPositions = $positions->groupBy('kategori');
    
    $categories = [
        'Pengurusan' => ['icon' => 'crown', 'color' => '#e74c3c'],
        'Akademik' => ['icon' => 'chalkboard-user', 'color' => '#3498db'],
        'Pentadbiran' => ['icon' => 'file-signature', 'color' => '#27ae60'],
        'Teknikal' => ['icon' => 'microchip', 'color' => '#9b59b6'],
    ];
    
    return view('positions.management', compact(
        'totalPositions', 'avgWeight', 'maxWeight', 'totalAssignments',
        'groupedPositions', 'categories'
    ));
}
}