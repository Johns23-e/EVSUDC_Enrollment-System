<h3>Students - <?= $course_code ?></h3>

<table border="1">
<tr>
    <th>Name</th>
    <th>GWA</th>
    <th>Remarks</th>
    <th>Action</th>
</tr>

<?php if(!empty($students)): ?>
    <?php foreach($students as $s): ?>

    <tr>
    <form method="post" action="<?= base_url('instructor/save_grade') ?>">
        
        <td><?= $s->fullname ?></td>

        <!-- GWA -->
        <td>
            <input type="number" step="0.01" name="gwa"
                value="<?= isset($s->gwa) ? $s->gwa : '' ?>"
                readonly
                class="gwa-field">
        </td>

        <!-- Remarks -->
        <td>
            <input type="text" name="remarks"
                value="<?= isset($s->remarks) ? $s->remarks : '' ?>"
                readonly
                class="remarks-field">
        </td>

        <td>
            <input type="hidden" name="user_id" value="<?= $s->user_id ?>">
            <input type="hidden" name="enrollment_id" value="<?= $s->enrollment_id ?>">
            <input type="hidden" name="course_code" value="<?= $course_code ?>">

            <button type="button" onclick="enableEdit(this)">Edit</button>
            <button type="submit" style="display:none;">Save</button>
        </td>

    </form>
    </tr>

    <?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="4">No students found</td>
</tr>
<?php endif; ?>
</table>

<script>
function enableEdit(btn) {
    const row = btn.closest('tr');

    row.querySelectorAll('input').forEach(input => {
        if (input.type !== 'hidden') {
            input.removeAttribute('readonly');
        }
    });

    btn.style.display = 'none';
    row.querySelector('button[type="submit"]').style.display = 'inline-block';
}
</script>