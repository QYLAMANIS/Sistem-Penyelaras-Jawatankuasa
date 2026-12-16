<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;  // <--- TAMBAH INI
use App\Imports\DepartmentsImport;     // <--- TAMBAH INI

class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
public function index()
{
    $departments = Department::where('status', 'aktif')
        ->orderBy('nama_department')
        ->get();
    
    // Manual add staff_count
    foreach($departments as $dept) {
        $dept->staff_count = Staff::where('department_id', $dept->id)->count();
    }
    
    $totalStaff = Staff::count();
    
    return view('departments.index', compact('departments', 'totalStaff'));
}
    public function create()
    {
        $staff = Staff::where('status', 'aktif')->orderBy('nama')->get();
        return view('departments.create', compact('staff'));
    }

    public function store(Request $request)
    {
        // Validate
        $request->validate([
            'kod_department' => 'required|string|max:50|unique:departments,kod_department',
            'nama_department' => 'required|string|max:255',
            'ketua_jabatan' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,tidak_aktif',
            'deskripsi' => 'nullable|string',
        ]);

        // Create
        Department::create([
            'kod_department' => $request->kod_department,
            'nama_department' => $request->nama_department,
            'ketua_jabatan' => $request->ketua_jabatan,
            'status' => $request->status,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Jabatan berjaya ditambah!');
    }
    
    public function edit(int $id)  // <--- Tambah 'int'
    {
        $department = Department::findOrFail($id);
        $staff = Staff::where('status', 'aktif')->orderBy('nama')->get();
        return view('departments.edit', compact('department', 'staff'));
    }
    
public function update(Request $request, $id)
{
    $request->validate([
        'kod_department' => 'required|string|max:50|unique:departments,kod_department,' . $id,
        'nama_department' => 'required|string|max:255',
        'ketua_jabatan' => 'nullable|exists:staff,id',
        'status' => 'required|in:aktif,tidak_aktif',
        'deskripsi' => 'nullable|string',
    ]);

    $department = Department::findOrFail($id);
    $department->update([
        'kod_department' => $request->kod_department,
        'nama_department' => $request->nama_department,
        'ketua_jabatan' => $request->ketua_jabatan,
        'status' => $request->status,
        'deskripsi' => $request->deskripsi,
    ]);

    return redirect()->route('departments.index')
        ->with('success', 'Jabatan berjaya dikemaskini!');
}
    
    public function destroy(int $id)  // <--- Tambah 'int'
    {
        $department = Department::findOrFail($id);
        $department->delete();
        
        return redirect()->route('departments.index')
            ->with('success', 'Jabatan berjaya dihapus!');
    }

    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv'
    ]);

    Excel::import(new DepartmentsImport, $request->file('file'));

    return redirect()->route('departments.index')
        ->with('success', 'Jabatan berhasil diimport!');
}


}