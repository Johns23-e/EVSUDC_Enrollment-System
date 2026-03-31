<h2>Enrollments Management</h2>

<form method="post">

    <input type="hidden" name="is_edit" value="<?= isset($edit_enrollment) ? 1 : 0 ?>">
    <input type="hidden" name="id" value="<?= isset($edit_enrollment) ? $edit_enrollment->id : '' ?>">

    <p>Student:</p>
    <select name="student_id" required>
        <?php foreach($users as $u): ?>
            <option value="<?= $u->id ?>"
                <?= (isset($edit_enrollment) && $edit_enrollment->student_id == $u->id) ? 'selected' : '' ?>>
                <?= $u->fullname ?>
            </option>
        <?php endforeach; ?>
    </select>

    <p>School Year:</p>
    <select name="school_year_id" required>
        <?php foreach($school_years as $sy): ?>
            <option value="<?= $sy->id ?>"
                <?= (isset($edit_enrollment) && $edit_enrollment->school_year_id == $sy->id) ? 'selected' : '' ?>>
                <?= $sy->start_year ?> - <?= $sy->end_year ?> (<?= $sy->semester ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <p>Course:</p>
    <select name="course_code">
        <?php foreach($courses as $c): ?>
            <option value="<?= $c->code ?>"
                <?= (isset($edit_enrollment) && $edit_enrollment->course_code == $c->code) ? 'selected' : '' ?>>
                <?= $c->code ?> - <?= $c->description ?>
            </option>
        <?php endforeach; ?>
    </select>

    <p>Department:</p>
    <input type="text" name="department" value="<?= isset($edit_enrollment) ? $edit_enrollment->department : 'IT' ?>">

    <p>Has Paid:</p>
    <select name="has_paid">
        <option value="0">No</option>
        <option value="1" <?= (isset($edit_enrollment) && $edit_enrollment->has_paid=='1')?'selected':'' ?>>Yes</option>
    </select>

    <p>Has Clearance:</p>
    <select name="has_clearance">
        <option value="0">No</option>
        <option value="1" <?= (isset($edit_enrollment) && $edit_enrollment->has_clearance==1)?'selected':'' ?>>Yes</option>
    </select>

    <p>Admission:</p>
    <select name="is_admission">
        <option value="1">Yes</option>
        <option value="0" <?= (isset($edit_enrollment) && $edit_enrollment->is_admission==0)?'selected':'' ?>>No</option>
    </select>

    <p>Accepted:</p>
    <select name="is_accepted">
        <option value="0">No</option>
        <option value="1" <?= (isset($edit_enrollment) && $edit_enrollment->is_accepted==1)?'selected':'' ?>>Yes</option>
    </select>

    <br><br>
    <button type="submit">
        <?= isset($edit_enrollment) ? 'Update' : 'Add' ?>
    </button>

</form>

<hr>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Student</th>
    <th>School Year</th>
    <th>Course</th>
    <th>Dept</th>
    <th>Paid</th>
    <th>Clearance</th>
    <th>Accepted</th>
    <th>Action</th>
</tr>

<?php foreach($enrollments as $e): ?>
<tr>
    <td><?= $e->id ?></td>
    <td><?= $e->student_id ?></td>
    <td><?= $e->school_year_id ?></td>
    <td><?= $e->course_code ?></td>
    <td><?= $e->department ?></td>
    <td><?= $e->has_paid ?></td>
    <td><?= $e->has_clearance ?></td>
    <td><?= $e->is_accepted ?></td>
    <td>
        <a href="?edit=<?= $e->id ?>">Edit</a> |
        <a href="?delete=<?= $e->id ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>