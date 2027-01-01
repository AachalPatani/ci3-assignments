<!-- Registration Page View (loaded between templates/header.php and templates/footer.php) -->
<div class="card o-hidden border-0 shadow-lg my-5">
    <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
            <!-- Left illustration panel (hidden on smaller screens) -->
            <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-center bg-light">
                <img src="<?php echo base_url('public/assets/img/undraw_posting_photo.svg'); ?>"
                    alt="Register"
                    class="img-fluid p-4">
            </div>

            <!-- Right registration form panel -->
            <div class="col-lg-7">
                <div class="p-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                    </div>

                    <!-- Display one-time error message set after a failed registration redirect -->
                    <?php if ($this->session->flashdata('error')) : ?>
                        <div class="alert alert-danger small" role="alert">
                            <?php echo html_escape($this->session->flashdata('error')); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Display CodeIgniter server-side validation errors (from form_validation library) -->
                    <?php if (validation_errors()) : ?>
                        <div class="alert alert-danger small" role="alert">
                            <?php echo validation_errors(); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Display profile photo upload error (type, size, or dimension check) -->
                    <?php if (!empty($upload_error)) : ?>
                        <div class="alert alert-danger small" role="alert">
                            <?php echo html_escape($upload_error); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Added name attributes to every input (first_name, last_name, email, password, confirm_password)
                         because the original template did not include them. Both PHP ($_POST / $this->input->post())
                         and jQuery Validation require the name attribute to identify form fields.
                         enctype="multipart/form-data" is required for the optional profile photo upload. -->
                    <form id="registerForm" class="user" method="post" action="<?php echo site_url('register'); ?>" enctype="multipart/form-data">
                        <div class="form-group row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <!-- set_value() repopulates submitted input after validation failure -->
                                <input type="text"
                                    class="form-control form-control-user"
                                    id="first_name"
                                    name="first_name"
                                    value="<?php echo set_value('first_name'); ?>"
                                    placeholder="First Name">
                            </div>
                            <div class="col-sm-6">
                                <input type="text"
                                    class="form-control form-control-user"
                                    id="last_name"
                                    name="last_name"
                                    value="<?php echo set_value('last_name'); ?>"
                                    placeholder="Last Name">
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="email"
                                class="form-control form-control-user"
                                id="email"
                                name="email"
                                value="<?php echo set_value('email'); ?>"
                                placeholder="Email Address">
                        </div>

                        <div class="form-group row">
                            <!-- Passwords are never repopulated after a failed submission for security -->
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <input type="password"
                                    class="form-control form-control-user"
                                    id="password"
                                    name="password"
                                    placeholder="Password">
                            </div>
                            <div class="col-sm-6">
                                <input type="password"
                                    class="form-control form-control-user"
                                    id="confirm_password"
                                    name="confirm_password"
                                    placeholder="Repeat Password">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="profile_photo" class="small text-muted mb-1">Profile Photo (optional)</label>
                            <input type="file"
                                class="form-control-file small"
                                id="profile_photo"
                                name="profile_photo"
                                accept=".jpg,.jpeg,.png">
                            <small class="form-text text-muted">
                                Allowed: JPG or PNG | Less than 2 MB | Less than 300px &times; 200px.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Register Account
                        </button>
                    </form>

                    <hr>
                    <div class="text-center">
                        <a class="small" href="<?php echo site_url('forgot-password'); ?>">Forgot Password?</a>
                    </div>
                    <div class="text-center">
                        <a class="small" href="<?php echo site_url('login'); ?>">Already have an account? Login!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
