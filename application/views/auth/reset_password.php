<!-- Outer Row -->
<div class="row justify-content-center">

    <div class="col-xl-10 col-lg-12 col-md-9">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center bg-light">
                        <img src="<?php echo base_url('public/assets/img/undraw_rocket.svg'); ?>"
                            alt="Reset Password"
                            class="img-fluid p-4">
                    </div>

                    <div class="col-lg-6">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-2">Reset Your Password</h1>
                                <p class="mb-4">Enter a new password for your account below.</p>
                            </div>

                            <?php if ($this->session->flashdata('error')) : ?>
                                <div class="alert alert-danger small" role="alert">
                                    <?php echo html_escape($this->session->flashdata('error')); ?>
                                </div>
                            <?php endif; ?>

                            <?php if (validation_errors()) : ?>
                                <div class="alert alert-danger small" role="alert">
                                    <?php echo validation_errors(); ?>
                                </div>
                            <?php endif; ?>

                            <form id="resetPasswordForm" class="user" method="post" action="<?php echo site_url('auth/reset_password/' . $token); ?>">
                                <div class="form-group">
                                    <input type="password"
                                        class="form-control form-control-user"
                                        id="password"
                                        name="password"
                                        placeholder="New Password">
                                </div>

                                <div class="form-group">
                                    <input type="password"
                                        class="form-control form-control-user"
                                        id="confirm_password"
                                        name="confirm_password"
                                        placeholder="Confirm New Password">
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Update Password
                                </button>
                            </form>

                            <hr>
                            <div class="text-center">
                                <a class="small" href="<?php echo site_url('auth/login'); ?>">Back to Login</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
