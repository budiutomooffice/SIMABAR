<?php $this->load->view('v_header', ['title'=>'Unit Layanan']); ?>

<div class="container mt-3">
    <h1 class="text-center mb-4">Unit Layanan</h1>

    <div class="mb-3 text-center">
        <?= anchor('unit/tambah','Tambah Unit',['class'=>'btn btn-primary']); ?>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Unit</th>
                        <th>Jenis Unit</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($unit as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $u->nama_unit ?></td>
                        <td><?= $u->jenis_unit ?></td>
                        <td>
                            <?php if($u->status == 1): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= anchor('unit/edit/'.$u->id_unit,'Edit',['class'=>'btn btn-sm btn-warning']); ?>
                            <?= anchor('unit/hapus/'.$u->id_unit,'Hapus',['class'=>'btn btn-sm btn-danger','onclick'=>"return confirm('Yakin ingin hapus?')"]); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('v_footer'); ?>