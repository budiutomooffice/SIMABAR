<?php $this->load->view('v_header', ['title'=>'Master Barang']); ?>

<style>
    #scroll-atas-barang {
        overflow-x: auto;
        overflow-y: hidden;
        height: 18px;
        margin-bottom: 6px;
    }

    #scroll-bawah-barang {
        overflow-x: auto;
        overflow-y: hidden;
        width: 100%;
        -webkit-overflow-scrolling: touch;
    }

    #tabel_barang {
        min-width: 1250px;
        width: max-content;
        border-collapse: collapse;
    }

    #tabel_barang th,
    #tabel_barang td {
        vertical-align: middle;
        font-size: 13px;
    }

    #tabel_barang th {
        text-align: center;
        white-space: nowrap;
    }

    .col-no { min-width: 45px; text-align: center; }
    .col-kode { min-width: 120px; }
    .col-nama {
        min-width: 220px;
        white-space: normal;
        word-break: break-word;
        line-height: 1.35;
    }
    .col-tanggal { min-width: 115px; text-align: center; white-space: nowrap; }
    .col-harga { min-width: 130px; text-align: right; white-space: nowrap; }
    .col-stok { min-width: 70px; text-align: center; }
    .col-foto { min-width: 90px; text-align: center; }
    .col-qr { min-width: 90px; text-align: center; }
    .col-action { min-width: 120px; text-align: center; }

    .sub-info {
        display: block;
        margin-top: 2px;
        font-size: 11px;
        color: #6c757d;
    }

    .action-wrap,
    .mini-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .btn-action {
        width: 92px;
        padding: 4px 6px;
        font-size: 11px;
        line-height: 1.2;
        text-align: center;
        white-space: nowrap;
    }

    .btn-mini {
        width: 62px;
        padding: 3px 4px;
        font-size: 11px;
        line-height: 1.2;
        white-space: nowrap;
    }

    .foto-thumb,
    .qr-thumb {
        width: 50px;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .foto-thumb:hover,
    .qr-thumb:hover {
        transform: scale(1.08);
    }

    .detail-label {
        font-weight: 600;
        color: #555;
        font-size: 13px;
        width: 140px;
        min-width: 140px;
    }

    .detail-value {
        font-size: 13px;
    }

    .detail-row {
        display: flex;
        padding: 6px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-row:last-child {
        border-bottom: none;
    }
</style>

<div class="container-fluid mt-3">
    <h1 class="text-center mb-4">Master Barang</h1>

    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="<?= site_url('crud/scan_qr') ?>" class="btn btn-success">
            Scan QR
        </a>

        <?= anchor('crud/tambah','Tambah Data',['class'=>'btn btn-primary']); ?>

        <div style="width:90px;"></div>
    </div>

    <!-- FILTER -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row align-items-end">
                <div class="col-md-3 mb-2">
                    <label>Pilih Filter</label>
                    <select id="jenis_filter" class="form-control">
                        <option value="">-- Pilih Filter --</option>
                        <option value="kode">Kode Barang</option>
                        <option value="nama">Nama Barang</option>
                        <option value="tanggal">Tanggal Pembelian</option>
                    </select>
                </div>

                <div class="col-md-3 mb-2" id="box_filter_text" style="display:none;">
                    <label>Kata Kunci</label>
                    <input type="text" id="filter_text" class="form-control" placeholder="Masukkan kata kunci">
                </div>

                <div class="col-md-3 mb-2" id="box_filter_tanggal" style="display:none;">
                    <label>Tanggal Pembelian</label>
                    <input type="date" id="filter_tanggal" class="form-control">
                </div>

                <div class="col-md-3 mb-2">
                    <button type="button" class="btn btn-secondary" onclick="resetFilter()">Reset Filter</button>
                </div>
            </div>
        </div>
    </div>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <!-- SCROLL ATAS -->
    <div id="scroll-atas-barang">
        <div id="scroll-atas-inner-barang" style="height:1px;"></div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive" id="scroll-bawah-barang">
                <table class="table table-bordered table-striped table-hover mb-0" id="tabel_barang">
                    <thead class="table-dark">
                        <tr>
                            <th class="col-no">No</th>
                            <th class="col-kode">Kode</th>
                            <th class="col-nama">Nama Barang</th>
                            <th class="col-tanggal">Tgl Pembelian</th>
                            <th class="col-harga">Harga</th>
                            <th class="col-stok">Stok</th>
                            <th class="col-foto">Foto</th>
                            <th class="col-qr">QR Code</th>
                            <th class="col-action">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no=1; foreach($produk as $u): ?>
                            <?php if($u->statusbarang == 1): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>

                                <td class="col-kode">
                                    <?= $u->kodebarang ?>
                                </td>

                                <td class="col-nama">
                                    <strong><?= $u->namabarang ?></strong>

                                    <?php if(!empty($u->spesifikasi)): ?>
                                        <span class="sub-info">Spesifikasi: <?= $u->spesifikasi ?></span>
                                    <?php endif; ?>

                                    <?php if(!empty($u->ukuran)): ?>
                                        <span class="sub-info">Ukuran: <?= $u->ukuran ?></span>
                                    <?php endif; ?>
                                </td>

                                <td class="col-tanggal">
                                    <?= !empty($u->tanggal_pembelian) ? $u->tanggal_pembelian : '-' ?>
                                </td>

                                <td class="col-harga">
                                    Rp <?= number_format($u->harga,0,',','.'); ?>
                                </td>

                                <td class="col-stok">
                                    <?= $u->stok ?>
                                </td>

                                <!-- FOTO -->
                                <td class="col-foto">
                                    <?php if(!empty($u->fotobarang)): ?>
                                        <?php $foto_url = base_url('uploads/masterbarang/'.$u->fotobarang); ?>

                                        <div class="mini-wrap">
                                            <img src="<?= $foto_url ?>"
                                                 class="img-thumbnail foto-thumb"
                                                 data-bs-toggle="modal"
                                                 data-bs-target="#modalFoto"
                                                 onclick="document.getElementById('fotoPreviewModal').src='<?= $foto_url ?>'">

                                            <button type="button"
                                                    class="btn btn-sm btn-info btn-mini"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalFoto"
                                                    onclick="document.getElementById('fotoPreviewModal').src='<?= $foto_url ?>'">
                                                Lihat
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size:11px;">-</span>
                                    <?php endif; ?>
                                </td>

                                <!-- QR CODE -->
                                <td class="col-qr">
                                    <?php if(!empty($u->barcode_file)): ?>
                                        <?php $barcode_url = base_url('uploads/barcode/'.$u->barcode_file); ?>

                                        <div class="mini-wrap">
                                            <img src="<?= $barcode_url ?>"
                                                 class="img-thumbnail qr-thumb"
                                                 data-bs-toggle="modal"
                                                 data-bs-target="#modalBarcode"
                                                 onclick="document.getElementById('barcodePreviewModal').src='<?= $barcode_url ?>'">

                                            <button type="button"
                                                    class="btn btn-sm btn-success btn-mini"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalBarcode"
                                                    onclick="document.getElementById('barcodePreviewModal').src='<?= $barcode_url ?>'">
                                                Lihat
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size:11px;">-</span>
                                    <?php endif; ?>
                                </td>

                                <!-- ACTION -->
                                <td class="col-action">
                                    <div class="action-wrap">
                                        <button type="button"
                                                class="btn btn-sm btn-info btn-action"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalDetail"
                                                data-kode="<?= htmlspecialchars($u->kodebarang, ENT_QUOTES) ?>"
                                                data-nama="<?= htmlspecialchars($u->namabarang, ENT_QUOTES) ?>"
                                                data-merk="<?= htmlspecialchars($u->merkbarang, ENT_QUOTES) ?>"
                                                data-noseri="<?= htmlspecialchars($u->no_seri, ENT_QUOTES) ?>"
                                                data-ukuran="<?= htmlspecialchars($u->ukuran, ENT_QUOTES) ?>"
                                                data-bahan="<?= htmlspecialchars($u->bahan, ENT_QUOTES) ?>"
                                                data-tahun="<?= htmlspecialchars($u->tahun_pengadaan, ENT_QUOTES) ?>"
                                                data-tanggal="<?= htmlspecialchars(!empty($u->tanggal_pembelian) ? $u->tanggal_pembelian : '-', ENT_QUOTES) ?>"
                                                data-satuan="<?= htmlspecialchars($u->satuan, ENT_QUOTES) ?>"
                                                data-spesifikasi="<?= htmlspecialchars(!empty($u->spesifikasi) ? $u->spesifikasi : '-', ENT_QUOTES) ?>"
                                                data-catatan="<?= htmlspecialchars(!empty($u->catatan) ? $u->catatan : '-', ENT_QUOTES) ?>"
                                                onclick="isiDetailBarang(this)">
                                            Detail
                                        </button>

                                        <a href="<?= site_url('crud/print_qr/'.$u->id) ?>"
                                           class="btn btn-sm btn-primary btn-action"
                                           target="_blank">
                                            Print
                                        </a>

                                        <?= anchor('crud/edit/'.$u->id,'Edit',[
                                            'class'=>'btn btn-sm btn-warning btn-action'
                                        ]); ?>

                                        <?= anchor('crud/hapus/'.$u->id,'Hapus',[
                                            'class'=>'btn btn-sm btn-danger btn-action',
                                            'onclick'=>"return confirm('Yakin ingin hapus?')"
                                        ]); ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL BARANG -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Detail Barang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="isiDetail"></div>
        </div>
    </div>
</div>

<!-- MODAL FOTO -->
<div class="modal fade" id="modalFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="fotoPreviewModal" src="" class="img-fluid rounded" style="max-height:600px;">
            </div>
        </div>
    </div>
</div>

<!-- MODAL QR -->
<div class="modal fade" id="modalBarcode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview QR Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="barcodePreviewModal" src="" class="img-fluid rounded" style="max-height:450px;">
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisFilter   = document.getElementById('jenis_filter');
    const boxText       = document.getElementById('box_filter_text');
    const boxTanggal    = document.getElementById('box_filter_tanggal');
    const filterText    = document.getElementById('filter_text');
    const filterTanggal = document.getElementById('filter_tanggal');
    const rows          = document.querySelectorAll('#tabel_barang tbody tr');

    function applyFilter() {
        const jenis   = jenisFilter.value;
        const text    = filterText.value.toLowerCase();
        const tanggal = filterTanggal.value.toLowerCase();

        rows.forEach(function(row) {
            const kode = row.querySelector('.col-kode') ? row.querySelector('.col-kode').innerText.toLowerCase() : '';
            const nama = row.querySelector('.col-nama') ? row.querySelector('.col-nama').innerText.toLowerCase() : '';
            const tgl  = row.querySelector('.col-tanggal') ? row.querySelector('.col-tanggal').innerText.toLowerCase() : '';

            let tampil = true;

            if (jenis === 'kode') {
                tampil = (text === '' || kode.includes(text));
            } else if (jenis === 'nama') {
                tampil = (text === '' || nama.includes(text));
            } else if (jenis === 'tanggal') {
                tampil = (tanggal === '' || tgl.includes(tanggal));
            }

            row.style.display = tampil ? '' : 'none';
        });
    }

    jenisFilter.addEventListener('change', function() {
        filterText.value = '';
        filterTanggal.value = '';

        boxText.style.display = (this.value === 'kode' || this.value === 'nama') ? 'block' : 'none';
        boxTanggal.style.display = (this.value === 'tanggal') ? 'block' : 'none';

        applyFilter();
    });

    filterText.addEventListener('input', applyFilter);
    filterTanggal.addEventListener('input', applyFilter);

    window.resetFilter = function() {
        jenisFilter.value = '';
        filterText.value = '';
        filterTanggal.value = '';
        boxText.style.display = 'none';
        boxTanggal.style.display = 'none';

        rows.forEach(function(row) {
            row.style.display = '';
        });
    };

    var atas = document.getElementById('scroll-atas-barang');
    var atasInner = document.getElementById('scroll-atas-inner-barang');
    var bawah = document.getElementById('scroll-bawah-barang');
    var tabel = document.getElementById('tabel_barang');

    function setWidth() {
        if (tabel && atasInner) {
            atasInner.style.width = tabel.scrollWidth + 'px';
        }
    }

    setWidth();
    window.addEventListener('resize', setWidth);

    if (atas && bawah) {
        atas.addEventListener('scroll', function () {
            bawah.scrollLeft = atas.scrollLeft;
        });

        bawah.addEventListener('scroll', function () {
            atas.scrollLeft = bawah.scrollLeft;
        });
    }
});

function isiDetailBarang(button) {
    var fields = [
        ['Kode Barang', button.getAttribute('data-kode')],
        ['Nama Barang', button.getAttribute('data-nama')],
        ['Merk / Model', button.getAttribute('data-merk')],
        ['No Seri', button.getAttribute('data-noseri')],
        ['Ukuran', button.getAttribute('data-ukuran')],
        ['Bahan', button.getAttribute('data-bahan')],
        ['Tahun Pengadaan', button.getAttribute('data-tahun')],
        ['Tanggal Pembelian', button.getAttribute('data-tanggal')],
        ['Satuan', button.getAttribute('data-satuan')],
        ['Spesifikasi', button.getAttribute('data-spesifikasi')],
        ['Catatan', button.getAttribute('data-catatan')]
    ];

    var html = '';

    fields.forEach(function(f) {
        if (f[1] && f[1] !== '-' && f[1] !== '') {
            html += '<div class="detail-row">'
                  + '<span class="detail-label">' + f[0] + '</span>'
                  + '<span class="detail-value">' + f[1] + '</span>'
                  + '</div>';
        }
    });

    document.getElementById('isiDetail').innerHTML = html || '<p class="text-muted">Tidak ada data tambahan.</p>';
}
</script>

<?php $this->load->view('v_footer'); ?>