<h2>Login</h2>
<?php if(!empty($this->session->flashdata('error'))) { ?>
    <div class="alert alert-success">
        <?php echo $this->session->flashdata('error'); ?>
    </div>
<?php } ?>
<?php echo $this->session->flashdata('message'); ?>
<form method="post" action="<?php echo base_url('welcome/login'); ?>">
    <input type="text" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>