<?php echo $this->session->flashdata('message'); ?>
<div id='is_valid' style='display: block'>
    <h3>Student Information</h3>
    Full Name: <?php echo $fullname; ?><br>
    Email: <?php echo $email; ?><br>
    Student ID: <?php echo $id; ?><br>
    Role: <?php echo $role; ?><br>

    Is your Information correct?<br>
    <a onclick="correctInfo()" style='cursor: pointer'>Yes</a>
    <a href="<?php echo base_url('welcome/register'); ?>">No</a>
</div>
<div id='passwordVerify' style='display: none'>
    <a onclick="notCorrect()">Back</a><br><br>
    Add your password:<br>
    <form action="<?php echo base_url('welcome/save'); ?>" method='post'>
        Password: <input type='password' name='password' required>
        Verify Password: <input type='password' name='verifypassword' required>
        <input type='text' value='<?php echo $fullname?>' name='fullname' hidden>
        <input type='email' value='<?php echo $email?>' name='email' hidden>
        <input type='text' value='<?php echo $id?>' name='id' hidden>
        <input type='text' value='<?php echo $role?>' name='role' hidden>
        <input type='submit'>
    </form>
</div>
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