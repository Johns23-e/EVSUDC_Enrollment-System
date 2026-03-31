<h3>Instructor Assignments</h3>
<?php if($this->session->flashdata('success')): ?>
<p style="color:green;"><?= $this->session->flashdata('success') ?></p>
<?php endif; ?>
<?php if($this->session->flashdata('error')): ?>
<p style="color:red;"><?= $this->session->flashdata('error') ?></p>
<?php endif; ?>

<a href="<?= site_url('faculty/assignment_create') ?>">Create Assignment</a>
<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Instructor</th>
    <th>Course</th>
    <th>Day</th>
    <th>Start</th>
    <th>End</th>
    <th>School Year</th>
    <th>Actions</th>
</tr>
<?php foreach($assignments as $a): ?>
<tr>
    <td><?= $a->id ?></td>
    <td><?= $a->fullname ?></td>
    <td><?= $a->description ?></td>
    <td><?= $a->day ?></td>
    <td><?= $a->time_start ?></td>
    <td><?= $a->time_end ?></td>
    <td><?= $a->school_year_id ?></td>
    <td>
        <a href="<?= site_url('instructorassignment/edit/'.$a->id) ?>">Edit</a> | 
        <a href="<?= site_url('instructorassignment/delete/'.$a->id) ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>