<h2>Course Management</h2>

<!-- FORM -->
<form method="post">

    <input type="hidden" name="is_edit" value="<?= isset($edit_course) ? 1 : 0 ?>">

    <p>Code:</p>
    <input type="text" name="code" 
           value="<?= isset($edit_course) ? $edit_course->code : '' ?>" 
           <?= isset($edit_course) ? 'readonly' : '' ?> required>

    <p>Description:</p>
    <input type="text" name="description" 
           value="<?= isset($edit_course) ? $edit_course->description : '' ?>" required>

    <p>Unit:</p>
    <input type="number" name="unit" 
           value="<?= isset($edit_course) ? $edit_course->unit : '' ?>" required>

    <p>Prerequisite:</p>
    <input type="text" name="prerequisite" 
           value="<?= isset($edit_course) ? $edit_course->prerequisite : '' ?>">

    <p>Subject Type:</p>
    <select name="subject_type">
        <option value="MAJOR" <?= (isset($edit_course) && $edit_course->subject_type=='MAJOR')?'selected':'' ?>>MAJOR</option>
        <option value="MINOR" <?= (isset($edit_course) && $edit_course->subject_type=='MINOR')?'selected':'' ?>>MINOR</option>
    </select>

    <p>Year Level:</p>
    <input type="number" name="year_level" min="1" max="5"
           value="<?= isset($edit_course) ? $edit_course->year_level : 1 ?>">

    <br><br>
    <button type="submit">
        <?= isset($edit_course) ? 'Update' : 'Add' ?>
    </button>

</form>

<hr>

<!-- TABLE -->
<table border="1" width="100%">
<tr>
    <th>Code</th>
    <th>Description</th>
    <th>Unit</th>
    <th>Prerequisite</th>
    <th>Type</th>
    <th>Year</th>
    <th>Action</th>
</tr>

<?php foreach($courses as $c): ?>
<tr>
    <td><?= $c->code ?></td>
    <td><?= $c->description ?></td>
    <td><?= $c->unit ?></td>
    <td><?= $c->prerequisite ?></td>
    <td><?= $c->subject_type ?></td>
    <td><?= $c->year_level ?></td>
    <td>
        <a href="?edit=<?= $c->code ?>">Edit</a> |
        <a href="?delete=<?= $c->code ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>