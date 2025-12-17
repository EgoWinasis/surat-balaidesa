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
        <div class="card-header">Extended DataTables</div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Tanggal Registrasi</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1;
                    foreach ($penduduk as $data) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $data->name; ?></td>
                            <td><?= $data->email; ?></td>
                            <td>
                                <?php if ($data->is_active == 1) : ?>
                                    <span class="badge bg-info">ACTIVE</span>
                                <?php else : ?>
                                    <span class="badge bg-danger">NON ACTIVE</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $data->created_at; ?></td>
                            <td>
                                <a href="<?= base_url('finger/deleteSiswa/' . $data->id); ?>" onclick="return confirm('Hapus data ini?')" class="btn btn-datatable btn-icon btn-danger"><i class="fa-regular fa-trash-can"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>