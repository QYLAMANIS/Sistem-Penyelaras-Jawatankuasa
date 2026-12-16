<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use App\Models\Staff;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CommitteeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
public function index()
{
    $committees = Committee::withCount('staff')->orderBy('created_at', 'desc')->paginate(12);
    $totalJK = Committee::count();
    $activeJK = Committee::where('status', 'aktif')->count();
    $totalMembers = DB::table('committee_staff')->count();
    
    return view('committees.index', compact('committees', 'totalJK', 'activeJK', 'totalMembers'));
}
    public function create()
    {
        return view('committees.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'kod_jawatankuasa' => 'required|unique:committees',
            'nama_jawatankuasa' => 'required',
            'kategori' => 'required',
            'status' => 'required|in:aktif,tidak_aktif'
        ]);
        
        Committee::create($request->all());
        
        return redirect()->route('committees.index')
            ->with('success', 'Jawatankuasa berjaya ditambah!');
    }
    
    public function show(Committee $committee)
    {
        $committee->load('staff');
        $availableStaff = Staff::where('status', 'aktif')->get();
        
        return view('committees.show', compact('committee', 'availableStaff'));
    }
    
    public function edit(Committee $committee)
    {
        return view('committees.edit', compact('committee'));
    }
    
    public function update(Request $request, Committee $committee)
    {
        $request->validate([
            'kod_jawatankuasa' => 'required|unique:committees,kod_jawatankuasa,' . $committee->id,
            'nama_jawatankuasa' => 'required',
            'kategori' => 'required',
            'status' => 'required|in:aktif,tidak_aktif'
        ]);
        
        $committee->update($request->all());
        
        return redirect()->route('committees.index')
            ->with('success', 'Jawatankuasa berjaya dikemaskini!');
    }
    
    public function destroy(Committee $committee)
    {
        $committee->delete();
        
        return redirect()->route('committees.index')
            ->with('success', 'Jawatankuasa berjaya dihapus!');
    }
    
    // Penyelarasan Jawatan - Assignment page
    public function assignment()
    {
        $staff = Staff::with(['department', 'jawatankuasas'])->where('status', 'aktif')->get();
        $departments = Department::where('status', 'aktif')->get();
        $committees = Committee::where('status', 'aktif')->orderBy('nama_jawatankuasa')->get();
        
        return view('committees.assignment', compact('staff', 'departments', 'committees'));
    }
}