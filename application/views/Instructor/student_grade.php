<h3>Your Assigned Courses</h3>

<table border="1">
<tr>
    <th>Code</th>
    <th>Description</th>
    <th>Action</th>
</tr>

<?php foreach($courses as $c): ?>
<tr>
    <td><?= $c->code ?></td>
    <td><?= $c->description ?></td>
    <td>
        <a href="<?= base_url('instructor/view_students/'.$c->code) ?>">
            View Students
        </a>
    </td>
</tr>
<?php endforeach; ?>
</table>