<h2>Payment Ledger</h2>

<form method="get">
    <label>Student:</label>
    <select name="student_id">
        <option value="">All</option>
        <?php foreach($students as $s): ?>
            <option value="<?= $s->id ?>" <?= $this->input->get('student_id') == $s->id ? 'selected' : '' ?>>
                <?= $s->fullname ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Fee Type:</label>
    <select name="fee_type">
        <option value="">All</option>
        <option value="TUITION" <?= $this->input->get('fee_type')=='TUITION'?'selected':'' ?>>Tuition</option>
        <option value="LAB" <?= $this->input->get('fee_type')=='LAB'?'selected':'' ?>>Lab</option>
        <option value="COMPUTER" <?= $this->input->get('fee_type')=='COMPUTER'?'selected':'' ?>>COM & LAB</option>
        <option value="MISC" <?= $this->input->get('fee_type')=='MISC'?'selected':'' ?>>Misc</option>
        <option value="ACTIVITY" <?= $this->input->get('fee_type')=='ACTIVITY'?'selected':'' ?>>Activity</option>
        <option value="OTHER" <?= $this->input->get('fee_type')=='OTHER'?'selected':'' ?>>Other</option>
    </select>

    <label>From:</label>
    <input type="date" name="date_from" value="<?= $this->input->get('date_from') ?>">
    <label>To:</label>
    <input type="date" name="date_to" value="<?= $this->input->get('date_to') ?>">

    <button type="submit">Filter</button>
</form>

<br>

<table border="1" width="100%">
    <tr>
        <th>Payment ID</th>
        <th>Student</th>
        <th>Fee Name</th>
        <th>Fee Type</th>
        <th>Amount Paid</th>
        <th>Payment Method</th>
        <th>Status</th>
        <th>Reference No</th>
        <th>Date Paid</th>
    </tr>
    <?php if(!empty($payments)): ?>
        <?php foreach($payments as $p): ?>
        <tr>
            <td><?= $p->payment_id ?></td>
            <td><?= $p->student_name ?></td>
            <td><?= $p->fee_name ?></td>
            <td><?= $p->fee_type ?></td>
            <td>₱<?= number_format($p->amount_paid,2) ?></td>
            <td><?= $p->payment_method ?></td>
            <td><?= $p->payment_status ?></td>
            <td><?= $p->reference_no ?></td>
            <td><?= $p->paid_at ?></td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="9" align="center">No payments found.</td></tr>
    <?php endif; ?>
</table>