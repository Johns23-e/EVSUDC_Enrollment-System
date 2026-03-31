<h2>Subjects Taken (Accepted)</h2>
<table border="1" width="100%">
<tr>
    <th>Code</th>
    <th>Description</th>
    <th>Unit</th>
    <th>Instructor</th>
    <th>Day</th>
    <th>Time</th>
</tr>

<?php if(!empty($selected)): ?>
<?php foreach($selected as $s): ?>
<tr>
<td><?= $s->course_code ?></td>
<td><?= $s->description ?></td>
<td><?= $s->unit ?></td>
<td><?= $s->instructor_name ?? '-' ?></td>
<td><?= $s->day ?? '-' ?></td>
<td><?= ($s->time_start && $s->time_end) ? $s->time_start.' - '.$s->time_end : '-' ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="6">No accepted subjects.</td>
</tr>
<?php endif; ?>

</table>
<h2>Preselected Courses (Pending)</h2>

<table border="1" width="100%">
<tr>
    <th>Code</th>
    <th>Description</th>
    <th>Unit</th>
</tr>

<?php if(!empty($preselected)): ?>
<?php foreach($preselected as $p): ?>
<tr>
<td><?= $p->course_code ?></td>
<td><?= $p->description ?></td>
<td><?= $p->unit ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="3">No preselected courses.</td>
</tr>
<?php endif; ?>

</table>