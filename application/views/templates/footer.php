</div>
    <!-- jQuery -->
    <script src="<?php echo base_url('public/assets/js/jquery.min.js'); ?>"></script>

    <!-- jQuery Validation Plugin -->
    <script src="<?php echo base_url('public/assets/js/jquery.validate.min.js'); ?>"></script>

    <!-- Bootstrap Bundle -->
    <script src="<?php echo base_url('public/assets/js/bootstrap.bundle.min.js'); ?>"></script>

    <!-- jQuery Easing -->
    <script src="<?php echo base_url('public/assets/js/jquery.easing.min.js'); ?>"></script>

    <!-- SB Admin 2 JavaScript -->
    <script src="<?php echo base_url('public/assets/js/sb-admin-2.min.js'); ?>"></script>

    <?php if (!empty($page_js)) : ?>
        <!-- Page-Specific JavaScript -->
        <script src="<?php echo base_url('public/assets/js/' . $page_js); ?>"></script>
    <?php endif; ?>

</body>

</html>