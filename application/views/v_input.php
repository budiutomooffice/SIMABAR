<?php $this->load->view('v_header', ['title'=>'Tambah Barang']); ?>

<div class="container mt-3">
    <h2 class="text-center mb-4">Tambah Barang</h2>

    <div class="card">
        <div class="card-body">

            <!-- NOTIF ERROR -->
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <!-- NOTIF SUCCESS -->
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success">
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('crud/tambah_aksi') ?>" method="post" enctype="multipart/form-data">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Kode Barang</label>
                        <input type="text" name="kodebarang" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="namabarang" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Merk / Model</label>
                        <input type="text" name="merkbarang" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>No Seri Pabrik</label>
                        <input type="text" name="no_seri" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Ukuran</label>
                        <input type="text" name="ukuran" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Bahan</label>
                        <input type="text" name="bahan" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tahun Pengadaan</label>
                        <input type="number" name="tahun_pengadaan" class="form-control" min="2000" max="2100">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tanggal Pembelian</label>
                        <input type="date" name="tanggal_pembelian" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Satuan</label>
                        <input type="text" name="satuanbarang" class="form-control" placeholder="Contoh: Unit, Buah, Set">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Harga</label>
                        <input type="text" name="harga" class="form-control" id="harga" onkeyup="formatRibuan(this)">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Stok Bebas</label>
                        <input type="number" name="stok" class="form-control" min="0">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Spesifikasi</label>
                        <textarea name="spekbarang" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Upload Bukti Pembelian (Invoice)</label>
                        <input type="file" name="fotobarang" class="form-control" onchange="previewFoto(event)" required>

                        <small class="text-muted">
                            Wajib upload bukti pembelian. Format JPG, JPEG, PNG. Maksimal 8MB.
                        </small>

                        <img id="preview" src="#" style="display:none; width:150px; margin-top:10px;" class="img-thumbnail"/>
                    </div>

                </div>

                <button type="submit" class="btn btn-success">Tambah</button>
                <a href="<?= site_url('crud/index') ?>" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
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