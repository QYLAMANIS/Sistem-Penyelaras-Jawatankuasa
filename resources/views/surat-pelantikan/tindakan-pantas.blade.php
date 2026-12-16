@extends('layouts.app')

@section('title', 'Tindakan Pantas Surat Pelantikan - FSKTM UTHM')
@section('heading', 'Tindakan Pantas Surat Pelantikan')
@section('icon', 'bolt')

@section('content')

<div class="workload-card" style="margin-bottom: 20px;">
    <form method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        <div style="min-width: 200px;">
            <label style="font-weight: 600; display: block; margin-bottom: 6px;">Status Surat</label>
            <select name="status" class="form-control" onchange="this.form.submit()" style="padding: 10px; border-radius: 10px; width: 100%;">
                <option value="">Semua Status</option>
                <option value="tiada" {{ $statusFilter == 'tiada' ? 'selected' : '' }}>Tiada Surat</option>
                <option value="draf" {{ $statusFilter == 'draf' ? 'selected' : '' }}>Draf</option>
                <option value="diterbitkan" {{ $statusFilter == 'diterbitkan' ? 'selected' : '' }}>Diterbitkan</option>
                <option value="ditandatangani" {{ $statusFilter == 'ditandatangani' ? 'selected' : '' }}>Ditandatangani</option>
            </select>
        </div>
        <div style="min-width: 250px;">
            <label style="font-weight: 600; display: block; margin-bottom: 6px;">Jawatankuasa</label>
            <select name="jawatankuasa_id" class="form-control" onchange="this.form.submit()" style="padding: 10px; border-radius: 10px; width: 100%;">
                <option value="">Semua Jawatankuasa</option>
                @foreach($allJawatankuasa as $jk)
                    <option value="{{ $jk->id }}" {{ $jkFilter == $jk->id ? 'selected' : '' }}>
                        {{ $jk->nama_jawatankuasa }}
                    </option>
                @endforeach
            </select>
        </div>
        @if($statusFilter || $jkFilter)
            <a href="{{ route('surat-pelantikan.tindakan-pantas') }}" style="padding: 10px 16px; background: #ecf0f1; border-radius: 10px; text-decoration: none; color: #e74c3c;">
                <i class="fas fa-times"></i> Reset
            </a>
        @endif
    </form>
</div>

<div class="workload-card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 15px;">
        <div>
            <label style="display: flex; align-items: center; gap: 8px; font-weight: 600; cursor: pointer;">
                <input type="checkbox" id="selectAll" style="width: 18px; height: 18px;"> Pilih Semua ({{ $assignments->count() }})
            </label>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="button" onclick="terbitBulk()" class="btn-custom" style="background: #27ae60; color: white;">
                <i class="fas fa-paper-plane"></i> Terbitkan Terpilih
            </button>
            <button type="button" onclick="cetakBulk()" class="btn-custom" style="background: #1a5276; color: white;">
                <i class="fas fa-print"></i> Cetak Terpilih (Diterbitkan)
            </button>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="data-table" style="font-size: 0.9rem;">
            <thead>
                <tr>
                    <th style="width: 40px;"></th>
                    <th>Nama Staff</th>
                    <th>Jawatankuasa</th>
                    <th>Peranan</th>
                    <th>Status Surat</th>
                    <th>No. Rujukan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $a)
                    @php
                        $status = $a->status_surat ?? 'tiada';
                        $badgeColor = match($status) {
                            'draf' => 'background:#fff3cd;color:#856404;',
                            'diterbitkan' => 'background:#d1ecf1;color:#0c5460;',
                            'ditandatangani' => 'background:#d4edda;color:#155724;',
                            default => 'background:#f8d7da;color:#721c24;',
                        };
                        $statusLabel = match($status) {
                            'draf' => 'Draf',
                            'diterbitkan' => 'Diterbitkan',
                            'ditandatangani' => 'Ditandatangani',
                            default => 'Tiada Surat',
                        };
                    @endphp
                    <tr>
                        <td>
                            <input type="checkbox" class="row-check" style="width: 18px; height: 18px;"
                                data-jawatankuasa-id="{{ $a->jawatankuasa_id }}"
                                data-staff-id="{{ $a->staff_id }}"
                                data-surat-id="{{ $a->surat_id ?? '' }}"
                                data-status="{{ $status }}">
                        </td>
                        <td>{{ $a->nama_staff }}</td>
                        <td>{{ $a->nama_jawatankuasa }}</td>
                        <td>{{ $a->peranan_dalam_jk ?? '-' }}</td>
                        <td><span class="badge-status" style="{{ $badgeColor }}">{{ $statusLabel }}</span></td>
                        <td style="font-size: 0.8rem; color: #7f8c8d;">{{ $a->no_rujukan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #7f8c8d;">
                            Tiada data ditemui untuk filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('selectAll').addEventListener('change', function () {
    document.querySelectorAll('.row-check').forEach(cb => cb.checked = this.checked);
});

function terbitBulk() {
    const checked = document.querySelectorAll('.row-check:checked');
    if (checked.length === 0) {
        alert('Sila pilih sekurang-kurangnya satu staff.');
        return;
    }

    const items = Array.from(checked).map(cb => ({
        jawatankuasa_id: cb.getAttribute('data-jawatankuasa-id'),
        staff_id: cb.getAttribute('data-staff-id')
    }));

    if (!confirm(`Terbitkan surat untuk ${items.length} staff terpilih?`)) return;

    fetch('{{ route("surat-pelantikan.terbit-bulk") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ items })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert('✅ ' + data.message);
            location.reload();
        } else {
            alert('❌ ' + (data.message || 'Ralat'));
        }
    })
    .catch(error => alert('❌ Ralat: ' + error.message));
}

function cetakBulk() {
    const checked = document.querySelectorAll('.row-check:checked');
    const suratIds = Array.from(checked)
        .filter(cb => cb.getAttribute('data-status') !== 'tiada' && cb.getAttribute('data-status') !== 'draf')
        .map(cb => cb.getAttribute('data-surat-id'))
        .filter(id => id);

    if (suratIds.length === 0) {
        alert('Sila pilih staff yang suratnya sudah "Diterbitkan" atau "Ditandatangani" untuk dicetak.');
        return;
    }

    window.open(`{{ route('surat-pelantikan.cetak-bulk') }}?ids=${suratIds.join(',')}`, '_blank');
}
</script>

@endsection