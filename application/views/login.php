<section class="page-shell">
    <div class="page-hero">
        <h2>Login to EVSU Portal</h2>
        <p>Access your university services securely with your account credentials.</p>
    </div>

    <div class="public-split">
        <aside class="showcase-panel">
            <span class="metal-chip">Secure Access</span>
            <h3>One Portal for All Roles</h3>
            <p>Students, faculty, registrar, and administrators can access role-based services from a single secure sign-in page.</p>
        </aside>

        <div class="card">
            <h3>Sign In</h3>
            <?php if(!empty($this->session->flashdata('error'))) { ?>
                <div class="alert alert-error"><?php echo $this->session->flashdata('error'); ?></div>
            <?php } ?>
            <?php if(!empty($this->session->flashdata('message'))) { ?>
                <div class="alert alert-error"><?php echo $this->session->flashdata('message'); ?></div>
            <?php } ?>

            <form method="post" action="<?php echo site_url('welcome/login'); ?>">
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="text" name="email" placeholder="Enter your email" required>
                </div>
                <br>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Enter your password" required>
                </div>
                <br>
                <button type="submit" class="btn-primary">Login</button>
            </form>
        </div>
    </div>
</section>