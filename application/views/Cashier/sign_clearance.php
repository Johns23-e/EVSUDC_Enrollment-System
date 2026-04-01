<table border="1" width="100%">
<tr>
    <th>Select</th>
    <th>Student Name</th>
    <th>Tuition</th>
    <th>Misc</th>
    <th>ComLab/Lab</th>
</tr>

<?php foreach($students as $s): ?>
<?php
    $basis = $clearance_basis[$s->id] ?? ['tuition_paid'=>false,'misc_paid'=>false,'comlab_paid'=>false,'all_paid'=>false];
    $isDisabled = !$basis['all_paid'];
?>

<tr>
    <td>
        <input type="checkbox"
               class="clearance-toggle"
               data-id="<?= $s->id ?>"
               <?= isset($signed[$s->id]) && $signed[$s->id] ? 'checked' : '' ?>
               <?= $isDisabled ? 'disabled' : '' ?>>
    </td>
    <td><?= $s->fullname ?></td>
    <td><?= $basis['tuition_paid'] ? 'PAID' : 'UNPAID' ?></td>
    <td><?= $basis['misc_paid'] ? 'PAID' : 'UNPAID' ?></td>
    <td><?= $basis['comlab_paid'] ? 'PAID' : 'UNPAID' ?></td>
</tr>

<?php endforeach; ?>

</table>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$('.clearance-toggle').on('change', function () {
    let student_id = $(this).data('id');
    let is_checked = $(this).is(':checked') ? 1 : 0;

    $.ajax({
        url: "<?= base_url('cashier/toggle_clearance') ?>",
        type: "POST",
        data: {
            student_id: student_id,
            status: is_checked
        },
        success: function (response) {
            try {
                const res = JSON.parse(response);
                if(res.status !== 'success'){
                    alert(res.message || 'Unable to update clearance.');
                    location.reload();
                }
            } catch(e) {
                console.log(response);
            }
        },
        error: function () {
            alert('Error updating clearance');
        }
    });
});
</script>