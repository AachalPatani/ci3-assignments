<!-- Protected Dashboard View (accessible only when logged_in session is TRUE) -->
<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-4">
            <div class="card-body p-5 text-center">
                <!-- Escape session output with html_escape() to prevent XSS -->
                <h1 class="h4 text-gray-900 mb-3">
                    Welcome, <?php echo html_escape($this->session->userdata('user_name')); ?>!
                </h1>

                <p class="text-muted mb-4">
                    You are logged in as <strong><?php echo html_escape($this->session->userdata('user_email')); ?></strong>
                    (<span class="text-capitalize"><?php echo html_escape($this->session->userdata('user_role')); ?></span>).
                </p>

                <?php if ($this->session->userdata('user_role') === 'admin') : ?>
                    <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-primary btn-user px-4 mr-2">
                        <i class="fas fa-users mr-1"></i> Manage Users
                    </a>
                <?php else : ?>
                    <a href="<?php echo site_url('profile/edit'); ?>" class="btn btn-primary btn-user px-4 mr-2">
                        <i class="fas fa-user-edit mr-1"></i> Edit Profile
                    </a>
                <?php endif; ?>

                <!-- Triggers Auth::logout() to clear session/cookie and redirect to login -->
                <a href="<?php echo site_url('logout'); ?>" class="btn btn-danger btn-user px-4">
                    <i class="fas fa-sign-out-alt mr-1"></i> Logout
                </a>
            </div>
        </div>
    </div>
</div>
