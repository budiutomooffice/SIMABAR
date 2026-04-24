<?php $this->load->view('v_header', ['title'=>'Stok Lokasi']); ?>

<div class="container mt-3">
    <h1 class="text-center mb-4">Data Stok Lokasi</h1>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Unit Layanan</th>
                        <th>Lokasi</th>
                        <th>Jenis Lokasi</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Merk</th>
                        <th>Spesifikasi</th>
                        <th>Satuan</th>
                        <th>Qty</th>
                        <th>Update Terakhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($stok)): ?>
                        <?php $no = 1; foreach($stok as $s): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $s->nama_unit ?></td>
                            <td><?= $s->nama_lokasi ?></td>
                            <td><?= $s->jenis_lokasi ?></td>
                            <td><?= $s->kodebarang ?></td>
                            <td><?= $s->namabarang ?></td>
                            <td><?= $s->merkbarang ?></td>
                            <td><?= $s->spesifikasi ?></td>
                            <td><?= $s->satuan ?></td>
                            <td><?= $s->qty ?></td>
                            <td><?= $s->updated_at ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" class="text-center">Belum ada data stok lokasi</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('v_footer'); ?>