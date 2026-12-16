<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Pelantikan - {{ $suratPelantikan->no_rujukan ?? 'Draf' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Times New Roman', 'Arial', serif;
            background: #e8e8e8;
            padding: 30px;
            display: flex;
            justify-content: center;
        }

        .page {
            max-width: 850px;
            width: 100%;
            background: white;
            padding: 50px 60px 40px 60px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border-radius: 4px;
            position: relative;
        }

        /* ========== WATERMARK DRAF ========== */
        .watermark-draf {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            font-size: 90pt;
            font-weight: bold;
            color: rgba(220, 53, 69, 0.15);
            pointer-events: none;
            z-index: 1;
            white-space: nowrap;
            font-family: Arial, sans-serif;
        }

        .draf-banner {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 10pt;
            font-family: Arial, sans-serif;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* ========== HEADER ========== */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .header-left {
            display: flex;
            flex-direction: column;
            line-height: 1.4;
            max-width: 60%;
        }

        .header-left .institution {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header-left .sub-institution {
            font-size: 11pt;
            text-transform: uppercase;
        }

        .header-left .address {
            font-size: 10pt;
            margin-top: 4px;
            color: #333;
        }

        .header-left .contact {
            font-size: 10pt;
            margin-top: 2px;
            color: #333;
        }

        .header-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            text-align: right;
            font-size: 12pt;
            line-height: 1.8;
            min-width: 200px;
        }

        .header-right .ref-no {
            font-weight: bold;
        }

        .header-right .logo {
            max-height: 60px;
            width: auto;
            margin-bottom: 5px;
        }

        /* ========== ALAMAT PENERIMA ========== */
        .recipient {
            margin: 15px 0 25px 0;
            line-height: 1.7;
            font-size: 12pt;
            position: relative;
            z-index: 2;
        }

        .recipient .to-label {
            font-weight: bold;
        }

        .recipient .greeting {
            margin-top: 10px;
            font-weight: bold;
        }

        /* ========== SUBJEK / TAJUK SURAT ========== */
        .subject {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12pt;
            margin: 20px 0 15px 0;
            text-align: left;
            position: relative;
            z-index: 2;
        }

        /* ========== KANDUNGAN ========== */
        .content {
            font-size: 12pt;
            line-height: 1.8;
            text-align: justify;
            position: relative;
            z-index: 2;
        }

        .content p {
            margin-bottom: 12px;
        }

        .content p .no-perenggan {
            font-weight: bold;
        }

        /* ========== MOTTO ========== */
        .motto {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            margin: 25px 0 30px 0;
            line-height: 2;
        }

        /* ========== TANDATANGAN ========== */
        .signature {
            margin-top: 20px;
            line-height: 1.8;
            font-size: 12pt;
            position: relative;
            z-index: 2;
        }

        .signature .closing {
            margin-bottom: 5px;
        }

        .signature .name {
            font-weight: bold;
            margin-top: 30px;
        }

        .signature .position {
            margin-bottom: 2px;
        }

        .signature .contact-phone {
            font-size: 12pt;
            margin-top: 5px;
        }

        .signature .status-tag {
            font-size: 9pt;
            font-family: Arial, sans-serif;
            color: #6c757d;
            margin-top: 8px;
            font-style: italic;
        }

        .signature .doc-ref {
            font-size: 10pt;
            margin-top: 15px;
            color: #333;
        }

        /* ========== FOOTER ========== */
        .footer {
            margin-top: 35px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            display: flex;
            justify-content: space-between;
            font-size: 10pt;
            color: #555;
            position: relative;
            z-index: 2;
        }

        /* ========== PRINT ========== */
        @media print {
            body { background: white; padding: 0; }
            .page { box-shadow: none; border-radius: 0; padding: 40px 50px; }
            .no-print { display: none !important; }
            .footer { border-top: 1px solid #000 !important; }
            .draf-banner { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

        .no-print {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .no-print button {
            padding: 12px 35px;
            font-size: 12pt;
            cursor: pointer;
            border: none;
            border-radius: 6px;
            margin: 0 8px;
            font-family: 'Arial', sans-serif;
        }

        .btn-print {
            background: #1a5276;
            color: white;
        }
        .btn-print:hover {
            background: #154360;
        }

        .btn-close {
            background: #6c757d;
            color: white;
        }
        .btn-close:hover {
            background: #565e64;
        }
    </style>
</head>
<body>

<div class="page">

    {{-- ===== WATERMARK - HANYA jika status DRAF ===== --}}
    @if($suratPelantikan->status === 'draf')
        <div class="watermark-draf">DRAF</div>
    @endif

    <div class="page-inner" style="position: relative; z-index: 2;">

        {{-- ===== BANNER AMARAN DRAF (tak dicetak) ===== --}}
        @if($suratPelantikan->status === 'draf')
            <div class="draf-banner no-print">
                ⚠️ Ini adalah SURAT DRAF — belum diterbitkan secara rasmi. Sila terbitkan surat ini dahulu sebelum diedarkan.
            </div>
        @endif

        <!-- ===== HEADER ===== -->
        <div class="header-top">
            <div class="header-left">
                <div class="institution">Universiti Tun Hussein Onn Malaysia</div>
                <div class="sub-institution">Fakulti Sains Komputer dan Teknologi Maklumat</div>
                <div class="contact">Tel : 07-4533601/3639/3642 Faks : 07-4536023</div>
            </div>
            <div class="header-right">
                <div class="ref-no">Rujukan Kami : {{ $suratPelantikan->no_rujukan ?? '(Belum Diterbitkan)' }}</div>
                <div>Tarikh : {{ \Carbon\Carbon::parse($suratPelantikan->tarikh_lantikan)->format('d F Y') }}</div>
            </div>
        </div>

        <!-- ===== ALAMAT PENERIMA ===== -->
        <div class="recipient">
            <div><strong>{{ $suratPelantikan->staff?->nama_staff ?? $suratPelantikan->staff?->nama ?? '_______________________' }}</strong></div>
            <div>{{ $suratPelantikan->staff?->jawatan ?? '_______________________' }}</div>
            <div>Fakulti Sains Komputer dan Teknologi Maklumat</div>
            <div>Universiti Tun Hussein Onn Malaysia</div>
            <div>86400 PARIT RAJA, BATU PAHAT, JOHOR.</div>
            <div class="greeting">{{ $suratPelantikan->staff?->gelaran === 'Puan' ? 'Puan,' : 'Tuan,' }}</div>
        </div>

        <!-- ===== TAJUK SURAT ===== -->
        <div class="subject">
            PELANTIKAN SEBAGAI {{ strtoupper($suratPelantikan->peranan ?? 'AHLI JAWATANKUASA') }} 
            {{ strtoupper($suratPelantikan->jawatankuasa->nama_jawatankuasa ?? '') }}
        </div>

        <!-- ===== KANDUNGAN ===== -->
        <div class="content">

            <!-- Perenggan 1 -->
            <p>
                Dengan segala hormatnya saya merujuk kepada perkara di atas.
            </p>

            <!-- Perenggan 2: Pelantikan -->
            <p>
                <span class="no-perenggan">2.</span> Sukacita dimaklumkan, Mesyuarat Jawatankuasa Pengurusan Fakulti Sains
                Komputer dan Teknologi Maklumat yang bersidang pada 
                <strong>{{ \Carbon\Carbon::parse($suratPelantikan->tarikh_lantikan)->format('d F Y') }}</strong> 
                telah bersetuju melantik 
                {{ $suratPelantikan->staff?->gelaran ? strtolower($suratPelantikan->staff->gelaran) . ' ' : '' }}
                sebagai <strong>{{ $suratPelantikan->peranan ?? 'Ahli Jawatankuasa' }}</strong> 
                {{ $suratPelantikan->jawatankuasa->nama_jawatankuasa ?? '' }}. 
                Tempoh pelantikan selama 
                @php
                    $start = \Carbon\Carbon::parse($suratPelantikan->tarikh_lantikan);
                    $end = $suratPelantikan->tarikh_tamat ? \Carbon\Carbon::parse($suratPelantikan->tarikh_tamat) : null;
                    $diff = $end ? $start->diffInYears($end) : 2;
                @endphp
                <strong>{{ $diff > 0 ? $diff : 2 }} tahun</strong> 
                mulai <strong>{{ $start->format('d F Y') }}</strong> 
                @if($end)
                    hingga <strong>{{ $end->format('d F Y') }}</strong>
                @else
                    hingga <strong>31 Disember {{ $start->year + 2 }}</strong>
                @endif
                .
            </p>

            <!-- Perenggan 3: Lampiran dan tahniah -->
            <p>
                <span class="no-perenggan">3.</span> Bersama-sama ini dilampirkan Skop Tugas Jawatankuasa untuk rujukan pihak tuan/puan.
                Tahniah di atas pelantikan ini. Semoga dengan pelantikan ini tuan/puan dapat menyumbang idea
                serta kepakaran bagi menambah baik tadbir urus dan pengurusan FSKTM khususnya dan
                Universiti amnya.
            </p>

            <!-- Motto -->
            <div class="motto">
                "DENGAN HIKMAH KITA MENEROKA"<br>
                "MALAYSIA MADANI"
            </div>

            <!-- ===== TANDATANGAN ===== -->
            <div class="signature">
                <div class="closing">Yang benar,</div>

                @php
                    $dekan = $suratPelantikan->pegawaiPengesah ?? 
                             \App\Models\Staff::where('jawatan', 'Dekan')->first();
                @endphp

                <div class="name">
                    <strong>{{ $dekan ? ($dekan->gelaran ? $dekan->gelaran . ' ' : '') . strtoupper($dekan->nama_staff) : '_______________________' }}</strong>
                </div>
                <div class="position">Dekan</div>
                <div class="position">Fakulti Sains Komputer dan Teknologi Maklumat</div>
                <div class="position">Universiti Tun Hussein Onn Malaysia</div>
                <div class="contact-phone">☎ {{ $dekan?->no_telefon ?? '07 453 3601' }}</div>

                <div class="doc-ref">
                    {{ $dekan ? strtoupper(substr($dekan->nama_staff, 0, 3)) : 'MFM' }}/{{ now()->format('d.m.Y') }}/PelantikanAhliJawatankuasa
                </div>

                @if($suratPelantikan->status !== 'ditandatangani')
                    <div class="status-tag no-print">
                        Status semasa: {{ ucfirst($suratPelantikan->status) }}
                        @if($suratPelantikan->status !== 'ditandatangani')
                            — tandatangan fizikal/digital belum direkodkan dalam sistem.
                        @endif
                    </div>
                @endif
            </div>

        </div>

        <!-- ===== FOOTER ===== -->
        <div class="footer">
            <span>Sistem Penyelaras Jawatankuasa FSKTM</span>
            <span>Muka Surat 1/1</span>
        </div>

    </div>
</div>

<!-- ===== BUTTON CETAK / TUTUP ===== -->
<div class="no-print">
    <button class="btn-print" onclick="window.print()">🖨️ Cetak</button>
    <button class="btn-close" onclick="tutupAtauKembali()">✖ Tutup</button>
</div>

<script>
    if (window.location.search.includes('print=true')) {
        window.print();
    }

    function tutupAtauKembali() {
        window.close();
        setTimeout(function () {
            window.location.href = '{{ route('surat-pelantikan.index') }}';
        }, 300);
    }
</script>

</body>
</html>