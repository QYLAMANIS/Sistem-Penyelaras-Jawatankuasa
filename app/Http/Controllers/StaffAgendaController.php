<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffAgendaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $staff = $user->staff;

        if (!$staff) {
            return redirect()->back()->with('error', 'Rekod staff tidak dijumpai.');
        }

        $jawatankuasaNames = $staff->jawatankuasas()->pluck('nama_jawatankuasa')->toArray();

        if (empty($jawatankuasaNames)) {
            $agendas = collect();
            $message = 'Anda tidak berada dalam mana-mana jawatankuasa.';
            return view('staff.agendas.index', compact('agendas', 'message'));
        }

        $agendas = Agenda::whereIn('jawatankuasa', $jawatankuasaNames)
                         ->orderBy('meeting_date', 'desc')
                         ->paginate(10);

        return view('staff.agendas.index', compact('agendas'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $staff = $user->staff;

        if (!$staff) {
            return redirect()->back()->with('error', 'Rekod staff tidak dijumpai.');
        }

        $jawatankuasaNames = $staff->jawatankuasas()->pluck('nama_jawatankuasa')->toArray();

        $agenda = Agenda::where('id', $id)
                        ->whereIn('jawatankuasa', $jawatankuasaNames)
                        ->first();

        if (!$agenda) {
            return redirect()->route('staff.agendas.index')
                           ->with('error', 'Agenda tidak dijumpai atau anda tiada akses.');
        }

        return view('staff.agendas.show', compact('agenda'));
    }

public function print($id)
{
    $user = Auth::user();
    $staff = $user->staff;

    if (!$staff) {
        return redirect()->back()->with('error', 'Rekod staff tidak dijumpai.');
    }

    $jawatankuasaNames = $staff->jawatankuasas()->pluck('nama_jawatankuasa')->toArray();

    $agenda = Agenda::where('id', $id)
                    ->whereIn('jawatankuasa', $jawatankuasaNames)
                    ->first();

    if (!$agenda) {
        return redirect()->route('staff.agendas.index')
                       ->with('error', 'Agenda tidak dijumpai atau anda tiada akses.');
    }

    return view('agendas.print', compact('agenda'));
}
}