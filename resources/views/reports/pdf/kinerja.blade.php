<!DOCTYPE html>
<html>

<head>
    <title>Laporan Kinerja</title>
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
        <p>Laporan Kinerja Karyawan</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nama Karyawan</th>
                <th>Pelanggan Dilayani</th>
                <th>Total Omzet</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr>
                <td>{{ $d->user->name }}</td>
                <td>{{ $d->total_services }}</td>
                <td>Rp {{ number_format($d->total_generated, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>