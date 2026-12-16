@extends('layouts.app')

@section('title', 'Fakulti - Sistem Penyelaras FSKTM UTHM')
@section('heading', $fakulti->nama_fakulti ?? 'Fakulti Sains Komputer & Teknologi Maklumat')
@section('icon', 'building')

@section('content')
<!-- Hero / Banner Section -->
<div class="workload-card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem;">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 style="color: white; margin-bottom: 0.5rem;">{{ $fakulti->nama_fakulti ?? 'Fakulti Sains Komputer & Teknologi Maklumat' }}</h2>
            
        </div>
        <div class="col-md-4 text-center">
            <i class="fas fa-university" style="font-size: 80px; opacity: 0.8;"></i>
        </div>
    </div>
</div>


<!-- Program Pengajian -->
<div class="workload-card">
    <h3><i class="fas fa-graduation-cap"></i> Program Pengajian</h3>
    
    <!-- Program Search / Filter -->
    <div style="margin-bottom: 20px;">
        <input type="text" id="searchProgram" class="form-control" placeholder="Cari program..." 
               style="padding: 8px 12px; border-radius: 8px; border: 1px solid #ddd;">
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
        
        <!-- Sarjana Muda -->
        <div class="program-category">
            <h5 style="color: var(--secondary); margin-bottom: 0.8rem; border-bottom: 2px solid var(--secondary); padding-bottom: 8px;">
                🎓 Sarjana Muda
            </h5>
            <ul style="margin-left: 1rem; color: var(--text-secondary); line-height: 1.8;" class="program-list">
                @php
                    $programs = explode("\n", $fakulti->program_sarjana_muda ?? "Kejuruteraan Perisian\nSains Komputer\nTeknologi Maklumat\nKeselamatan Siber\nMultimedia");
                @endphp
                @foreach($programs as $program)
                    @if(trim($program))
                        <li class="program-item">{{ trim($program) }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
        
        <!-- Siswazah -->
        <div class="program-category">
            <h5 style="color: var(--secondary); margin-bottom: 0.8rem; border-bottom: 2px solid var(--secondary); padding-bottom: 8px;">
                📚 Siswazah
            </h5>
            <ul style="margin-left: 1rem; color: var(--text-secondary); line-height: 1.8;" class="program-list">
                @php
                    $programs = explode("\n", $fakulti->program_siswazah ?? "Sarjana Sains Komputer\nSarjana Teknologi Maklumat\nPhD (Doktor Falsafah)");
                @endphp
                @foreach($programs as $program)
                    @if(trim($program))
                        <li class="program-item">{{ trim($program) }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
        
        <!-- Diploma -->
        <div class="program-category">
            <h5 style="color: var(--secondary); margin-bottom: 0.8rem; border-bottom: 2px solid var(--secondary); padding-bottom: 8px;">
                📜 Diploma
            </h5>
            <ul style="margin-left: 1rem; color: var(--text-secondary); line-height: 1.8;" class="program-list">
                @php
                    $programs = explode("\n", $fakulti->program_diploma ?? "Diploma Teknologi Maklumat\nDiploma Sains Komputer");
                @endphp
                @foreach($programs as $program)
                    @if(trim($program))
                        <li class="program-item">{{ trim($program) }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</div>

<!-- Contact & Social Media -->
<div class="row">
    <div class="col-md-6">
        <div class="workload-card">
            <h3><i class="fas fa-address-card"></i> Hubungi Kami</h3>
            <div style="margin-top: 1rem;">
                <p><i class="fas fa-envelope" style="color: #3498db; width: 25px;"></i> {{ $fakulti->email ?? 'fsktm@uthm.edu.my' }}</p>
                <p><i class="fas fa-phone" style="color: #3498db; width: 25px;"></i> {{ $fakulti->telefon ?? '+607-453 8000' }}</p>
                <p><i class="fas fa-fax" style="color: #3498db; width: 25px;"></i> +607-453 8001</p>
                <p><i class="fas fa-globe" style="color: #3498db; width: 25px;"></i> <a href="http://{{ $fakulti->website ?? 'fsktm.uthm.edu.my' }}" target="_blank">{{ $fakulti->website ?? 'fsktm.uthm.edu.my' }}</a></p>
                <p><i class="fas fa-map-marker-alt" style="color: #3498db; width: 25px;"></i> {{ $fakulti->alamat ?? 'Parit Raja, Johor, Malaysia' }}</p>
            </div>
        </div>
    </div>
    
   <div class="col-md-6">
    <div class="workload-card">
        <h3><i class="fas fa-share-alt"></i> Media Sosial</h3>
        <div style="display: flex; gap: 15px; margin-top: 1rem; flex-wrap: wrap;">

            <a href="https://www.facebook.com/fsktm.uthm" target="_blank" class="btn"
                style="background: #1877f2; color: white; border-radius: 10px;">
                <i class="fab fa-facebook"></i> Facebook
            </a>

            <a href="https://x.com/fsktm_uthm" target="_blank" class="btn"
                style="background: #1da1f2; color: white; border-radius: 10px;">
                <i class="fab fa-twitter"></i> Twitter
            </a>

            <a href="https://www.instagram.com/fsktm_uthm" target="_blank" class="btn"
                style="background: #e4405f; color: white; border-radius: 10px;">
                <i class="fab fa-instagram"></i> Instagram
            </a>

            <a href="https://www.linkedin.com/company/uthm" target="_blank" class="btn"
                style="background: #0077b5; color: white; border-radius: 10px;">
                <i class="fab fa-linkedin"></i> LinkedIn
            </a>

        </div>
    </div>
</div>

<script>
    // Program search functionality
    document.getElementById('searchProgram').addEventListener('keyup', function() {
        let searchTerm = this.value.toLowerCase();
        let programItems = document.querySelectorAll('.program-item');
        
        programItems.forEach(item => {
            let text = item.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                item.style.display = '';
                // Show parent category if any child visible
                let parent = item.closest('.program-category');
                if (parent) parent.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>

<style>
    .program-item {
        transition: all 0.3s;
    }
    .program-item:hover {
        transform: translateX(5px);
        color: #3498db;
    }
    .btn {
        transition: all 0.3s;
    }
    .btn:hover {
        transform: translateY(-2px);
    }
</style>
@endsection


