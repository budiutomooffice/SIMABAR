<!DOCTYPE html>
<html>
<head>
    <title>Print Label QR</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .label {
            width: 7cm;
            border: 1px dashed #000;
            padding: 8px;
            text-align: center;
        }
        .header {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .qr img {
            width: 2cm;
            height: 2cm;
        }
        .info {
            margin-top: 8px;
            font-size: 11px;
            text-align: left;
        }
        @media print {
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="label">
    <div class="header">INVENTARIS PUSKESMAS KEBAYORAN BARU</div>

    <div class="qr">
        <img src="<?= base_url('uploads/barcode/'.$barang->barcode_file) ?>" alt="QR Code">
    </div>

    <div class="info">
        <strong>Kode:</strong> <?= $barang->kodebarang ?><br>
        <strong>Nama:</strong> <?= $barang->namabarang ?><br>
        <strong>Merk:</strong> <?= !empty($barang->merkbarang) ? $barang->merkbarang : '-' ?>
    </div>
</div>

</body>
</html>