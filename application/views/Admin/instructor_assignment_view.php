<h2>Instructor Assignments</h2>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Instructor</th>
    <th>Course</th>
    <th>Description</th>
    <th>Day</th>
    <th>Time</th>
    <th>School Year</th>
</tr>

<?php foreach($assignments as $a): ?>
<tr>
    <td><?= $a->id ?></td>
    <td><?= $a->fullname ?></td>
    <td><?= $a->course_code ?></td>
    <td><?= $a->description ?></td>
    <td><?= $a->day ?></td>
    <td><?= $a->time_start ?> - <?= $a->time_end ?></td>
    <td>
        <?= $a->start_year ?> - <?= $a->end_year ?> (<?= $a->semester ?>)
    </td>
</tr>
<?php endforeach; ?>

</table>