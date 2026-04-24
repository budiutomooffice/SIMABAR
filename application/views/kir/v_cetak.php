<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cetak KIR</title>
    <style>
        @page {
            size: F4 landscape;
            margin: 10mm;
        }

        body{
            font-family: Arial, sans-serif;
            font-size: 11px;
            color:#000;
            margin:0;
            padding:0;
        }

        .page{
            width: 100%;
            margin: 0 auto;
        }

        .no-print{
            margin-bottom: 10px;
        }

        .btn-print{
            padding: 8px 14px;
            border: 1px solid #000;
            background: #f5f5f5;
            cursor: pointer;
        }

        .kop-table{
            width:100%;
            border-collapse:collapse;
            margin-bottom:6px;
        }

        .kop-table td{
            border:none;
            vertical-align:top;
        }

        .kop-logo{
            width:90px;
            text-align:center;
        }

        .kop-text{
            text-align:center;
            line-height:1.3;
        }

        .kop-text .baris-1{
            font-size:12px;
            font-weight:bold;
        }

        .kop-text .baris-2{
            font-size:15px;
            font-weight:bold;
            text-transform:uppercase;
        }

        .kop-text .baris-3,
        .kop-text .baris-4,
        .kop-text .baris-5{
            font-size:11px;
        }

        .kodepos{
            width:110px;
            text-align:right;
            font-size:11px;
        }

        .garis-kop{
            border-top: 2px solid #000;
            border-bottom: 1px solid #000;
            height: 1px;
            margin: 5px 0 12px 0;
        }

        .judul{
            text-align:center;
            font-weight:bold;
            font-size:15px;
            margin:10px 0 14px 0;
            text-transform:uppercase;
        }

        .info-table{
            width:100%;
            border-collapse:collapse;
            margin-bottom:10px;
        }

        .info-table td{
            border:none;
            padding:2px 3px;
            vertical-align:top;
            font-size:11px;
        }

        .kir-table{
            width:100%;
            border-collapse:collapse;
            table-layout:fixed;
        }

        .kir-table th,
        .kir-table td{
            border:1px solid #000;
            padding:3px 2px;
            font-size:9px;
            word-wrap:break-word;
        }

        .kir-table th{
            text-align:center;
            vertical-align:middle;
            font-weight:bold;
        }

        .kir-table td{
            vertical-align:top;
        }

        .text-center{
            text-align:center;
        }

        .text-left{
            text-align:left;
        }

        .ttd-table{
            width:100%;
            margin-top:25px;
            border-collapse:collapse;
        }

        .ttd-table td{
            border:none;
            text-align:center;
            vertical-align:top;
            width:33.33%;
            font-size:11px;
        }

        .spacer-ttd{
            height:60px;
        }

        @media print{
            .no-print{
                display:none;
            }

            html, body{
                width:100%;
                height:auto;
            }
        }
    </style>
</head>
<body>

<div class="page">
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Print</button>
    </div>

    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                <img src="<?= base_url('assets/logo-dki.png') ?>" alt="Logo DKI" style="max-width:75px; max-height:75px;">
            </td>
            <td class="kop-text">
                <div class="baris-1">DINAS KESEHATAN</div>
                <div class="baris-2">PUSKESMAS KECAMATAN KEBAYORAN BARU</div>
                <div class="baris-3">Jalan Iskandarsyah Raya Nomor 105 Kelurahan Melawai Kecamatan Kebayoran Baru</div>
                <div class="baris-4">Telepon (021) 7264855 Faximile (021) 29307717</div>
                <div class="baris-5">Email : pkmkebayoranbaru@gmail.com</div>
                <div class="baris-5" style="letter-spacing:3px;">JAKARTA</div>
            </td>
            <td class="kodepos">
                Kode Pos : 12160
            </td>
        </tr>
    </table>

    <div class="garis-kop"></div>

    <div class="judul">KARTU INVENTARIS RUANGAN (KIR)</div>

    <table class="info-table">
        <tr>
            <td style="width:110px;">PROVINSI</td>
            <td style="width:10px;">:</td>
            <td style="width:270px;">DKI Jakarta</td>

            <td style="width:110px;">RUANGAN</td>
            <td style="width:10px;">:</td>
            <td><?= $info->nama_lokasi ?></td>
        </tr>
        <tr>
            <td>KABUPATEN / KOTA</td>
            <td>:</td>
            <td>Jakarta Selatan</td>

            <td>LANTAI</td>
            <td>:</td>
            <td><?= !empty($info->lantai) ? $info->lantai : '-' ?></td>
        </tr>
        <tr>
            <td>UNIT</td>
            <td>:</td>
            <td>Suku Dinas Kesehatan</td>

            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>SATUAN KERJA</td>
            <td>:</td>
            <td><?= $info->nama_unit ?></td>

            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <table class="kir-table">
        <thead>
            <tr>
                <th rowspan="2" style="width:28px;">No</th>
                <th rowspan="2" style="width:155px;">Jenis Barang / Nama Barang</th>
                <th rowspan="2" style="width:85px;">Merk / Model</th>
                <th rowspan="2" style="width:65px;">No. Seri Pabrik</th>
                <th rowspan="2" style="width:45px;">Ukuran</th>
                <th rowspan="2" style="width:50px;">Bahan</th>
                <th rowspan="2" style="width:58px;">Tahun Pembuatan / Pembelian</th>
                <th rowspan="2" style="width:65px;">Jumlah / Satuan</th>
                <th colspan="3" style="width:60px;">Keadaan Barang</th>
                <th rowspan="2" style="width:80px;">Keterangan</th>
            </tr>
            <tr>
                <th style="width:20px;">B</th>
                <th style="width:20px;">KB</th>
                <th style="width:20px;">RB</th>
            </tr>
            <tr>
                <th>1</th>
                <th>2</th>
                <th>3</th>
                <th>4</th>
                <th>5</th>
                <th>6</th>
                <th>7</th>
                <th>8</th>
                <th>9</th>
                <th>10</th>
                <th>11</th>
                <th>12</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($kir)): ?>
                <?php $no = 1; foreach($kir as $k): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-left"><?= $k->namabarang ?></td>
                    <td class="text-left"><?= $k->merkbarang ?></td>
                    <td class="text-center"><?= $k->no_seri ?></td>
                    <td class="text-center"><?= $k->ukuran ?></td>
                    <td class="text-center"><?= $k->bahan ?></td>
                    <td class="text-center"><?= $k->tahun_pengadaan ?></td>
                    <td class="text-center"><?= $k->qty ?> <?= $k->satuan ?></td>
                    <td class="text-center"><?= ($k->kondisi_barang == 'baik') ? '√' : '' ?></td>
                    <td class="text-center"><?= ($k->kondisi_barang == 'kurang_baik') ? '√' : '' ?></td>
                    <td class="text-center"><?= ($k->kondisi_barang == 'rusak') ? '√' : '' ?></td>
                    <td class="text-left"><?= $k->catatan ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="12" class="text-center">Tidak ada data</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="ttd-table">
        <tr>
            <td>MENGETAHUI :</td>
            <td></td>
            <td>Jakarta, <?= date('d F Y') ?></td>
        </tr>
        <tr>
            <td>Kepala Puskesmas Kebayoran Baru</td>
            <td>Penanggung Jawab Ruangan</td>
            <td>Pengurus Barang<br>Puskesmas Kebayoran Baru</td>
        </tr>
        <tr>
            <td class="spacer-ttd"></td>
            <td class="spacer-ttd"></td>
            <td class="spacer-ttd"></td>
        </tr>
        <tr>
            <td><u>dr. Tresia Arthati, MPH</u></td>
            <td><u>.............................................</u></td>
            <td><u>Dina Rova Rasyidah, S.Kep</u></td>
        </tr>
        <tr>
            <td>NIP. 197201202006042013</td>
            <td>NIP. .............................................</td>
            <td>NIP. 199204262014032003</td>
        </tr>
    </table>
</div>

</body>
</html>