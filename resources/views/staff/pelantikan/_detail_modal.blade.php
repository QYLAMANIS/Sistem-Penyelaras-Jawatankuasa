<div class="container-fluid">
    <!-- Header -->
    <div class="text-center mb-4">
        <h4 class="fw-bold">SURAT PELANTIKAN</h4>
        <p class="text-muted">{{ $surat->no_rujukan ?? '-' }}</p>
    </div>

    <!-- Maklumat Utama -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-4 fw-bold">No. Rujukan</div>
                <div class="col-8">: {{ $surat->no_rujukan ?? '-' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-4 fw-bold">Tajuk</div>
                <div class="col-8">: {{ $surat->tajuk ?? '-' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-4 fw-bold">Jawatankuasa</div>
                <div class="col-8">: {{ $surat->jawatankuasa->nama_jawatankuasa ?? '-' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-4 fw-bold">Staff</div>
                <div class="col-8">: {{ $surat->staff->nama_staff ?? '-' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-4 fw-bold">Peranan</div>
                <div class="col-8">: {{ $surat->peranan ?? '-' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-4 fw-bold">Tarikh Lantikan</div>
                <div class="col-8">: {{ \Carbon\Carbon::parse($surat->tarikh_lantikan)->format('d/m/Y') }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-4 fw-bold">Tarikh Tamat</div>
                <div class="col-8">: {{ $surat->tarikh_tamat ? \Carbon\Carbon::parse($surat->tarikh_tamat)->format('d/m/Y') : 'Tiada tarikh tamat' }}</div>
            </div>
        </div>
    </div>
</div>