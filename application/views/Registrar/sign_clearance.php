<?php if ($school_year->is_started == 1 && $school_year->is_ended == 0): ?>

    <p><strong>
        SCHOOL YEAR: <?= $school_year->start_year ?> - <?= $school_year->end_year ?> still ongoing.
    </strong></p>

<?php else: ?>

    <?php if(!empty($assignment_notice)): ?>
        <p style="color:#b42318; font-weight:700;"><?php echo $assignment_notice; ?></p>
    <?php endif; ?>

    <table border="1" width="100%">
        <tr>
            <th>Select</th>
            <th>Student Name</th>
            <th>Faculty</th>
            <th>Cashier</th>
        </tr>

        <?php foreach($students as $s): ?>
        <?php
            $basis = $clearance_basis[$s->id] ?? ['faculty_signed'=>false,'cashier_signed'=>false,'ready'=>false];
            $isDisabled = !$basis['ready'];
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
            <td><?= $basis['faculty_signed'] ? 'SIGNED' : 'PENDING' ?></td>
            <td><?= $basis['cashier_signed'] ? 'SIGNED' : 'PENDING' ?></td>
        </tr>
        <?php endforeach; ?>

    </table>

<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('.clearance-toggle').on('change', function () {
    let student_id = $(this).data('id');
    let is_checked = $(this).is(':checked') ? 1 : 0;

    $.ajax({
        url: "<?= base_url('registrar/toggle_clearance') ?>",
        type: "POST",
        data: {
            student_id: student_id,
            status: is_checked
        },
        success: function (response) {
            try {
                const res = JSON.parse(response);
                if (res.status !== 'success') {
                    alert(res.message || 'Unable to update clearance');
                    location.reload();
                }
            } catch (e) {
                console.log(response);
            }
        },
        error: function () {
            alert('Error updating clearance');
        }
    });
});
</script>