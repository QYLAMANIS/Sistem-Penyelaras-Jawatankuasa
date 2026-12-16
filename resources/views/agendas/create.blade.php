@extends('layouts.app')

@section('title', 'Cipta Agenda - FSKTM UTHM')
@section('heading', 'Cipta Agenda Baharu')
@section('icon', 'plus-circle')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Cipta Agenda Baharu</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('agendas.store') }}" method="POST" id="agendaForm">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">Tajuk</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jawatankuasa" class="form-label">Jawatankuasa</label>
                            <select class="form-select @error('jawatankuasa') is-invalid @enderror" 
                                    id="jawatankuasa" name="jawatankuasa" required>
                                <option value="">-- Pilih Jawatankuasa --</option>
                                @foreach($jawatankuasas as $jk)
                                    <option value="{{ $jk->nama_jawatankuasa }}" {{ old('jawatankuasa') == $jk->nama_jawatankuasa ? 'selected' : '' }}>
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

                {{-- BUANG BAHAGIAN MESYUARAT BERKAITAN --}}

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="meeting_date" class="form-label">Tarikh Mesyuarat</label>
                            <input type="date" class="form-control @error('meeting_date') is-invalid @enderror" 
                                   id="meeting_date" name="meeting_date" value="{{ old('meeting_date') }}" required>
                            @error('meeting_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="meeting_time" class="form-label">Masa Mesyuarat</label>
                            <input type="time" class="form-control @error('meeting_time') is-invalid @enderror" 
                                   id="meeting_time" name="meeting_time" value="{{ old('meeting_time', '09:15') }}" required>
                            @error('meeting_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="venue" class="form-label">Tempat</label>
                            <select class="form-select @error('venue') is-invalid @enderror" 
                                    id="venue" name="venue" required>
                                <option value="">-- Pilih Tempat --</option>
                                @foreach($tempat as $t)
                                    <option value="{{ $t }}" {{ old('venue') == $t ? 'selected' : '' }}>
                                        {{ $t }}
                                    </option>
                                @endforeach
                            </select>
                            @error('venue')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Keterangan</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Item Agenda</label>
                    <div id="agendaItems">
                        <!-- Item dinamik akan ditambah di sini -->
                    </div>
                    <button type="button" class="btn btn-success mt-2" onclick="addAgendaItem()">
                        <i class="fas fa-plus"></i> Tambah Item
                    </button>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" 
                            id="status" name="status" required>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draf</option>
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Diterbitkan</option>
                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Diarkibkan</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('agendas.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Cipta Agenda</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let itemCounter = 0;

function addAgendaItem() {
    itemCounter++;
    const container = document.getElementById('agendaItems');
    if (!container) {
        console.error('Container not found!');
        return;
    }
    
    const itemHtml = `
        <div class="agenda-item card mb-3" data-item-id="${itemCounter}">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-2">
                            <label class="form-label">Nombor Item</label>
                            <input type="text" class="form-control" 
                                   name="items[${itemCounter}][item_number]" 
                                   placeholder="cth., 4.1" required>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="mb-2">
                            <label class="form-label">Tajuk</label>
                            <input type="text" class="form-control" 
                                   name="items[${itemCounter}][title]" 
                                   placeholder="Tajuk item" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-2">
                            <label class="form-label">Tahap</label>
                            <select class="form-select" name="items[${itemCounter}][level]">
                                <option value="1">1 (Item Utama)</option>
                                <option value="2">2 (Sub Item)</option>
                                <option value="3">3 (Sub Sub Item)</option>
                            </select>
                            <small class="text-muted">Tahap 1 = Utama, Tahap 2 = Sub, Tahap 3 = Sub-sub</small>
                        </div>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Keterangan</label>
                    <textarea class="form-control" name="items[${itemCounter}][description]" rows="2"></textarea>
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeAgendaItem(${itemCounter})">
                    <i class="fas fa-times"></i> Padam
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', itemHtml);
}

function removeAgendaItem(itemId) {
    const item = document.querySelector(`[data-item-id="${itemId}"]`);
    if (item) {
        if (confirm('Adakah anda pasti mahu padamkan item ini?')) {
            item.remove();
        }
    }
}

// Initialize with ONLY ONE default item
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, adding default items...');
    
    // Hanya ada 1 item default - "1. UCAPAN ALUAN PENGERUSI"
    const defaultItems = [
        { number: '1', title: 'UCAPAN ALUAN PENGERUSI' },
    ];
    
    const container = document.getElementById('agendaItems');
    if (!container) {
        console.error('Container #agendaItems not found!');
        return;
    }
    
    defaultItems.forEach(item => {
        itemCounter++;
        const html = `
            <div class="agenda-item card mb-3" data-item-id="${itemCounter}">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-2">
                                <label class="form-label">Nombor Item</label>
                                <input type="text" class="form-control" 
                                       name="items[${itemCounter}][item_number]" 
                                       value="${item.number}" required>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="mb-2">
                                <label class="form-label">Tajuk</label>
                                <input type="text" class="form-control" 
                                       name="items[${itemCounter}][title]" 
                                       value="${item.title}" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-2">
                                <label class="form-label">Tahap</label>
                                <select class="form-select" name="items[${itemCounter}][level]">
                                    <option value="1">1 (Item Utama)</option>
                                    <option value="2">2 (Sub Item)</option>
                                    <option value="3">3 (Sub Sub Item)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" name="items[${itemCounter}][description]" rows="2"></textarea>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeAgendaItem(${itemCounter})">
                        <i class="fas fa-times"></i> Padam
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    });
});
</script>
@endsection