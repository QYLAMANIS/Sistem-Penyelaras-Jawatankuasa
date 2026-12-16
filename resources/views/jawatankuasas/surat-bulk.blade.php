@extends('layouts.app')

@section('title', 'Surat Pelantikan (Semua Ahli) - FSKTM UTHM')
@section('heading', 'Surat Pelantikan Ahli Jawatankuasa (Bulk)')
@section('icon', 'file-signature')

@section('content')

<div class="workload-card" style="margin-bottom: 20px;">
    <form method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 250px;">
            <label style="font-weight: 600; display: block; margin-bottom: 6px;">Pilih Jawatankuasa</label>
            <select name="jawatankuasa" class="form-control" onchange="this.form.submit()" style="padding: 10px; border-radius: 10px; width: 100%;">
                <option value="">-- Pilih Jawatankuasa --</option>
                @foreach($allJawatankuasa as $jk)
                    <option value="{{ $jk->id }}" {{ ($selectedJk && $selectedJk->id == $jk->id) ? 'selected' : '' }}>
                        {{ $jk->nama_jawatankuasa }}
                    </option>
                @endforeach
            </select>
        </div>
        @if($selectedJk)
            <button type="button" onclick="window.print()" class="btn-custom btn-primary-custom">
                <i class="fas fa-print"></i> Cetak Surat
            </button>
        @endif
    </form>
</div>

@if($selectedJk)
<div class="workload-card" id="suratArea" style="padding: 40px;">
    <!-- KEPALA SURAT -->
    <div style="text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1a5276; padding-bottom: 20px;">
        <img src="{{ asset('images/logo-uthm-web.png') }}" alt="Logo UTHM" style="max-width: 90px; margin-bottom: 10px;">
        <h4 style="margin: 0; font-weight: 700;">UNIVERSITI TUN HUSSEIN ONN MALAYSIA</h4>
        <p style="margin: 2px 0;">Fakulti Sains Komputer dan Teknologi Maklumat</p>
        <p style="margin: 2px 0; font-size: 0.85rem; color: #7f8c8d;">86400 Parit Raja, Batu Pahat, Johor</p>
    </div>

    <p>Tarikh: {{ now()->format('d F Y') }}</p>
    <p style="margin-top: 20px;">Semua Ahli Jawatankuasa Berkenaan,</p>
    <p>FSKTM, UTHM</p>

    <h5 style="margin-top: 25px; text-decoration: underline; font-weight: 700;">
        SURAT PELANTIKAN AHLI JAWATANKUASA: {{ strtoupper($selectedJk->nama_jawatankuasa) }}
    </h5>

    <p style="margin-top: 15px; text-align: justify;">
        Dengan segala hormatnya perkara di atas dirujuk. Sukacita dimaklumkan bahawa
        pihak Fakulti telah bersetuju melantik nama-nama berikut sebagai ahli
        <strong>{{ $selectedJk->nama_jawatankuasa }}</strong> bagi tempoh perlantikan yang dinyatakan.
    </p>

    <!-- SENARAI AHLI -->
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.9rem;">
        <thead>
            <tr style="background: #1a5276; color: white;">
                <th style="padding: 10px; border: 1px solid #ddd; width: 40px;">No.</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Nama</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Peranan</th>
                <th style="padding: 10px; border: 1px solid #ddd; width: 80px;">Beban</th>
                <th style="padding: 10px; border: 1px solid #ddd; width: 160px;">Tempoh Perlantikan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($staffList as $index => $staff)
                @php
                    $mula = $staff->pivot->tarikh_mula ? date('d/m/Y', strtotime($staff->pivot->tarikh_mula)) : '-';
                    $tamat = $staff->pivot->tarikh_tamat ? date('d/m/Y', strtotime($staff->pivot->tarikh_tamat)) : '-';
                @endphp
                <tr>
                    <td style="padding: 8px; border: 1px solid #ddd; text-align: center;">{{ $index + 1 }}</td>
                    <td style="padding: 8px; border: 1px solid #ddd;">{{ $staff->nama_staff }}</td>
                    <td style="padding: 8px; border: 1px solid #ddd;">{{ $staff->pivot->peranan_dalam_jk ?? '-' }}</td>
                    <td style="padding: 8px; border: 1px solid #ddd; text-align: center;">{{ $staff->pivot->pemberat ?? '-' }}</td>
                    <td style="padding: 8px; border: 1px solid #ddd; text-align: center;">{{ $mula }} - {{ $tamat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding: 15px; text-align: center; color: #7f8c8d;">
                        Tiada ahli aktif dalam jawatankuasa ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="margin-top: 30px; text-align: justify;">
        Kerjasama dan komitmen tuan/puan sepanjang tempoh perlantikan amatlah dihargai.
        Sekian, terima kasih.
    </p>

    <div style="margin-top: 50px;">
        <p>Yang benar,</p>
        <div style="margin-top: 60px; border-top: 1px solid #333; width: 250px;"></div>
        <p style="margin-top: 5px;"><strong>Dekan</strong><br>FSKTM, UTHM</p>
    </div>
</div>
@else
    <div class="workload-card" style="text-align: center; padding: 60px;">
        <i class="fas fa-hand-pointer" style="font-size: 50px; color: #bdc3c7;"></i>
        <p style="margin-top: 15px; color: #7f8c8d;">Sila pilih jawatankuasa di atas untuk jana surat.</p>
    </div>
@endif

<style>
    @media print {
        .sidebar, .top-navbar, form { display: none !important; }
        .main-content { margin-left: 0 !important; }
    }
</style>

@endsection