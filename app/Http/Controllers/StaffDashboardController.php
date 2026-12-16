<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Staff;
use App\Models\Jawatankuasa;
use App\Models\SuratPelantikan;
use Illuminate\Support\Facades\Log;

class StaffDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('staff');
    }
    
        public function dashboard()
    {
        $user = Auth::user();
        
        // Dapatkan staff berdasarkan user_id
        $staff = Staff::where('user_id', $user->id)->first();
        
        // Jika tiada, guna email
        if (!$staff) {
            $staff = Staff::where('email', $user->email)->first();
        }
        
        // ================== TUKAR BAHAGIAN NI ==================
        // Ambil jawatankuasa dengan PIVOT yang betul (sama macam function jawatankuasa)
        $jawatankuasas = collect([]);
        if ($staff) {
            $jawatankuasas = $staff->jawatankuasas()
                ->withPivot('peranan_dalam_jk', 'pemberat', 'status') // 🔥 TAMBAH NI!
                ->where('jawatankuasas.status', 'aktif')
                ->get();
        }
        // =======================================================
        
        Log::info('Staff Dashboard Data:', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'staff_exists' => $staff ? 'Yes' : 'No',
            'staff_id' => $staff ? $staff->id : null,
            'jawatankuasas_count' => $jawatankuasas->count()
        ]);
        
        return view('staff_dashboard.dashboard', compact('user', 'staff', 'jawatankuasas'));
    }
    
    public function profile()
    {
        $user = Auth::user();
        $staff = Staff::where('email', $user->email)->first();
        
        if (!$staff) {
            $staff = Staff::where('user_id', $user->id)->first();
        }
        
        return view('staff_dashboard.profile', compact('user', 'staff'));
    }
    
    public function jawatankuasa()
    {
        // Cara selamat dapatkan staff
        $user = Auth::user();
        $staff = Staff::where('user_id', $user->id)->first();
        
        if (!$staff) {
            $staff = Staff::where('email', $user->email)->first();
        }
        
        // Jika masih tiada staff, redirect balik
        if (!$staff) {
            return redirect()->back()->with('error', 'Staff record not found.');
        }
        
        // Dapatkan jawatankuasa staff - GUNA TABLE NAME YANG BETUL
        $jawatankuasas = $staff->jawatankuasas()
            ->withPivot('peranan_dalam_jk', 'pemberat', 'status')
            ->where('jawatankuasas.status', 'aktif')  // ← BETUL: jawatankuasas (plural)
            ->get();
        
        // Dapatkan surat pelantikan untuk staff ni
        $suratPelantikan = SuratPelantikan::where('staff_id', $staff->id)
            ->with('jawatankuasa')
            ->get();
        
        return view('staff.jawatankuasa', compact('jawatankuasas', 'suratPelantikan'));
    }
}