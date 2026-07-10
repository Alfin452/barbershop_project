<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk #{{ $transaction->invoice_code }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            margin: 0;
            padding: 10px;
            width: 300px;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 5px;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
        }

        .info {
            font-size: 10px;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            text-align: left;
            padding: 2px 0;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .total-area {
            font-weight: bold;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 10px;
        }

        @media print {
            @page {
                margin: 0;
                size: auto;
            }

            body {
                margin: 0;
                padding: 10px;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="header">
        <div class="title">{{ config('app.name') }}</div>
        <div>Jl. Barbershop No. 1, Kota Kami</div>
    </div>

    <div class="info">
        <div>No: {{ $transaction->invoice_code }}</div>
        <div>Tgl: {{ $transaction->created_at->format('d/m/Y H:i') }}</div>
        <div>Kasir: {{ $transaction->user->name }}</div>
        @if($transaction->customer_id)
        <div>Member: {{ $transaction->customer->name }} (Poin: {{ $transaction->customer->points }})</div>
        @endif
    </div>

    <div class="line"></div>

    <table>
        @foreach($transaction->items as $item)
        <tr>
            <td colspan="3">
                @if($item->product_id)
                    {{ $item->product->name }}
                @elseif($item->service_id)
                    {{ $item->service->name }}
                @endif
            </td>
        </tr>
        <tr>
            <td>{{ $item->qty }} x {{ number_format($item->price, 0, ',', '.') }}</td>
            <td class="right">{{ number_format($item->qty * $item->price, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <table>
        <tr class="total-area">
            <td>TOTAL</td>
            <td class="right">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="right">{{ number_format($transaction->pay_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="right">{{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Terima Kasih atas kunjungan Anda.<br>
            Mohon periksa barang sebelum pergi.</p>
    </div>
</body>

</html>