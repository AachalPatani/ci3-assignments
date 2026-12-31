<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Dynamic page title passed from the controller ($data['page_title']) -->
    <title>
        <?php echo isset($page_title) ? $page_title : 'User Authentication'; ?>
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

<body class="bg-gradient-primary">
    <!-- Shared page container (closed in templates/footer.php) -->
    <div class="container">
