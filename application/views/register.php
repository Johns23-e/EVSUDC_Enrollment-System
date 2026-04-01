<section class="page-shell">
    <div class="page-hero">
        <h2>Create Student Account</h2>
        <p>Verify your student information to proceed with secure account registration.</p>
    </div>

    <div class="public-split">
        <aside class="showcase-panel">
            <span class="metal-chip">Registration</span>
            <h3>Student Identity Check</h3>
            <p>To protect your account, we verify your student ID, full name, and email before password setup.</p>
        </aside>
        <div class="card">
            <h3>Student Verification</h3>
            <?php if(!empty($this->session->flashdata('message'))) { ?>
                <div class="alert alert-error"><?php echo $this->session->flashdata('message'); ?></div>
            <?php } ?>
            <form method="post" action="<?php echo site_url('welcome/registerStudent'); ?>">
                <div class="field">
                    <label for="student_id">Student ID</label>
                    <input id="student_id" type="text" name="id" placeholder="e.g. 2023-00145" pattern="^\d{4}-\d{5}$" title="Use format YYYY-##### (example: 2023-00145)" required>
                </div>
                <br>
                <div class="field">
                    <label for="fullname">Full Name</label>
                    <input id="fullname" type="text" name="fullname" placeholder="Enter full name" required>
                </div>
                <br>
                <div class="field">
                    <label for="reg_email">Email</label>
                    <input id="reg_email" type="email" name="email" placeholder="Enter your official email" required>
                </div>
                <br>
                <button type="submit" class="btn-primary">Next Step</button>
            </form>
        </div>
    </div>
</section>