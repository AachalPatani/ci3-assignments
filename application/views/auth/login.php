<!-- Outer Row -->
<div class="row justify-content-center">

    <div class="col-xl-10 col-lg-12 col-md-9">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center bg-light">
                        <img src="<?php echo base_url('public/assets/img/undraw_profile.svg'); ?>"
                            alt="Login"
                            class="img-fluid p-4">
                    </div>

                    <div class="col-lg-6">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
                            </div>

                            <?php if ($this->session->flashdata('success')) : ?>
                                <div class="alert alert-success small" role="alert">
                                    <?php echo html_escape($this->session->flashdata('success')); ?>
                                </div>
                            <?php endif; ?>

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

                            <form id="loginForm" class="user" method="post" action="<?php echo site_url('auth/login'); ?>">
                                <div class="form-group">
                                    <input type="email"
                                        class="form-control form-control-user"
                                        id="email"
                                        name="email"
                                        value="<?php echo set_value('email'); ?>"
                                        placeholder="Enter Email Address...">
                                </div>

                                <div class="form-group">
                                    <input type="password"
                                        class="form-control form-control-user"
                                        id="password"
                                        name="password"
                                        placeholder="Password">
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox small">
                                        <input type="checkbox"
                                            class="custom-control-input"
                                            id="remember"
                                            name="remember"
                                            value="1">
                                        <label class="custom-control-label" for="remember">Remember Me</label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Login
                                </button>
                            </form>

                            <hr>
                            <div class="text-center">
                                <a class="small" href="<?php echo site_url('auth/forgot_password'); ?>">Forgot Password?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="<?php echo site_url('auth/register'); ?>">Create an Account!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>