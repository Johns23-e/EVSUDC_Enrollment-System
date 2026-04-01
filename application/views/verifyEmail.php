<section class="page-shell">
    <div class="page-hero">
        <h2>Confirm Student Information</h2>
        <p>Review your profile details before creating your account password.</p>
    </div>

    <?php if(!empty($this->session->flashdata('message'))) { ?>
        <div class="alert alert-error"><?php echo $this->session->flashdata('message'); ?></div>
    <?php } ?>

    <div class="card" id='is_valid' style='display: block'>
        <span class="metal-chip">Account Confirmation</span>
        <h3>Student Information</h3>
        <div class="grid-2">
            <div class="field"><label>Full Name</label><input type="text" value="<?php echo $fullname; ?>" readonly></div>
            <div class="field"><label>Email</label><input type="text" value="<?php echo $email; ?>" readonly></div>
            <div class="field"><label>Student ID</label><input type="text" value="<?php echo $id; ?>" readonly></div>
            <div class="field"><label>Role</label><input type="text" value="<?php echo $role; ?>" readonly></div>
        </div>
        <br>
        <p class="muted">Is your information correct?</p>
        <button type="button" class="btn-primary" onclick="correctInfo()">Yes, Continue</button>
        <a class="btn-primary btn-secondary" href="<?php echo site_url('welcome/register'); ?>">No, Go Back</a>
    </div>

    <div class="card" id='passwordVerify' style='display: none'>
        <span class="metal-chip">Security Setup</span>
        <h3>Create Password</h3>
        <button type="button" class="btn-primary btn-secondary" onclick="notCorrect()">Back</button>
        <br><br>
        <form action="<?php echo site_url('welcome/save'); ?>" method='post'>
            <div class="grid-2">
                <div class="field">
                    <label>Password</label>
                    <input type='password' name='password' required>
                </div>
                <div class="field">
                    <label>Verify Password</label>
                    <input type='password' name='verifypassword' required>
                </div>
            </div>
            <input type='text' value='<?php echo $fullname?>' name='fullname' hidden>
            <input type='email' value='<?php echo $email?>' name='email' hidden>
            <input type='text' value='<?php echo $id?>' name='id' hidden>
            <input type='text' value='<?php echo $role?>' name='role' hidden>
            <br>
            <button type="submit" class="btn-primary">Save Account</button>
        </form>
    </div>
</section>
<script>
    function correctInfo(){
        document.getElementById('passwordVerify').style.display = 'block';
        document.getElementById('is_valid').style.display = 'none';
    }
    function notCorrect(){
        document.getElementById('passwordVerify').style.display = 'none';
        document.getElementById('is_valid').style.display = 'block';
    }
</script>