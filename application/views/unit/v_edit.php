<?php $this->load->view('v_header', ['title'=>'Edit Unit']); ?>

<div class="container mt-3">
    <h2 class="text-center mb-4">Edit Unit Layanan</h2>

    <?php foreach($unit as $u){ ?>
    <div class="card">
        <div class="card-body">

            <form action="<?= site_url('unit/update'); ?>" method="post">

                <input type="hidden" name="id_unit" value="<?= $u->id_unit ?>">

                <div class="mb-3">
                    <label>Nama Unit</label>
                    <input type="text" name="nama_unit" class="form-control" value="<?= $u->nama_unit ?>" required>
                </div>

                <div class="mb-3">
                    <label>Jenis Unit</label>
                    <select name="jenis_unit" class="form-control" required>
                        <option value="">-- Pilih Jenis Unit --</option>
                        <option value="induk" <?= ($u->jenis_unit == 'induk') ? 'selected' : '' ?>>Induk</option>
                        <option value="pembantu" <?= ($u->jenis_unit == 'pembantu') ? 'selected' : '' ?>>Pembantu</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Update</button>
                <a href="<?= site_url('unit/index') ?>" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
    <?php } ?>

</div>

<?php $this->load->view('v_footer'); ?>