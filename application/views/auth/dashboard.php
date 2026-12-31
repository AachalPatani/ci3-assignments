<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-5 text-center">
                <h1 class="h4 text-gray-900 mb-3">
                    Welcome, <?php echo html_escape($this->session->userdata('user_name')); ?>!
                </h1>

                <p class="text-muted mb-4">
                    You are logged in as <strong><?php echo html_escape($this->session->userdata('user_email')); ?></strong>.
                </p>

                <a href="<?php echo site_url('auth/logout'); ?>" class="btn btn-danger btn-user px-5">
                    Logout
                </a>
            </div>
        </div>
    </div>
</div>
