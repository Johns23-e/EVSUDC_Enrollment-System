<h2>Course</h2>

<table border="1" width="100%">
    <tr>
        <th>Code</th>
        <th>Description</th>
        <th>Unit</th>
        <th>Prerequisite</th>
        <th>Type</th>
        <th>Year Level</th>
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
            <a href="<?= base_url('faculty/edit/'.$c->code) ?>">Edit</a> |
            <a href="<?= base_url('faculty/delete/'.$c->code) ?>" onclick="return confirm('Delete this subject?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<hr>
<h3>Add Subject</h3>

<form method="post" action="<?= base_url('faculty/add') ?>">

    Code <br>
    <input type="text" name="code" required><br><br>

    Description <br>
    <input type="text" name="description" required><br><br>

    Unit <br>
    <input type="number" name="unit" required><br><br>

    Prerequisite <br>
    <select name="prerequisite">
        <option value="">None</option>
        <?php foreach($courses as $c): ?>
            <option value="<?= $c->code ?>"><?= $c->code ?></option>
        <?php endforeach; ?>
    </select><br><br>

    Subject Type <br>
    <select name="subject_type" required>
        <option value="MAJOR">Major</option>
        <option value="MINOR">Minor</option>
    </select><br><br>

    Year Level <br>
    <select name="year_level" required>
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
    </select><br><br>

    <button type="submit">Add Subject</button>

</form>