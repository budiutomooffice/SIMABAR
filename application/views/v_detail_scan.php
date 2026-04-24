<?php $this->load->view('v_header', ['title'=>'Hasil Scan QR']); ?>

<style>
    .detail-box {
        max-width: 850px;
        margin: 0 auto;
    }

    .qr-preview {
        width: 180px;
        max-width: 100%;
    }

    .foto-preview {
        max-width: 280px;
        width: 100%;
    }

    .detail-label {
        font-weight: 600;
        width: 180px;
        min-width: 180px;
        color: #555;
    }

    .detail-row {
        display: flex;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }

    .detail-row:last-child {
        border-bottom: none;
    }
</style>

<div class="container mt-4">
    <div class="detail-box">
        <h2 class="text-center mb-4">Hasil Scan QR</h2>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="row">
                    <div class="col-md-8">
                        <div class="detail-row">
                            <div class="detail-label">Kode Barang</div>
                            <div><?= $barang->kodebarang ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Nama Barang</div>
                            <div><?= $barang->namabarang ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Merk / Model</div>
                            <div><?= !empty($barang->merkbarang) ? $barang->merkbarang : '-' ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Spesifikasi</div>
                            <div><?= !empty($barang->spesifikasi) ? $barang->spesifikasi : '-' ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">No Seri</div>
                            <div><?= !empty($barang->no_seri) ? $barang->no_seri : '-' ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Ukuran</div>
                            <div><?= !empty($barang->ukuran) ? $barang->ukuran : '-' ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Bahan</div>
                            <div><?= !empty($barang->bahan) ? $barang->bahan : '-' ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Tahun Pengadaan</div>
                            <div><?= !empty($barang->tahun_pengadaan) ? $barang->tahun_pengadaan : '-' ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Tanggal Pembelian</div>
                            <div><?= !empty($barang->tanggal_pembelian) ? $barang->tanggal_pembelian : '-' ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Satuan</div>
                            <div><?= !empty($barang->satuan) ? $barang->satuan : '-' ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Harga</div>
                            <div>Rp <?= number_format($barang->harga,0,',','.') ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Stok Bebas</div>
                            <div><?= $barang->stok ?></div>
                        </div>

                        <div class="detail-row">
                            <div class="detail-label">Catatan</div>
                            <div><?= !empty($barang->catatan) ? $barang->catatan : '-' ?></div>
                        </div>
                    </div>

                    <div class="col-md-4 text-center">
                        <?php if(!empty($barang->barcode_file)): ?>
                            <div class="mb-3">
                                <label class="fw-bold d-block mb-2">QR Code</label>
                                <img src="<?= base_url('uploads/barcode/'.$barang->barcode_file) ?>" class="img-thumbnail qr-preview">
                            </div>
                        <?php endif; ?>

                        <?php if(!empty($barang->fotobarang)): ?>
                            <div class="mb-3">
                                <label class="fw-bold d-block mb-2">Foto Barang</label>
                                <img src="<?= base_url('uploads/masterbarang/'.$barang->fotobarang) ?>" class="img-thumbnail foto-preview">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="<?= site_url('crud/scan_qr') ?>" class="btn btn-primary">Scan Lagi</a>
                    <a href="<?= site_url('crud/index') ?>" class="btn btn-secondary">Kembali ke Master Barang</a>
                    <a href="<?= site_url('crud/edit/'.$barang->id) ?>" class="btn btn-warning">Edit Barang</a>
                </div>

            </div>
        </div>
    </div>
</div>

<?php $this->load->view('v_footer'); ?>