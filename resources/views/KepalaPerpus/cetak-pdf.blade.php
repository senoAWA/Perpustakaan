<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Aktivitas Perpustakaan</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9pt;
            color: #333;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            color: #1a56db;
            text-transform: uppercase;
        }

        .section-title {
            background-color: #f3f4f6;
            padding: 5px 10px;
            margin-top: 25px;
            margin-bottom: 10px;
            border-left: 4px solid #1a56db;
            font-weight: bold;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            table-layout: fixed;
        }

        th {
            background-color: #f9fafb;
            color: #4b5563;
            font-weight: bold;
            text-align: left;
            padding: 8px;
            border: 1px solid #d1d5db;
            font-size: 8pt;
            text-transform: uppercase;
        }

        td {
            padding: 7px 8px;
            border: 1px solid #d1d5db;
            vertical-align: top;
            word-wrap: break-word;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            width: 100%;
        }

        .signature-box {
            float: right;
            width: 200px;
            text-align: center;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>LAPORAN AKTIVITAS PERPUSTAKAAN</h2>
        <p style="margin: 5px 0 0;">Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <div class="section-title">1. Daftar Buku Sedang Dipinjam</div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Buku</th>
                <th width="25%">Peminjam</th>
                <th width="17%">Tgl Pinjam</th>
                <th width="18%">Jatuh Tempo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dipinjam as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->buku->judul_buku }}</strong></td>
                    <td>{{ $item->anggota->nama_lengkap }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d/m/Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada buku yang sedang dipinjam.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">2. Riwayat Pengembalian Buku</div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Buku</th>
                <th width="25%">Peminjam</th>
                <th width="17%">Jatuh Tempo</th>
                <th width="18%">Tgl Kembali</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dikembalikan as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->buku->judul_buku }}</td>
                    <td>{{ $item->anggota->nama_lengkap }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d/m/Y') ?? '-' }}</td>
                    <td class="text-center">
                        {{ optional($item->pengembalian)->tanggal_kembalikan ? \Carbon\Carbon::parse($item->pengembalian->tanggal_kembalikan)->format('d/m/Y') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada riwayat pengembalian.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">3. Laporan Pembayaran Denda (Lunas)</div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="40%">Nama Anggota</th>
                <th width="30%">Keterangan Buku</th>
                <th width="25%">Nominal Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($lunas as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->peminjaman->anggota->nama_lengkap }}</strong></td>
                    <td>{{ $item->peminjaman->buku->judul_buku }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada transaksi denda.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p>Sukabumi, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>Kepala Perpustakaan,</p>
            <br><br><br>
            <p><strong>( __________________________ )</strong></p>
        </div>
        <div class="clear"></div>
        <p style="font-size: 8pt; color: #999; margin-top: 20px;">* Dokumen ini dihasilkan secara otomatis oleh Sistem
            Akademi Pustaka.</p>
    </div>

</body>

</html>
