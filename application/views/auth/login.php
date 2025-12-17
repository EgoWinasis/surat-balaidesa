<div class="row justify-content-center">
    <div class="col-lg-5">
        <!-- Basic login form-->
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header justify-content-center">
                <h3 class="fw-light my-4">Login</h3>
            </div>
            <div class="card-body">
                <!-- Login form-->
                <form method="POST" action="<?= base_url('auth/proses'); ?>" id="form-proses">
                    <input type="hidden" name="cek" value="0" id="cek">
                    <!-- Form Group (email address)-->
                    <div class="mb-3">
                        <label class="small mb-1" for="email">Email</label>
                        <input class="form-control" id="email" type="email" name="email" placeholder="Enter email" />
                    </div>
                    <!-- Form Group (password)-->
                    <div class="mb-3">
                        <label class="small mb-1" for="password">Password</label>
                        <input class="form-control" id="password" type="password" name="password" placeholder="Enter password" />
                    </div>
                    <div class="mb-3 d-none" id="div-otp">
                        <label class="small mb-1" for="otp">Password</label>
                        <input class="form-control" id="otp" type="text" name="otp" placeholder="Enter Kode OTP" />
                    </div>
                    <!-- Form Group (login box)-->
                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                        <a class="small" href="<?= base_url('auth/registrasi'); ?>">Forgot Password?</a>
                        <button type="button" class="btn btn-primary" id="sign-in">Login</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center">
                <div class="small"><a href="<?= base_url('auth/registrasi'); ?>">Need an account? Sign up!</a></div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#sign-in').click(function() {
        const cek = $('#cek').val();
        const email = $('#email').val();
        const password = $('#password').val();

        if (cek == 0) {
            const data = {
                email,
                password
            }

            $.ajax({
                url: "<?= base_url('auth/proses'); ?>",
                type: 'POST',
                dataType: 'json',
                data: data,
                beforeSend: function() {
                    $('#sign-in').attr('disabled', true);
                },
                success: function(result) {
                    if (result.status == true) {
                        if (result.role == 1) {
                            toastr.warning(result.message);

                            $('#cek').val(1);

                            $('#div-otp').removeClass('d-none');
                            $('#otp').val('');
                        } else {
                            toastr.success(result.message);

                            setTimeout(function() {
                                document.location.href = `<?php echo base_url('user') ?>`;
                            }, 3000);
                        }
                    } else {
                        toastr.error(result.message);

                        $('#email').val('');
                        $('#password').val('');

                        $('#div-otp').addClass('d-none');

                        $('#cek').val(0);
                        $('#otp').val('');
                    }
                },
                complete: function() {
                    $('#sign-in').attr('disabled', false);
                }
            });
        } else {
            const otp = $('#otp').val();

            const data = {
                otp
            }

            $.ajax({
                url: "<?= base_url('auth/otp'); ?>",
                type: 'POST',
                dataType: 'json',
                data: data,
                beforeSend: function() {
                    $('#sign-in').attr('disabled', true);
                },
                success: function(result) {
                    if (result.status == true) {
                        toastr.success(result.message);

                        setTimeout(function() {
                            document.location.href = `<?php echo base_url('admin') ?>`;
                        }, 3000);
                    } else {
                        toastr.error(result.message);

                        $('#email').val('');
                        $('#password').val('');

                        $('#div-otp').addClass('d-none');
                        $('#cek').val(0);
                        $('#otp').val('');
                    }
                },
                complete: function() {
                    $('#sign-in').attr('disabled', false);
                }
            });
        }
    });
</script>