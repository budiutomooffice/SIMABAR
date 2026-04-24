<?php $this->load->view('v_header', ['title'=>'Tambah Lokasi']); ?>

<div class="container mt-3">
    <h2 class="text-center mb-4">Tambah Lokasi / Ruangan</h2>

    <div class="card">
        <div class="card-body">

            <form action="<?= site_url('lokasi/tambah_aksi') ?>" method="post">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Unit Layanan</label>
                        <select name="id_unit" class="form-control" required>
                            <option value="">-- Pilih Unit Layanan --</option>
                            <?php foreach($unit as $u): ?>
                                <option value="<?= $u->id_unit ?>">
                                    <?= $u->nama_unit ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Jenis Lokasi</label>
                        <select name="jenis_lokasi" class="form-control" required>
                            <option value="">-- Pilih Jenis Lokasi --</option>
                            <option value="gudang">Gudang</option>
                            <option value="ruang">Ruang</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nama Lokasi / Ruangan</label>
                        <input type="text" name="nama_lokasi" class="form-control" placeholder="Contoh: Ruang Poli, Ruang Farmasi, Gudang Obat" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Lantai</label>
                        <input type="text" name="lantai" class="form-control" placeholder="Contoh: 1 / 2 / Dasar">
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="<?= site_url('lokasi/index') ?>" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>

<?php $this->load->view('v_footer'); ?>