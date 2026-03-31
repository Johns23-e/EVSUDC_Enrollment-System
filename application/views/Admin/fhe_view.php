<h2>FHE View</h2>

<?php if(!$selected_student): ?>

<!-- STUDENT LIST -->
<h3>Select Student</h3>

<table border="1" width="100%">
<tr>
    <th>Name</th>
    <th>Action</th>
</tr>

<?php foreach($students as $s): ?>
<tr>
    <td><?= $s->fullname ?></td>
    <td>
        <a href="<?= site_url('admin/fhe_view?student_id='.$s->id) ?>">
            View FHE
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<?php else: ?>

<!-- BACK BUTTON -->
<a href="<?= site_url('admin/fhe_view') ?>">← Back to Students</a>

<h3>Student Info</h3>
<p><strong>Name:</strong> <?= $selected_student->fullname ?></p>
<p><strong>Email:</strong> <?= $selected_student->email ?></p>

<hr>

<!-- CURRENT FHE -->
<h3>Current FHE</h3>

<?php if($current_fhe): ?>
    <p><strong>Status:</strong> Ongoing</p>
    <p><strong>School Year ID:</strong> <?= $current_fhe->school_year_id ?></p>
    <p><strong>Amount:</strong> <?= number_format($current_fhe_amount, 2) ?></p>
<?php else: ?>
    <p>No ongoing FHE</p>
<?php endif; ?>

<hr>

<!-- PREVIOUS FHE -->
<h3>Previous FHE Records</h3>

<?php if(!empty($previous_fhe)): ?>
<table border="1" width="100%">
<tr>
    <th>School Year</th>
    <th>Amount</th>
    <th>Status</th>
</tr>

<?php foreach($previous_fhe as $f): ?>
<tr>
    <td><?= $f->school_year_id ?></td>
    <td><?= $f->amount ?></td>
    <td>Completed</td>
</tr>
<?php endforeach; ?>

</table>
<?php else: ?>
<p>No previous FHE records</p>
<?php endif; ?>

<?php endif; ?>