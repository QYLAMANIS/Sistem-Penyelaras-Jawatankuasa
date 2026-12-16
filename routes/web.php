<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\JawatankuasaController;
use App\Http\Controllers\FakultiController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\StaffMesyuaratController;
use App\Http\Controllers\StaffSuratController;
use App\Http\Controllers\MesyuaratController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\JenisJawatanController;
use App\Http\Controllers\SuratLantikanController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\SuratPelantikanController;
use App\Http\Controllers\StaffAgendaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==============================================
// GUEST ROUTES
// ==============================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// ==============================================
// AUTHENTICATED ROUTES
// ==============================================
Route::middleware('auth')->group(function () {

    // ==============================================
    // DASHBOARD
    // ==============================================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/coordinator/dashboard', [DashboardController::class, 'index'])->name('coordinator.dashboard');
    Route::get('/urussetia/dashboard', [DashboardController::class, 'index'])->name('urussetia.dashboard');
    Route::get('/staff/dashboard', [DashboardController::class, 'index'])->name('staff.dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // ==============================================
    // SURAT
    // ==============================================
    Route::get('/surat', [SuratController::class, 'index'])->name('surat.index');
    Route::get('/surat/jana', [SuratController::class, 'jana'])->name('surat.jana');
    Route::get('/surat/arkib', [SuratController::class, 'arkib'])->name('surat.arkib');
    Route::post('/surat/generate', [SuratController::class, 'generatePDF'])->name('surat.generate');
    Route::get('/surat/create', [SuratController::class, 'create'])->name('surat.create');
    Route::post('/surat', [SuratController::class, 'store'])->name('surat.store');
    Route::get('/surat/{id}', [SuratController::class, 'show'])->name('surat.show');
    Route::get('/surat/{id}/edit', [SuratController::class, 'edit'])->name('surat.edit');
    Route::put('/surat/{id}', [SuratController::class, 'update'])->name('surat.update');
    Route::delete('/surat/{id}', [SuratController::class, 'destroy'])->name('surat.destroy');
    Route::get('/surat/{id}/download', [SuratController::class, 'download'])->name('surat.download');

    // ==============================================
    // FAKULTI
    // ==============================================
    Route::get('/faculties', [FakultiController::class, 'index'])->name('faculties.index');
    Route::get('/fakulti/edit', [FakultiController::class, 'edit'])->name('fakulti.edit');
    Route::put('/fakulti/update', [FakultiController::class, 'update'])->name('fakulti.update');
    Route::get('/fakulti/organisasi', [FakultiController::class, 'organisasi'])->name('fakulti.organisasi');

    // ==============================================
    // STAFF
    // ==============================================
    Route::get('/staff/import', [StaffController::class, 'importForm'])->name('staff.import');
    Route::post('/staff/import', [StaffController::class, 'import'])->name('staff.import.process');
    Route::get('/staff/template', [StaffController::class, 'downloadTemplate'])->name('staff.template');
    Route::get('/staff/import-jawatankuasa', [StaffController::class, 'importWithJawatankuasaForm'])->name('staff.import.jawatankuasa');
    Route::post('/staff/import-jawatankuasa', [StaffController::class, 'importWithJawatankuasa'])->name('staff.import.jawatankuasa.process');
    Route::get('/staff/template-jawatankuasa', [StaffController::class, 'downloadTemplateWithJawatankuasa'])->name('staff.template.jawatankuasa');
    Route::get('/staff/template-jawatankuasa-ringkas', [StaffController::class, 'downloadTemplateJawatankuasaRingkas'])->name('staff.template.jawatankuasa.ringkas');
    Route::post('/staff/import-jawatankuasa-ringkas', [StaffController::class, 'importJawatankuasaRingkas'])->name('staff.import.jawatankuasa.ringkas');
    Route::post('/staff/debug-import', [StaffController::class, 'debugImport'])->name('staff.debug.import');
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

    // ==============================================
    // JENIS JAWATAN
    // ==============================================
    Route::get('/jenis-jawatan', [JenisJawatanController::class, 'index'])->name('jenis-jawatan.index');
    Route::post('/jenis-jawatan', [JenisJawatanController::class, 'store'])->name('jenis-jawatan.store');
    Route::delete('/jenis-jawatan/{id}', [JenisJawatanController::class, 'destroy'])->name('jenis-jawatan.destroy');
    Route::get('/jenis-jawatan/{id}/edit', [JenisJawatanController::class, 'edit'])->name('jenis-jawatan.edit');
    Route::put('/jenis-jawatan/{id}', [JenisJawatanController::class, 'update'])->name('jenis-jawatan.update');

    // ==============================================
    // DEPARTMENT
    // ==============================================
    Route::resource('departments', DepartmentController::class);
    Route::get('/departments/{department}/staff', [DepartmentController::class, 'getStaff'])->name('departments.staff');

    // ==============================================
    // JAWATANKUASA
    // ==============================================
    Route::get('/jawatankuasas', [JawatankuasaController::class, 'index'])->name('jawatankuasas.index');
    Route::get('/jawatankuasas/create', [JawatankuasaController::class, 'create'])->name('jawatankuasas.create');
    Route::post('/jawatankuasas', [JawatankuasaController::class, 'store'])->name('jawatankuasas.store');
    Route::get('/jawatankuasas/{id}/edit', [JawatankuasaController::class, 'edit'])->name('jawatankuasas.edit');
    Route::put('/jawatankuasas/{id}', [JawatankuasaController::class, 'update'])->name('jawatankuasas.update');
    Route::delete('/jawatankuasas/{id}', [JawatankuasaController::class, 'destroy'])->name('jawatankuasas.destroy');
    Route::get('/jawatankuasas/import', [JawatankuasaController::class, 'importForm'])->name('jawatankuasas.import.form');
    Route::post('/jawatankuasas/import', [JawatankuasaController::class, 'import'])->name('jawatankuasas.import.process');
    Route::get('/jawatankuasas/template', [JawatankuasaController::class, 'downloadTemplate'])->name('jawatankuasas.template');
    Route::post('/jawatankuasas/get-pemberat-peranan', [JawatankuasaController::class, 'getPemberatByPeranan'])->name('jawatankuasas.get-pemberat-peranan');
    Route::get('/jawatankuasa', [JawatankuasaController::class, 'index'])->name('jawatankuasa.index');
    Route::post('/jawatankuasa/assign', [JawatankuasaController::class, 'assign'])->name('jawatankuasa.assign');
    Route::post('/jawatankuasa/tambah-peranan', [JawatankuasaController::class, 'tambahPeranan'])->name('jawatankuasa.tambahPeranan');
    Route::delete('/jawatankuasa/delete/{id}', [JawatankuasaController::class, 'delete'])->name('jawatankuasa.delete');
    Route::put('/jawatankuasa/update/{id}', [JawatankuasaController::class, 'update'])->name('jawatankuasa.update');
    Route::get('/jawatankuasas/{jawatankuasa}/assign', [JawatankuasaController::class, 'assignForm'])->name('jawatankuasas.assign');
    Route::post('/jawatankuasas/{jawatankuasa}/assign', [JawatankuasaController::class, 'assignStore'])->name('jawatankuasas.assign.store');
    Route::put('/jawatankuasas/{jawatankuasa}/assign-update/{staff}', [JawatankuasaController::class, 'assignUpdate'])->name('jawatankuasas.assign.update');
    Route::delete('/jawatankuasas/{jawatankuasa}/assign-remove/{staff}', [JawatankuasaController::class, 'assignRemove'])->name('jawatankuasas.assign.remove');
    Route::get('/jawatankuasas/{jawatankuasa}/assignment-data/{staff}', [JawatankuasaController::class, 'getAssignmentData'])->name('jawatankuasas.assignment.data');
    Route::post('/jawatankuasas/add-peranan', [JawatankuasaController::class, 'addPeranan'])->name('jawatankuasas.add-peranan');
    Route::post('/jawatankuasas/assign-staff', [JawatankuasaController::class, 'assignStaffApi'])->name('jawatankuasas.assign-staff-api');
    Route::delete('/jawatankuasas/remove-staff', [JawatankuasaController::class, 'removeStaffApi'])->name('jawatankuasas.remove-staff-api');

    // ==============================================
    // SURAT PELANTIKAN
    // ==============================================
    Route::prefix('surat-pelantikan')->name('surat-pelantikan.')->group(function () {
        Route::get('/', [SuratPelantikanController::class, 'index'])->name('index');
        Route::get('/create-quick', [SuratPelantikanController::class, 'createQuick'])->name('create-quick');
        Route::post('/', [SuratPelantikanController::class, 'store'])->name('store');
        Route::get('/{suratPelantikan}/edit-form', [SuratPelantikanController::class, 'editForm'])->name('edit-form');
        Route::put('/{suratPelantikan}', [SuratPelantikanController::class, 'update'])->name('update');
        Route::get('/{suratPelantikan}/print', [SuratPelantikanController::class, 'print'])->name('print');
        Route::get('/{suratPelantikan}/export-pdf', [SuratPelantikanController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/{suratPelantikan}', [SuratPelantikanController::class, 'show'])->name('show');
        Route::delete('/{suratPelantikan}', [SuratPelantikanController::class, 'destroy'])->name('destroy');
    });

    // ==============================================
    // JAWATANKUASA - RINGKASAN & TERBIT
    // ==============================================
    Route::get('/jawatankuasa/{jawatankuasa}/ringkasan', [SuratPelantikanController::class, 'ringkasan'])
        ->name('jawatankuasa.ringkasan');
    Route::post('/jawatankuasa/{jawatankuasa}/terbitkan-semua', [SuratPelantikanController::class, 'terbitkanSemua'])
        ->name('jawatankuasa.terbitkan-semua');


        // routes/web.php

Route::get('/jawatankuasas/{jawatankuasa}/assign', [JawatankuasaController::class, 'assignIndex'])
    ->name('jawatankuasas.assign.index');

Route::post('/jawatankuasas/{jawatankuasa}/assign-store', [JawatankuasaController::class, 'assignStore'])
    ->name('jawatankuasas.assign.store');

Route::put('/jawatankuasas/{jawatankuasa}/assign-update/{staff}', [JawatankuasaController::class, 'assignUpdate'])
    ->name('jawatankuasas.assign.update');

Route::delete('/jawatankuasas/{jawatankuasa}/assign-remove/{staff}', [JawatankuasaController::class, 'assignRemove'])
    ->name('jawatankuasas.assign.remove');

// API route untuk dapatkan staff by jawatan
Route::get('/get-staff-by-jawatan', [JawatankuasaController::class, 'getStaffByJawatan'])
    ->name('jawatankuasas.get-staff-by-jawatan');

// API route untuk tambah peranan custom
Route::post('/add-peranan', [JawatankuasaController::class, 'addPeranan'])
    ->name('jawatankuasas.add-peranan');

        // routes/web.php
Route::get('/jawatankuasas/get-staff-by-jawatan', [JawatankuasaController::class, 'getStaffByJawatan'])->name('jawatankuasas.get-staff-by-jawatan');

// Add this route for the assign functionality
Route::get('jawatankuasas/{jawatankuasa}/assign', [JawatankuasaController::class, 'assign'])
    ->name('jawatankuasas.assign');


    // ==============================================
    // JAWATANKUASA - STAFF API
    // ==============================================
    Route::get('/jawatankuasa/{id}/staff', function($id) {
        $jk = \App\Models\Jawatankuasa::with(['staff' => function($q) {
            $q->where('staff.status', 'aktif');
        }])->findOrFail($id);
        return response()->json($jk->staff);
    })->name('jawatankuasa.staff');

    // ==============================================
    // AGENDA (Admin)
    // ==============================================
    Route::resource('agendas', AgendaController::class);
    Route::get('agendas/{agenda}/print', [AgendaController::class, 'print'])->name('agendas.print');
    Route::get('agendas/{agenda}/export-pdf', [AgendaController::class, 'exportPdf'])->name('agendas.export-pdf');
    Route::post('agendas/{agenda}/upload-minutes', [AgendaController::class, 'uploadMinutes'])->name('agendas.upload-minutes');

    // ==============================================
    // STAFF DASHBOARD (Satu group sahaja!)
    // ==============================================
    Route::middleware(['role:staff'])->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [StaffDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [StaffDashboardController::class, 'profile'])->name('profile');
        Route::get('/jawatankuasa', [StaffDashboardController::class, 'jawatankuasa'])->name('jawatankuasa');

        // Staff - Mesyuarat
        Route::get('/mesyuarat', [StaffMesyuaratController::class, 'index'])->name('mesyuarat.index');
        Route::get('/mesyuarat/senarai', [StaffMesyuaratController::class, 'senarai'])->name('mesyuarat.senarai');
        Route::get('/mesyuarat/{id}', [StaffMesyuaratController::class, 'show'])->name('mesyuarat.show');

        // Staff - Surat
        Route::get('/surat/jana', [StaffSuratController::class, 'jana'])->name('surat.jana');
        Route::get('/surat/jana/{mesyuarat_id}', [StaffSuratController::class, 'janaSurat'])->name('surat.jana.surat');
        Route::post('/surat/generate-pdf', [StaffSuratController::class, 'generatePDF'])->name('surat.generate');
        Route::get('/surat/arkib', [StaffSuratController::class, 'arkib'])->name('surat.arkib');
        Route::get('/surat/{id}/download', [StaffSuratController::class, 'download'])->name('surat.download');

        // Staff - Surat Pelantikan
        Route::get('/pelantikan', [StaffSuratController::class, 'index'])->name('pelantikan.index');
        Route::get('/pelantikan/{id}', [StaffSuratController::class, 'showPelantikan'])->name('pelantikan.show');
        Route::get('/pelantikan/{id}/print', [StaffSuratController::class, 'printPelantikan'])->name('pelantikan.print');

        // ===== STAFF AGENDA =====
        Route::get('/agendas', [StaffAgendaController::class, 'index'])->name('agendas.index');
        Route::get('/agendas/{id}', [StaffAgendaController::class, 'show'])->name('agendas.show');
        Route::get('/agendas/{id}/print', [StaffAgendaController::class, 'print'])->name('agendas.print');
    });

    // ==============================================
    // SURAT PELANTIKAN - AJAX
    // ==============================================
    Route::get('/surat-pelantikan/{id}/ajax', [SuratPelantikanController::class, 'showAjax'])->name('surat-pelantikan.ajax');
    Route::post('/surat-pelantikan/{id}/terbitkan', [SuratPelantikanController::class, 'terbitkan'])->name('surat-pelantikan.terbitkan');

    Route::get('/surat-pelantikan-bulk', [App\Http\Controllers\JawatankuasaController::class, 'suratPelantikanBulk'])
    ->name('jawatankuasas.surat-bulk');

    Route::get('/surat-pelantikan-tindakan-pantas', [App\Http\Controllers\SuratPelantikanController::class, 'tindakanPantas'])
    ->name('surat-pelantikan.tindakan-pantas');

Route::post('/surat-pelantikan-tindakan-pantas/terbit-bulk', [App\Http\Controllers\SuratPelantikanController::class, 'terbitBulk'])
    ->name('surat-pelantikan.terbit-bulk');

Route::get('/surat-pelantikan-tindakan-pantas/cetak-bulk', [App\Http\Controllers\SuratPelantikanController::class, 'cetakBulk'])
    ->name('surat-pelantikan.cetak-bulk');

    Route::get('/surat-pelantikan/{id}', [SuratPelantikanController::class, 'show'])->name('surat-pelantikan.show');

    // ==============================================
    // SUPER ADMIN
    // ==============================================
    Route::middleware(['auth', 'super_admin'])->prefix('super-admin')->name('super.')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
        Route::get('/users/create', [SuperAdminController::class, 'create'])->name('users.create');
        Route::post('/users', [SuperAdminController::class, 'store'])->name('users.store');
        Route::delete('/users/bulk', [SuperAdminController::class, 'bulkDestroy'])->name('users.bulk.destroy');
        Route::get('/users/{id}/edit', [SuperAdminController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [SuperAdminController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [SuperAdminController::class, 'destroy'])->name('users.destroy');
        Route::get('/users/import', [SuperAdminController::class, 'importForm'])->name('users.import');
        Route::post('/users/import', [SuperAdminController::class, 'import'])->name('users.import.process');
        Route::get('/users/template', [SuperAdminController::class, 'downloadTemplate'])->name('users.template');
    });

    // ==============================================
    // MESYUARAT (Admin)
    // ==============================================
    Route::resource('mesyuarat', MesyuaratController::class);
    Route::get('mesyuarat/{mesyuarat}/generate-surat', [MesyuaratController::class, 'generateSurat'])
        ->name('mesyuarat.generate-surat');
    Route::get('mesyuarat/{mesyuarat}/preview-surat', [MesyuaratController::class, 'previewSurat'])
        ->name('mesyuarat.preview-surat');

    // ==============================================
    // COMMITTEE (Alternative)
    // ==============================================
    Route::resource('committees', CommitteeController::class);

    // ==============================================
    // PENYELARASAN PAGE
    // ==============================================
    Route::get('/penyelarasan', function() {
        $staff = \App\Models\Staff::with(['department', 'jawatankuasas'])->where('status', 'aktif')->get();
        $departments = \App\Models\Department::where('status', 'aktif')->get();
        $committees = \App\Models\Jawatankuasa::where('status', 'aktif')->orderBy('nama_jawatankuasa')->get();
        return view('penyelarasan', compact('staff', 'departments', 'committees'));
    })->name('penyelarasan');

}); // <--- TUTUP BRACKET AUTH GROUP

// ==============================================
// STAFF JAWATANKUASA API ROUTE (Outside auth)
// ==============================================
Route::get('/staff/{id}/jawatankuasa', function($id) {
    $staff = \App\Models\Staff::with(['jawatankuasas' => function($query) {
        $query->wherePivot('status', 'aktif');
    }, 'department'])->find($id);

    if (!$staff) {
        return response()->json(['error' => 'Staff not found'], 404);
    }

    $allCommittees = \App\Models\Jawatankuasa::all();
    $assignedIds = $staff->jawatankuasas->pluck('id')->toArray();
    $availableCommittees = $allCommittees->filter(function($committee) use ($assignedIds) {
        return !in_array($committee->id, $assignedIds);
    })->values();

    return response()->json([
        'id' => $staff->id,
        'nama' => $staff->nama,
        'staff_id' => $staff->staff_id,
        'email' => $staff->email,
        'department' => $staff->department ? $staff->department->nama_department : null,
        'total_weight' => $staff->jawatankuasas->sum('pemberat'),
        'jawatankuasas' => $staff->jawatankuasas,
        'available_committees' => $availableCommittees
    ]);
})->name('staff.jawatankuasa');

// ==============================================
// PUBLIC / SIMPLE ROUTES
// ==============================================
Route::get('/penyelaras', function() {
    return view('penyelaras.index');
})->name('penyelaras.index');

Route::get('/administrations', function() {
    return view('administrations.index');
})->name('administrations.index');

Route::view('/faculties', 'faculties')->name('faculties.index');
Route::view('/assignments', 'assignments')->name('assignments.index');

// ==============================================
// ROOT
// ==============================================
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// ==============================================
// TEST ROUTES
// ==============================================
Route::get('/test', function () {
    return 'Laravel is working!';
});

// ==============================================
// LANGUAGE SWITCHER
// ==============================================
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ms'])) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
        return redirect()->back();
    }
    return redirect()->back();
})->name('lang.switch');

// ==============================================
// USER CREATION ROUTES (Development Only)
// ==============================================
Route::get('/create-user', function() {
    try {
        $existingUser = User::where('email', 'admin@uthm.edu.my')->first();

        if ($existingUser) {
            return "User already exists! Try logging in.";
        }

        $user = new User();
        $user->staff_id = 'ADMIN001';
        $user->name = 'Admin FSKTM';
        $user->email = 'admin@uthm.edu.my';
        $user->password = bcrypt('password123');
        $user->position = 'Administrator';
        $user->department = 'FSKTM';
        $user->role = 'admin';
        $user->is_active = true;
        $user->save();

        return "<h2>User Created Successfully!</h2>
                <p><strong>Email:</strong> admin@uthm.edu.my</p>
                <p><strong>Staff ID:</strong> ADMIN001</p>
                <p><strong>Password:</strong> password123</p>
                <a href='/login'>Click to Login</a>";

    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

Route::get('/create-all-users', function() {
    $users = [
        [
            'staff_id' => 'ADMIN001',
            'name' => 'Admin User',
            'email' => 'admin@uthm.edu.my',
            'password' => 'password123',
            'role' => 'admin'
        ],
        [
            'staff_id' => 'COORD001',
            'name' => 'Coordinator User',
            'email' => 'coordinator@uthm.edu.my',
            'password' => 'password123',
            'role' => 'coordinator'
        ],
        [
            'staff_id' => 'USER001',
            'name' => 'Regular User',
            'email' => 'user@uthm.edu.my',
            'password' => 'password123',
            'role' => 'user'
        ]
    ];

    $created = [];
    foreach ($users as $userData) {
        $user = User::updateOrCreate(
            ['staff_id' => $userData['staff_id']],
            [
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
                'position' => 'Staff',
                'department' => 'FSKTM',
                'role' => $userData['role'],
                'is_active' => true
            ]
        );
        $created[] = $userData['staff_id'];
    }

    return "Users created successfully: " . implode(', ', $created) . "<br><br>
            All users have password: <strong>password123</strong><br><br>
            <a href='/login'>Click here to login</a>";
});

Route::get('/update-user-roles', function() {
    DB::table('users')->where('email', 'admin@uthm.edu.my')->update(['role' => 'admin']);
    DB::table('users')->where('email', 'urussetia@uthm.edu.my')->update(['role' => 'urussetia']);
    DB::table('users')->where('email', 'staff@uthm.edu.my')->update(['role' => 'staff']);

    if (DB::table('users')->where('email', 'admin@uthm.edu.my')->count() == 0) {
        DB::table('users')->insert([
            'name' => 'Admin User',
            'email' => 'admin@uthm.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    if (DB::table('users')->where('email', 'urussetia@uthm.edu.my')->count() == 0) {
        DB::table('users')->insert([
            'name' => 'Urus Setia',
            'email' => 'urussetia@uthm.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'urussetia',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    if (DB::table('users')->where('email', 'staff@uthm.edu.my')->count() == 0) {
        DB::table('users')->insert([
            'name' => 'Staff User',
            'email' => 'staff@uthm.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'staff',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    $users = DB::table('users')->select('id', 'name', 'email', 'role')->get();

    $html = "<h2>✅ User Roles Updated!</h2>";
    $html .= "<table border='1' cellpadding='10'>";
    $html .= "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";

    foreach ($users as $user) {
        $html .= "<tr>";
        $html .= "<td>{$user->id}</td>";
        $html .= "<td>{$user->name}</td>";
        $html .= "<td>{$user->email}</td>";
        $html .= "<td><strong>{$user->role}</strong></td>";
        $html .= "</tr>";
    }

    $html .= "</table>";
    $html .= "<br><a href='/login'>Go to Login →</a>";

    return $html;
});