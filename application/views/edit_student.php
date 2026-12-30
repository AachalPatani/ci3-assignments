<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="post"
      action="<?php echo site_url('student/update'); ?>">

    <input type="hidden" name="id"
           value="<?php echo html_escape($student->id); ?>">

    <label>Name:</label>
    <input type="text" name="name"
           value="<?php echo html_escape($student->name); ?>"
           required>

    <br><br>

    <label>Email:</label>
    <input type="email" name="email"
           value="<?php echo html_escape($student->email); ?>"
           required>

    <br><br>

    <label>Course:</label>
    <input type="text" name="course"
           value="<?php echo html_escape($student->course); ?>"
           required>

    <br><br>

    <button type="submit">Update Student</button>

</form>

</body>
</html>