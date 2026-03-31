<?php if(!$school_year): ?>

<h3>School Year hasn't started yet. Please relax.</h3>

<?php else: ?>
<h2>Free Higher Education Form</h2>

<form method="post" action="<?php echo base_url('student/generate'); ?>">

<h3>1. Student Type</h3>
<select name="student_type" required>
<option value="Continuing">Continuing</option>
<option value="New">New</option>
<option value="Transferee">Transferee</option>
</select>

<br><br>

<h3>2. Voluntary Contribution</h3>

<input type="radio" name="voluntary" value="yes" required>
I am voluntarily contributing an amount of
<input type="text" name="amount_words">
(PhP <input type="number" name="amount_number">)
for the academic period <?php echo $semester . ' / ' . $school_year_text; ?>.

<br><br>

<input type="radio" name="voluntary" value="no">
I am not having my voluntary contribution for the academic period
<?php echo $semester . ' / ' . $school_year_text; ?>.

<br><br>
<h3>3. Parent / Guardian Name</h3>
<input type="text" name="guardian_name" required>

<br><br>

<h3>4. Relationship</h3>
<input type="text" name="relationship" required>

<br><br>

<button type="submit">Generate FHE Certificate</button>

</form>
<?php endif; ?>