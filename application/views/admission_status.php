<a href="<?php echo base_url('welcome/admission'); ?>">BACK</a>
<?php if($this->session->flashdata('message')): ?>
    <p style="color:red;"><?php echo $this->session->flashdata('message'); ?></p>
<?php endif; ?>
<!-- Step 1: Enter Email -->
<form method="post" action="<?php echo base_url('welcome/admission_status_req'); ?>">
    Email: <input type="email" name="email" placeholder="Email" required><br>
    <input type="submit" value="Submit">
</form>

<?php if(isset($admission)): ?>
    <?php if($admission === null): ?>
        <p>No record found ❌</p>
    <?php else: ?>
        <p>Full Name: <?php echo $admission['fullname'] ?? 'N/A'; ?></p>
        <p>Email: <?php echo $admission['email'] ?? 'N/A'; ?></p>
        <p>Status: 
            <?php 
                if ($admission['is_approved'] == 0) echo 'Pending. A lot of students are in the queue. We will work on it as soon as possible. Thank you for your patience!';
                elseif ($admission['is_approved'] == 2) echo 'Declined. Thank you for choosing EVSU - Dulag Campus!';
                elseif ($admission['is_approved'] == 1) echo 'Approved. Please create an account with your student id.';
                elseif ($admission['is_approved'] == 3) echo 'Pending Assessment Score. Please request assessment form to take and answer it honestly.';
                elseif ($admission['is_approved'] == 4) echo 'It is still pending. You already submitted your assessment. Don\'t worry, we will work on it as soon as possible.';
                else echo 'No record ❌';
            ?>
        </p>
        <?php if($admission['is_approved'] == 3 && !isset($admission['student_account'])): ?>
            <div onclick='requestAdmission()' style='cursor: pointer;' id='buttonScore'> Request Assessment Score. </div>
        <?php endif; ?>
        <div id="requestedAdmission" style="display:none">
            <?php if(isset($questions)): ?>
            <form method="post" action="<?php echo base_url('welcome/submit_assessment'); ?>">
                <input type="hidden" name="admission_id" value="<?php echo $admission['id']; ?>">
                <?php foreach($questions as $q): ?>
                    <p><strong><?php echo $q['question']; ?></strong></p>
                    <label>
                    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="<?php echo $q['choice_1']; ?>" required>
                    <?php echo $q['choice_1']; ?>
                    </label><br>
                    <label>
                    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="<?php echo $q['choice_2']; ?>">
                    <?php echo $q['choice_2']; ?>
                    </label><br>
                    <label>
                    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="<?php echo $q['choice_3']; ?>">
                    <?php echo $q['choice_3']; ?>
                    </label><br><br>
                <?php endforeach; ?>
                <input type="submit" value="Submit Assessment">
            </form>
            <?php endif; ?>
        </div>
        <?php if($admission['is_approved'] == 1 && !isset($admission['student_account'])): ?>
            <p>Do you want to check your Student ID?</p>
            <button onclick="document.getElementById('verifyStudentIdForm').style.display='block';">Check Student ID</button>

            <div id="verifyStudentIdForm" style="display:none; margin-top:10px;">
                <form method="post" action="<?php echo base_url('welcome/verify_student_id'); ?>">
                    <input type="hidden" name="email" value="<?php echo $admission['email']; ?>">
                    LRN: <input type="text" name="lrn" required><br>
                    Year Graduated: <input type="text" name="year_graduated" required><br>
                    <input type="submit" value="Verify">
                </form>
            </div>
        <?php elseif(isset($admission['student_account'])): ?>
            <p>Student ID: <?php echo $admission['student_account']; ?></p>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>
<script>
    function requestAdmission(){
        document.getElementById('requestedAdmission').style.display = 'block';
        document.getElementById('buttonScore').style.display = 'none';
    }
</script>