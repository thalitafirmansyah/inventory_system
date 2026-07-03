<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tanda Terima - {{ $receipt->no_receipt }}</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            background: #e9edf3;
            margin: 0;
        }

        /* AREA LUAR (TOMBOL) */
        .page-wrapper {
            display: flex;
        }

        .sidebar {
            width: 120px;
            padding: 20px;
        }

        .btn {
            display: block;
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;
            background: #2c3e66;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-close {
            background: #6c757d;
        }

        /* KERTAS */
        .container {
            background: #fff;
            width: 800px;
            margin: 30px auto;
            padding: 40px;
            border: 1px solid #ccc;
        }

        /* HEADER */
        .kop {
            text-align: center;
            border-bottom: 2px solid black;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .kop h1 {
            font-size: 22px;
            margin: 0;
            letter-spacing: 2px;
        }

        .kop h3 {
            margin: 5px 0 0;
            font-size: 14px;
            font-weight: normal;
        }

        .nomor {
            text-align: center;
            margin: 15px 0 25px;
            font-size: 14px;
        }

        /* TABEL UTAMA */
        .table-detail {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table-detail td {
            border: 1px solid black;
            padding: 10px;
            font-size: 14px;
        }

        .table-detail td:first-child {
            width: 35%;
            font-weight: bold;
            background: #f5f5f5;
        }

        /* KETERANGAN */
        .keterangan {
            margin-top: 15px;
            font-size: 13px;
        }

        /* TTD */
        .ttd {
            margin-top: 60px;
            width: 100%;
        }

        .ttd td {
            width: 50%;
            text-align: center;
        }

        .garis {
            margin-top: 70px;
            border-top: 1px solid black;
            width: 70%;
            margin-left: auto;
            margin-right: auto;
        }

        .nama {
            margin-top: 8px;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
        }

        /* CAPSLOCK GLOBAL */
        .container * {
            text-transform: uppercase;
        }

        /* PRINT */
        @media print {
            .sidebar {
                display: none;
            }

            body {
                background: white;
            }

            .container {
                border: none;
                margin: 0;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <!-- TOMBOL DI SAMPING -->
    <div class="sidebar no-print">
        <button onclick="window.print()" class="btn">PRINT</button>
        <button onclick="window.close()" class="btn btn-close">TUTUP</button>
    </div>

    <!-- KERTAS -->
    <div class="container">

        <div class="kop">
            <h1>TANDA TERIMA BARANG</h1>
            <h3>INVENTORY SYSTEM</h3>
        </div>

        <div class="nomor">
            NOMOR : {{ $receipt->no_receipt }}
        </div>

        <table class="table-detail">
            <tr>
                <td>TANGGAL</td>
                <td>{{ \Carbon\Carbon::parse($receipt->tanggal)->format('d F Y') }}</td>
            </tr>
            <tr>
                <td>NAMA BARANG</td>
                <td>{{ $receipt->product->nama_barang ?? '-' }}</td>
            </tr>
            <!-- <tr>
                <td>KODE BARANG</td>
                <td>{{ $receipt->product->kode_barang ?? '-' }}</td>
            </tr> -->
            <tr>
                <td>JUMLAH</td>
                <td>{{ number_format($receipt->jumlah) }} {{ $receipt->product->satuan ?? '' }}</td>
            </tr>
            <tr>
                <td>TIPE</td>
                <td>
                    @if($receipt->type == 'in')
                        BARANG MASUK (PENERIMAAN)
                    @else
                        BARANG KELUAR (PENGIRIMAN)
                    @endif
                </td>
            </tr>
            @if($receipt->tujuan)
            <tr>
                <td>TUJUAN / PENGIRIM</td>
                <td>{{ $receipt->tujuan }}</td>
            </tr>
            @endif
            @if($receipt->penerima)
            <tr>
                <td>PENERIMA / PENYERAH</td>
                <td>{{ $receipt->penerima }}</td>
            </tr>
            @endif
            @if($receipt->keterangan)
            <tr>
                <td>KETERANGAN</td>
                <td>{{ $receipt->keterangan }}</td>
            </tr>
            @endif
        </table>

        <div class="keterangan">
            BARANG TELAH DITERIMA / DIKIRIM DALAM KEADAAN BAIK DAN LENGKAP.
        </div>

        <table class="ttd">
            <tr>
                <td>PENERIMA</td>
                <td>PETUGAS</td>
            </tr>
            <tr>
                <td>
                    <div class="garis"></div>
                    <div class="nama">{{ $receipt->penerima ?? '(_________________)' }}</div>
                </td>
                <td>
                    <div class="garis"></div>
                    <div class="nama">{{ $receipt->creator->nama_lengkap ?? '_________________' }}</div>
                </td>
            </tr>
        </table>

        <div class="footer">
            DOKUMEN INI SAH DAN DIBUAT SECARA ELEKTRONIK | DICETAK PADA: {{ date('d/m/Y H:i:s') }}
        </div>

    </div>
</div>

</body>
</html>