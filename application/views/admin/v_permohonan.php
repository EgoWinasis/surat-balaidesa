<div class="container-xl px-4 mt-5">
    <!-- Custom page header alternative example-->
    <div class="d-flex justify-content-between align-items-sm-center flex-column flex-sm-row mb-4">
        <div class="me-4 mb-3 mb-sm-0">
            <h1 class="mb-0"><?= $title; ?></h1>
            <div class="small">
                <span class="fw-500 text-primary"><?= date('D'); ?></span>
                &middot; <?= date('F d, Y'); ?> &middot; <?= date('H:m'); ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <h6>Sortir Permohonan Surat</h6>
                <div class="col-sm-4 col-xl-4">
                    <div class="form-group">
                        <label for="by_tahun">Tahun</label>
                        <select class="js-select2 form-control" name="by_tahun" id="by_tahun">
                            <option value="">-- Pilih Tahun --</option>
                            <?php foreach ($tahun as $th) : ?>
                                <option value="<?= $th->tahun; ?>" <?= ($th->tahun == $th_ini) ? 'selected' : ''; ?>>
                                    <?= $th->tahun; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-4 col-xl-4">
                    <div class="form-group">
                        <label for="by_bulan">Bulan</label>
                        <select class="js-select2 form-control" name="by_bulan" id="by_bulan">
                            <option value="">-- Pilih Bulan --</option>
                            <?php foreach (range(1, 12) as $bulan) : ?>
                                <option value="<?= $bulan; ?>" <?= ($bulan == $bln_ini) ? 'selected' : ''; ?>>
                                    <?= bulan($bulan); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3">
    </div>
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="me-4">Daftar Permohonan Surat</h5>
                <div>
                    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#bs-example-modal-md"><i class="fas fa-print"></i></button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Perihal</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($riwayat as $i => $surat) : ?>
                        <tr>
                            <td><?= $i + 1; ?></td>
                            <td><?= $surat->name; ?></td>
                            <td><?= $surat->perihal; ?></td>
                            <td><?= date('d M Y', strtotime($surat->createdAt)); ?></td>
                            <td>
                                <?php if ($surat->status == 0) : ?>
                                    <span class="btn btn-sm btn-warning">Menunggu</span>
                                <?php elseif ($surat->status == 1) : ?>
                                    <span class="btn btn-sm btn-success">Disetujui</span>
                                <?php elseif ($surat->status == 2) : ?>
                                    <span class="btn btn-sm btn-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?= base_url('admin/surat/detail/' . $surat->id); ?>" class="btn btn-info btn-sm" title="Detail"><i class="fa fa-eye"></i></a>

                                    <a href="javascript:void(0)" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modal-status<?= $surat->id; ?>" title="Edit Status"><i class="fa fa-edit"></i></a>

                                    <?php if ($surat->status == 1) : ?>
                                        <a href="<?= base_url('cetak?id=' . $surat->id); ?>" class="btn btn-success btn-sm" target="print" title="Print"><i class="fa fa-print"></i></a>
                                    <?php endif; ?>
                                    <?php if ($surat->status == 0) : ?>
                                        <a href="<?= base_url('admin/surat/deletePermohonan/' . $surat->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin untuk menghapus?');" title="Hapus"><i class="fa fa-trash"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php foreach ($riwayat as $surat) : ?>
    <div id="modal-status<?= $surat->id; ?>" class="modal fade" tabindex="-1" aria-labelledby="bs-example-modal-md" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title">
                        Edit Status
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('admin/surat/updateStatus'); ?>" method="post">
                    <input type="hidden" name="id" value="<?= $surat->id; ?>">
                    <div class="modal-body">
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Nama Pemohon</label>
                            <div class="col-sm-10">
                                <input type="text" value="<?= $surat->name; ?>" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Nomor Surat</label>
                            <div class="col-sm-10">
                                <input type="text" name="nomor" value="<?= $surat->nomor; ?>" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Status</label>
                            <div class="col-sm-10">
                                <select class="form-select" name="status">
                                    <option value="0" <?= ($surat->status == 0) ? 'selected' : ''; ?>>Menunggu</option>
                                    <option value="1" <?= ($surat->status == 1) ? 'selected' : ''; ?>>Disetujui</option>
                                    <option value="2" <?= ($surat->status == 2) ? 'selected' : ''; ?>>Ditolak</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-danger text-danger font-medium waves-effect" data-bs-dismiss="modal">
                            Close
                        </button>
                        <button type="submit" class="btn btn-light-primary font-medium waves-effect" data-bs-dismiss="modal">
                            Save
                        </button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
<?php endforeach; ?>

<div id="bs-example-modal-md" class="modal fade" tabindex="-1" aria-labelledby="bs-example-modal-md" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myModalLabel">
                    Cetak Rekap Permohonan
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/surat/printRekap'); ?>" method="get">
                <div class="modal-body">
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Tanggal Awal</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control datepicker" placeholder="yyyy-mm-dd" name="tanggalAwal" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Tanggal Akhir</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control datepicker" placeholder="yyyy-mm-dd" name="tanggalAkhir" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger font-medium waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary font-medium waves-effect" data-bs-dismiss="modal">Save</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<script>
    let edit_btn = $('.btn-edit');

    $(edit_btn).each(function(i) {
        $(edit_btn[i]).click(function() {
            let id = $(this).data('id');
            let nama = $(this).data('nama');
            let status = $(this).data('status');
            let nomor = $(this).data('nomor');

            console.log(123);

            $('#id').val(id);
            $('#nama').val(nama);
            $('#status').val(status);
            $('#nomor').val(nomor);
        });
    });


    $('#by_tahun').change(function() {
        let tahun = $(this).find(':selected').val();

        if (tahun === '') {
            return 0;
        }

        document.location.href = `<?php echo base_url('admin/surat/permohonanSurat?th_ini=') ?>${tahun}`;
    });

    $('#by_bulan').change(function() {
        let tahun = $('#by_tahun').find(':selected').val();
        let bulan = $(this).find(':selected').val();

        if (bulan === '') {
            return 0;
        }

        document.location.href = `<?php echo base_url('admin/surat/permohonanSurat?th_ini=') ?>${tahun}&bln_ini=${bulan}`;
    });
</script>