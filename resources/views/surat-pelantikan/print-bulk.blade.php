<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Cetak Surat Pelantikan (Bulk)</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 13px; margin: 0; padding: 0; }
        .surat-page { padding: 50px 60px; page-break-after: always; }
        .surat-page:last-child { page-break-after: auto; }
        .kepala { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 15px; }
        .kepala img { max-width: 80px; }
        table.maklumat { width: 100%; margin-top: 20px; }
        table.maklumat td { padding: 4px 0; vertical-align: top; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="padding: 15px; background: #f8f9fa; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #1a5276; color: white; border: none; border-radius: 8px; cursor: pointer;">
            <i class="fas fa-print"></i> Cetak Semua ({{ $suratList->count() }})
        </button>
    </div>

    @forelse($suratList as $surat)
        <div class="surat-page">
            <div class="kepala">
                <img src="{{ asset('images/logo-uthm-web.png') }}" alt="Logo UTHM">
                <h3 style="margin: 5px 0;">UNIVERSITI TUN HUSSEIN ONN MALAYSIA</h3>
                <p style="margin: 2px 0;">Fakulti Sains Komputer dan Teknologi Maklumat</p>
            </div>

            <p>Rujukan Kami: {{ $surat->no_rujukan }}</p>
            <p>Tarikh: {{ optional($surat->tarikh_lantikan)->format('d F Y') ?? '-' }}</p>

            <p style="margin-top: 20px;">{{ $surat->staff->nama_staff ?? '-' }}</p>
            <p>{{ $surat->jawatankuasa->nama_jawatankuasa ?? '-' }}</p>

            <h4 style="margin-top: 25px; text-decoration: underline;">
                {{ $surat->tajuk ?? 'SURAT PELANTIKAN' }}
            </h4>

            <p style="margin-top: 15px; text-align: justify;">
                Dengan hormatnya perkara di atas dirujuk. Sukacita dimaklumkan bahawa pihak
                Fakulti telah bersetuju melantik tuan/puan sebagai <strong>{{ $surat->peranan }}</strong>
                bagi <strong>{{ $surat->jawatankuasa->nama_jawatankuasa ?? '-' }}</strong>
                berkuatkuasa {{ optional($surat->tarikh_lantikan)->format('d/m/Y') ?? '-' }}
                @if($surat->tarikh_tamat)
                    sehingga {{ optional($surat->tarikh_tamat)->format('d/m/Y') }}.
                @else
                    sehingga tempoh yang akan ditentukan kemudian.
                @endif
            </p>

            @if($surat->keterangan)
                <p style="margin-top: 10px;">{{ $surat->keterangan }}</p>
            @endif

            <p style="margin-top: 25px;">Kerjasama tuan/puan amatlah dihargai. Sekian, terima kasih.</p>

            <div style="margin-top: 50px;">
                <p>Yang benar,</p>
                <div style="margin-top: 60px; border-top: 1px solid #333; width: 220px;"></div>
                <p style="margin-top: 5px;">
                    <strong>{{ $surat->pegawaiPengesah->nama_staff ?? 'Dekan' }}</strong><br>
                    FSKTM, UTHM
                </p>
            </div>
        </div>
    @empty
        <div style="padding: 40px; text-align: center;">Tiada surat untuk dicetak.</div>
    @endforelse
</body>
</html>