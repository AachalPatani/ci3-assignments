<!-- Outer Row -->
<div class="row justify-content-center">

    <div class="col-xl-10 col-lg-12 col-md-9">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center bg-light">
                        <img src="<?php echo base_url('public/assets/img/undraw_rocket.svg'); ?>"
                            alt="Forgot Password"
                            class="img-fluid p-4">
                    </div>

                    <div class="col-lg-6">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-2">Forgot Your Password?</h1>
                                <p class="mb-4">We get it, stuff happens. Just enter your email address below
                                    and we'll send you a link to reset your password!</p>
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

                            <?php if (!empty($success_message)) : ?>
                                <div class="alert alert-success small" role="alert">
                                    <?php echo html_escape($success_message); ?>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($dev_reset_link)) : ?>
                                <div class="alert alert-warning small" role="alert">
                                    <strong>Local Dev Preview (SMTP not configured):</strong><br>
                                    <a href="<?php echo html_escape($dev_reset_link); ?>" class="alert-link" style="word-break: break-all;">
                                        <?php echo html_escape($dev_reset_link); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <form id="forgotPasswordForm" class="user" method="post" action="<?php echo site_url('auth/forgot_password'); ?>">
                                <div class="form-group">
                                    <input type="email"
                                        class="form-control form-control-user"
                                        id="email"
                                        name="email"
                                        value="<?php echo set_value('email'); ?>"
                                        placeholder="Enter Email Address...">
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Reset Password
                                </button>
                            </form>

                            <hr>
                            <div class="text-center">
                                <a class="small" href="<?php echo site_url('auth/register'); ?>">Create an Account!</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="<?php echo site_url('auth/login'); ?>">Already have an account? Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>