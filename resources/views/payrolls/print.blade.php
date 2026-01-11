<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $payroll->month }}</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 40px;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #10b981;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            color: #10b981;
        }

        .details {
            width: 100%;
            margin-bottom: 20px;
        }

        .details td {
            padding: 8px;
        }

        .amount-box {
            background: #ecfdf5;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            border: 1px solid #10b981;
        }

        .amount-title {
            font-size: 14px;
            text-transform: uppercase;
            color: #555;
        }

        .amount-value {
            font-size: 32px;
            font-weight: bold;
            color: #047857;
            margin-top: 5px;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #888;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            .container {
                border: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="container">
        <div class="header">
            <h1>SLIP GAJI KARYAWAN</h1>
            <p>{{ config('app.name') }}</p>
        </div>

        <table class="details">
            <tr>
                <td><strong>Nama Karyawan:</strong></td>
                <td>{{ $payroll->user->name }}</td>
                <td><strong>Periode:</strong></td>
                <td>{{ $payroll->month }}</td>
            </tr>
            <tr>
                <td><strong>Email:</strong></td>
                <td>{{ $payroll->user->email }}</td>
                <td><strong>Tanggal Cetak:</strong></td>
                <td>{{ date('d M Y') }}</td>
            </tr>
        </table>

        <div class="amount-box">
            <div class="amount-title">Total Penerimaan Bersih</div>
            <div class="amount-value">Rp {{ number_format($payroll->amount, 0, ',', '.') }}</div>
            @if($payroll->note)
            <p style="margin-top: 10px; font-style: italic; color: #666;">Catatan: {{ $payroll->note }}</p>
            @endif
        </div>

        <div class="footer">
            <p>Dokumen ini sah dan diterbitkan secara komputerisasi oleh sistem {{ config('app.name') }}.</p>
        </div>
    </div>
</body>

</html>