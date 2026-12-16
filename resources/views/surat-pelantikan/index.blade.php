{{-- resources/views/surat-pelantikan/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Surat Pelantikan Jawatankuasa - FSKTM UTHM')
@section('heading', 'Surat Pelantikan Ahli Jawatankuasa')
@section('icon', 'file-signature')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="workload-card">
            <p class="text-muted mb-0">Pilih jawatankuasa di sebelah kiri untuk lihat ahli &amp; surat pelantikan berkaitan.</p>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- MASTER-DETAIL (gaya sama dgn Penyelarasan Jawatan) --}}
{{-- ============================================ --}}
<div class="row">
    {{-- Left Panel - Senarai Jawatankuasa --}}
    <div class="col-md-5">
        <div class="workload-card">
            <div style="margin-bottom: 15px;">
                <input type="text" id="searchJk" class="form-control" placeholder="Cari jawatankuasa..."
                       style="padding: 10px; border-radius: 10px;">
            </div>

            <div id="jkList" style="max-height: 500px; overflow-y: auto;">
                @foreach($jawatankuasas as $jk)
                    @php
                        $ahliAktifCount = $jk->staff->where('pivot.status', 'aktif')->count();
                        $anggaranKapasiti = 20;
                        $peratusIsi = $anggaranKapasiti > 0 ? min(($ahliAktifCount / $anggaranKapasiti) * 100, 100) : 0;
                    @endphp
                    <div class="jk-item" data-id="{{ $jk->id }}" data-name="{{ strtolower($jk->nama_jawatankuasa) }}"
                         style="padding: 12px; margin-bottom: 8px; background: #f8f9fa; border-radius: 10px; cursor: pointer;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-weight: bold;">{{ $jk->nama_jawatankuasa }}</div>
                            </div>
                            <div>
                                <span class="badge" style="background: #1a5276;">{{ $ahliAktifCount }} ahli</span>
                            </div>
                        </div>
                        <div style="margin-top: 8px; background: #ecf0f1; border-radius: 5px; overflow: hidden;">
                            <div style="background: #1a5276; width: {{ $peratusIsi }}%; height: 5px;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right Panel - Butiran Jawatankuasa (AJAX) --}}
    <div class="col-md-7">
        <div id="jkDetail" class="workload-card" style="min-height: 500px;">
            <div id="emptyStateJk" style="text-align: center; padding: 50px;">
                <i class="fas fa-hand-pointer" style="font-size: 50px; color: #bdc3c7;"></i>
                <p style="margin-top: 15px; color: #7f8c8d;">Pilih jawatankuasa di sebelah kiri untuk lihat ahli &amp; surat</p>
            </div>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- MODALS (kekal sama seperti asal) --}}
{{-- ============================================ --}}

<!-- MODAL DETAIL / VIEW -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 16px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #1a5276 0%, #2e86c1 100%); color: white; border-radius: 16px 16px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fas fa-file-signature me-2"></i> Butiran Surat Pelantikan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewModalBody" style="padding: 25px; background: #f8f9fa;">
                <div id="viewLoading" style="text-align: center; padding: 40px;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 40px; color: #1a5276;"></i>
                    <p class="mt-3 text-muted">Memuatkan butiran...</p>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e9ecef;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 16px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); color: white; border-radius: 16px 16px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i> Sunting Surat Pelantikan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editModalBody" style="padding: 25px; background: #f8f9fa;">
                <div id="editLoading" style="text-align: center; padding: 40px;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 40px; color: #f39c12;"></i>
                    <p class="mt-3 text-muted">Memuatkan borang...</p>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e9ecef;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" id="submitEdit" style="background: #f39c12; border: none; color: #fff;">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TERBIT -->
<div class="modal fade" id="terbitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 16px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%); color: white; border-radius: 16px 16px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fas fa-file-signature me-2"></i> Terbit Surat Pelantikan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="terbitModalBody" style="padding: 25px; background: #f8f9fa;">
                <div id="terbitLoading" style="text-align: center; padding: 40px;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 40px; color: #27ae60;"></i>
                    <p class="mt-3 text-muted">Memuatkan borang...</p>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e9ecef;">
                <button type="button" class="" data-bs-dismiss="modal"></button>
                <button type="button" class="" id="submitTerbit" style="background: #27ae60; border: none;">
                    <i class=""></i> 
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- STYLES --}}
{{-- ============================================ --}}
<style>
.workload-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border: 1px solid #e9ecef;
    margin-bottom: 20px;
}
.stats-card { transition: transform 0.2s; }
.stats-card:hover { transform: translateY(-3px); }
.jk-item:hover { background: #e8f4fd !important; }
.btn-group .btn { border-radius: 4px !important; }
.modal-header { border-bottom: none; }
.modal-footer { border-top: 1px solid #e9ecef; }
</style>

{{-- ============================================ --}}
{{-- SCRIPTS --}}
{{-- ============================================ --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const maxWeight = 100;

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/[&<>]/g, function (m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    // ========== LOAD BUTIRAN JAWATANKUASA (AJAX) ==========
    window.loadJawatankuasaDetail = function (jkId) {
        document.getElementById('jkDetail').innerHTML = `
            <div style="text-align: center; padding: 50px;">
                <i class="fas fa-spinner fa-spin" style="font-size: 50px; color: #1a5276;"></i>
                <p style="margin-top: 15px;">Memuatkan data jawatankuasa...</p>
            </div>
        `;

        fetch(`/jawatankuasa/${jkId}/ringkasan`, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            credentials: 'same-origin'
        })
        .then(response => {
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            return response.json();
        })
        .then(data => {
            if (data.success) {
                displayJkDetail(data.data);
            } else {
                throw new Error(data.message || 'Ralat memuatkan data');
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            document.getElementById('jkDetail').innerHTML = `
                <div style="text-align: center; padding: 50px; color: #e74c3c;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 50px;"></i>
                    <p style="margin-top: 15px;">Ralat memuatkan data: ${error.message}</p>
                    <button class="btn btn-outline-primary mt-3" onclick="window.loadJawatankuasaDetail(${jkId})">
                        <i class="fas fa-sync me-1"></i> Cuba Semula
                    </button>
                </div>
            `;
        });
    };

function displayJkDetail(jk) {
    const namaJawatankuasa = jk.nama_jawatankuasa || 'Jawatankuasa';
    const totalAhli = jk.total_ahli || 0;
    const totalSurat = jk.total_surat || 0;
    const ahliList = jk.ahli_list || [];

    let html = `
        <div style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #ecf0f1; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <div>
                <h4 style="margin: 0;">${escapeHtml(namaJawatankuasa)}</h4>
                <div class="text-muted">
                    <span class="badge bg-primary me-2">${totalAhli} ahli</span>
                    <span class="badge bg-info">${totalSurat} surat</span>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <h5>AHLI JAWATANKUASA (${totalAhli})</h5>
            <div>
    `;

    if (ahliList && ahliList.length > 0) {
        ahliList.forEach(a => {
            const pemberatVal = a.pemberat || 0;

            const statusSurat = a.status_surat || null;
            const statusBadge = statusSurat === 'ditandatangani' ? 'success'
                               : statusSurat === 'diterbitkan' ? 'info'
                               : statusSurat === 'draf' ? 'warning' : 'secondary';
            const statusLabel = statusSurat ? statusSurat.charAt(0).toUpperCase() + statusSurat.slice(1) : 'Tiada Surat';

            let tindakanHtml = '';
            if (!a.surat_id) {
                const perananSafe = (a.peranan || 'Ahli').replace(/'/g, "\\'");
                tindakanHtml = `
                    <button class="btn btn-sm btn-outline-success" onclick="openTerbitModal(${a.id}, ${jk.id}, '${perananSafe}')" title="Terbitkan surat pelantikan utk ahli ini">
                        <i class="fas fa-paper-plane me-1"></i> Terbit Surat
                    </button>
                `;
            } else {
                // 🔥 TAMBAH BUTANG TERBIT UNTUK SURAT DRAF
                let terbitButton = '';
                if (statusSurat === 'draf') {
                    terbitButton = `
                        <button class="btn btn-sm btn-success" onclick="terbitkanSurat(${a.surat_id})" title="Terbitkan surat ini">
                            <i class="fas fa-check me-1"></i> Terbit
                        </button>
                    `;
                }
                
                tindakanHtml = `
                    ${terbitButton}
                    <button class="btn btn-sm btn-outline-primary" onclick="viewSurat(${a.surat_id})" title="Lihat"><i class="fas fa-eye"></i></button>
                    <button class="btn btn-sm btn-outline-success" onclick="printSurat(${a.surat_id})" title="Cetak"><i class="fas fa-print"></i></button>
                `;
            }

            html += `
                <div style="background: #f8f9fa; padding: 12px; border-radius: 10px; margin-bottom: 10px;">
                    <div style="display:flex; justify-content: space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
                        <div>
                            <strong>${escapeHtml(a.nama)}</strong>
                            <div style="font-size:0.8rem; color:#7f8c8d;">
                                ${escapeHtml(a.peranan || 'Ahli')} — Pemberat: ${pemberatVal}
                                ${a.status !== 'aktif' ? `<span class="badge bg-secondary">${escapeHtml(a.status)}</span>` : ''}
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge rounded-pill bg-${statusBadge} mb-2 d-inline-block">${statusLabel}</span>
                            <div>${tindakanHtml}</div>
                        </div>
                    </div>
                </div>
            `;
        });
    } else {
        html += `<div class="text-muted">Belum ada ahli aktif dalam jawatankuasa ini.</div>`;
    }

    html += `</div></div>`;
    html += `<div></div>`;

    document.getElementById('jkDetail').innerHTML = html;

    document.querySelectorAll('.jk-item').forEach(item => { item.style.background = '#f8f9fa'; });
    const selected = document.querySelector(`.jk-item[data-id="${jk.id}"]`);
    if (selected) selected.style.background = '#e8f4fd';
}

    // ========== TERBITKAN SEMUA AHLI (BULK) ==========
    window.terbitkanSemuaAhli = function (jkId) {
        if (!confirm('Terbitkan surat pelantikan untuk SEMUA ahli aktif dalam jawatankuasa ini?\n\nAhli yang sudah ada surat (draf/diterbitkan) tidak akan diulang.')) {
            return;
        }

        fetch(`/jawatankuasa/${jkId}/terbitkan-semua`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                alert('✅ ' + data.message);
                window.loadJawatankuasaDetail(jkId);
            } else {
                alert('❌ ' + (data.message || 'Ralat menerbitkan surat'));
            }
        })
        .catch(error => alert('❌ Ralat: ' + error.message));
    };

    // Click handler senarai jawatankuasa
    document.querySelectorAll('.jk-item').forEach(function (item) {
        item.addEventListener('click', function () {
            const jkId = this.getAttribute('data-id');
            if (jkId) window.loadJawatankuasaDetail(jkId);
        });
    });

    // Search jawatankuasa
    const searchJk = document.getElementById('searchJk');
    if (searchJk) {
        searchJk.addEventListener('keyup', function () {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.jk-item').forEach(function (item) {
                const name = item.getAttribute('data-name') || '';
                item.style.display = name.includes(term) ? 'block' : 'none';
            });
        });
    }

    // ========== VIEW / EDIT / PRINT / DELETE SURAT (fungsi sedia ada, dikekalkan) ==========
    window.viewSurat = function (id) {
        const modal = new bootstrap.Modal(document.getElementById('viewModal'));
        const body = document.getElementById('viewModalBody');
        body.innerHTML = `<div style="text-align:center; padding:40px;"><i class="fas fa-spinner fa-spin" style="font-size:40px; color:#1a5276;"></i><p class="mt-3 text-muted">Memuatkan butiran...</p></div>`;
        modal.show();
        fetch(`/surat-pelantikan/${id}`).then(r => r.text()).then(html => body.innerHTML = html)
            .catch(() => body.innerHTML = `<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-circle" style="font-size:40px;"></i><p class="mt-3">Ralat memuatkan data</p></div>`);
    };

    window.editSurat = function (id) {
        const modal = new bootstrap.Modal(document.getElementById('editModal'));
        const body = document.getElementById('editModalBody');
        body.innerHTML = `<div style="text-align:center; padding:40px;"><i class="fas fa-spinner fa-spin" style="font-size:40px; color:#f39c12;"></i><p class="mt-3 text-muted">Memuatkan borang...</p></div>`;
        modal.show();
        fetch(`/surat-pelantikan/${id}/edit-form`).then(r => r.text()).then(html => {
            body.innerHTML = html;
            document.getElementById('submitEdit').onclick = function () { submitEditForm(id); };
        }).catch(() => body.innerHTML = `<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-circle" style="font-size:40px;"></i><p class="mt-3">Ralat memuatkan borang</p></div>`);
    };

    function submitEditForm(id) {
        const form = document.querySelector('#editModalBody form');
        if (!form) { alert('Borang tidak ditemui'); return; }
        const formData = new FormData(form);
        formData.append('_method', 'PUT');
        fetch(`/surat-pelantikan/${id}`, { method: 'POST', body: formData, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } })
            .then(r => r.json())
            .then(data => {
                if (data.success) { alert('✅ ' + data.message); location.reload(); }
                else {
                    let errors = '';
                    if (data.errors) Object.values(data.errors).forEach(err => errors += err.join('\n') + '\n');
                    alert('❌ Ralat:\n' + (errors || 'Sila semak semula input'));
                }
            }).catch(error => alert('❌ Ralat: ' + error.message));
    }

// ========== PRINT SURAT (TANPA BUKA TAB BARU) ==========
window.printSurat = function (id) {
    // Buat iframe hidden
    var iframe = document.createElement('iframe');
    iframe.style.display = 'none';
    iframe.src = `/surat-pelantikan/${id}/print`;
    document.body.appendChild(iframe);
    
    // Tunggu iframe load, then print
    iframe.onload = function() {
        iframe.contentWindow.print();
        // Remove iframe selepas print (optional)
        setTimeout(function() {
            document.body.removeChild(iframe);
        }, 1000);
    };
};

    window.deleteSurat = function (id) {
        if (!confirm('Anda pasti mahu memadam surat ini?')) return;
        fetch(`/surat-pelantikan/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => {
                if (data.success) { alert('✅ ' + data.message); location.reload(); }
                else alert('❌ ' + (data.message || 'Ralat memadam data'));
            }).catch(error => alert('❌ Ralat: ' + error.message));
    };

    window.openTerbitModal = function (staffId, jkId, peranan) {
        const modal = new bootstrap.Modal(document.getElementById('terbitModal'));
        const body = document.getElementById('terbitModalBody');
        body.innerHTML = `<div style="text-align:center; padding:40px;"><i class="fas fa-spinner fa-spin" style="font-size:40px; color:#27ae60;"></i><p class="mt-3 text-muted">Memuatkan borang...</p></div>`;
        modal.show();
        fetch(`/surat-pelantikan/create-quick?staff_id=${staffId}&jawatankuasa_id=${jkId}&peranan=${encodeURIComponent(peranan)}`)
            .then(r => r.text()).then(html => {
                body.innerHTML = html;
                document.getElementById('submitTerbit').onclick = function () { submitTerbitForm(); };
            }).catch(() => body.innerHTML = `<div class="text-center py-4 text-danger"><i class="fas fa-exclamation-circle" style="font-size:40px;"></i><p class="mt-3">Ralat memuatkan borang</p></div>`);
    };

    function submitTerbitForm() {
        const form = document.querySelector('#terbitModalBody form');
        if (!form) { alert('Borang tidak ditemui'); return; }
        const formData = new FormData(form);
        fetch(form.action || '/surat-pelantikan', { method: 'POST', body: formData, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    bootstrap.Modal.getInstance(document.getElementById('terbitModal')).hide();
                    location.reload();
                } else {
                    let errors = '';
                    if (data.errors) Object.values(data.errors).forEach(err => errors += err.join('\n') + '\n');
                    alert('❌ Ralat:\n' + (errors || 'Sila semak semula input'));
                }
            }).catch(error => alert('❌ Ralat: ' + error.message));
    }
});


// ========== TERBITKAN SURAT INDIVIDU ==========
window.terbitkanSurat = function(id) {
    if (!confirm('Terbitkan surat pelantikan ini? Staff akan dapat lihat selepas diterbitkan.')) {
        return;
    }
    
    fetch(`/surat-pelantikan/${id}/terbitkan`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ ' + data.message);
            // Refresh detail jawatankuasa
            const jkId = document.querySelector('.jk-item[style*="background: #e8f4fd"]')?.getAttribute('data-id');
            if (jkId) {
                window.loadJawatankuasaDetail(jkId);
            } else {
                location.reload();
            }
        } else {
            alert('❌ ' + (data.message || 'Ralat menerbitkan surat'));
        }
    })
    .catch(error => {
        alert('❌ Ralat: ' + error.message);
        console.error('Error:', error);
    });
};


// ========== BUKA MODAL VIEW DARI URL TERUS (Tambah ni) ==========
window.openViewModal = function (id) {
    // Panggil fungsi viewSurat yang kau dah ada dalam kod
    viewSurat(id);
};


// ========== AUTO BUKA MODAL SELEPAS REDIRECT (DARI STORE) ==========
document.addEventListener('DOMContentLoaded', function() {
    // Ambil session flash 'auto_view_surat_id' yang dihantar dari controller
    // Kita gunakan cara laravel blade untuk inject nilai ni
    @if(session('auto_view_surat_id'))
        var suratId = "{{ session('auto_view_surat_id') }}";
        if(suratId) {
            viewSurat(suratId); // Panggil fungsi modal view yang sedia ada
        }
    @endif
});


// ========== FUNGSI TERBIT DARI MODAL (BARU TAMBAH) ==========
// ========== FUNGSI TERBIT DARI MODAL (BARU TAMBAH) ==========
window.terbitkanSuratDariModal = function(id) {
    if (!confirm('Anda pasti mahu menerbitkan surat ini?\n\nStatus akan bertukar kepada "Diterbitkan" dan staf akan mula boleh melihat surat ini.')) {
        return;
    }
    
    fetch(`/surat-pelantikan/${id}/terbitkan`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // 1. Tutup modal view yang sedang terbuka
            const viewModalEl = document.getElementById('viewModal');
            const viewModal = bootstrap.Modal.getInstance(viewModalEl);
            if(viewModal) viewModal.hide();

            // 2. Alert berjaya
            alert('✅ ' + data.message);

            // 3. Auto refresh panel kanan
            const selectedJk = document.querySelector('.jk-item[style*="background: #e8f4fd"]');
            if (selectedJk) {
                const jkId = selectedJk.getAttribute('data-id');
                window.loadJawatankuasaDetail(jkId); 
            } else {
                // 🔥 TAMBAH NI: Auto refresh seluruh page!
                window.location.reload(); 
            }
        } else {
            alert('❌ ' + (data.message || 'Ralat menerbitkan surat'));
        }
    })
    .catch(error => {
        alert('❌ Ralat sistem: ' + error.message);
        console.error('Error:', error);
    });
};


</script>
@endsection