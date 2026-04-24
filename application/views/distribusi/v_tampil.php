<?php $this->load->view('v_header', ['title'=>'Distribusi Barang']); ?>

<style>
    #scroll-atas-distribusi {
        overflow-x: auto;
        overflow-y: hidden;
        height: 18px;
        margin-bottom: 6px;
    }

#scroll-bawah-distribusi {
    overflow-x: auto;
    overflow-y: visible;
    -webkit-overflow-scrolling: touch;  /* penting untuk iOS */
    touch-action: pan-x pan-y;
    width: 100%;
}

    #tabel_distribusi {
        min-width: 1250px;
        width: 100%;
    }

    #tabel_distribusi th,
    #tabel_distribusi td {
        vertical-align: middle;
        font-size: 13px;
    }

    #tabel_distribusi th {
        text-align: center;
        white-space: nowrap;
    }

    .col-no {
        min-width: 30px;
        max-width: 30px;
        text-align: center;
        font-size: 12px;
    }

    .col-nodis {
        min-width: 95px;
        max-width: 95px;
        white-space: normal;
        word-break: break-word;
        font-size: 12px;
    }

    .col-tanggal {
        min-width: 80px;
        max-width: 80px;
        font-size: 12px;
        text-align: center;
    }

    .col-kode {
        min-width: 100px;
    }

    .col-barang {
        min-width: 120px;
    }

    .col-qty {
        min-width: 45px;
        text-align: center;
        white-space: nowrap;
    }

    .col-puskesmas {
        min-width: 150px;
    }

    .col-keterangan {
        min-width: 100px;
    }

    .col-foto {
        min-width: 70px;
        text-align: center;
    }

    .col-status {
        min-width: 70px;
        text-align: center;
        white-space: nowrap;
    }

    .col-action {
        min-width: 80px;
        text-align: center;
    }

    .kode-box,
    .barang-box,
    .pkm-box,
    .ket-box {
        white-space: normal;
        word-break: break-word;
        line-height: 1.35;
    }

    .jenis-badge {
        display: inline-block;
        margin-top: 4px;
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 12px;
    }

    .text-lantai {
        font-size: 11px;
        color: #6c757d;
    }

    .text-habis {
        font-size: 11px;
        font-weight: 600;
        color: #c69200;
    }

    .foto-thumb {
        width: 58px;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .foto-thumb:hover {
        transform: scale(1.08);
    }

    .btn-detail {
        min-width: 65px;
    }
</style>

<div class="container mt-3">
    <h1 class="text-center mb-4">Data Distribusi Barang</h1>

    <div class="mb-3 text-center">
        <?= anchor('distribusi/tambah','Tambah Distribusi',['class'=>'btn btn-primary']); ?>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row align-items-end">
                <div class="col-md-4 mb-2">
                    <label>Pilih Filter</label>
                    <select id="jenis_filter" class="form-control">
                        <option value="">-- Pilih Filter --</option>
                        <option value="tanggal">Tanggal</option>
                        <option value="kode">Kode Barang</option>
                        <option value="barang">Nama Barang</option>
                        <option value="puskesmas">Nama Puskesmas</option>
                    </select>
                </div>

                <div class="col-md-4 mb-2" id="box_filter_tanggal" style="display:none;">
                    <label>Filter Tanggal</label>
                    <input type="date" id="filter_tanggal" class="form-control">
                </div>

                <div class="col-md-4 mb-2" id="box_filter_text" style="display:none;">
                    <label>Kata Kunci</label>
                    <input type="text" id="filter_text" class="form-control" placeholder="Masukkan kata kunci">
                </div>

                <div class="col-md-4 mb-2">
                    <button type="button" class="btn btn-secondary" onclick="resetFilter()">Reset Filter</button>
                </div>
            </div>
        </div>
    </div>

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

    <!-- SCROLL ATAS -->
    <div id="scroll-atas-distribusi">
        <div id="scroll-atas-inner-distribusi" style="height:1px;"></div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive" id="scroll-bawah-distribusi">
                <table class="table table-bordered table-striped table-hover align-middle mb-0" id="tabel_distribusi">
                    <thead class="table-dark">
                        <tr>
                            <th class="col-no">No</th>
                            <th class="col-nodis">No Distribusi</th>
                            <th class="col-tanggal">Tanggal</th>
                            <th class="col-kode">Kode Barang</th>
                            <th class="col-barang">Nama Barang</th>
                            <th class="col-qty">Qty</th>
                            <th class="col-puskesmas">Puskesmas Asal</th>
                            <th class="col-puskesmas">Puskesmas Tujuan</th>
                            <th class="col-keterangan">Keterangan</th>
                            <th class="col-foto">Foto</th>
                            <th class="col-status">Status</th>
                            <th class="col-action">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($distribusi)): ?>
                            <?php $no = 1; foreach($distribusi as $d): ?>

                            <?php
                                $warna_kuning = (
                                    $d->jenis_distribusi == 'lokasi_ke_lokasi' &&
                                    isset($d->qty_sisa_asal) &&
                                    (int)$d->qty_sisa_asal <= 0
                                );
                            ?>

                            <tr class="<?= $warna_kuning ? 'table-warning' : '' ?>">
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $d->no_distribusi ?></td>
                                <td class="col-tanggal"><?= $d->tanggal ?></td>

                                <td class="col-kode">
                                    <div class="kode-box">
                                        <strong><?= $d->kodebarang ?></strong><br>
                                        <?php if($d->jenis_distribusi == 'stok_bebas_ke_lokasi'): ?>
                                            <span class="badge bg-primary jenis-badge">Stok Bebas</span>
                                        <?php else: ?>
                                            <span class="badge bg-success jenis-badge">Mutasi</span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td class="col-barang">
                                    <div class="barang-box"><?= $d->namabarang ?></div>
                                </td>

                                <td class="text-center"><?= $d->qty_distribusi ?></td>

                                <td class="col-puskesmas">
                                    <div class="pkm-box">
                                        <?= ($d->jenis_distribusi == 'stok_bebas_ke_lokasi') ? 'PKC' : $d->unit_asal ?>

                                        <br>
                                        <?php if($d->jenis_distribusi == 'stok_bebas_ke_lokasi'): ?>
                                            <span class="text-lantai">Ruangan: PKC</span>
                                        <?php else: ?>
                                            <span class="text-lantai"><strong>Ruangan:<?= $d->lokasi_asal ?></strong> </span>
                                            <?php if(!empty($d->lantai_asal)): ?>
                                                <br><span class="text-lantai">Lantai <?= $d->lantai_asal ?></span>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <?php if($warna_kuning): ?>
                                            <br><span class="text-habis">Habis</span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td class="col-puskesmas">
                                    <div class="pkm-box">
                                        <?= $d->unit_tujuan ?>
                                        <br>
                                        <span class="text-lantai"><strong>Ruangan: <?= $d->lokasi_tujuan ?></strong> </span>
                                        <?php if(!empty($d->lantai_tujuan)): ?>
                                            <br><span class="text-lantai">Lantai <?= $d->lantai_tujuan ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="ket-box"><?= !empty($d->keterangan) ? $d->keterangan : '-' ?></div>
                                </td>

                                <td class="text-center">
                                    <?php if(!empty($d->foto_serah_terima)): ?>
                                        <?php $foto = base_url('uploads/distribusi/'.$d->foto_serah_terima); ?>
                                        <img src="<?= $foto ?>"
                                             class="img-thumbnail foto-thumb"
                                             onclick="previewFoto('<?= $foto ?>')">
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center"><?= $d->status ?></td>

                                <td class="text-center">
                                    <a href="<?= site_url('distribusi/detail/'.$d->id_distribusi) ?>" class="btn btn-sm btn-info btn-detail">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="12" class="text-center">Belum ada data distribusi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PREVIEW FOTO -->
<div class="modal fade" id="modalFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="imgPreviewFoto" src="" class="img-fluid" style="max-height:600px;">
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisFilter = document.getElementById('jenis_filter');
    const boxTanggal = document.getElementById('box_filter_tanggal');
    const boxText = document.getElementById('box_filter_text');
    const filterTanggal = document.getElementById('filter_tanggal');
    const filterText = document.getElementById('filter_text');
    const rows = document.querySelectorAll('#tabel_distribusi tbody tr');

    function applyFilter() {
        const jenis = jenisFilter.value;
        const tanggal = filterTanggal.value.toLowerCase();
        const text = filterText.value.toLowerCase();

        rows.forEach(function(row) {
            const textTanggal = row.querySelector('.col-tanggal') ? row.querySelector('.col-tanggal').innerText.toLowerCase() : '';
            const textKode = row.querySelector('.col-kode') ? row.querySelector('.col-kode').innerText.toLowerCase() : '';
            const textPuskesmas = Array.from(row.querySelectorAll('.col-puskesmas')).map(el => el.innerText.toLowerCase()).join(' ');
            const textBarang = row.querySelector('.col-barang') ? row.querySelector('.col-barang').innerText.toLowerCase() : '';

            let tampil = true;

            if (jenis === 'tanggal') {
                tampil = (tanggal === '' || textTanggal.includes(tanggal));
            } else if (jenis === 'kode') {
                tampil = (text === '' || textKode.includes(text));
            } else if (jenis === 'barang') {
                tampil = (text === '' || textBarang.includes(text));
            } else if (jenis === 'puskesmas') {
                tampil = (text === '' || textPuskesmas.includes(text));
            }

            row.style.display = tampil ? '' : 'none';
        });
    }

    jenisFilter.addEventListener('change', function() {
        filterTanggal.value = '';
        filterText.value = '';

        if (this.value === 'tanggal') {
            boxTanggal.style.display = 'block';
            boxText.style.display = 'none';
        } else if (this.value === 'kode' || this.value === 'barang' || this.value === 'puskesmas') {
            boxTanggal.style.display = 'none';
            boxText.style.display = 'block';
        } else {
            boxTanggal.style.display = 'none';
            boxText.style.display = 'none';
        }

        applyFilter();
    });

    filterTanggal.addEventListener('input', applyFilter);
    filterText.addEventListener('input', applyFilter);

    window.resetFilter = function() {
        jenisFilter.value = '';
        filterTanggal.value = '';
        filterText.value = '';
        boxTanggal.style.display = 'none';
        boxText.style.display = 'none';

        rows.forEach(function(row) {
            row.style.display = '';
        });
    };

    // SYNC SCROLL ATAS & BAWAH
    var atas = document.getElementById('scroll-atas-distribusi');
    var atasInner = document.getElementById('scroll-atas-inner-distribusi');
    var bawah = document.getElementById('scroll-bawah-distribusi');
    var tabel = document.getElementById('tabel_distribusi');

    function setWidth() {
        if (tabel) {
            atasInner.style.width = tabel.scrollWidth + 'px';
        }
    }

    setWidth();
    window.addEventListener('resize', setWidth);

    atas.addEventListener('scroll', function () {
        bawah.scrollLeft = atas.scrollLeft;
    });

    bawah.addEventListener('scroll', function () {
        atas.scrollLeft = bawah.scrollLeft;
    });
});

function previewFoto(src){
    var imgEl = document.getElementById('imgPreviewFoto');
    var modalEl = document.getElementById('modalFoto');
    imgEl.src = '';
    imgEl.src = src + '?t=' + new Date().getTime();
    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
}
</script>

<?php $this->load->view('v_footer'); ?>