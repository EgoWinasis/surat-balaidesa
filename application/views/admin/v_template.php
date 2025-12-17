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
    <div class="card mb-4">
        <div class="card-header">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bs-example-modal-md">Tambah Template</button>
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Perihal</th>
                        <th>Kode</th>
                        <!-- <th>Action</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1;
                    foreach ($surat as $data) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $data->perihal; ?></td>
                            <td><?= $data->kode; ?></td>
                            <!-- <td>
                                <a href="javascript:void(0)" class="badge bg-warning" data-bs-toggle="modal" data-bs-target="#modalUpdate<?= $data->id; ?>"><i class="fas fa-edit"></i></a>
                                <a href="<?= base_url('admin/surat/deleteTemplate/' . $data->id); ?>" class="badge bg-danger" onclick="return confirm('Yakin untuk menghapus?');"><i class="fas fa-times"></i></a>
                            </td> -->
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- modal add -->
<div id="bs-example-modal-md" class="modal fade" tabindex="-1" aria-labelledby="bs-example-modal-md" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myModalLabel">
                    Tambah Template Surat
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/surat/addTemplate'); ?>" method="post">
                <div class="modal-body">
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Perihal</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="perihal" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Kode</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="kode" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-danger text-danger font-medium waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-light-primary font-medium waves-effect" data-bs-dismiss="modal">Save</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<!-- modal edit -->
<?php foreach ($surat as $data) : ?>
    <div id="modalUpdate<?= $data->id; ?>" class="modal fade" tabindex="-1" aria-labelledby="bs-example-modal-md" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="myModalLabel">
                        Edit Template Surat
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('admin/surat/updateTemplate'); ?>" method="post">
                    <input type="hidden" name="id" value="<?= $data->id; ?>">
                    <div class="modal-body">
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Perihali</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="perihal" value="<?= $data->perihal; ?>" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Kode</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="kode" value="<?= $data->kode; ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-danger text-danger font-medium waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-light-primary font-medium waves-effect" data-bs-dismiss="modal">Save</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
<?php endforeach; ?>