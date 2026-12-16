<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Pelantikan - {{ $suratPelantikan->no_rujukan }}</title>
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

        .header-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            text-align: right;
            font-size: 12pt;
            line-height: 1.5;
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

        /* ========== SUBJEK / TAJUK SURAT ========== */
        .subject {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12pt;
            margin: 20px 0 15px 0;
            text-align: center;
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

        .content .list {
            margin-left: 25px;
            margin-bottom: 12px;
        }

        .content .list-item {
            margin-bottom: 4px;
        }

        /* ========== DETAIL PELANTIKAN - PLAIN ========== */
        .appointment-details {
            margin: 15px 0 20px 35px;
            line-height: 1.9;
            font-size: 12pt;
        }

        .appointment-details .row {
            display: flex;
            align-items: baseline;
            padding: 2px 0;
        }

        .appointment-details .label {
            width: 160px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .appointment-details .label-dot {
            width: 20px;
            flex-shrink: 0;
            text-align: center;
        }

        .appointment-details .value {
            flex: 1;
            padding-left: 5px;
        }

        /* ========== AHLI JAWATANKUASA ========== */
        .committee-section {
            margin: 15px 0 20px 25px;
        }

        .committee-section .sub-title {
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 5px;
            font-size: 12pt;
        }

        .committee-section ul {
            list-style-type: disc;
            padding-left: 25px;
        }

        .committee-section ul li {
            margin-bottom: 4px;
            font-size: 12pt;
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

        .signature .contact {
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

    {{-- ===== WATERMARK - papar HANYA jika surat masih draf ===== --}}
    @if($suratPelantikan->status === 'draf')
        <div class="watermark-draf">DRAF</div>
    @endif

    <div class="page-inner" style="position: relative; z-index: 2;">

        {{-- ===== BANNER AMARAN DRAF (tak dicetak, tapi nampak on-screen) ===== --}}
        @if($suratPelantikan->status === 'draf')
            <div class="draf-banner no-print">
                ⚠️ Ini adalah SURAT DRAF — belum diterbitkan secara rasmi. Sila terbitkan surat ini dahulu sebelum diedarkan kepada staff.
            </div>
        @endif

        <!-- ===== HEADER ===== -->
        <div class="header-top">
            <div class="header-left">
                <div class="institution">Universiti Tun Hussein Onn Malaysia</div>
                <div class="sub-institution">Fakulti Sains Komputer dan Teknologi Maklumat</div>
                <div class="address">86400 Parit Raja, Batu Pahat, Johor, Malaysia</div>
            </div>
            <div class="header-right">
                <img class="logo" src="{{ asset('images/logo-uthm-web.png') }}" alt="Logo UTHM">
                <div class="ref-no">{{ $suratPelantikan->no_rujukan ?? '(Belum Diterbitkan)' }}</div>
                <div>{{ now()->format('d F Y') }}</div>
            </div>
        </div>

        <!-- ===== ALAMAT PENERIMA ===== -->
        <div class="recipient">
            <div class="to-label">Kepada,</div>
            <div><strong>{{ $suratPelantikan->staff?->nama_staff ?? $suratPelantikan->staff?->nama ?? '_______________________' }}</strong></div>
            <div>{{ $suratPelantikan->staff?->jawatan ?? '_______________________' }}</div>
            <div>Fakulti Sains Komputer dan Teknologi Maklumat</div>
            <div>Universiti Tun Hussein Onn Malaysia</div>
            <div>86400 PARIT RAJA, BATU PAHAT, JOHOR.</div>
            <div>MALAYSIA</div>
        </div>

        <!-- ===== TAJUK SURAT ===== -->
        <div class="subject">
            SURAT PELANTIKAN AHLI JAWATANKUASA
        </div>

        <!-- ===== KANDUNGAN ===== -->
        <div class="content">

            <!-- Perenggan 1: Pendahuluan -->
            <p>
                Dengan segala hormatnya saya merujuk kepada perkara di atas.
            </p>

            <!-- Perenggan 2: Pelantikan -->
            <p>
                <span class="no-perenggan">2.</span> Sukacita dimaklumkan bahawa
                {{ $suratPelantikan->staff?->gelaran ? $suratPelantikan->staff->gelaran . ' ' : '' }}
                tuan/puan yang tersebut di bawah telah dilantik sebagai ahli jawatankuasa dengan berkuatkuasa pada
                <strong>{{ \Carbon\Carbon::parse($suratPelantikan->tarikh_lantikan)->format('d F Y') }}</strong>
                @if($suratPelantikan->tarikh_tamat)
                    dan tamat pada <strong>{{ \Carbon\Carbon::parse($suratPelantikan->tarikh_tamat)->format('d F Y') }}</strong>
                @endif
                .
            </p>

            <!-- Perenggan 3: Butiran Pelantikan -->
            <p>
                <span class="no-perenggan">3.</span> Butiran pelantikan adalah seperti berikut:
            </p>

            <!-- Detail Pelantikan - PLAIN -->
            <div class="appointment-details">
                <div class="row">
                    <span class="label">Nama</span>
                    <span class="label-dot">:</span>
                    <span class="value">{{ $suratPelantikan->staff?->nama_staff ?? $suratPelantikan->staff?->nama ?? 'Tiada Nama' }}</span>
                </div>
                <div class="row">
                    <span class="label">No. Staf</span>
                    <span class="label-dot">:</span>
                    <span class="value">{{ $suratPelantikan->staff?->staff_id ?? $suratPelantikan->staff?->no_staf ?? 'Tiada ID' }}</span>
                </div>
                <div class="row">
                    <span class="label">Jawatan</span>
                    <span class="label-dot">:</span>
                    <span class="value">{{ $suratPelantikan->staff?->jawatan ?? 'Tiada Jawatan' }}</span>
                </div>
                <div class="row">
                    <span class="label">Peranan</span>
                    <span class="label-dot">:</span>
                    <span class="value">{{ $suratPelantikan->peranan ?? 'Ahli' }}</span>
                </div>
                <div class="row">
                    <span class="label">Jawatankuasa</span>
                    <span class="label-dot">:</span>
   <span class="value">{{ $suratPelantikan->jawatankuasa->nama_jawatankuasa ?? '-' }}</span>
                </div>
                <div class="row">
                    <span class="label">Tempoh Lantikan</span>
                    <span class="label-dot">:</span>
                    <span class="value">
                        {{ \Carbon\Carbon::parse($suratPelantikan->tarikh_lantikan)->format('d F Y') }}
                        @if($suratPelantikan->tarikh_tamat)
                            hingga {{ \Carbon\Carbon::parse($suratPelantikan->tarikh_tamat)->format('d F Y') }}
                        @else
                            - Tiada tarikh tamat
                        @endif
                    </span>
                </div>
            </div>

            <!-- Ahli Jawatankuasa (Jika Ada) -->
            @if(($suratPelantikan->ahli_biasa && count($suratPelantikan->ahli_biasa) > 0) ||
                ($suratPelantikan->ahli_eksekutif && count($suratPelantikan->ahli_eksekutif) > 0))
                <div class="committee-section">
                    <div class="sub-title">3.1 Ahli Jawatankuasa</div>
                    @if($suratPelantikan->ahli_biasa && count($suratPelantikan->ahli_biasa) > 0)
                        <p><strong>Ahli Biasa:</strong></p>
                        <ul>
                            @foreach($suratPelantikan->ahli_biasa as $ahli)
                                <li>{{ $ahli }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if($suratPelantikan->ahli_eksekutif && count($suratPelantikan->ahli_eksekutif) > 0)
                        <p><strong>Ahli Eksekutif:</strong></p>
                        <ul>
                            @foreach($suratPelantikan->ahli_eksekutif as $ahli)
                                <li>{{ $ahli }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            <!-- Perenggan 4: Tanggungjawab -->
            <p>
                <span class="no-perenggan">4.</span> Ahli jawatankuasa yang dilantik adalah bertanggungjawab untuk menjalankan tugas dan
                amanah yang diberikan dengan penuh amanah dan dedikasi bagi memastikan kelancaran pengurusan dan
                pelaksanaan aktiviti jawatankuasa.
            </p>

            <!-- Perenggan 5: Penutup -->
            <p>
                <span class="no-perenggan">5.</span> Sekian, harap maklum. Kerjasama dan komitmen yang diberikan amat dihargai.
                Terima kasih.
            </p>

            <!-- Motto UTHM -->
            <div class="motto">
                "BERKHIDMAT UNTUK NEGARA"
            </div>

            <!-- ===== TANDATANGAN ===== -->
            <div class="signature">
                <div class="closing">Saya yang menurut perintah,</div>

                @php
                    // GANTI cara pencarian Dekan yang lebih boleh dipercayai:
                    // cari berdasarkan JAWATAN HAKIKI "Dekan", bukan padanan nama.
                    // Jika sistem anda ada jadual/field lain (cth: pegawai_meluluskan_id
                    // pada jadual jawatankuasas), guna itu dahulu - lebih tepat lagi.
                    $dekan = \App\Models\Staff::where('jawatan', 'Dekan')
                                              ->orWhere('jawatan_hakiki', 'Dekan')
                                              ->first();
                @endphp

                <div class="name">{{ $dekan ? ($dekan->gelaran ? $dekan->gelaran . ' ' : '') . $dekan->nama_staff : '_______________________' }}</div>
                <div class="position">Dekan</div>
                <div class="position">Fakulti Sains Komputer dan Teknologi Maklumat</div>
                <div class="position">Universiti Tun Hussein Onn Malaysia</div>
                <div class="contact">Tarikh: {{ now()->format('d F Y') }}</div>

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

    // window.close() cuma jalan kalau tab ni dibuka via window.open() (JS).
    // Kalau tak, redirect balik ke senarai surat pelantikan sebagai fallback.
    function tutupAtauKembali() {
        window.close();
        setTimeout(function () {
            // jika sampai sini, window.close() gagal (tab bukan dibuka via JS)
            window.location.href = '{{ route('surat-pelantikan.index') }}';
        }, 300);
    }
</script>

</body>
</html>