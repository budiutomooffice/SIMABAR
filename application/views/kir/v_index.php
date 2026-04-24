<?php $this->load->view('v_header', ['title'=>'KIR']); ?>

<div class="container mt-3">
    <h2 class="text-center mb-4">Pilih Lokasi KIR</h2>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Puskesmas</th>
                        <th>Ruangan</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($lokasi as $l): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $l->nama_unit ?></td>
                        <td><?= $l->nama_lokasi ?></td>
                        <td>
                            <a href="<?= site_url('kir/cetak/'.$l->id_lokasi) ?>" 
                               class="btn btn-sm btn-primary" target="_blank">
                                Cetak KIR
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('v_footer'); ?>