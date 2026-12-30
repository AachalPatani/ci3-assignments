<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

    <h2>Add Student</h2>

    <?php echo validation_errors(); ?>

    <form method="post"
          action="<?php echo site_url('student/save'); ?>">

        <label>Name:</label>
        <input type="text" name="name" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>
        <br><br>

        <label>Course:</label>
        <input type="text" name="course" required>
        <br><br>

        <button type="submit">Save Student</button>

    </form>

</body>
</html>