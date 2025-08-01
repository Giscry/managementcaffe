<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Pesanan</title>
    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            width: 100%;
            margin: 0;
            padding: 0;
            background: white;
        }
        body {
            font-family: 'Arial', sans-serif;
            width: 280px;
            margin: 0 auto;
            padding: 10px;
            color: #333;
        }
        h2 {
            text-align: center;
            font-size: 18px;
            margin: 0;
        }
        h4, p {
            text-align: center;
            font-size: 12px;
            margin: 4px 0;
        }
        hr {
            border: none;
            border-top: 1px dashed #aaa;
            margin: 8px 0;
        }
        table {
            width: 100%;
            font-size: 12px;
            border-collapse: collapse;
        }
        td {
            padding: 2px 0;
        }
        .total-row td {
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 6px;
        }
        .footer {
            text-align: center;
            font-size: 11px;
            margin-top: 10px;
            color: #666;
        }
        @media print {
            @page {
                size: auto;
                margin: 0;
            }
            body {
                margin: 0;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

    <h2>{{ $pengaturan->nama_aplikasi ?? '' }}</h2>
    <h4>No Meja: {{ $pesanan->no_meja }}</h4>
    <h4>Nama: {{ $pesanan->nama }}</h4>

    <hr>

    <table>
        @foreach($pesanan->details as $detail)
        <tr>
            <td style="width: 50%">{{ $detail->menu->nama_menu }}</td>
            <td style="width: 10%; text-align: right;">x{{ $detail->jumlah }}</td>
            <td style="width: 40%; text-align: right;">Rp {{ number_format($detail->total_harga, 0, ',', '.') }}</td>
        </tr>
        @endforeach

        <tr class="total-row">
            <td colspan="2">Total</td>
            <td style="text-align: right;">Rp {{ number_format($pesanan->details->sum('total_harga'), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td colspan="2">Status</td>
            <td style="text-align: right;">{{ ucfirst($pesanan->status) }}</td>
        </tr>
    </table>

    <hr>

    <div class="footer">
        <p>Terima kasih atas pesanan Anda 🙏</p>
        <p>{{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>

</body>
</html>
