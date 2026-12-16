{{-- resources/views/surat-pelantikan/_quick_form.blade.php --}}
<div class="container-fluid">
    <form id="quickForm" action="{{ route('surat-pelantikan.store') }}" method="POST">
        @csrf
        
        <input type="hidden" name="jawatankuasa_id" value="{{ $jawatankuasa->id ?? '' }}">
        <input type="hidden" name="staff_id" value="{{ $staff->id ?? '' }}">
        <input type="hidden" name="peranan" value="{{ $peranan ?? '' }}">
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Staff</label>
                    <input type="text" class="form-control" value="{{ $staff->nama_staff ?? '-' }}" readonly>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Staff ID</label>
                    <input type="text" class="form-control" value="{{ $staff->staff_id ?? '-' }}" readonly>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Jawatankuasa</label>
                    <input type="text" class="form-control" value="{{ $jawatankuasa->nama_jawatankuasa ?? '-' }}" readonly>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Peranan</label>
                    <input type="text" class="form-control" value="{{ $peranan ?? '-' }}" readonly>
                </div>
            </div>
        </div>
        
        <!-- Tarikh Lantikan & Tarikh Tamat - DARI ASSIGNMENT STAFF -->
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Tarikh Lantikan <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" 
                           value="{{ $tarikhLantikan ?? date('Y-m-d') }}" 
                           readonly disabled style="background:#e9ecef;">
                    <small class="text-muted">
                        <i class=""></i> 
                        @if($tarikhLantikan ?? false)
                      
                        @else
                            Tarikh dari assignment staff
                        @endif
                    </small>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Tarikh Tamat</label>
                    <input type="date" class="form-control" 
                           value="{{ $tarikhTamat ?? '' }}" 
                           readonly disabled style="background:#e9ecef;">
                    <small class="text-muted">
                        <i class=""></i> 
                        @if($tarikhTamat ?? false)
                          
                        @else
                            Tiada tarikh tamat
                        @endif
                    </small>
                </div>
            </div>
        </div>

        <!-- Hidden fields untuk submit -->
        <input type="hidden" name="tarikh_lantikan" value="{{ $tarikhLantikan ?? date('Y-m-d') }}">
        <input type="hidden" name="tarikh_tamat" value="{{ $tarikhTamat ?? '' }}">
        
        <div class="row mt-3">
            <div class="col-md-12 text-end">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-1"></i> Simpan Draf
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('quickForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ ' + data.message);
            // Tutup modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('terbitModal'));
            if (modal) modal.hide();
            // Reload page
            location.reload();
        } else {
            let errors = '';
            if (data.errors) {
                Object.values(data.errors).forEach(err => {
                    errors += err.join('\n') + '\n';
                });
            }
            alert('❌ Ralat:\n' + (errors || data.message || 'Sila semak semula input'));
        }
    })
    .catch(error => {
        alert('❌ Ralat: ' + error.message);
    });
});
</script>