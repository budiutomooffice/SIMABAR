<?php $this->load->view('v_header', ['title'=>'Detail Barang']); ?>

<style>
.detail-card { max-width: 1100px; margin: 0 auto; }
.label-detail { font-weight: 600; color: #555; width: 170px; }
.row-detail { display: flex; border-bottom: 1px solid #eee; padding: 8px 0; }
.img-preview { max-width: 220px; width: 100%; }
.qr-preview { max-width: 180px; width: 100%; }
</style>

<div class="container-fluid mt-3">
    <div class="detail-card">

        <h3 class="text-center mb-4">Detail Barang</h3>

        <div class="mb-3">
            <a href="<?= site_url('crud/index') ?>" class="btn btn-secondary">Kembali</a>
            <a href="<?= site_url('crud/edit/'.$barang->id) ?>" class="btn btn-warning">Edit</a>
            <a href="<?= site_url('crud/print_qr/'.$barang->id) ?>" target="_blank" class="btn btn-primary">Print Label</a>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-dark text-white">
                Data Barang
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">

                        <div class="row-detail"><div class="label-detail">Kode Barang</div><div><?= $barang->kodebarang ?></div></div>
                        <div class="row-detail"><div class="label-detail">Nama Barang</div><div><?= $barang->namabarang ?></div></div>
                        <div class="row-detail"><div class="label-detail">Merk / Model</div><div><?= !empty($barang->merkbarang) ? $barang->merkbarang : '-' ?></div></div>
                        <div class="row-detail"><div class="label-detail">Spesifikasi</div><div><?= !empty($barang->spesifikasi) ? $barang->spesifikasi : '-' ?></div></div>
                        <div class="row-detail"><div class="label-detail">No Seri</div><div><?= !empty($barang->no_seri) ? $barang->no_seri : '-' ?></div></div>
                        <div class="row-detail"><div class="label-detail">Ukuran</div><div><?= !empty($barang->ukuran) ? $barang->ukuran : '-' ?></div></div>
                        <div class="row-detail"><div class="label-detail">Bahan</div><div><?= !empty($barang->bahan) ? $barang->bahan : '-' ?></div></div>
                        <div class="row-detail"><div class="label-detail">Tahun Pengadaan</div><div><?= !empty($barang->tahun_pengadaan) ? $barang->tahun_pengadaan : '-' ?></div></div>
                        <div class="row-detail"><div class="label-detail">Tanggal Pembelian</div><div><?= !empty($barang->tanggal_pembelian) ? $barang->tanggal_pembelian : '-' ?></div></div>
                        <div class="row-detail"><div class="label-detail">Satuan</div><div><?= !empty($barang->satuan) ? $barang->satuan : '-' ?></div></div>
                        <div class="row-detail"><div class="label-detail">Harga</div><div>Rp <?= number_format($barang->harga,0,',','.') ?></div></div>
                        <div class="row-detail"><div class="label-detail">Stok Bebas</div><div><?= $barang->stok ?></div></div>
                        <div class="row-detail"><div class="label-detail">Catatan</div><div><?= !empty($barang->catatan) ? $barang->catatan : '-' ?></div></div>

                    </div>

                    <div class="col-md-4 text-center">
                        <?php if(!empty($barang->fotobarang)): ?>
                            <p><strong>Foto Barang</strong></p>
                            <img src="<?= base_url('uploads/masterbarang/'.$barang->fotobarang) ?>" class="img-thumbnail img-preview mb-3">
                        <?php endif; ?>

                        <?php if(!empty($barang->barcode_file)): ?>
                            <p><strong>QR Code</strong></p>
                            <img src="<?= base_url('uploads/barcode/'.$barang->barcode_file) ?>" class="img-thumbnail qr-preview">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                Lokasi Barang
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Puskesmas</th>
                            <th>Ruangan</th>
                            <th>Lantai</th>
                            <th>Qty</th>
                            <th>Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($stok_lokasi)): ?>
                            <?php $no=1; foreach($stok_lokasi as $s): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $s->nama_unit ?></td>
                                    <td><?= $s->nama_lokasi ?></td>
                                    <td><?= !empty($s->lantai) ? $s->lantai : '-' ?></td>
                                    <td><?= $s->qty ?></td>
                                    <td><?= !empty($s->kondisi_barang) ? $s->kondisi_barang : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada stok di lokasi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-success text-white">
                Histori Barang
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Qty</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($histori)): ?>
                            <?php $no=1; foreach($histori as $h): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $h->tanggal ?></td>
                                    <td><?= $h->jenis_transaksi ?></td>
                                    <td><?= $h->qty ?></td>
                                    <td><?= !empty($h->keterangan) ? $h->keterangan : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada histori</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php $this->load->view('v_footer'); ?>