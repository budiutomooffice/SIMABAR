<?php $this->load->view('v_header', ['title'=>'Detail Distribusi']); ?>

<div class="container mt-3">
    <h2 class="text-center mb-4">Detail Distribusi</h2>

    <!-- DATA HEADER -->
    <div class="card mb-3">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="200">No Distribusi</th>
                    <td><?= $distribusi->no_distribusi ?></td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td><?= $distribusi->tanggal ?></td>
                </tr>
                <tr>
                    <th>Jenis</th>
                    <td><?= $distribusi->jenis_distribusi ?></td>
                </tr>
                <tr>
                    <th>Puskesmas Asal</th>
                    <td><?= ($distribusi->jenis_distribusi == 'stok_bebas_ke_lokasi') ? 'PKC' : $distribusi->unit_asal ?></td>
                </tr>
                <tr>
                    <th>Ruangan Asal</th>
                    <td><?= ($distribusi->jenis_distribusi == 'stok_bebas_ke_lokasi') ? 'PKC' : $distribusi->lokasi_asal ?></td>
                </tr>
                <tr>
                    <th>Puskesmas Tujuan</th>
                    <td><?= $distribusi->unit_tujuan ?></td>
                </tr>
                <tr>
                    <th>Ruangan Tujuan</th>
                    <td><?= $distribusi->lokasi_tujuan ?></td>
                </tr>
                <tr>
                    <th>Keterangan</th>
                    <td><?= $distribusi->keterangan ?></td>
                </tr>
                <tr>
                    <th>Foto</th>
                    <td>
                        <?php if($distribusi->foto_serah_terima): ?>
                            <img src="<?= base_url('uploads/distribusi/'.$distribusi->foto_serah_terima) ?>" width="150">
                        <?php else: ?>
                            Tidak ada
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- DETAIL BARANG -->
    <div class="card">
        <div class="card-body">
            <h5>Detail Barang</h5>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Merk</th>
                        <th>Spesifikasi</th>
                        <th>Satuan</th>
                        <th>Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($detail)): ?>
                        <?php $no=1; foreach($detail as $d): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $d->kodebarang ?></td>
                            <td><?= $d->namabarang ?></td>
                            <td><?= $d->merkbarang ?></td>
                            <td><?= $d->spesifikasi ?></td>
                            <td><?= $d->satuan ?></td>
                            <td><?= $d->qty ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada detail</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <a href="<?= site_url('distribusi/index') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

</div>

<?php $this->load->view('v_footer'); ?>