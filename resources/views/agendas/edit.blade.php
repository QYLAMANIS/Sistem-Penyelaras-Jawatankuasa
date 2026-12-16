{{-- resources/views/agendas/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Agenda - FSKTM UTHM')
@section('heading', 'Edit Agenda')
@section('icon', 'edit')

@section('content')
@if(session('success'))
    <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<!-- Header Section -->
<div class="workload-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">
        <div>
            <h3 style="color: #003366; font-weight: 700;">
                <i class="fas fa-edit" style="color: #003366;"></i> Sunting Agenda
            </h3>
            <p class="text-muted" style="margin-bottom: 0;">
                <i class="fas fa-hashtag" style="font-size: 0.8rem;"></i> 
                Rujukan: <strong>{{ $agenda->reference_no }}</strong>
            </p>
        </div>
        <div>
            <a href="{{ route('agendas.index') }}" class="btn btn-secondary" style="background: #6c757d; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('agendas.update', $agenda) }}" method="POST" id="agendaForm">
        @csrf
        @method('PUT')

        <!-- Maklumat Asas -->
        <div style="background: #f8faff; padding: 20px; border-radius: 12px; border: 1px solid #e8edf5; margin-bottom: 25px;">
            <h6 style="font-weight: 700; color: #003366; margin-bottom: 20px;">
                <i class="fas fa-info-circle"></i> Maklumat Asas
            </h6>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold" style="font-size: 0.85rem; color: #2c3e50;">
                            Tajuk <span style="color: red;">*</span>
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $agenda->title) }}" 
                               style="border-radius: 10px; border: 2px solid #e8edf5; padding: 10px 15px;" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="jawatankuasa" class="form-label fw-semibold" style="font-size: 0.85rem; color: #2c3e50;">
                            Jawatankuasa <span style="color: red;">*</span>
                        </label>
                        <select class="form-select @error('jawatankuasa') is-invalid @enderror" 
                                id="jawatankuasa" name="jawatankuasa" 
                                style="border-radius: 10px; border: 2px solid #e8edf5; padding: 10px 15px;" required>
                            <option value="">-- Pilih Jawatankuasa --</option>
                            @foreach($jawatankuasas as $jk)
                                <option value="{{ $jk->nama_jawatankuasa }}" {{ old('jawatankuasa', $agenda->jawatankuasa) == $jk->nama_jawatankuasa ? 'selected' : '' }}>
                                    {{ $jk->nama_jawatankuasa }}
                                </option>
                            @endforeach
                        </select>
                        @error('jawatankuasa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="meeting_date" class="form-label fw-semibold" style="font-size: 0.85rem; color: #2c3e50;">
                            Tarikh Mesyuarat <span style="color: red;">*</span>
                        </label>
                        <input type="date" class="form-control @error('meeting_date') is-invalid @enderror" 
                               id="meeting_date" name="meeting_date" 
                               value="{{ old('meeting_date', isset($agenda->meeting_date) ? $agenda->meeting_date->format('Y-m-d') : '') }}" 
                               style="border-radius: 10px; border: 2px solid #e8edf5; padding: 10px 15px;" required>
                        @error('meeting_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="meeting_time" class="form-label fw-semibold" style="font-size: 0.85rem; color: #2c3e50;">
                            Masa Mesyuarat <span style="color: red;">*</span>
                        </label>
                        <input type="time" class="form-control @error('meeting_time') is-invalid @enderror" 
                               id="meeting_time" name="meeting_time" 
                               value="{{ old('meeting_time', isset($agenda->meeting_time) ? $agenda->meeting_time->format('H:i') : '') }}" 
                               style="border-radius: 10px; border: 2px solid #e8edf5; padding: 10px 15px;" required>
                        @error('meeting_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="venue" class="form-label fw-semibold" style="font-size: 0.85rem; color: #2c3e50;">
                            Tempat <span style="color: red;">*</span>
                        </label>
                        <select class="form-select @error('venue') is-invalid @enderror" 
                                id="venue" name="venue" 
                                style="border-radius: 10px; border: 2px solid #e8edf5; padding: 10px 15px;" required>
                            <option value="">-- Pilih Tempat --</option>
                            @foreach($venues as $v)
                                <option value="{{ $v }}" {{ old('venue', $agenda->venue) == $v ? 'selected' : '' }}>
                                    {{ $v }}
                                </option>
                            @endforeach
                            <option value="other">Lain-lain (Taip Manual)</option>
                        </select>
                        <input type="text" class="form-control mt-2 @error('venue') is-invalid @enderror" 
                               id="venue_manual" name="venue_manual" placeholder="Taip tempat lain..." 
                               style="display: none;" value="{{ old('venue_manual') }}">
                        @error('venue')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label fw-semibold" style="font-size: 0.85rem; color: #2c3e50;">
                    Keterangan
                </label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="3"
                          style="border-radius: 10px; border: 2px solid #e8edf5; padding: 10px 15px;">{{ old('description', $agenda->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-0">
                <label for="status" class="form-label fw-semibold" style="font-size: 0.85rem; color: #2c3e50;">
                    Status <span style="color: red;">*</span>
                </label>
                <select class="form-select @error('status') is-invalid @enderror" 
                        id="status" name="status" 
                        style="border-radius: 10px; border: 2px solid #e8edf5; padding: 10px 15px;" required>
                    <option value="draft" {{ old('status', $agenda->status) == 'draft' ? 'selected' : '' }}>📝 Draf</option>
                    <option value="published" {{ old('status', $agenda->status) == 'published' ? 'selected' : '' }}>✅ Diterbitkan</option>
                    <option value="archived" {{ old('status', $agenda->status) == 'archived' ? 'selected' : '' }}>📦 Diarkibkan</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Item Agenda -->
        <div style="background: #f8faff; padding: 20px; border-radius: 12px; border: 1px solid #e8edf5; margin-bottom: 25px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h6 style="font-weight: 700; color: #003366; margin: 0;">
                    <i class="fas fa-list"></i> Item Agenda
                </h6>
                <button type="button" class="btn btn-success" onclick="addAgendaItem()" 
                        style="background: #27ae60; color: white; padding: 8px 16px; border-radius: 8px; border: none; display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem;">
                    <i class="fas fa-plus"></i> Tambah Item
                </button>
            </div>
            
            <div id="agendaItems">
                @php
                    $items = is_array($agenda->items) ? $agenda->items : json_decode($agenda->items, true);
                @endphp
                
                @if(is_array($items) && count($items) > 0)
                    @foreach($items as $index => $item)
                        @php
                            $level = is_array($item) ? $item['level'] : $item->level;
                            $itemNumber = is_array($item) ? $item['item_number'] : $item->item_number;
                            $title = is_array($item) ? $item['title'] : $item->title;
                            $description = is_array($item) ? ($item['description'] ?? '') : ($item->description ?? '');
                        @endphp
                        <div class="agenda-item" style="background: white; padding: 15px; border-radius: 10px; border: 2px solid #e8edf5; margin-bottom: 12px;">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: #2c3e50;">Nombor Item</label>
                                        <input type="text" class="form-control" 
                                               name="items[{{ $index }}][item_number]" 
                                               value="{{ $itemNumber }}" 
                                               style="border-radius: 8px; border: 2px solid #e8edf5; padding: 8px 12px;" required>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="mb-2">
                                        <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: #2c3e50;">Tajuk</label>
                                        <input type="text" class="form-control" 
                                               name="items[{{ $index }}][title]" 
                                               value="{{ $title }}" 
                                               style="border-radius: 8px; border: 2px solid #e8edf5; padding: 8px 12px;" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-2">
                                        <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: #2c3e50;">Tahap</label>
                                        <select class="form-select" name="items[{{ $index }}][level]" 
                                                style="border-radius: 8px; border: 2px solid #e8edf5; padding: 8px 12px;">
                                            <option value="1" {{ $level == 1 ? 'selected' : '' }}>1 (Utama)</option>
                                            <option value="2" {{ $level == 2 ? 'selected' : '' }}>2 (Sub)</option>
                                            <option value="3" {{ $level == 3 ? 'selected' : '' }}>3 (Sub Sub)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-2">
                                        <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: #2c3e50;">Keterangan</label>
                                        <textarea class="form-control" name="items[{{ $index }}][description]" rows="2"
                                                  style="border-radius: 8px; border: 2px solid #e8edf5; padding: 8px 12px;">{{ $description }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeAgendaItem(this)"
                                    style="background: #e74c3c; color: white; border: none; padding: 5px 12px; border-radius: 6px; font-size: 0.8rem;">
                                <i class="fas fa-times"></i> Padam
                            </button>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Buttons -->
        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 10px;">
            <a href="{{ route('agendas.show', $agenda) }}" class="btn btn-secondary" 
               style="background: #6c757d; color: white; padding: 10px 25px; border-radius: 8px; text-decoration: none; border: none;">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary" 
                    style="background: #003366; color: white; padding: 10px 25px; border-radius: 8px; border: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-save"></i> Kemas Kini Agenda
            </button>
        </div>
    </form>
</div>

<script>
let itemCounter = {{ is_array($items) ? count($items) : 0 }};

function addAgendaItem() {
    itemCounter++;
    const container = document.getElementById('agendaItems');
    if (!container) return;
    
    const itemHtml = `
        <div class="agenda-item" style="background: white; padding: 15px; border-radius: 10px; border: 2px solid #e8edf5; margin-bottom: 12px;">
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-2">
                        <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: #2c3e50;">Nombor Item</label>
                        <input type="text" class="form-control" 
                               name="items[${itemCounter}][item_number]" 
                               placeholder="cth., 4.1" 
                               style="border-radius: 8px; border: 2px solid #e8edf5; padding: 8px 12px;" required>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="mb-2">
                        <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: #2c3e50;">Tajuk</label>
                        <input type="text" class="form-control" 
                               name="items[${itemCounter}][title]" 
                               placeholder="Tajuk item" 
                               style="border-radius: 8px; border: 2px solid #e8edf5; padding: 8px 12px;" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-2">
                        <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: #2c3e50;">Tahap</label>
                        <select class="form-select" name="items[${itemCounter}][level]" 
                                style="border-radius: 8px; border: 2px solid #e8edf5; padding: 8px 12px;">
                            <option value="1">1 (Utama)</option>
                            <option value="2">2 (Sub)</option>
                            <option value="3">3 (Sub Sub)</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="mb-2">
                        <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: #2c3e50;">Keterangan</label>
                        <textarea class="form-control" name="items[${itemCounter}][description]" rows="2"
                                  style="border-radius: 8px; border: 2px solid #e8edf5; padding: 8px 12px;"></textarea>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeAgendaItem(this)"
                    style="background: #e74c3c; color: white; border: none; padding: 5px 12px; border-radius: 6px; font-size: 0.8rem;">
                <i class="fas fa-times"></i> Padam
            </button>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', itemHtml);
}

function removeAgendaItem(button) {
    const item = button.closest('.agenda-item');
    if (item) {
        if (confirm('Adakah anda pasti mahu padamkan item ini?')) {
            item.remove();
        }
    }
}

// Script untuk toggle venue manual
document.addEventListener('DOMContentLoaded', function() {
    const venueSelect = document.getElementById('venue');
    const venueManual = document.getElementById('venue_manual');

    if (venueSelect && venueManual) {
        // If current value is not in the list, show manual input
        const currentVal = venueSelect.value;
        const options = Array.from(venueSelect.options).map(o => o.value);
        if (currentVal && !options.includes(currentVal) && currentVal !== 'other') {
            venueManual.value = currentVal;
            venueManual.style.display = 'block';
            venueManual.name = 'venue';
            venueSelect.name = 'venue_select';
        }

        venueSelect.addEventListener('change', function() {
            if (this.value === 'other') {
                venueManual.style.display = 'block';
                venueManual.required = true;
                venueManual.name = 'venue';
                this.name = 'venue_select';
            } else {
                venueManual.style.display = 'none';
                venueManual.required = false;
                venueManual.name = 'venue_manual';
                this.name = 'venue';
            }
        });
    }
});
</script>

<style>
    .workload-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .workload-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #003366 !important;
        box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.08) !important;
        outline: none;
    }
    
    .agenda-item {
        transition: all 0.2s ease;
    }
    
    .agenda-item:hover {
        border-color: #003366 !important;
        box-shadow: 0 2px 10px rgba(0, 51, 102, 0.05);
    }
    
    @media (max-width: 768px) {
        .workload-card {
            padding: 15px;
        }
        .col-md-3, .col-md-7, .col-md-2 {
            width: 100%;
        }
    }
</style>
@endsection