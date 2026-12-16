<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Administration;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AdministrationsImport;
use App\Models\Jabatan;
use App\Models\Jawatankuasa;

class AdministrationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Administration::with(['jabatan', 'jawatankuasa'])->get();
        return view('administrations.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $jabatans = Jabatan::all();
    $jawatankuasas = Jawatankuasa::all();

    return view('administrations.create', compact('jabatans', 'jawatankuasas'));
}
    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
   Administration::create([
    'nama' => $request->nama,
    'jawatan' => $request->jawatan,
    'jabatan_id' => $request->jabatan_id,
    'jawatankuasa_id' => $request->jawatankuasa_id,
]);

    return redirect()->route('administrations.index');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Administration::with(['jabatan', 'jawatankuasa'])->findOrFail($id);
        $jabatans = Jabatan::all();
        $jawatankuasas = Jawatankuasa::all();

        return view('administrations.edit', compact('data', 'jabatans', 'jawatankuasas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $data = Administration::findOrFail($id);

    $data->update([
        'nama' => $request->nama,
        'jawatan' => $request->jawatan,
        'jabatan_id' => $request->jabatan_id,
        'jawatankuasa_id' => $request->jawatankuasa_id,
    ]);

    return redirect()->route('administrations.index')
        ->with('success', 'Data berjaya diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $data = Administration::findOrFail($id);
    $data->delete();

    return redirect()->route('administrations.index')
        ->with('success', 'Data berjaya dipadam!');
        
    }

public function import(Request $request)
{
    if (!$request->hasFile('file')) {
        return back()->with('error', 'Sila pilih file dahulu!');
    }

    Excel::import(new AdministrationsImport, $request->file('file'));

    return back()->with('success', 'Data berjaya diimport!');
}


}
