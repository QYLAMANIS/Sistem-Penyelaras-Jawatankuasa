<?php
// app/Http/Controllers/AgendaController.php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\AgendaItem;
use App\Models\MeetingMinute;
use App\Models\Mesyuarat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Jawatankuasa; // tambah di atas
use App\Models\Tempat; // jika ada model Tempat, atau boleh guna array

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $query = Agenda::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('reference_no', 'like', '%' . $request->search . '%')
                  ->orWhere('jawatankuasa', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $agendas = $query->orderBy('created_at', 'desc')->paginate(20);
        $years = Agenda::select('year')->distinct()->orderBy('year', 'desc')->pluck('year');
        $statuses = ['draft', 'published', 'archived'];

        return view('agendas.index', compact('agendas', 'years', 'statuses'));
    }

public function create()
{
    $lastAgenda = Agenda::where('year', date('Y'))->max('sequence_number');
    $sequence = $lastAgenda ? $lastAgenda + 1 : 1;
    
    // Get all jawatankuasa for dropdown
    $jawatankuasas = Jawatankuasa::orderBy('nama_jawatankuasa')->get();
    
    // Get all venues (tempat) – boleh dari model Tempat atau array unik dari agenda sedia ada
    // Option 1: Guna model Tempat (jika ada)
    // $tempat = Tempat::orderBy('nama')->get();
    // Option 2: Guna array statik atau dari data agenda
    $tempat = Agenda::select('venue')->distinct()->orderBy('venue')->pluck('venue');
    
    return view('agendas.create', compact('sequence', 'jawatankuasas', 'tempat'));
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'jawatankuasa' => 'required|string|max:100',
            'mesyuarat_id' => 'nullable|exists:mesyuarats,id',
            'meeting_date' => 'required|date',
            'meeting_time' => 'required|date_format:H:i',
            'venue' => 'required|string|max:255',
            'description' => 'nullable|string',
            'items' => 'required|array',
            'items.*.item_number' => 'required|string',
            'items.*.title' => 'required|string',
            'items.*.level' => 'required|integer|min:1',
            'status' => 'required|in:draft,published,archived'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $agenda = Agenda::create([
            'title' => $request->title,
            'reference_no' => $this->generateReferenceNo($request),
            'jawatankuasa' => $request->jawatankuasa,
            'mesyuarat_id' => $request->mesyuarat_id,
            'meeting_date' => $request->meeting_date,
            'meeting_time' => $request->meeting_time,
            'venue' => $request->venue,
            'sequence_number' => $this->getNextSequence(),
            'year' => date('Y'),
            'description' => $request->description,
            'status' => $request->status,
            'items' => $request->items
        ]);

        // Save agenda items
        foreach ($request->items as $order => $itemData) {
            $agenda->items()->create([
                'item_number' => $itemData['item_number'],
                'title' => $itemData['title'],
                'description' => $itemData['description'] ?? null,
                'sub_items' => $itemData['sub_items'] ?? null,
                'level' => $itemData['level'] ?? 1,
                'order' => $order
            ]);
        }

      return redirect()->route('agendas.show', $agenda)
    ->with('success', 'Agenda berjaya dicipta!');
    }

    public function show(Agenda $agenda)
    {
        $agenda->load('items', 'mesyuarat');
        return view('agendas.show', compact('agenda'));
    }

public function edit(Agenda $agenda)
{
    $agenda->load('items');

    // Get all committees
    $jawatankuasas = Jawatankuasa::orderBy('nama_jawatankuasa')->get();

    // Get distinct venues from mesyuarats
    $venues = Mesyuarat::distinct('tempat')->pluck('tempat')->filter()->values();

    return view('agendas.edit', compact('agenda', 'jawatankuasas', 'venues'));
}

    public function update(Request $request, Agenda $agenda)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'jawatankuasa' => 'required|string|max:100',
            'mesyuarat_id' => 'nullable|exists:mesyuarats,id',
            'meeting_date' => 'required|date',
            'meeting_time' => 'required|date_format:H:i',
            'venue' => 'required|string|max:255',
            'description' => 'nullable|string',
            'items' => 'required|array',
            'status' => 'required|in:draft,published,archived'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $agenda->update([
            'title' => $request->title,
            'jawatankuasa' => $request->jawatankuasa,
            'mesyuarat_id' => $request->mesyuarat_id,
            'meeting_date' => $request->meeting_date,
            'meeting_time' => $request->meeting_time,
            'venue' => $request->venue,
            'description' => $request->description,
            'status' => $request->status,
            'items' => $request->items
        ]);

        // Update items (delete old and create new)
        $agenda->items()->delete();
        foreach ($request->items as $order => $itemData) {
            $agenda->items()->create([
                'item_number' => $itemData['item_number'],
                'title' => $itemData['title'],
                'description' => $itemData['description'] ?? null,
                'sub_items' => $itemData['sub_items'] ?? null,
                'level' => $itemData['level'] ?? 1,
                'order' => $order
            ]);
        }

        return redirect()->route('agendas.show', $agenda)
            ->with('success', 'Agenda berjaya dikemaskini!');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return redirect()->route('agendas.index')
            ->with('success', 'Agenda berjaya dipadam!');
    }

    /**
     * Print view for agenda
     */
    public function print(Agenda $agenda)
    {
        $agenda->load('items', 'mesyuarat');
        return view('agendas.print', compact('agenda'));
    }

    /**
     * Export agenda as PDF
     */
    public function exportPdf(Agenda $agenda)
    {
        $agenda->load('items', 'mesyuarat');
        $pdf = Pdf::loadView('agendas.print', compact('agenda'));
        return $pdf->download('agenda-' . $agenda->reference_no . '.pdf');
    }

    public function uploadMinutes(Request $request, Agenda $agenda)
    {
        $request->validate([
            'minutes_file' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'minutes_reference' => 'nullable|string|max:100',
            'content' => 'nullable|string'
        ]);

        $path = $request->file('minutes_file')->store('minutes', 'public');

        $agenda->minutes()->create([
            'minutes_reference' => $request->minutes_reference,
            'content' => $request->content,
            'file_path' => $path
        ]);

        return redirect()->back()
            ->with('success', 'Meeting minutes uploaded successfully!');
    }

    /**
     * Generate a unique reference number for the agenda
     */
    private function generateReferenceNo(Request $request): string
    {
        $deptCode = strtoupper(substr($request->jawatankuasa, 0, 3));
        $year = date('Y');
        $sequence = $this->getNextSequence();
        
        return "{$deptCode}/AG/{$year}/" . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Get the next sequence number for the current year
     */
    private function getNextSequence(): int
    {
        $last = Agenda::where('year', date('Y'))->max('sequence_number');
        return $last ? $last + 1 : 1;
    }
}