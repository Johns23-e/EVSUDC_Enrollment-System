<h2>Student Grade Encoding</h2>

<form id="studentForm" method="get" action="<?= base_url('faculty/student_grade') ?>">

    <select name="student_id" required>
        <option value="">Select Student</option>
        <?php foreach($students as $s): ?>
        <option value="<?= $s->id ?>"
        <?php if(isset($selected_student) && $selected_student == $s->id) echo "selected"; ?>>
        <?= $s->fullname ?>
        </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Load Subjects</button>
</form>


<br><br>

<?php if(!empty($subjects)): ?>
<table border="1" width="100%">
<tr>
<th>Course</th>
<th>Description</th>
<th>Unit</th>
<th>Grade</th>
<th>Remarks</th>
<th>Action</th>
</tr>
<?php foreach($subjects as $sub): ?>
<tr>
<form method="post" action="<?= base_url('faculty/save_grade') ?>">
<td><?= $sub->course_code ?></td>
<td><?= $sub->description ?></td>
<td><?= $sub->unit ?></td>
<td>
<?php if($sub->can_edit): ?>
    <input type="text" name="gwa" value="<?= $sub->gwa ?>">
<?php else: ?>
    <?= $sub->gwa ?>
<?php endif; ?>
</td>
<td>
<?php if($sub->can_edit): ?>
    <input type="text" name="remarks" value="<?= $sub->remarks ?>">
<?php else: ?>
    <?= $sub->remarks ?>
<?php endif; ?>
</td>
<td>
<?php if($sub->can_edit): ?>
<input type="hidden" name="user_id" value="<?= $selected_student ?>">
<input type="hidden" name="enrollment_id" value="<?= $sub->enrollment_id ?>">
<input type="hidden" name="course_code" value="<?= $sub->course_code ?>">
<button type="submit">Save</button>
<?php else: ?>
N/A
<?php endif; ?>
</td>
</form>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>