<!-- Edit Profile View (loaded between templates/header.php and templates/footer.php) -->
<div class="row justify-content-center">
    <div class="col-xl-7 col-lg-8 col-md-10">
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user-edit mr-2"></i>Edit Profile
                </h5>
            </div>

            <div class="card-body p-4">
                <!-- Flash success / error messages -->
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

                <!-- Server-side validation errors -->
                <?php if (validation_errors()) : ?>
                    <div class="alert alert-danger small" role="alert">
                        <?php echo validation_errors(); ?>
                    </div>
                <?php endif; ?>

                <!-- Profile photo upload error (type, size, or dimension check) -->
                <?php if (!empty($upload_error)) : ?>
                    <div class="alert alert-danger small" role="alert">
                        <?php echo html_escape($upload_error); ?>
                    </div>
                <?php endif; ?>

                <!-- Current profile photo preview -->
                <div class="text-center mb-4">
                    <?php if (!empty($user->profile_photo)) : ?>
                        <img src="<?php echo base_url('public/uploads/profiles/' . $user->profile_photo); ?>"
                            alt="Profile Photo"
                            class="rounded-circle shadow-sm"
                            style="width: 110px; height: 110px; object-fit: cover;">
                    <?php else : ?>
                        <i class="fas fa-user-circle fa-5x text-secondary"></i>
                    <?php endif; ?>
                </div>

                <!-- enctype="multipart/form-data" is required for file uploads -->
                <form method="post" action="<?php echo site_url('profile/edit'); ?>" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="first_name">First Name</label>
                            <input type="text"
                                class="form-control"
                                id="first_name"
                                name="first_name"
                                value="<?php echo set_value('first_name', $user->first_name); ?>">
                        </div>

                        <div class="form-group col-md-6">
                            <label for="last_name">Last Name</label>
                            <input type="text"
                                class="form-control"
                                id="last_name"
                                name="last_name"
                                value="<?php echo set_value('last_name', $user->last_name); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            value="<?php echo set_value('email', $user->email); ?>">
                    </div>

                    <div class="form-group">
                        <label for="profile_photo">Profile Photo (optional)</label>
                        <input type="file"
                            class="form-control-file"
                            id="profile_photo"
                            name="profile_photo"
                            accept=".jpg,.jpeg,.png">
                        <small class="form-text text-muted">
                            Allowed: JPG or PNG | Max size: less than 2 MB | Max dimensions: less than 300px &times; 200px.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save mr-1"></i> Save Changes
                    </button>
                    <a href="<?php echo site_url('dashboard'); ?>" class="btn btn-outline-secondary ml-2">
                        Back to Dashboard
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
