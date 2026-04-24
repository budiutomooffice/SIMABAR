<?php $this->load->view('v_header', ['title'=>'Lokasi']); ?>

<div class="container mt-3">
    <h1 class="text-center mb-4">Data Lokasi / Ruangan</h1>

    <div class="mb-3 text-center">
        <?= anchor('lokasi/tambah','Tambah Lokasi',['class'=>'btn btn-primary']); ?>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Unit</th>
                        <th>Nama Lokasi / Ruangan</th>
                        <th>Jenis Lokasi</th>
                        <th>Lantai</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($lokasi as $l): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $l->nama_unit ?></td>
                        <td><?= $l->nama_lokasi ?></td>
                        <td><?= ucfirst($l->jenis_lokasi) ?></td>
                        <td><?= !empty($l->lantai) ? $l->lantai : '-' ?></td>
                        <td>
                            <?php if($l->status == 1): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= anchor('lokasi/edit/'.$l->id_lokasi,'Edit',['class'=>'btn btn-sm btn-warning']); ?>
                            <?= anchor('lokasi/hapus/'.$l->id_lokasi,'Hapus',['class'=>'btn btn-sm btn-danger','onclick'=>"return confirm('Yakin ingin hapus?')"]); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('v_footer'); ?>