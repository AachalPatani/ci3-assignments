<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Dynamic page title passed from the controller ($data['page_title']) -->
    <title>
        <?php echo isset($page_title) ? html_escape($page_title) : 'User Management'; ?>
    </title>

    <!-- Font Awesome CSS (icons; references ../webfonts/ relative to css/) -->
    <link rel="stylesheet"
        href="<?php echo base_url('public/assets/css/all.min.css'); ?>">

    <!-- Google Font: Nunito (default font used by SB Admin 2) -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900">

    <!-- SB Admin 2 main theme CSS -->
    <link rel="stylesheet"
        href="<?php echo base_url('public/assets/css/sb-admin-2.min.css'); ?>">

</head>

<body class="<?php echo $this->session->userdata('logged_in') ? 'bg-light' : 'bg-gradient-primary'; ?>">

    <?php if ($this->session->userdata('logged_in')) : ?>
        <!-- Top Navigation Bar (shown only when user is logged in) -->
        <nav class="navbar navbar-expand navbar-dark bg-primary shadow-sm mb-4">
            <div class="container">
                <a class="navbar-brand font-weight-bold" href="<?php echo site_url('dashboard'); ?>">
                    <i class="fas fa-user-shield mr-1"></i> User Portal
                </a>

                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?php echo site_url('dashboard'); ?>">Dashboard</a>
                    </li>
                    <?php if ($this->session->userdata('user_role') === 'admin') : ?>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="<?php echo site_url('admin/users'); ?>">Manage Users</a>
                        </li>
                    <?php else : ?>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="<?php echo site_url('profile/edit'); ?>">Edit Profile</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <!-- Top-right corner: logged-in user's photo/icon, name, and logout link -->
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item mr-3 text-white small d-flex align-items-center">
                        <?php $nav_photo = $this->session->userdata('user_photo'); ?>
                        <?php if (!empty($nav_photo)) : ?>
                            <img src="<?php echo base_url('public/uploads/profiles/' . $nav_photo); ?>"
                                alt="Profile"
                                class="rounded-circle mr-2"
                                style="width: 30px; height: 30px; object-fit: cover;">
                        <?php else : ?>
                            <i class="fas fa-user-circle fa-lg mr-2"></i>
                        <?php endif; ?>
                        <span><?php echo html_escape($this->session->userdata('user_name')); ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-light font-weight-bold" href="<?php echo site_url('logout'); ?>">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    <?php endif; ?>

    <!-- Shared page container (closed in templates/footer.php) -->
    <div class="container">
