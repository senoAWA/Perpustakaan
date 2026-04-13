<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cetak-pdf</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10pt;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            text-transform: uppercase;
            color: #1a56db;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 9pt;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f3f4f6;
            color: #374151;
            font-weight: bold;
            text-align: left;
            padding: 10px;
            border: 1px solid #d1d5db;
            text-transform: uppercase;
            font-size: 8pt;
        }
        td {
            padding: 8px 10px;
            border: 1px solid #d1d5db;
            vertical-align: top;
        }
        .text-center { text-align: center; }
        .status-badge {
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 2px 5px;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 9pt;
        }
        .date-info {
            font-size: 8pt;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Riwayat Peminjaman Buku</h2>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Buku & Peminjam</th>
                <th>Petugas</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayat as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->buku->judul_buku }}</strong><br>
                        <span style="color: #666; font-size: 9pt;">Peminjam: {{ $item->anggota->nama_lengkap }}</span>
                    </td>
                    <td>{{ $item->petugas->nama_lengkap ?? 'Sistem' }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        {{ optional($item->pengembalian)->tanggal_kembalikan 
                            ? \Carbon\Carbon::parse($item->pengembalian->tanggal_kembalikan)->format('d/m/Y') 
                            : '-' }}
                    </td>
                    <td class="text-center">
                        <span class="status-badge">{{ str_replace('_', ' ', $item->status) }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data riwayat untuk hari ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Kepala Perpustakaan,</p>
        <br><br><br>
        <p><strong>( __________________________ )</strong></p>
        <p class="date-info">Dicetak otomatis oleh Sistem Informasi Perpustakaan</p>
    </div>

</body>
</html>