<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Staff;
use App\Models\Jawatankuasa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;  // 🔥 TAMBAH INI
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || Auth::user()->role !== 'super_admin') {
                abort(403, 'Hanya Super Admin yang dibenarkan!');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalSuperAdmins = User::where('role', 'super_admin')->count();
        $totalStaff = User::where('role', 'user')->count();
        $activeUsers = $totalUsers;
        $recentUsers = User::orderBy('created_at', 'desc')->limit(5)->get();
        $user = Auth::user();
        
        return view('super_admin.dashboard', compact(
            'totalUsers', 
            'totalAdmins', 
            'totalSuperAdmins',
            'totalStaff', 
            'activeUsers',
            'recentUsers',
            'user'
        ));
    }

    public function users()
    {
        $users = User::paginate(10);
        return view('super_admin.users', compact('users'));
    }

    public function create()
    {
        return view('super_admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:super_admin,admin,user',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password123'),
            'role' => $request->role,
        ]);

        // 🔥 TAMBAH: Create staff record juga
        Staff::create([
            'user_id' => $user->id,
            'nama_staff' => $request->name,
            'email' => $request->email,
            'staff_id' => 'STF' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
            'status' => 'aktif',
        ]);

        return redirect()->route('super.users')->with('success', 'Pengguna berjaya ditambah! Password: password123');
    }

    public function edit(int $id)
    {
        $user = User::findOrFail($id);
        return view('super_admin.edit', compact('user'));
    }

public function update(Request $request, int $id)
{
    $user = User::findOrFail($id);
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'role' => 'required|in:super_admin,admin,user',
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
    ]);

    // 🔥 TAMBAH: Update staff juga
    Staff::where('user_id', $user->id)->update([
        'nama_staff' => $request->name,
        'email' => $request->email,
        'updated_at' => now()
    ]);

    return redirect()->route('super.users')->with('success', '✅ Pengguna berjaya dikemaskini!');
}
    public function destroy(int $id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak boleh delete diri sendiri!');
        }
        
        $user->delete();
        return redirect()->route('super.users')->with('success', 'Pengguna berjaya dipadam!');
    }

    public function importForm()
    {
        return view('super_admin.import');
    }

    public function import(Request $request)
    {
        set_time_limit(300);
        
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            // 🔥 FIX: Guna cara yang betul untuk baca Excel
            $import = new \App\Imports\UsersImport();
            Excel::import($import, $request->file('file'));
            
            $stats = $import->getStatistics();
            
            $message = "✅ Berjaya import {$stats['imported']} pengguna!";
            $message .= " Staff created: {$stats['staff_created']}, JK assigned: {$stats['jk_assigned']}";
            if ($stats['duplicates'] > 0) {
                $message .= " ⚠️ {$stats['duplicates']} duplicates skipped.";
            }
            
            Log::info('Import successful: ' . $message);
            
            return redirect()->route('super.users')->with('success', $message);
            
        } catch (\Exception $e) {
            Log::error('Import failed: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return back()->with('error', '❌ Gagal import: ' . $e->getMessage());
        }
    }

public function downloadTemplate()
{
    $headers = ['nama', 'email'];
    
    $example = [
        ['Ahmad bin Ali', 'ahmad@uthm.edu.my'],
        ['Siti binti Hassan', 'siti@uthm.edu.my'],
    ];
    
    $data = array_merge([$headers], $example);
    
    return Excel::download(new class($data) implements FromArray {
        private $data;
        
        public function __construct($data)
        {
            $this->data = $data;
        }
        
        public function array(): array
        {
            return $this->data;
        }
    }, 'template_import_users.xlsx');
}

    /**
     * Bulk delete multiple users
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|string'
        ]);
        
        $userIds = explode(',', $request->user_ids);
        $userIds = array_filter($userIds);
        
        if (empty($userIds)) {
            return back()->with('error', 'Tiada pengguna dipilih untuk dipadam.');
        }
        
        $userIds = array_filter($userIds, function($id) {
            return $id != Auth::id();
        });
        
        if (empty($userIds)) {
            return back()->with('error', 'Anda tidak boleh padam diri sendiri!');
        }
        
        $deleted = User::whereIn('id', $userIds)->delete();
        
        return redirect()->route('super.users')->with('success', "✅ {$deleted} pengguna berjaya dipadam!");
    }

    public function downloadTemplateLengkap()
    {
        $headers = ['nama', 'email', 'password', 'role', 'staff_id', 'jawatan', 'department_id', 'jawatankuasa', 'peranan_dalam_jk', 'tahun_jk'];
        
        $example = [
            ['Ahmad bin Ali', 'ahmad@uthm.edu.my', 'password123', 'user', 'STF0001', 'Pensyarah', 4, 'JK Kurikulum', 'Ahli Jawatankuasa', 2025],
            ['Siti binti Omar', 'siti@uthm.edu.my', 'password123', 'user', 'STF0002', 'Pensyarah Kanan', 4, 'JK Kualiti', 'Pengerusi', 2025],
        ];
        
        $data = array_merge([$headers], $example);
        
        return Excel::download(new class($data) implements FromArray {
            private $data;
            
            public function __construct($data)
            {
                $this->data = $data;
            }
            
            public function array(): array
            {
                return $this->data;
            }
        }, 'template_import_lengkap.xlsx');
    }
}