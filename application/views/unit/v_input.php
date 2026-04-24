<?php $this->load->view('v_header', ['title'=>'Tambah Unit']); ?>

<div class="container mt-3">
    <h2 class="text-center mb-4">Tambah Unit Layanan</h2>

    <div class="card">
        <div class="card-body">

            <form action="<?= site_url('unit/tambah_aksi') ?>" method="post">

                <div class="mb-3">
                    <label>Nama Unit</label>
                    <input type="text" name="nama_unit" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Jenis Unit</label>
                    <select name="jenis_unit" class="form-control" required>
                        <option value="">-- Pilih Jenis Unit --</option>
                        <option value="induk">Induk</option>
                        <option value="pembantu">Pembantu</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="<?= site_url('unit/index') ?>" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>

<?php $this->load->view('v_footer'); ?>