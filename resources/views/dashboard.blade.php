@extends('layouts.app')

@section('title', 'Dashboard - FSKTM UTHM')
@section('heading', 'Papan Pemuka')
@section('icon', 'tachometer-alt')

@section('content')

<!-- ============================================================ -->
<!-- ROW 1: 4 STATS CARDS (Staf) -->
<!-- ============================================================ -->
<div class="stats-grid">
    <!-- Staf Akademik -->
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-chalkboard-user"></i></div>
        <div class="stat-info">
            <div class="stat-number">{{ $staffAkademik ?? 0 }}</div>
            <div class="stat-title">Staf Akademik</div>
            <div class="stat-sub">Pensyarah & Profesor</div>
        </div>
        <div class="stat-progress"><div class="progress-bar blue" style="width: 100%"></div></div>
    </div>
    
    <!-- Staf Sokongan -->
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fas fa-user-cog"></i></div>
        <div class="stat-info">
            <div class="stat-number">{{ $staffSokongan ?? 0 }}</div>
            <div class="stat-title">Staf Sokongan</div>
            <div class="stat-sub">Pentadbiran & Sokongan</div>
        </div>
        <div class="stat-progress"><div class="progress-bar teal" style="width: 100%"></div></div>
    </div>

    <!-- Jumlah Staff -->
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-number">{{ $totalStaff }}</div>
            <div class="stat-title">Jumlah Staff</div>
            <div class="stat-sub">Keseluruhan Staff</div>
        </div>
        <div class="stat-progress"><div class="progress-bar purple" style="width: 100%"></div></div>
    </div>
    
    <!-- Jumlah Jabatan -->
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-building"></i></div>
        <div class="stat-info">
            <div class="stat-number">{{ $totalDepartments }}</div>
            <div class="stat-title">Jumlah Jabatan</div>
            <div class="stat-sub">Jabatan Aktif</div>
        </div>
        <div class="stat-progress"><div class="progress-bar green" style="width: 100%"></div></div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ROW 2: 4 STATS CARDS (Jawatankuasa & Pemberat) -->
<!-- ============================================================ -->
<div class="stats-grid">
    <!-- Jumlah Jawatankuasa -->
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-number">{{ $totalCommittees }}</div>
            <div class="stat-title">Jumlah Jawatankuasa</div>
            <div class="stat-sub">Jawatankuasa Aktif</div>
        </div>
        <div class="stat-progress"><div class="progress-bar orange" style="width: 100%"></div></div>
    </div>

    <!-- Jumlah Pemberat -->
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-weight-hanging"></i></div>
        <div class="stat-info">
            <div class="stat-number">{{ $totalWeightAllStaff ?? 0 }}</div>
            <div class="stat-title">Jumlah Pemberat</div>
            <div class="stat-sub">Keseluruhan Beban Staff</div>
        </div>
        <div class="stat-progress"><div class="progress-bar red" style="width: 100%"></div></div>
    </div>

    <!-- Purata Pemberat -->
    <div class="stat-card">
        <div class="stat-icon indigo"><i class="fas fa-chart-line"></i></div>
        <div class="stat-info">
            <div class="stat-number">{{ number_format($avgWeightPerStaff ?? 0, 1) }}</div>
            <div class="stat-title">Purata Pemberat</div>
            <div class="stat-sub">Beban Purata/Staff</div>
        </div>
        <div class="stat-progress"><div class="progress-bar indigo" style="width: {{ min(($avgWeightPerStaff / 20) * 100, 100) }}%"></div></div>
    </div>
    
    <!-- Pemberat Tertinggi -->
    <div class="stat-card">
        <div class="stat-icon crimson"><i class="fas fa-tachometer-alt"></i></div>
        <div class="stat-info">
            <div class="stat-number">{{ $maxWeightStaff ?? 0 }}</div>
            <div class="stat-title">Pemberat Tertinggi</div>
            <div class="stat-sub">Staff: {{ $maxWeightStaffName ?? '-' }}</div>
        </div>
        <div class="stat-progress"><div class="progress-bar crimson" style="width: {{ min(($maxWeightStaff / 20) * 100, 100) }}%"></div></div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ROW 3: ACTIVITIES - FULL WIDTH (BESAR) -->
<!-- ============================================================ -->
<div class="activities-full">
    <div class="modern-card activities-card">
        <div class="card-header">
            <h3><i class="fas fa-clock"></i> Aktiviti Terkini</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Staff</th>
                            <th>Jawatankuasa</th>
                            <th>Peranan</th>
                            <th>Pemberat</th>
                            <th>Tarikh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAssignments as $index => $activity)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $activity->staff_name }}</td>
                            <td>{{ \Str::limit($activity->committee_name, 35) }}</td>
                            <td>{{ $activity->peranan_dalam_jk ?? 'Ahli' }}</td>
                            <td class="text-center"><span class="weight-badge">{{ $activity->pemberat ?? 1 }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center">Tiada aktiviti terkini</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- ROW 4: 3 CARDS MELINTANG - STATUS + RINGKASAN -->
<!-- ============================================================ -->
<div class="three-column">
    <!-- Card 1: Status Beban Kerja -->
    <div class="modern-card">
        <div class="card-header">
            <h3><i class="fas fa-chart-pie"></i> Status Beban Kerja</h3>
        </div>
        <div class="card-body">
            <div class="status-item"><span><span class="dot red"></span> Beban Penuh (20)</span><span>{{ $bebanPenuh ?? 0 }} staff</span></div>
            <div class="status-item"><span><span class="dot orange"></span> Hampir Penuh (≥75%)</span><span>{{ $hampirPenuh ?? 0 }} staff</span></div>
            <div class="status-item"><span><span class="dot green"></span> Beban Normal (1-14)</span><span>{{ $bebanNormal ?? 0 }} staff</span></div>
            <div class="status-item"><span><span class="dot gray"></span> Tiada Jawatan (0)</span><span>{{ $tiadaJawatan ?? 0 }} staff</span></div>
        </div>
    </div>

    <!-- Card 2: Ringkasan Pemberat Staff - Donut Chart -->
    <div class="modern-card">
        <div class="card-header">
            <h3><i class="fas fa-chart-pie"></i> Ringkasan Pemberat Staff</h3>
        </div>
        <div class="card-body">
            <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                <div style="text-align: center;">
                    <canvas id="staffWeightChart" style="max-width: 120px; margin: 0 auto;"></canvas>
                    <div style="margin-top: 8px;">
                        <div style="font-size: 1.5rem; font-weight: bold;">{{ $totalStaff }}</div>
                        <div style="font-size: 0.7rem;">Jumlah Staff</div>
                    </div>
                </div>
                <div style="flex: 1;">
                    <div style="font-size: 0.8rem;"><span style="display:inline-block; width:10px; height:10px; background:#27ae60; border-radius:50%;"></span> Normal <span style="float:right;">{{ $normalStaff }} ({{ $normalPercent ?? 0 }}%)</span></div>
                    <div class="mt-1" style="font-size: 0.8rem;"><span style="display:inline-block; width:10px; height:10px; background:#f39c12; border-radius:50%;"></span> Berisiko <span style="float:right;">{{ $riskyStaff }} ({{ $riskyPercent ?? 0 }}%)</span></div>
                    <div class="mt-1" style="font-size: 0.8rem;"><span style="display:inline-block; width:10px; height:10px; background:#e74c3c; border-radius:50%;"></span> Overload <span style="float:right;">{{ $overloadStaff }} ({{ $overloadPercent ?? 0 }}%)</span></div>
                </div>
            </div>
            <div class="summary-footer">
                <a href="{{ route('staff.index') }}" class="view-link"><i class="fas fa-eye"></i> Lihat Senarai →</a>
            </div>
        </div>
    </div>

    <!-- Card 3: Ringkasan Pemberat JK -->
    <div class="modern-card">
        <div class="card-header">
            <h3><i class="fas fa-chart-line"></i> Ringkasan Pemberat JK</h3>
        </div>
        <div class="card-body">
            <div class="weight-summary">
                <div style="font-size: 0.8rem; color: #666;">Purata Pemberat JK</div>
                <div class="weight-value blue" style="font-size: 2rem; font-weight: bold;">{{ number_format($avgWeight ?? 0, 1) }}</div>
                <div class="progress"><div class="progress-fill blue" style="width: {{ min(($avgWeight ?? 0 / 20) * 100, 100) }}%"></div></div>
                <div style="font-size: 0.7rem; color: #888; margin-top: 5px;">
                    Daripada {{ $totalCommittees }} Jawatankuasa Aktif
                </div>
            </div>
            
            <div class="weight-summary mt-4">
                <div style="font-size: 0.8rem; color: #666;">Pemberat JK Tertinggi</div>
                <div class="weight-value red" style="font-size: 2rem; font-weight: bold;">{{ $maxWeight ?? 0 }}</div>
                <div class="progress"><div class="progress-fill red" style="width: {{ min(($maxWeight ?? 0 / 20) * 100, 100) }}%"></div></div>
                <div style="font-size: 0.7rem; color: #888; margin-top: 5px;">
                    @php
                        $maxJk = \App\Models\Jawatankuasa::orderBy('pemberat', 'desc')->first();
                    @endphp
                    @if($maxJk)
                        Tertinggi: <strong>{{ $maxJk->nama_jawatankuasa }}</strong>
                    @endif
                </div>
            </div>
            
            <div class="mt-4 pt-3" style="border-top: 1px solid #eee;">
                <div style="font-size: 0.75rem; color: #666;">
                    <i class="fas fa-info-circle"></i> 
                    @if(($avgWeight ?? 0) < 10)
                        Purata pemberat adalah <span class="text-success">rendah</span> (ideal < 15)
                    @elseif(($avgWeight ?? 0) < 15)
                        Purata pemberat adalah <span class="text-warning">sederhana</span>
                    @else
                        Purata pemberat adalah <span class="text-danger">tinggi</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- STYLES -->
<!-- ============================================================ -->
<style>
/* ========== STATS GRID - 4 CARDS PER ROW ========== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    margin-bottom: 12px;
}

.stat-icon.blue { background: #e8f4fd; color: #3498db; }
.stat-icon.teal { background: #e0f7f5; color: #1abc9c; }
.stat-icon.purple { background: #f3e8ff; color: #9b59b6; }
.stat-icon.green { background: #e8f8f0; color: #27ae60; }
.stat-icon.orange { background: #fff3e0; color: #f39c12; }
.stat-icon.red { background: #fee8e8; color: #e74c3c; }
.stat-icon.indigo { background: #e8e8ff; color: #6366f1; }
.stat-icon.crimson { background: #fde8e8; color: #dc2626; }

.stat-number {
    font-size: 1.8rem;
    font-weight: 800;
    color: #2c3e50;
    line-height: 1.2;
}

.stat-title {
    font-size: 0.85rem;
    font-weight: 600;
    color: #5a6c7e;
    margin-top: 4px;
}

.stat-sub {
    font-size: 0.7rem;
    color: #95a5a6;
    margin-top: 2px;
}

.stat-progress {
    margin-top: 12px;
    background: #ecf0f1;
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    height: 4px;
    border-radius: 10px;
}

.progress-bar.blue { background: #3498db; }
.progress-bar.teal { background: #1abc9c; }
.progress-bar.purple { background: #9b59b6; }
.progress-bar.green { background: #27ae60; }
.progress-bar.orange { background: #f39c12; }
.progress-bar.red { background: #e74c3c; }
.progress-bar.indigo { background: #6366f1; }
.progress-bar.crimson { background: #dc2626; }

/* ========== ACTIVITIES - FULL WIDTH ========== */
.activities-full {
    margin-bottom: 1.5rem;
}

.activities-full .activities-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    overflow: hidden;
}

.activities-full .table-responsive {
    max-height: 400px;
    overflow-y: auto;
}

/* ========== THREE COLUMN - 3 CARDS MELINTANG ========== */
.three-column {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

/* ========== MODERN CARD ========== */
.modern-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    overflow: hidden;
}

.modern-card .card-header {
    padding: 1.2rem 1.5rem;
    border-bottom: 1px solid #ecf0f1;
    background: #fafbfc;
}

.modern-card .card-header h3 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
}

.modern-card .card-header h3 i {
    color: #3498db;
    margin-right: 8px;
}

.modern-card .card-body {
    padding: 1.2rem 1.5rem;
}

.modern-card .card-body.p-0 {
    padding: 0;
}

/* ========== STATUS ITEMS ========== */
.status-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #ecf0f1;
    font-size: 0.85rem;
}

.status-item:last-child {
    border-bottom: none;
}

.dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 8px;
}

.dot.red { background: #e74c3c; }
.dot.orange { background: #f39c12; }
.dot.green { background: #27ae60; }
.dot.gray { background: #95a5a6; }

/* ========== DATA TABLE ========== */
.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th,
.data-table td {
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid #ecf0f1;
}

.data-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.8rem;
}

.data-table td {
    font-size: 0.8rem;
    color: #5a6c7e;
}

.weight-badge {
    background: #f39c12;
    color: white;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-block;
}

/* ========== WEIGHT SUMMARY ========== */
.weight-summary {
    margin-bottom: 15px;
}

.weight-value {
    font-size: 1.5rem;
    font-weight: bold;
}

.weight-value.blue { color: #3498db; }
.weight-value.red { color: #e74c3c; }

.progress {
    background: #ecf0f1;
    border-radius: 10px;
    overflow: hidden;
    margin-top: 5px;
    height: 6px;
}

.progress-fill {
    height: 6px;
    border-radius: 10px;
}

.progress-fill.blue { background: #3498db; }
.progress-fill.red { background: #e74c3c; }

.summary-footer {
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid #ecf0f1;
    text-align: right;
}

.view-link {
    color: #3498db;
    text-decoration: none;
    font-size: 0.8rem;
}

.view-link:hover {
    text-decoration: underline;
}

.mt-1 { margin-top: 8px; }
.mt-3 { margin-top: 15px; }
.mt-4 { margin-top: 20px; }
.pt-3 { padding-top: 15px; }

.text-center { text-align: center; }
.text-success { color: #27ae60; }
.text-warning { color: #f39c12; }
.text-danger { color: #e74c3c; }
.text-muted { color: #95a5a6; }

/* ========== RESPONSIVE ========== */
@media (max-width: 992px) {
    .three-column {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .three-column {
        grid-template-columns: 1fr;
    }
    
    .stat-card {
        padding: 1.2rem;
    }
    
    .modern-card .card-header {
        padding: 1rem 1.2rem;
    }
    
    .modern-card .card-body {
        padding: 1rem 1.2rem;
    }
    
    .data-table th,
    .data-table td {
        padding: 10px 12px;
        font-size: 0.75rem;
    }
}
</style>

<!-- ============================================================ -->
<!-- SCRIPTS - CHART.JS -->
<!-- ============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Staff Weight Donut Chart
    var ctx = document.getElementById('staffWeightChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Normal', 'Berisiko', 'Overload'],
            datasets: [{
                data: [{{ $normalStaff }}, {{ $riskyStaff }}, {{ $overloadStaff }}],
                backgroundColor: ['#27ae60', '#f39c12', '#e74c3c'],
                borderWidth: 0,
                cutout: '65%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return tooltipItem.raw + ' staff';
                        }
                    }
                }
            }
        }
    });
});
</script>

@endsection