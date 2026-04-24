<?php $this->load->view('v_header', ['title'=>'Edit Barang']); ?>

<div class="container mt-3">
    <h2 class="text-center mb-4">Edit Data Barang</h2>

    <?php foreach($produk as $u){ ?>
    <div class="card">
        <div class="card-body">

            <!-- NOTIF ERROR -->
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('crud/update'); ?>" method="post" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= $u->id ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Kode Barang</label>
                        <input type="text" name="kodebarang" class="form-control" value="<?= $u->kodebarang ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="namabarang" class="form-control" value="<?= $u->namabarang ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Merk / Model</label>
                        <input type="text" name="merkbarang" class="form-control" value="<?= $u->merkbarang ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>No Seri Pabrik</label>
                        <input type="text" name="no_seri" class="form-control" value="<?= $u->no_seri ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Ukuran</label>
                        <input type="text" name="ukuran" class="form-control" value="<?= $u->ukuran ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Bahan</label>
                        <input type="text" name="bahan" class="form-control" value="<?= $u->bahan ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tahun Pengadaan</label>
                        <input type="number" name="tahun_pengadaan" class="form-control" min="2000" max="2100" value="<?= $u->tahun_pengadaan ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tanggal Pembelian</label>
                        <input type="date" name="tanggal_pembelian" class="form-control" value="<?= !empty($u->tanggal_pembelian) ? date('Y-m-d', strtotime($u->tanggal_pembelian)) : '' ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Satuan</label>
                        <input type="text" name="satuanbarang" class="form-control" value="<?= $u->satuan ?>" placeholder="Contoh: Buah, Unit, Set">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Harga</label>
                        <input type="text" name="harga" id="harga" class="form-control"
                            onkeyup="formatRibuan(this)"
                            value="<?= number_format($u->harga,0,',','.') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Stok Bebas</label>
                        <input type="number" name="stok" class="form-control" min="0" value="<?= $u->stok ?>">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Spesifikasi</label>
                        <textarea name="spekbarang" class="form-control" rows="3"><?= $u->spesifikasi ?></textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2"><?= $u->catatan ?></textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Foto Lama</label><br>
                        <?php if($u->fotobarang){ ?>
                            <img src="<?= base_url('uploads/masterbarang/'.$u->fotobarang) ?>" width="120" class="img-thumbnail">
                        <?php } else { ?>
                            Tidak ada foto
                        <?php } ?>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Ganti Foto</label>
                        <input type="file" name="fotobarang" class="form-control" onchange="previewFoto(event)">
                        <small class="text-muted">Format: JPG, JPEG, PNG | Maksimal 2MB</small>
                        <img id="preview" style="display:none; width:150px; margin-top:10px;" class="img-thumbnail"/>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Update</button>
                <a href="<?= site_url('crud/index') ?>" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
    <?php } ?>
</div>

<script>
function formatRibuan(input) {
    let angka = input.value.replace(/\D/g, "");
    input.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function previewFoto(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];
    if(file){
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
}
</script>

<?php $this->load->view('v_footer'); ?>