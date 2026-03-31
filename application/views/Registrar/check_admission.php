<h2>Admission Details</h2>

<p><strong>Full Name:</strong> <?php echo $admission['fullname']; ?></p>
<p><strong>Email:</strong> <?php echo $admission['email']; ?></p>
<p><strong>Birthdate:</strong> <?php echo $admission['birthdate']; ?></p>
<p><strong>Contact Number:</strong> <?php echo $admission['contact_number']; ?></p>
<p><strong>Gender:</strong> <?php echo $admission['gender']; ?></p>
<p><strong>LRN:</strong> <?php echo $admission['lrn']; ?></p>
<p><strong>School Graduated:</strong> <?php echo $admission['school_graduated']; ?></p>
<p><strong>Year Graduated:</strong> <?php echo $admission['year_graduated']; ?></p>
<p><strong>Remarks:</strong> <?php echo $admission['remarks']; ?></p>
<p>
    <strong>Good Moral:</strong><br>
    <img src="<?= base_url('uploads/good-moral/' . $admission['good_moral']); ?>" alt="Good Moral" width="200">
</p>
<p>
    <strong>Valid ID:</strong><br>
    <img src="<?= base_url('uploads/valid-id/' . $admission['valid_id']); ?>" alt="Good Moral" width="200">
</p>

<form method="post" action="<?php echo base_url('registrar/process/'.$admission['id']); ?>">
    <label>Status:</label>
    <select name="status" required>
        <option value="1" <?php echo $admission['is_approved']==1?'selected':''; ?>>Approve ✅</option>
        <option value="2" <?php echo $admission['is_approved']==2?'selected':''; ?>>Disapprove ❌</option>
    </select>
    <br><br>
    <label>Remarks:</label><br>
    <textarea name="remarks" rows="4" cols="50"><?php echo $admission['remarks']; ?></textarea>
    <br><br>
    <input type="submit" value="Submit">
</form>

<a href="<?php echo base_url('registrar/admission_check'); ?>">Back to List</a>