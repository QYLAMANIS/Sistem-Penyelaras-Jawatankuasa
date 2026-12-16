<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mesyuarat;
use App\Models\KeahlianJawatankuasa;
use Illuminate\Support\Facades\Auth;

class StaffMesyuaratController extends Controller
{
    /**
     * Display list of meetings for staff's committees
     */
    public function index()
    {
        $staffId = Auth::user()->staff_id;
        
        // Get all committee IDs where staff is a member
        $committeeIds = KeahlianJawatankuasa::where('staff_id', $staffId)
            ->pluck('jawatankuasa_id')
            ->toArray();
        
        $mesyuarat = Mesyuarat::with(['jawatankuasa'])
            ->whereIn('jawatankuasa_id', $committeeIds)
            ->orderBy('tarikh', 'desc')
            ->orderBy('masa', 'desc')
            ->paginate(10);
        
        return view('staff.mesyuarat.index', compact('mesyuarat'));
    }
    
    /**
     * List of meetings (alternative view)
     */
    public function senarai()
    {
        $staffId = Auth::user()->staff_id;
        
        $committeeIds = KeahlianJawatankuasa::where('staff_id', $staffId)
            ->pluck('jawatankuasa_id')
            ->toArray();
        
        $mesyuarat = Mesyuarat::with(['jawatankuasa'])
            ->whereIn('jawatankuasa_id', $committeeIds)
            ->orderBy('tarikh', 'desc')
            ->paginate(10);
        
        return view('staff.mesyuarat.senarai', compact('mesyuarat'));
    }
    
    /**
     * Show specific meeting details
     */
    public function show($id)
    {
        $staffId = Auth::user()->staff_id;
        
        $mesyuarat = Mesyuarat::with([
            'jawatankuasa',
            'jawatankuasa.ahli.staff',
            'kehadiran.staff'
        ])->findOrFail($id);
        
        // Check if staff is a member of this committee
        $isMember = KeahlianJawatankuasa::where('staff_id', $staffId)
            ->where('jawatankuasa_id', $mesyuarat->jawatankuasa_id)
            ->exists();
        
        if (!$isMember) {
            abort(403, 'Anda tidak mempunyai akses ke mesyuarat ini.');
        }
        
        return view('staff.mesyuarat.show', compact('mesyuarat'));
    }
}