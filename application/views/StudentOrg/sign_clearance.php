<table border="1" width="100%">
<tr>
    <th>Select</th>
    <th>Student Name</th>
</tr>

<?php foreach($students as $s): ?>

<tr>
    <td>
        <input type="checkbox"
               class="clearance-toggle"
               data-id="<?= $s->id ?>"
               <?= isset($signed[$s->id]) && $signed[$s->id] ? 'checked' : '' ?>>
    </td>
    <td><?= $s->fullname ?></td>
</tr>

<?php endforeach; ?>

</table>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$('.clearance-toggle').on('change', function () {
    let student_id = $(this).data('id');
    let is_checked = $(this).is(':checked') ? 1 : 0;

    $.ajax({
        url: "<?= base_url('studentorg/toggle_clearance') ?>",
        type: "POST",
        data: {
            student_id: student_id,
            status: is_checked
        },
        success: function (response) {
            console.log(response);
        },
        error: function () {
            alert('Error updating clearance');
        }
    });
});
</script>