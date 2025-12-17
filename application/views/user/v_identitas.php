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

    <?php if ($identitas) : ?>
        <div class="row">
            <div class="col-md">
                <div class="card">
                    <div class="card-header">
                        <h5>Identitas Pribadi</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('user/identitas/updateIdentitas'); ?>" method="POST" id="updateIdentitas">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nama_lengkap" value="<?= $identitas->nama_lengkap; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">NIK<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nik" value="<?= $identitas->nik; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Nomor Kartu Keluarga<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="no_kk" value="<?= $identitas->no_kk; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Tempat Lahir<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="tempat_lahir" value="<?= $identitas->tempat_lahir; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Lahir<span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="tanggal_lahir" value="<?= $identitas->tanggal_lahir; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Agama<span class="text-danger">*</span></label>
                                        <select class="form-select" name="agama" required>
                                            <option value="">-- Pilih Agama --</option>
                                            <option value="Islam" <?= ($identitas->agama == "Islam" ? 'selected' : ''); ?>>Islam</option>
                                            <option value="Kristen" <?= ($identitas->agama == "Kristen" ? 'selected' : ''); ?>>Kristen</option>
                                            <option value="Hindu" <?= ($identitas->agama == "Hindu" ? 'selected' : ''); ?>>Hindu</option>
                                            <option value="Budha" <?= ($identitas->agama == "Budha" ? 'selected' : ''); ?>>Budha</option>
                                            <option value="Katolik" <?= ($identitas->agama == "Katolik" ? 'selected' : ''); ?>>Katolik</option>
                                            <option value="Khonghucu" <?= ($identitas->agama == "Khonghucu" ? 'selected' : ''); ?>>Khonghucu</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Jenis Kelamin<span class="text-danger">*</span></label>
                                        <select class="form-select" name="jenis_kelamin">
                                            <option value="">-- Pilih Jenis Kelamin --</option>
                                            <option value="Laki-laki" <?= ($identitas->jenis_kelamin == "Laki-laki" ? 'selected' : ''); ?>>Laki-laki</option>
                                            <option value="Perempuan" <?= ($identitas->jenis_kelamin == "Perempuan" ? 'selected' : ''); ?>>Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status Kawin<span class="text-danger">*</span></label>
                                        <select class="form-select" name="status_kawin">
                                            <option value="">-- Pilih Status Kawin --</option>
                                            <option value="Kawin" <?= ($identitas->status_kawin == "Kawin" ? 'selected' : ''); ?>>Kawin</option>
                                            <option value="Belum Kawin" <?= ($identitas->status_kawin == "Belum Kawin" ? 'selected' : ''); ?>>Belum Kawin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Golongan Darah <span class="text-muted">(opsional)</span></label>
                                        <select class="form-select" name="golongan_darah">
                                            <option value="">-- Pilih Golongan Darah --</option>
                                            <option value="A" <?= ($identitas->golongan_darah == "A" ? 'selected' : ''); ?>>A</option>
                                            <option value="AB" <?= ($identitas->golongan_darah == "AB" ? 'selected' : ''); ?>>AB</option>
                                            <option value="B" <?= ($identitas->golongan_darah == "B" ? 'selected' : ''); ?>>B</option>
                                            <option value="O" <?= ($identitas->golongan_darah == "O" ? 'selected' : ''); ?>>O</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">RT<span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="rt" value="<?= $identitas->rt; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">RW<span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="rw" value="<?= $identitas->rw; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Kelurahan<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="kelurahan" value="<?= $identitas->kelurahan; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Kecamatan<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="kecamatan" value="<?= $identitas->kecamatan; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Alamat<span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="alamat" required><?= $identitas->alamat; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agree" name="agree" required>
                                        <label class="form-check-label" for="agree">
                                            Saya menyetujui data ini dengan sebenarnya
                                        </label>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary mt-2">SIMPAN</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php else : ?>
        <div class="row">
            <div class="col-md">
                <div class="card">
                    <div class="card-header">
                        <h5>Identitas Pribadi</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('user/identitas/addIdentitas'); ?>" method="POST" id="addIdentitas">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nama_lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">NIK<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nik" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Nomor Kartu Keluarga<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="no_kk" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Tempat Lahir<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="tempat_lahir" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Lahir<span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="tanggal_lahir" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Agama<span class="text-danger">*</span></label>
                                        <select class="form-select" name="agama" required>
                                            <option value="">-- Pilih Agama --</option>
                                            <option value="Islam">Islam</option>
                                            <option value="Kristen">Kristen</option>
                                            <option value="Hindu">Hindu</option>
                                            <option value="Budha">Budha</option>
                                            <option value="Katolik">Katolik</option>
                                            <option value="Khonghucu">Khonghucu</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Jenis Kelamin<span class="text-danger">*</span></label>
                                        <select class="form-select" name="jenis_kelamin" required>
                                            <option value="">-- Pilih Jenis Kelamin --</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status Kawin<span class="text-danger">*</span></label>
                                        <select class="form-select" name="status_kawin" required>
                                            <option value="">-- Pilih Status Kawin --</option>
                                            <option value="Kawin">Kawin</option>
                                            <option value="Belum Kawin">Belum Kawin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Golongan Darah <span class="text-muted">(opsional)</span></label>
                                        <select class="form-select" name="golongan_darah">
                                            <option value="">-- Pilih Golongan Darah --</option>
                                            <option value="A">A</option>
                                            <option value="AB">AB</option>
                                            <option value="B">B</option>
                                            <option value="O">O</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">RT<span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="rt" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">RW<span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="rw" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Kelurahan<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="kelurahan" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Kecamatan<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="kecamatan" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Alamat<span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="alamat" required></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agree" name="agree" required>
                                        <label class="form-check-label" for="agree">
                                            Saya menyetujui data ini dengan sebenarnya
                                        </label>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary mt-2">SIMPAN</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    $(document).ready(function() {
        $("#addIdentitas").validate({
            rules: {
                data: {
                    required: true
                },
                agree: {
                    required: true
                }
            },
            errorPlacement: function(error, element) {},
            highlight: function(element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            }
        });
        $("#updateIdentitas").validate({
            rules: {
                data: {
                    required: true
                },
                agree: {
                    required: true
                }
            },
            errorPlacement: function(error, element) {},
            highlight: function(element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            }
        });
    });
</script>