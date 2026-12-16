{{-- resources/views/surat-pelantikan/_detail_modal.blade.php --}}
<div class="container-fluid">


    <div class="row">
        <div class="col-md-12">
            <!-- Header -->
            <div class="text-center mb-4">
                <h4 class="fw-bold">SURAT PELANTIKAN</h4>
                <p class="text-muted">{{ $suratPelantikan->no_rujukan ?? '-' }}</p>
            </div>

            <!-- Maklumat Utama -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">No. Rujukan</div>
                        <div class="col-8">: {{ $suratPelantikan->no_rujukan ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Tajuk</div>
                        <div class="col-8">: {{ $suratPelantikan->tajuk ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Jawatankuasa</div>
                        <div class="col-8">: {{ $suratPelantikan->jawatankuasa->nama_jawatankuasa ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Staff</div>
                        <div class="col-8">: {{ $suratPelantikan->staff->nama_staff ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Staff ID</div>
                        <div class="col-8">: {{ $suratPelantikan->staff->staff_id ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Peranan</div>
                        <div class="col-8">: {{ $suratPelantikan->peranan ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Tarikh Lantikan</div>
                        <div class="col-8">: {{ $suratPelantikan->tarikh_lantikan ? \Carbon\Carbon::parse($suratPelantikan->tarikh_lantikan)->format('d/m/Y') : '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Tarikh Tamat</div>
                        <div class="col-8">: {{ $suratPelantikan->tarikh_tamat ? \Carbon\Carbon::parse($suratPelantikan->tarikh_tamat)->format('d/m/Y') : 'Tiada tarikh tamat' }}</div>
                    </div>
                    
                </div>
            </div>

            <!-- Ahli Jawatankuasa (jika ada) -->
            @if($suratPelantikan->ahli_biasa && count($suratPelantikan->ahli_biasa) > 0)
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0 fw-bold">Ahli Biasa</h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        @foreach($suratPelantikan->ahli_biasa as $ahli)
                            <li>{{ $ahli }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            @if($suratPelantikan->ahli_eksekutif && count($suratPelantikan->ahli_eksekutif) > 0)
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0 fw-bold">Ahli Eksekutif</h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        @foreach($suratPelantikan->ahli_eksekutif as $ahli)
                            <li>{{ $ahli }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

           

            
        </div>
    </div>


    {{-- BUTANG TERBIT UNTUK SURAT DRAF --}}
@if($suratPelantikan->status === 'draf')
<div class="mt-3 text-center">
  
    <button class="btn btn-success px-4 py-2 fw-bold" onclick="terbitkanSuratDariModal({{ $suratPelantikan->id }})">
        <i class="fas fa-check-circle me-2"></i> Terbitkan Surat Ini
    </button>
</div>
@endif


</div>