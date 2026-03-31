<?php if ($school_year->is_started == 1 && $school_year->is_ended == 0): ?>

    <p><strong>
        SCHOOL YEAR: <?= $school_year->start_year ?> - <?= $school_year->end_year ?> still ongoing.
    </strong></p>

<?php else: ?>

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

<?php endif; ?>