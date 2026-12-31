    </div>
    <!-- End of shared page container opened in templates/header.php -->

    <!-- Core jQuery (must load before Bootstrap, Easing, SB Admin 2, and jQuery Validation) -->
    <script src="<?php echo base_url('public/assets/js/jquery.min.js'); ?>"></script>

    <!-- jQuery Validation Plugin (client-side form validation) -->
    <script src="<?php echo base_url('public/assets/js/jquery.validate.min.js'); ?>"></script>

    <!-- Bootstrap Bundle JS (includes Popper.js) -->
    <script src="<?php echo base_url('public/assets/js/bootstrap.bundle.min.js'); ?>"></script>

    <!-- jQuery Easing Plugin (required by SB Admin 2 animations) -->
    <script src="<?php echo base_url('public/assets/js/jquery.easing.min.js'); ?>"></script>

    <!-- SB Admin 2 main JavaScript -->
    <script src="<?php echo base_url('public/assets/js/sb-admin-2.min.js'); ?>"></script>

    <!-- Load optional page-specific JS file passed from controller ($data['page_js']) -->
    <?php if (!empty($page_js)) : ?>
        <script src="<?php echo base_url('public/assets/js/' . $page_js); ?>"></script>
    <?php endif; ?>

</body>

</html>
