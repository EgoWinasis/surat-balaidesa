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

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4 mb-xl-0">
                <div class="card-header">
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#bs-example-modal-md">Edit Setting</button>
                </div>
                <div class="card-body text-center">
                    <table class="table">
                        <tbody class="text-start">
                            <tr>
                                <td>Nama Lurah</td>
                                <td>: <?= $setting->namaLurah; ?></td>
                            </tr>
                            <tr>
                                <td>Jabatan</td>
                                <td>: <?= $setting->jabatan; ?></td>
                            <tr>
                                <td>Alamat</td>
                                <td>: <?= nl2br($setting->alamat); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<div id="bs-example-modal-md" class="modal fade" tabindex="-1" aria-labelledby="bs-example-modal-md" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myModalLabel">
                    Tambah Template Surat
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/setting/update'); ?>" method="post">
                <input type="hidden" name="id" value="<?= $setting->id; ?>">
                <div class="modal-body">
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Nama Lurah</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="namaLurah" value="<?= $setting->namaLurah; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Jabatan</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="jabatan" value="<?= $setting->jabatan; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Alamat</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" name="alamat" required><?= $setting->alamat; ?></textarea>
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