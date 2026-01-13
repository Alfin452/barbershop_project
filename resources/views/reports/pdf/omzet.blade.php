<!DOCTYPE html>
<html>

<head>
    <title>Laporan Omzet</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            margin-bottom: 20px;
            padding-bottom: 10px
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            font-size: 12px
        }

        th {
            background-color: #eee
        }
    </style>
</head>

<body onload="window.print()">
    <div class="header">
        <h2>{{ $setting->shop_name ?? 'Barbershop' }}</h2>
        <p>Laporan Omzet Bulanan</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Jumlah Transaksi</th>
                <th>Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr>
                <td>{{ \Carbon\Carbon::parse($d->month)->translatedFormat('F Y') }}</td>
                <td>{{ $d->total_transactions }}</td>
                <td>Rp {{ number_format($d->total_revenue, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>