<?php echo $this->session->flashdata('message'); ?>
<form method="post" action="<?php echo base_url('welcome/registerStudent'); ?>">
    <input type="number" name="id" placeholder="Student ID" required><br>
    <input type="text" name="fullname" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <button type="submit">Next</button>
</form>