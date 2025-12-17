<div class="row justify-content-center">
    <div class="col-lg-7">
        <!-- Basic registration form-->
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header justify-content-center">
                <h3 class="fw-light my-4">Buat Akun</h3>
            </div>
            <div class="card-body">
                <!-- Registration form-->
                <form method="POST" action="<?= base_url('auth/registrasi'); ?>">
                    <!-- Form Row-->
                    <div class="mb-3">
                        <label class="small mb-1" for="name">Nama Lengkap</label>
                        <input class="form-control" id="name" type="text" aria-describedby="nameHelp" name="name" placeholder="Masukan nama lengkap..." />
                    </div>
                    <!-- Form Group (email address)            -->
                    <div class="mb-3">
                        <label class="small mb-1" for="inputEmailAddress">Email</label>
                        <input class="form-control" id="inputEmailAddress" type="email" aria-describedby="emailHelp" name="email" placeholder="Masukan alamat email..." />
                    </div>
                    <!-- Form Row    -->
                    <div class="row gx-3">
                        <div class="col-md-6">
                            <!-- Form Group (password)-->
                            <div class="mb-3">
                                <label class="small mb-1" for="inputPassword">Password</label>
                                <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Enter password" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- Form Group (confirm password)-->
                            <div class="mb-3">
                                <label class="small mb-1" for="inputConfirmPassword">Konfirmasi Password</label>
                                <input class="form-control" id="inputConfirmPassword" type="password" name="retype_password" placeholder="Confirm password" />
                            </div>
                        </div>
                    </div>
                    <!-- Form Group (create account submit)-->
                    <button type="submit" class="btn btn-primary btn-block">Buat Akun</button>
                </form>
            </div>
            <div class="card-footer text-center">
                <div class="small"><a href="<?= base_url('auth'); ?>">Sudah punya akun? Kembali ke login</a></div>
            </div>
        </div>
    </div>
</div>