{{-- resources/views/agendas/print.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Agenda - {{ $agenda->reference_no }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e8e8e8;
            padding: 30px;
            display: flex;
            justify-content: center;
        }

        .page {
            max-width: 850px;
            width: 100%;
            background: white;
            padding: 40px 50px 35px 50px;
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
            color: rgba(220, 53, 69, 0.12);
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
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* ========== HEADER ========== */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #333;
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
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header-left .sub-institution {
            font-size: 10pt;
            text-transform: uppercase;
        }

        .header-left .address {
            font-size: 9pt;
            margin-top: 4px;
            color: #333;
        }

        .header-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            text-align: right;
            font-size: 11pt;
            line-height: 1.5;
            min-width: 180px;
        }

        .header-right .ref-no {
            font-weight: bold;
        }

        .header-right .logo {
            max-height: 55px;
            width: auto;
            margin-bottom: 5px;
        }

        /* ========== TAJUK AGENDA ========== */
        .agenda-title {
            text-align: center;
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 15px 0 8px 0;
            position: relative;
            z-index: 2;
        }

        .agenda-subtitle {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 18px;
            position: relative;
            z-index: 2;
        }

        /* ========== DETAILS TABLE ========== */
        .details-table {
            width: 100%;
            margin: 12px 0 20px 0;
            border-collapse: collapse;
            position: relative;
            z-index: 2;
        }

        .details-table td {
            padding: 5px 8px;
            font-size: 11pt;
            border-bottom: 1px solid #ddd;
        }

        .details-table .label {
            font-weight: bold;
            width: 110px;
            color: #333;
        }

        .details-table .value {
            width: 180px;
        }

        .details-table .label-right {
            font-weight: bold;
            width: 90px;
            color: #333;
        }

        /* ========== AGENDA ITEMS ========== */
        .items {
            margin: 18px 0;
            position: relative;
            z-index: 2;
        }

        .items .items-title {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #333;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        .items .item {
            padding: 5px 0 5px 0;
            border-bottom: 1px solid #eee;
            font-size: 11pt;
            line-height: 1.5;
        }

        .items .item:last-child {
            border-bottom: none;
        }

        .item-number {
            font-weight: bold;
            display: inline-block;
            min-width: 35px;
        }

        .item-title {
            display: inline-block;
        }

        .level-1 {
            font-weight: bold;
            padding-left: 0px;
        }

        .level-2 {
            font-weight: normal;
            padding-left: 25px;
        }

        .level-3 {
            font-weight: normal;
            padding-left: 50px;
        }

        .level-2 .item-number {
            color: #333;
        }

        .level-3 .item-number {
            color: #555;
        }

        .item-description {
            color: #555;
            font-size: 10pt;
            padding: 2px 0 2px 35px;
        }

        /* ========== MOTTO ========== */
        .motto {
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            margin: 25px 0 18px 0;
            line-height: 2;
            position: relative;
            z-index: 2;
        }

        /* ========== FOOTER ========== */
        .footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            display: flex;
            justify-content: space-between;
            font-size: 9pt;
            color: #555;
            position: relative;
            z-index: 2;
        }

        /* ========== PRINT ========== */
        @media print {
            body { background: white; padding: 0; }
            .page { box-shadow: none; border-radius: 0; padding: 30px 40px; }
            .no-print { display: none !important; }
            .footer { border-top: 1px solid #000 !important; }
            .draf-banner { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .details-table td { border-bottom: 1px solid #000 !important; }
        }

        .no-print {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .no-print button {
            padding: 10px 30px;
            font-size: 11pt;
            cursor: pointer;
            border: none;
            border-radius: 6px;
            margin: 0 8px;
            font-family: Arial, sans-serif;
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

    {{-- ===== WATERMARK - papar HANYA jika agenda masih draf ===== --}}
    @if(isset($agenda->status) && $agenda->status === 'draft')
        <div class="watermark-draf">DRAF</div>
    @endif

    <div class="page-inner" style="position: relative; z-index: 2;">



        <!-- ===== HEADER ===== -->
        <div class="header-top">
            <div class="header-left">
                <div class="institution">Universiti Tun Hussein Onn Malaysia</div>
                <div class="sub-institution">Fakulti Sains Komputer dan Teknologi Maklumat</div>
                <div class="address">86400 Parit Raja, Batu Pahat, Johor, Malaysia</div>
            </div>
            <div class="header-right">
                <img class="logo" src="{{ asset('images/logo-uthm-web.png') }}" alt="Logo UTHM">
                <div class="ref-no">{{ $agenda->reference_no ?? '(Belum Diterbitkan)' }}</div>
                <div>{{ now()->format('d F Y') }}</div>
            </div>
        </div>

        <!-- ===== TAJUK AGENDA ===== -->
        <div class="agenda-title">AGENDA MESYUARAT</div>
        <div class="agenda-subtitle">{{ $agenda->title }}</div>

        <!-- ===== DETAILS TABLE ===== -->
        <table class="details-table">
            <tr>
                <td class="label">Jawatankuasa</td>
                <td class="value">: {{ $agenda->jawatankuasa ?? '-' }}</td>
                <td class="label-right">Tempat</td>
                <td>: {{ $agenda->venue ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tarikh</td>
                <td class="value">: {{ isset($agenda->meeting_date) ? \Carbon\Carbon::parse($agenda->meeting_date)->format('d F Y') : '-' }}</td>
                <td class="label-right">Hari</td>
                <td>: {{ isset($agenda->meeting_date) ? \Carbon\Carbon::parse($agenda->meeting_date)->format('l') : '-' }}</td>
            </tr>
            <tr>
                <td class="label">Masa</td>
                <td class="value">: {{ isset($agenda->meeting_time) ? \Carbon\Carbon::parse($agenda->meeting_time)->format('h:i A') : '-' }}</td>
                <td class="label-right">Tahun</td>
                <td>: {{ $agenda->year ?? date('Y') }}</td>
            </tr>
        </table>

        <!-- ===== AGENDA ITEMS ===== -->
        <div class="items">
            <div class="items-title">Perkara Agenda</div>

            @php
                $items = is_array($agenda->items) ? $agenda->items : json_decode($agenda->items, true);
            @endphp

            @if(is_array($items) && count($items) > 0)
                @foreach($items as $item)
                    @php
                        $level = is_array($item) ? ($item['level'] ?? 1) : ($item->level ?? 1);
                        $itemNumber = is_array($item) ? ($item['item_number'] ?? '') : ($item->item_number ?? '');
                        $title = is_array($item) ? ($item['title'] ?? '') : ($item->title ?? '');
                        $description = is_array($item) ? ($item['description'] ?? null) : ($item->description ?? null);
                    @endphp
                    <div class="item level-{{ $level }}">
                        <div>
                            <span class="item-number">{{ $itemNumber }}.</span>
                            <span class="item-title">{{ $title }}</span>
                        </div>
                        @if($description)
                            <div class="item-description">{{ $description }}</div>
                        @endif
                    </div>
                @endforeach
            @else
                <p style="color: #999; text-align: center; padding: 30px;">Tiada item agenda dijumpai.</p>
            @endif
        </div>

        <!-- ===== MOTTO ===== -->
        <div class="motto">
            "BERKHIDMAT UNTUK NEGARA"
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
    // Auto print bila page load
    window.onload = function() {
        // Jika ada parameter print=true, atau terus print
        window.print();
    };

    // Lepas print atau cancel, tutup tab/window
    window.onafterprint = function() {
        window.close();
    };

    // Fungsi untuk button "Tutup" (fallback kalau window.close gagal)
    function tutupAtauKembali() {
        window.close();
        setTimeout(function () {
            window.location.href = '{{ route('agendas.index') }}';
        }, 300);
    }
</script>
</body>
</html>