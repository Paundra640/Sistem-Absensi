<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Barcode - {{ $student->nama_siswa }}</title>
    <style>
        @page {
            margin: 0;
            size: 53.98mm 85.6mm;
            /* ID Card Portrait */
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: 'Arial', sans-serif;
            background: #f0f0f0;
            -webkit-print-color-adjust: exact;
        }

        .no-print {
            display: block;
            margin-bottom: 20px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                background: white;
                padding: 0;
            }

            .card-container {
                margin: 0;
                box-shadow: none;
                border: none;
            }
        }

        /* Portrait Card Design */
        .card-container {
            width: 53.98mm;
            height: 85.6mm;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #ddd;
            margin: 0 auto;
            text-align: center;
        }

        /* Header */
        .card-header {
            background-color: #0056b3;
            /* Deep Blue */
            height: 25%;
            /* Reduced from 32% */
            padding: 10px 5px 2px;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .school-logo {
            width: 35px;
            /* Smaller */
            height: 35px;
            background: transparent;
            border-radius: 50%;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0px solid white;
            overflow: hidden;
            /* Ensure image stays inside circle */
        }

        .school-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* or contain */
        }

        .header-title {
            font-size: 8pt;
            font-weight: bold;
            margin-top: 2px;
            line-height: 1;
        }

        .header-subtitle {
            font-size: 6pt;
            font-weight: normal;
        }

        /* Body */
        .card-body {
            padding: 8px;
            /* Reduced padding */
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 75%;
            /* Increased body height */
        }

        /* Photo */
        .student-photo {
            width: 65px;
            height: 65px;
            /* Reduced height */
            background-color: #0056b3;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 4px;
            /* Reduced margin */
            border: 1px solid #ddd;
        }

        .student-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Name */
        .student-name {
            font-size: 10pt;
            font-weight: bold;
            color: #000;
            margin-bottom: 2px;
            line-height: 1.2;
        }

        /* QR */
        .qr-area {
            margin-top: 20px;
            margin-bottom: 2px;
            /* Reduced */
        }

        .qr-code img {
            width: 50px;
            /* Reduced size */
            height: 50px;
        }

        .qr-text {
            font-size: 5pt;
            margin-top: -2px;
            color: #333;
            font-weight: bold;
        }

        /* Divider */
        .divider {
            width: 90%;
            height: 1px;
            background-color: #000;
            margin: 3px auto;
        }

        /* Details Footer */
        .details-area {
            width: 100%;
            font-size: 5pt;
            text-align: left;
            padding-left: 10px;
            margin-top: 1px;
            margin-bottom: 2px;
        }

        .detail-row {
            display: flex;
            margin-bottom: 1px;
            line-height: 1.2;
        }

        .label {
            width: 65px;
            font-weight: bold;
        }

        .separator {
            width: 8px;
            text-align: center;
        }

        .value {
            flex: 1;
            font-weight: bold;
        }

        .print-btn {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
        }
    </style>
</head>

<body>

    <div class="no-print" style="text-align: center;">
        <button onclick="window.print()" class="print-btn">Cetak Kartu</button>
    </div>

    <div class="card-container">
        <!-- Header -->
        <div class="card-header">
            <div class="school-logo">
                <img src="{{ asset('storage/logo_sekolah.png') }}" alt="Logo">
            </div>
            <div class="header-title">Kartu Absensi siswa</div>
            <div class="header-subtitle">SMK PGRI 1 Gianyar</div>
        </div>

        <!-- Body -->
        <div class="card-body">
            <!-- Photo -->
            <div class="student-photo">
                @if($student->photo_path && Storage::disk('public')->exists($student->photo_path))
                    <img src="{{ asset('storage/' . $student->photo_path) }}" alt="Foto">
                @else
                    <div
                        style="display:flex;align-items:center;justify-content:center;height:100%;color:white;font-size:10px;">
                        FOTO</div>
                @endif
            </div>

            <!-- Name -->
            <div class="student-name">{{ Str::limit($student->nama_siswa, 20) }}</div>

            <!-- QR Code -->
            <div class="qr-area">
                <div class="qr-code">
                    @if($student->barcode_data && file_exists(storage_path('app/public/barcodes/qrcode_' . $student->nis . '.svg')))
                        <img src="{{ asset('storage/barcodes/qrcode_' . $student->nis . '.svg') }}" alt="QR">
                    @else
                        <span style="font-size:8px;">No QR</span>
                    @endif
                </div>
                <div class="qr-text">{{ $student->barcode_data ?? 'N/A' }}</div>
            </div>

            <!-- Divider -->
            <div class="divider"></div>

            <!-- Details -->
            <div class="details-area">
                <div class="detail-row">
                    <div class="label">NIS</div>
                    <div class="separator">:</div>
                    <div class="value">{{ $student->nis }}</div>
                </div>
                <div class="detail-row">
                    <div class="label">Kelas</div>
                    <div class="separator">:</div>
                    <div class="value">{{ $student->kelas }}</div>
                </div>
                <div class="detail-row">
                    <div class="label">Tanggal Lahir</div>
                    <div class="separator">:</div>
                    <div class="value">
                        {{ $student->tanggal_lahir ? date('d F Y', strtotime($student->tanggal_lahir)) : '-' }}</div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>