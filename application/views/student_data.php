<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

    <h2>Student Management System</h2>

    <?php if ($this->session->flashdata('success')) { ?>
        <p style="color: green;"><?php echo html_escape($this->session->flashdata('success')); ?></p>
    <?php } ?>

    <?php if ($this->session->flashdata('error')) { ?>
        <p style="color: red;"><?php echo html_escape($this->session->flashdata('error')); ?></p>
    <?php } ?>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
            <th>Delete</th>
        </tr>

        <?php foreach ($students as $student) { ?>

        <tr>
            <td><?php echo html_escape($student->id); ?></td>
            <td><?php echo html_escape($student->name); ?></td>
            <td><?php echo html_escape($student->email); ?></td>
            <td><?php echo html_escape($student->course); ?></td>
            <td><a href="<?php echo site_url('student/edit/'.$student->id); ?>">Edit</a></td>
            <!--<td><a href="<?php echo site_url('student/delete/'.$student->id); ?>" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a></td>-->
            <td><form method="post"
                action="<?php echo site_url('student/delete/'.$student->id); ?>">

                <button type="submit"
                        onclick="return confirm('Are you sure you want to delete this student?')">
                    Delete
                </button>

            </form></td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>