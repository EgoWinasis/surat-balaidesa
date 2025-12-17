<div class="container-xl px-4 mt-4">
    <div class="row">
        <div class="col-xl-4">
            <!-- Profile picture card-->
            <div class="card mb-4 mb-xl-0">
                <div class="card-header">Profile Picture</div>
                <div class="card-body text-center">
                    <!-- Profile picture image-->
                    <img class="img-account-profile rounded-circle mb-2" src="<?= base_url('upload/profile/' . $this->dt_user->image); ?>" alt="" />
                    <!-- Profile picture help block-->
                    <div class="small font-italic text-muted mb-4">JPEG/JPG/PNG ukuran max 2MB</div>
                    <!-- Profile picture upload button-->
                    <form action="<?= base_url('user/akun/uploadFoto'); ?>" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="previmage" value="<?= $this->dt_user->image; ?>">
                        <div class="mb-3">
                            <input class="form-control" type="file" name="image">
                        </div>
                        <button class="btn btn-primary">Unggah</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-xl-8">
            <!-- Account details card-->
            <div class="card mb-4">
                <div class="card-header">Account Details</div>
                <div class="card-body">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Profile</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Ganti Password</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                            <form action="<?= base_url('user/akun/updateAkun'); ?>" method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Nama<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" value="<?= $this->dt_user->name; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="email" value="<?= $this->dt_user->email; ?>" disabled required>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                            <form action="<?= base_url('user/akun/updatePassword'); ?>" method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Password Lama<span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" name="old_password" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password Baru<span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Ketik Password Baru<span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" name="conf_password" required>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>