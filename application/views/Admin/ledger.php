<h2>Student Ledger</h2>

<table border="1" width="100%">
<tr>
    <th>Payment ID</th>
    <th>Student</th>
    <th>Fee</th>
    <th>Amount Paid</th>
    <th>Method</th>
    <th>Status</th>
    <th>Reference</th>
    <th>School Year</th>
    <th>Date Paid</th>
</tr>

<?php foreach($payments as $p): ?>
<tr>
    <td><?= $p->payment_id ?></td>
    <td><?= $p->fullname ?></td>
    <td><?= $p->fee_name ?></td>
    <td><?= number_format($p->amount_paid, 2) ?></td>
    <td><?= $p->payment_method ?></td>
    <td><?= $p->payment_status ?></td>
    <td><?= $p->reference_no ?></td>
    <td>
        <?= $p->start_year ?> - <?= $p->end_year ?> (<?= $p->semester ?>)
    </td>
    <td><?= $p->paid_at ?></td>
</tr>
<?php endforeach; ?>

</table>