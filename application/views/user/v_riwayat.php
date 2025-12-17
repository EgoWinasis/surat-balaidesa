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
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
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
                                    <a href="<?= base_url('user/permohonan/detail/' . $surat->id); ?>" class="btn btn-info btn-sm" title="Detail"><i class="fa fa-eye"></i></a>
                                    <?php if ($surat->status == 1) : ?>
                                        <a href="<?= base_url('cetak?id=' . $surat->id); ?>" class="btn btn-success btn-sm" target="print" title="Print"><i class="fa fa-print"></i></a>
                                    <?php endif; ?>
                                    <?php if ($surat->status == 0) : ?>
                                        <a href="<?= base_url('user/permohonan/delete/' . $surat->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin untuk menghapus?');" title="Hapus"><i class="fa fa-trash"></i></a>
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