<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Staff;
use App\Models\Department;
use App\Models\Jawatankuasa;
use App\Models\Sesi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        // ==============================================
        // CHECK SUPER ADMIN - REDIRECT
        // ==============================================
        
        // Jika Super Admin, redirect ke panel dia
        if (Auth::check() && Auth::user()->role === 'super_admin') {
            return redirect()->route('super.dashboard');
        }

         // Jika Staff (role = user)
    if (Auth::check() && (Auth::user()->role === 'user' || Auth::user()->role === 'staff')) {
        return redirect()->route('staff.dashboard');
    }
        
        // ==============================================
        // SESSION FILTERING
        // ==============================================
        
        $user = Auth::user();
        
        // Get all available sessions for dropdown
        $sessions = $this->getAvailableSessions();
        
        // Get current session from request or default to active session
        $currentSessionId = $request->input('session_id');
        
        // If no session selected, get the active session
        if (!$currentSessionId && $sessions->isNotEmpty()) {
            $activeSession = $sessions->where('is_active', true)->first();
            $currentSessionId = $activeSession ? $activeSession->id : $sessions->first()->id;
        }
        
        // Get session details (handle null case)
        $sessionDetails = null;
        if ($currentSessionId && class_exists('App\Models\Sesi')) {
            $sessionDetails = Sesi::find($currentSessionId);
        }
        
        // Get committee stats by session
        $committeeStats = $this->getCommitteeStatsBySession($currentSessionId);
        
        // Basic Statistics (filtered by session)
        $totalStaff = Staff::count();
        $totalDepartments = Department::count();
        
        // Get committees filtered by session
        $committeesQuery = $this->getCommitteesBySession($currentSessionId);
        $totalCommittees = Jawatankuasa::where('status', 'aktif')->count();
        
        // Get assignments filtered by session
        $assignmentsQuery = $this->getAssignmentsBySession($currentSessionId);
        $totalAssignments = $assignmentsQuery->count();
        
        // Weight Statistics for Committees (filtered by session)
        $avgWeight = $committeesQuery->avg('pemberat') ?? 0;
        $maxWeight = $committeesQuery->max('pemberat') ?? 0;
        
        // ==============================================
        // Staff Load Distribution by Session (UPDATED TO MAX 100)
        // ==============================================
        
        // Get all staff with their total weight based on session
        $staffWeights = $assignmentsQuery
            ->select('staff_id', DB::raw('SUM(pemberat) as total_weight'))
            ->groupBy('staff_id')
            ->get()
            ->keyBy('staff_id')
            ->map(function($item) {
                return (float)$item->total_weight;
            })
            ->toArray();
        
        // Get all staff and calculate their load category (UPDATED TO MAX 100)
        $allStaff = Staff::all();
        
        $normalStaff = 0;
        $riskyStaff = 0;
        $overloadStaff = 0;
        $bebanPenuh = 0;
        $hampirPenuh = 0;
        $bebanNormal = 0;
        $tiadaJawatan = 0;
        
        foreach ($allStaff as $staff) {
            $weight = $staffWeights[$staff->id] ?? 0;
            
            // For pie chart categories - UPDATED to max 100
            if ($weight >= 60 && $weight <= 79) {
                $riskyStaff++;
            } elseif ($weight >= 80) {
                $overloadStaff++;
            } elseif ($weight >= 1 && $weight <= 59) {
                $normalStaff++;
            }
            
            // For status beban kerja categories - UPDATED to max 100
            if ($weight >= 80) {
                $bebanPenuh++;
            } elseif ($weight >= 60 && $weight <= 79) {
                $hampirPenuh++;
            } elseif ($weight >= 1 && $weight <= 59) {
                $bebanNormal++;
            } elseif ($weight == 0) {
                $tiadaJawatan++;
            }
        }
        
        // ==============================================
        // ✨ PERUBAHAN: PEMBERAT STAFF (TOTAL, PURATA, TERTINGGI)
        // ==============================================
        
        // ✅ JUMLAH PEMBERAT KESELURUHAN STAFF (dari jawatankuasa_staff)
        $totalWeightAllStaff = $assignmentsQuery->sum('pemberat');
        
        // ✅ PURATA PEMBERAT STAFF
        $avgWeightPerStaff = $totalStaff > 0 ? round($totalWeightAllStaff / $totalStaff, 1) : 0;
        
        // ✅ PEMBERAT TERTINGGI STAFF (individu)
        $maxWeightStaff = !empty($staffWeights) ? max($staffWeights) : 0;
        
        // ✅ NAMA STAFF DENGAN PEMBERAT TERTINGGI
        $maxWeightStaffName = '-';
        if (!empty($staffWeights)) {
            $maxStaffId = array_search($maxWeightStaff, $staffWeights);
            if ($maxStaffId) {
                $maxStaff = Staff::find($maxStaffId);
                $maxWeightStaffName = $maxStaff ? $maxStaff->nama_staff : '-';
            }
        }
        
        // Ringkasan Pemberat Staff (Percentage) - UPDATED
        $totalStaffCount = $totalStaff;
        $normalPercent = $totalStaffCount > 0 ? round(($normalStaff / $totalStaffCount) * 100, 1) : 0;
        $riskyPercent = $totalStaffCount > 0 ? round(($riskyStaff / $totalStaffCount) * 100, 1) : 0;
        $overloadPercent = $totalStaffCount > 0 ? round(($overloadStaff / $totalStaffCount) * 100, 1) : 0;
        
        // ==============================================
        // STAF AKADEMIK & STAF SOKONGAN
        // ==============================================
        
        $staffAkademik = Staff::where('status', 'aktif')
            ->where('jenis_staff', 'akademik')
            ->count();
            
        $staffSokongan = Staff::where('status', 'aktif')
            ->where('jenis_staff', 'sokongan')
            ->count();
        
        // Backup logic if jenis_staff is empty
        if ($staffAkademik == 0 && $staffSokongan == 0) {
            $staffAkademik = Staff::where('status', 'aktif')
                ->where(function($q) {
                    $q->where('jawatan', 'LIKE', '%Pensyarah%')
                      ->orWhere('jawatan', 'LIKE', '%Profesor%')
                      ->orWhere('gelaran', 'LIKE', '%Prof.%')
                      ->orWhere('gelaran', 'LIKE', '%Dr.%');
                })->count();

            $staffSokongan = Staff::where('status', 'aktif')->count() - $staffAkademik;
        }
        
        // Committee by Category (filtered by session)
        $committeeByCategory = $committeesQuery
            ->select('kategori', DB::raw('count(*) as total'))
            ->whereNotNull('kategori')
            ->groupBy('kategori')
            ->get();
        
        // ==============================================
        // RECENT ACTIVITIES - DENGAN SESSION FILTERING & UPDATE SUPPORT
        // ==============================================

        $recentAssignmentsRaw = DB::table('jawatankuasa_staff')
            ->join('jawatankuasas', 'jawatankuasa_staff.jawatankuasa_id', '=', 'jawatankuasas.id')
            ->join('staff', 'jawatankuasa_staff.staff_id', '=', 'staff.id')
            ->select(
                'staff.id as staff_id',
                'staff.nama_staff as staff_name',
                'jawatankuasas.nama_jawatankuasa as committee_name', 
                DB::raw("COALESCE(jawatankuasa_staff.peranan_dalam_jk, 'Ahli') as peranan_dalam_jk"),
                'jawatankuasa_staff.pemberat',
                DB::raw("COALESCE(jawatankuasa_staff.updated_at, jawatankuasa_staff.created_at) as activity_date")
            )
            ->where('jawatankuasa_staff.status', 'aktif')
            ->orderBy('activity_date', 'desc')
            ->limit(10)
            ->get();

        // Calculate total weight for each staff
        $staffTotalWeights = DB::table('jawatankuasa_staff')
            ->select('staff_id', DB::raw('SUM(pemberat) as total_weight'))
            ->where('status', 'aktif')
            ->groupBy('staff_id')
            ->get()
            ->keyBy('staff_id');

        // Merge total weight into recent assignments with proper date handling
        $recentAssignments = $recentAssignmentsRaw->map(function($item) use ($staffTotalWeights) {
            $item->total_staff_weight = $staffTotalWeights[$item->staff_id]->total_weight ?? 0;
            $item->created_at = $item->activity_date;
            return $item;
        });
        
        // ==============================================
        // TOP 10 STAFF WITH HIGHEST WEIGHT (BAR CHART)
        // ==============================================

        $topStaffByWeight = DB::table('jawatankuasa_staff')
            ->join('staff', 'jawatankuasa_staff.staff_id', '=', 'staff.id')
            ->select(
                'staff.id',
                'staff.nama_staff',
                'staff.staff_id',
                DB::raw('SUM(jawatankuasa_staff.pemberat) as total_weight')
            )
            ->where('jawatankuasa_staff.status', 'aktif')
            ->groupBy('staff.id', 'staff.nama_staff', 'staff.staff_id')
            ->orderBy('total_weight', 'desc')
            ->limit(10)
            ->get();

        // ==============================================
        // PEMBERAT TERENDAH (LOWEST WEIGHT)
        // ==============================================

        // Get staff with lowest total weight (excluding zero/tiada jawatan if you want)
        $lowestWeightValue = !empty($staffWeights) ? min($staffWeights) : 0;

        // Get the staff member(s) with lowest weight
        $lowestWeightStaffRecord = null;
        if (!empty($staffWeights) && $lowestWeightValue > 0) {
            $lowestStaffId = array_search($lowestWeightValue, $staffWeights);
            if ($lowestStaffId) {
                $lowestWeightStaffRecord = Staff::find($lowestStaffId);
            }
        }

        // If you want to include staff with zero weight (tiada jawatan)
        $lowestWeightIncludingZero = !empty($staffWeights) ? min($staffWeights) : 0;
        $lowestWeightWithZeroStaff = null;
        if (!empty($staffWeights)) {
            $lowestStaffIdWithZero = array_search($lowestWeightIncludingZero, $staffWeights);
            if ($lowestStaffIdWithZero) {
                $lowestWeightWithZeroStaff = Staff::find($lowestStaffIdWithZero);
            }
        }

        // OPTIONAL: Get staff with weight = 0 (tiada jawatan langsung)
        $staffIdsWithAssignments = DB::table('jawatankuasa_staff')
            ->where('status', 'aktif')
            ->pluck('staff_id')
            ->unique();
            
        $staffWithNoAssignment = Staff::whereNotIn('id', $staffIdsWithAssignments)->get();

        return view('dashboard', compact(
            'user', 
            'totalStaff', 
            'totalDepartments', 
            'totalCommittees', 
            'totalAssignments',
            'avgWeight', 
            'maxWeight', 
            'normalStaff', 
            'riskyStaff', 
            'overloadStaff',
            'committeeByCategory', 
            'recentAssignments', 
            'totalWeightAllStaff', 
            'avgWeightPerStaff', 
            'maxWeightStaff',
            'maxWeightStaffName',  // ✨ BARU: Nama staff dengan pemberat tertinggi
            'bebanPenuh', 
            'hampirPenuh', 
            'bebanNormal', 
            'tiadaJawatan', 
            'normalPercent', 
            'riskyPercent', 
            'overloadPercent',
            'staffAkademik', 
            'staffSokongan', 
            'sessions', 
            'currentSessionId', 
            'sessionDetails', 
            'committeeStats',
            'topStaffByWeight',
            'lowestWeightValue',
            'lowestWeightStaffRecord',
            'lowestWeightIncludingZero',
            'lowestWeightWithZeroStaff',
            'staffWithNoAssignment'
        ));
    }
    
    // ==============================================
    // HELPER METHODS FOR SESSION FILTERING
    // ==============================================

    private function getAvailableSessions()
    {
        // Check if sesis table exists
        if (Schema::hasTable('sesis')) {
            return Sesi::orderBy('tahun_mula', 'desc')->get();
        }
        
        // Fallback: Generate sessions dynamically
        $currentYear = date('Y');
        $sessions = collect();
        
        for ($i = -2; $i <= 2; $i++) {
            $startYear = $currentYear + $i;
            $endYear = $startYear + 1;
            $sessions->push((object)[
                'id' => $startYear,
                'nama_sesi' => "{$startYear}/{$endYear}",
                'tahun_mula' => $startYear,
                'tahun_tamat' => $endYear,
                'is_active' => ($startYear == $currentYear || ($startYear == $currentYear - 1 && $currentYear % 2 == 0))
            ]);
        }
        
        return $sessions;
    }

    private function getCommitteesBySession($sessionId = null)
    {
        // Simplified query - get all active committees
        return Jawatankuasa::where('status', 'aktif');
    }

    private function getAssignmentsBySession($sessionId = null)
    {
        // Simplified query - ignore session filtering since your table doesn't have sesi_id
        $query = DB::table('jawatankuasa_staff')
            ->where('status', 'aktif');
        
        return $query;
    }
    
    private function getCommitteeStatsBySession($sessionId = null)
    {
        $committees = $this->getCommitteesBySession($sessionId)->get();
        
        return [
            'hepa' => $committees->where('group', 'LIKE', '%HEPA%')->count(),
            'penyelidikan' => $committees->where('group', 'LIKE', '%Penyelidikan%')->count(),
            'akademik' => $committees->where('group', 'LIKE', '%Akademik%')->count(),
            'total' => $committees->count()
        ];
    }
}