<!-- Admin User Management View (loaded between templates/header.php and templates/footer.php) -->
<div class="card shadow-sm border-0 mb-5">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-users mr-2"></i>Manage Users
            <span class="badge badge-secondary ml-2"><?php echo (int) $total_rows; ?></span>
        </h5>

        <!-- Search form (GET request so search term stays in URL for pagination) -->
        <form method="get" action="<?php echo site_url('admin/users'); ?>" class="form-inline mt-2 mt-md-0">
            <div class="input-group input-group-sm">
                <input type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search name or email..."
                    value="<?php echo html_escape($search); ?>">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <?php if ($search !== '') : ?>
                        <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body">
        <!-- Flash messages for admin actions (e.g., delete success/error) -->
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

        <!-- Placeholder for AJAX status toggle feedback messages (wired in Step 4) -->
        <div id="ajaxMessage" class="d-none"></div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="min-width: 250px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)) : ?>
                        <?php foreach ($users as $user) : ?>
                            <?php $is_active = ($user->status === 'active'); ?>
                            <tr id="user-row-<?php echo (int) $user->id; ?>">
                                <td><?php echo html_escape($user->first_name); ?></td>
                                <td><?php echo html_escape($user->last_name); ?></td>
                                <td><?php echo html_escape($user->email); ?></td>
                                <td class="text-center">
                                    <span id="status-badge-<?php echo (int) $user->id; ?>"
                                        class="badge <?php echo $is_active ? 'badge-success' : 'badge-secondary'; ?>">
                                        <?php echo html_escape(ucfirst($user->status)); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <!-- Change Status (jQuery AJAX toggle) -->
                                    <button type="button"
                                        class="btn btn-sm <?php echo $is_active ? 'btn-warning' : 'btn-success'; ?> btn-toggle-status"
                                        data-id="<?php echo (int) $user->id; ?>"
                                        data-url="<?php echo site_url('admin/toggle_status/' . (int) $user->id); ?>">
                                        <?php echo $is_active ? 'Set Inactive' : 'Set Active'; ?>
                                    </button>

                                    <!-- View user details modal trigger (jQuery AJAX) -->
                                    <button type="button"
                                        class="btn btn-sm btn-info btn-view-user"
                                        data-id="<?php echo (int) $user->id; ?>"
                                        data-url="<?php echo site_url('admin/view_user/' . (int) $user->id); ?>">
                                        View
                                    </button>

                                    <!-- Delete user (POST form with confirmation wired in Step 4) -->
                                    <?php if ((int) $user->id !== (int) $this->session->userdata('user_id')) : ?>
                                        <form method="post"
                                            action="<?php echo site_url('admin/delete_user/' . (int) $user->id); ?>"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No users found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (!empty($pagination_links)) : ?>
        <div class="card-footer bg-white">
            <?php echo $pagination_links; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Bootstrap 4 Modal: View Single User Details -->
<div class="modal fade" id="viewUserModal" tabindex="-1" role="dialog" aria-labelledby="viewUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="viewUserModalLabel">
                    <i class="fas fa-user mr-2"></i>User Details
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <!-- Profile photo (shown if uploaded) or default icon -->
                <img id="modalUserPhoto"
                    src=""
                    alt="Profile Photo"
                    class="rounded-circle mb-3 d-none"
                    style="width: 100px; height: 100px; object-fit: cover;">
                <div id="modalUserIcon" class="mb-3 text-secondary">
                    <i class="fas fa-user-circle fa-5x"></i>
                </div>

                <table class="table table-sm table-bordered text-left mb-0">
                    <tbody>
                        <tr>
                            <th style="width: 35%;">First Name</th>
                            <td id="modalFirstName"></td>
                        </tr>
                        <tr>
                            <th>Last Name</th>
                            <td id="modalLastName"></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td id="modalEmail"></td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td id="modalRole"></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><span id="modalStatus" class="badge"></span></td>
                        </tr>
                        <tr>
                            <th>Joined On</th>
                            <td id="modalCreatedAt"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
