<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Campaign Iklan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #222;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 18px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #444;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-row td {
            font-weight: bold;
            background-color: #fafafa;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA CAMPAIGN IKLAN</h2>
        <p>UAS Rekayasa Web &bull; NIM: 251011701164 &bull; Tanggal Cetak: {{ date('d-m-Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="35">No</th>
                <th width="110">ID Campaign</th>
                <th>Nama Produk</th>
                <th width="130">Platform</th>
                <th width="100">Durasi</th>
                <th class="text-right" width="140">Biaya</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($campaigns as $index => $campaign)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $campaign->id_campaign }}</td>
                    <td>{{ $campaign->nama_produk }}</td>
                    <td>{{ $campaign->platform }}</td>
                    <td>{{ $campaign->durasi }}</td>
                    <td class="text-right">Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data campaign.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="5" class="text-right">Total Biaya Campaign</td>
                <td class="text-right">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>