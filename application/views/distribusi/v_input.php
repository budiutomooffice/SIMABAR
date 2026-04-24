<?php $this->load->view('v_header', ['title'=>'Tambah Distribusi']); ?>

<style>
    .form-card {
        max-width: 950px;
        margin: 0 auto;
    }

    .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #333;
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 6px;
        margin-bottom: 14px;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 6px;
    }

    .text-note {
        font-size: 12px;
        color: #6c757d;
    }

    .box-section {
        background: #fafafa;
        border: 1px solid #eee;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 16px;
    }
</style>

<div class="container mt-3">
    <h2 class="text-center mb-4">Tambah Distribusi Barang</h2>

    <div class="form-card">

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="<?= site_url('distribusi/tambah_aksi') ?>" method="post" enctype="multipart/form-data" id="formDistribusi">

                    <div class="section-title">Informasi Distribusi</div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No Distribusi</label>
                            <input type="text" name="no_distribusi" class="form-control" value="<?= $no_distribusi ?>" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Distribusi</label>
                        <select name="jenis_distribusi" id="jenis_distribusi" class="form-control" required>
                            <option value="">-- Pilih Jenis Distribusi --</option>
                            <option value="stok_bebas_ke_lokasi">Stok Bebas ke Lokasi</option>
                            <option value="lokasi_ke_lokasi">Lokasi ke Lokasi</option>
                        </select>
                    </div>

                    <div id="box_asal" class="box-section" style="display:none;">
                        <div class="section-title mb-3">Data Asal</div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Unit Asal</label>
                                <select id="id_unit_asal" class="form-control">
                                    <option value="">-- Pilih Unit Asal --</option>
                                    <?php foreach($unit as $u): ?>
                                        <option value="<?= $u->id_unit ?>"><?= $u->nama_unit ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lokasi Asal</label>
                                <select name="id_lokasi_asal" id="id_lokasi_asal" class="form-control">
                                    <option value="">-- Pilih Lokasi Asal --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="box-section">
                        <div class="section-title mb-3">Data Tujuan</div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Unit Tujuan</label>
                                <select id="id_unit_tujuan" class="form-control" required>
                                    <option value="">-- Pilih Unit Tujuan --</option>
                                    <?php foreach($unit as $u): ?>
                                        <option value="<?= $u->id_unit ?>"><?= $u->nama_unit ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lokasi Tujuan</label>
                                <select name="id_lokasi_tujuan" id="id_lokasi_tujuan" class="form-control" required>
                                    <option value="">-- Pilih Lokasi Tujuan --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="box-section">
                        <div class="section-title mb-3">Barang</div>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Barang</label>
                                <select name="id_barang" id="id_barang" class="form-control" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach($barang as $b): ?>
                                        <option value="<?= $b->id ?>">
                                            <?= $b->namabarang ?> (Stok Bebas: <?= $b->stok ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Qty</label>
                                <input type="number" name="qty" class="form-control" required min="1">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Opsional">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Serah Terima</label>
                            <input type="file" name="foto" id="foto" class="form-control" accept=".jpg,.jpeg,.png">
                            <div class="text-note mt-1">
                                Format file: JPG, JPEG, PNG. Maksimal upload 8MB.
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <button type="submit" class="btn btn-success px-4">Simpan</button>
                        <a href="<?= site_url('distribusi/index') ?>" class="btn btn-secondary px-4">Kembali</a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
const allLokasi = <?= json_encode($lokasi); ?>;

$(document).ready(function(){

    function renderLokasiByUnit(idUnit, targetSelect, placeholderText){
        let html = '<option value="">' + placeholderText + '</option>';

        if(idUnit !== ''){
            allLokasi.forEach(function(item){
                if(item.id_unit == idUnit){
                    let lantai = item.lantai ? ' - Lantai ' + item.lantai : '';
                    html += '<option value="' + item.id_lokasi + '">' + item.nama_lokasi + lantai + '</option>';
                }
            });
        }

        $(targetSelect).html(html);
    }

    function loadBarang(){
        let jenis = $('#jenis_distribusi').val();
        let id_lokasi_asal = $('#id_lokasi_asal').val();

        $.ajax({
            url: "<?= site_url('distribusi/get_barang_by_jenis') ?>",
            type: "POST",
            data: {
                jenis_distribusi: jenis,
                id_lokasi_asal: id_lokasi_asal
            },
            success: function(response){
                $('#id_barang').html(response);
            },
            error: function(){
                $('#id_barang').html('<option value="">Gagal memuat barang</option>');
            }
        });
    }

    $('#jenis_distribusi').change(function(){
        let jenis = $(this).val();

        if(jenis === 'lokasi_ke_lokasi'){
            $('#box_asal').slideDown(150);
            $('#id_barang').html('<option value="">-- Pilih Barang --</option>');
        } else if(jenis === 'stok_bebas_ke_lokasi'){
            $('#box_asal').slideUp(150);
            $('#id_unit_asal').val('');
            $('#id_lokasi_asal').html('<option value="">-- Pilih Lokasi Asal --</option>');
            loadBarang();
        } else {
            $('#box_asal').slideUp(150);
            $('#id_unit_asal').val('');
            $('#id_lokasi_asal').html('<option value="">-- Pilih Lokasi Asal --</option>');
            $('#id_barang').html('<option value="">-- Pilih Barang --</option>');
        }
    });

    $('#id_unit_asal').change(function(){
        let idUnit = $(this).val();
        renderLokasiByUnit(idUnit, '#id_lokasi_asal', '-- Pilih Lokasi Asal --');
        $('#id_barang').html('<option value="">-- Pilih Barang --</option>');
    });

    $('#id_unit_tujuan').change(function(){
        let idUnit = $(this).val();
        renderLokasiByUnit(idUnit, '#id_lokasi_tujuan', '-- Pilih Lokasi Tujuan --');
    });

    $('#id_lokasi_asal').change(function(){
        loadBarang();
    });

    // Validasi file maksimal 8MB sebelum submit
    $('#formDistribusi').on('submit', function(e){
        let fileInput = document.getElementById('foto');

        if(fileInput.files.length > 0){
            let file = fileInput.files[0];
            let maxSize = 8 * 1024 * 1024; // 8MB
            let allowed = ['image/jpeg', 'image/jpg', 'image/png'];

            if(file.size > maxSize){
                e.preventDefault();
                alert('Ukuran file terlalu besar. Maksimal upload 8MB.');
                fileInput.value = '';
                return false;
            }

            if(!allowed.includes(file.type)){
                e.preventDefault();
                alert('Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.');
                fileInput.value = '';
                return false;
            }
        }
    });
});
</script>

<?php $this->load->view('v_footer'); ?>