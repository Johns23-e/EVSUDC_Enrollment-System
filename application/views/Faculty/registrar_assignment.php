<h3>Registrar Student Assignment (A-Z)</h3>

<?php if($this->session->flashdata('success')): ?>
    <p style="color:green;"><?php echo $this->session->flashdata('success'); ?></p>
<?php endif; ?>
<?php if($this->session->flashdata('error')): ?>
    <p style="color:red;"><?php echo $this->session->flashdata('error'); ?></p>
<?php endif; ?>

<form method="post" action="<?php echo base_url('faculty/registrar_assignment'); ?>" style="margin-bottom:20px;">
    <label>Registrar</label>
    <select name="registrar_user_id" required>
        <option value="">Select Registrar</option>
        <?php foreach($registrars as $r): ?>
            <option value="<?php echo $r->id; ?>"><?php echo $r->fullname; ?></option>
        <?php endforeach; ?>
    </select>

    <label>Start Letter</label>
    <input type="text" name="start_letter" maxlength="1" placeholder="A" required>

    <label>End Letter</label>
    <input type="text" name="end_letter" maxlength="1" placeholder="D" required>

    <button type="submit">Save Assignment</button>
</form>

<table border="1" width="100%">
    <tr>
        <th>Registrar</th>
        <th>Range</th>
        <th>Action</th>
    </tr>
    <?php if(!empty($assignments)): ?>
        <?php foreach($assignments as $a): ?>
            <tr>
                <td><?php echo $a->fullname; ?></td>
                <td><?php echo $a->start_letter . ' - ' . $a->end_letter; ?></td>
                <td>
                    <a href="<?php echo base_url('faculty/delete_registrar_assignment/' . $a->id); ?>"
                       onclick="return confirm('Delete this assignment?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="3">No assignments found.</td>
        </tr>
    <?php endif; ?>
</table>

