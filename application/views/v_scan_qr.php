<?php $this->load->view('v_header', ['title'=>'Scan QR']); ?>

<div class="container mt-4">
    <h3 class="text-center mb-4">Scan QR / Input Kode Barang</h3>

    <div class="card mx-auto" style="max-width:500px;">
        <div class="card-body">

            <div class="mb-3">
                <label>Kode Barang</label>
                <input type="text" id="kodebarang" class="form-control" placeholder="Scan / ketik kode barang">
            </div>

            <div class="text-center">
                <button class="btn btn-primary" onclick="cariBarang()">Cari</button>
            </div>

            <div id="hasil" class="mt-4"></div>

        </div>
    </div>
</div>

<script>
function cariBarang() {
    var kode = document.getElementById('kodebarang').value.trim();

    if (kode === '') {
        alert('Masukkan kode barang');
        return;
    }

    // redirect ke detail
    window.location.href = "<?= site_url('crud/cari_kode/') ?>" + kode;
}
</script>

<?php $this->load->view('v_footer'); ?>