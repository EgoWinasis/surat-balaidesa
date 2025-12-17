<div class="row justify-content-center">
    <div class="col-lg-5">
        <!-- Basic login form-->
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header justify-content-center">
                <h3 class="fw-light my-4">Login</h3>
            </div>
            <div class="card-body">
                <!-- Login form-->
                <form method="POST" action="<?= base_url('auth/otp'); ?>">
                    <!-- Form Group (email address)-->
                    <div class="mb-3">
                        <label class="small mb-1" for="otp">Kode OTP</label>
                        <input class="form-control" id="otp" type="text" name="otp" placeholder="Enter otp" />
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center">
                <div class="small"><a href="<?= base_url('auth/registrasi'); ?>">Need an account? Sign up!</a></div>
            </div>
        </div>
    </div>
</div>