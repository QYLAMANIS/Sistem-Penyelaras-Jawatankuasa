<?php

namespace App\Http\Controllers;

use App\Models\JenisJawatan;
use App\Models\Jawatankuasa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisJawatanController extends Controller
{
    public function index(Request $request)
    {
        $searchTerm = $request->input('search', '');
        $jawatankuasaFilter = $request->input('jawatankuasa', '');

        $filteredJawatankuasa = $jawatankuasaFilter 
    ? Jawatankuasa::find($jawatankuasaFilter) 
    : null;
        
        $query = JenisJawatan::with('jawatankuasas')
                    ->where('kategori', 'Jawatankuasa');

        // Search by nama peranan
        if ($searchTerm) {
            $query->where('nama_peranan', 'LIKE', '%' . $searchTerm . '%');
        }
        
        // Filter by jawatankuasa
        if ($jawatankuasaFilter) {
            $query->whereHas('jawatankuasas', function($q) use ($jawatankuasaFilter) {
                $q->where('jawatankuasas.id', $jawatankuasaFilter);
            });
        }
        
        $jenisJawatans = $query->orderBy('nama_peranan')->get();
        $totalJawatankuasa = $jenisJawatans->count();
        
        // Semua jawatankuasa untuk checkbox & filter
        $allJawatankuasa = Jawatankuasa::where('status', 'aktif')
                            ->orderBy('nama_jawatankuasa')
                            ->get();

        // 🔥 Senarai peranan yang pernah digunakan (untuk datalist suggestion)
$existingRoleNames = DB::table('jawatankuasa_staff')
    ->whereNotNull('peranan_dalam_jk')
    ->distinct()
    ->pluck('peranan_dalam_jk')
    ->map(fn($name) => trim($name))
    ->unique()
    ->sort()
    ->values();
        
     return view('jenis-jawatan.index', compact(
    'jenisJawatans', 
    'totalJawatankuasa', 
    'searchTerm', 
    'jawatankuasaFilter',
    'allJawatankuasa',
    'existingRoleNames',
    'filteredJawatankuasa'
));
    }

public function store(Request $request)
{
    $request->validate([
        'nama_peranan' => 'required|string|max:255',
        'default_pemberat' => 'required|integer|min:1|max:6',
        'jawatankuasa_ids' => 'nullable|array',
        'jawatankuasa_ids.*' => 'exists:jawatankuasas,id',
    ]);

    // 🔥 Cari jawatan sedia ada (nama sama), atau cipta baru kalau belum wujud
    $jawatan = JenisJawatan::firstOrCreate(
        [
            'nama_peranan' => $request->nama_peranan,
            'kategori' => 'Jawatankuasa',
        ],
        [
            'default_pemberat' => $request->default_pemberat,
        ]
    );

    // 🔥 Tambah (bukan replace) JK baru ke senarai JK sedia ada untuk jawatan ni
    $existingJkIds = $jawatan->jawatankuasas->pluck('id')->toArray();
    $newJkIds = $request->jawatankuasa_ids ?? [];
    $jawatan->jawatankuasas()->sync(array_unique(array_merge($existingJkIds, $newJkIds)));

    return back()->with('success', 'Jawatan berjaya ditambah/dikemaskini!');
}
    public function edit(int $id)
    {
        $jawatan = JenisJawatan::with('jawatankuasas')->findOrFail($id);
        
        $selectedJawatankuasa = $jawatan->jawatankuasas->pluck('id')->toArray();
        
        return response()->json([
            'id' => $jawatan->id,
            'nama_peranan' => $jawatan->nama_peranan,
            'default_pemberat' => $jawatan->default_pemberat,
            'selected_jawatankuasa' => $selectedJawatankuasa
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nama_peranan' => 'required|string|max:255',
            'default_pemberat' => 'required|integer|min:1|max:6',
            'jawatankuasa_ids' => 'nullable|array',
            'jawatankuasa_ids.*' => 'exists:jawatankuasas,id',
        ]);

        $jawatan = JenisJawatan::findOrFail($id);
        
// Cek duplicate (kecuali diri sendiri)
$exists = JenisJawatan::where('nama_peranan', $request->nama_peranan)
            ->where('kategori', 'Jawatankuasa')
            ->where('id', '!=', $id)
            ->exists();

if ($exists) {
    return redirect()->back()
        ->with('error', 'Jawatan "' . $request->nama_peranan . '" sudah wujud!')
        ->withInput();
}
        
        $jawatan->update([
            'nama_peranan' => $request->nama_peranan,
            'default_pemberat' => $request->default_pemberat,
        ]);
        
        // Sync jawatankuasa
        $jawatan->jawatankuasas()->sync($request->jawatankuasa_ids ?? []);

       return back()->with('success', 'Jawatan berjaya dikemas kini!');
    }

    public function destroy(int $id)
    {
        $jawatan = JenisJawatan::findOrFail($id);
        
        // Detach semua relationship dulu
        $jawatan->jawatankuasas()->detach();
        $jawatan->delete();
        
       return back()->with('success', 'Jawatan berjaya dihapus!');
    }
}