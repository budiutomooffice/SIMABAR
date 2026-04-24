<?php $this->load->view('v_header', ['title'=>'Edit Lokasi']); ?>

<div class="container mt-3">
    <h2 class="text-center mb-4">Edit Lokasi / Ruangan</h2>

    <?php foreach($lokasi as $l){ ?>
    <div class="card">
        <div class="card-body">

            <form action="<?= site_url('lokasi/update'); ?>" method="post">

                <input type="hidden" name="id_lokasi" value="<?= $l->id_lokasi ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Unit Layanan</label>
                        <select name="id_unit" class="form-control" required>
                            <option value="">-- Pilih Unit Layanan --</option>
                            <?php foreach($unit as $u): ?>
                                <option value="<?= $u->id_unit ?>" <?= ($l->id_unit == $u->id_unit) ? 'selected' : '' ?>>
                                    <?= $u->nama_unit ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Jenis Lokasi</label>
                        <select name="jenis_lokasi" class="form-control" required>
                            <option value="">-- Pilih Jenis Lokasi --</option>
                            <option value="gudang" <?= ($l->jenis_lokasi == 'gudang') ? 'selected' : '' ?>>Gudang</option>
                            <option value="ruang" <?= ($l->jenis_lokasi == 'ruang') ? 'selected' : '' ?>>Ruang</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nama Lokasi / Ruangan</label>
                        <input type="text" name="nama_lokasi" class="form-control" value="<?= $l->nama_lokasi ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Lantai</label>
                        <input type="text" name="lantai" class="form-control" value="<?= $l->lantai ?>" placeholder="Contoh: 1 / 2 / Dasar">
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Update</button>
                <a href="<?= site_url('lokasi/index') ?>" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
    <?php } ?>
</div>

<?php $this->load->view('v_footer'); ?>