<section class="page-shell">
    <div class="page-hero">
        <h2>University Admission Portal</h2>
        <p>Complete your admission profile accurately. You can track your status anytime.</p>
    </div>

    <div class="card">
        <a class="btn-primary btn-secondary" href="<?php echo site_url('welcome/admission_status'); ?>">Check Admission Status</a>
    </div>

    <?php if(isset($open_sy) && $open_sy): ?>
    <div class="card">
        <span class="metal-chip">Active Admission</span>
        <h3>
            Admission Open for SY:
            <?php echo $open_sy->start_year . '-' . $open_sy->end_year . ' (' . $open_sy->semester . ' semester)'; ?>
        </h3>
        <form method="post" action="<?php echo site_url('welcome/admission'); ?>" enctype="multipart/form-data">
            <div class="grid-2">
                <div class="field"><label>Full Name</label><input type="text" name="fullname" placeholder="Full Name" required></div>
                <div class="field"><label>Birthdate</label><input type="date" name="birthdate" required></div>
                <div class="field"><label>Contact Number</label><input type="text" name="contact_number" required></div>
                <div class="field">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="field"><label>Email</label><input type="email" name="email" required></div>
                <div class="field"><label>Address</label><input type="text" name="address" required></div>
                <div class="field"><label>Religion</label><input type="text" name="religion"></div>
                <div class="field">
                    <label>Indigenous Identity</label>
                    <select name="indigenous_identity">
                        <option value="">Select Identity</option>
                        <option value="Lumad">Lumad</option>
                        <option value="Igorot">Igorot</option>
                        <option value="Aeta">Aeta</option>
                        <option value="Mangyan">Mangyan</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="field"><label>LRN</label><input type="text" name="lrn" required></div>
                <div class="field">
                    <label>School Graduated</label>
                    <select name="school_graduated">
                        <option value="">Select School</option>
                        <option value="Leyte National High School">Leyte National High School</option>
                        <option value="Maasin City SHS">Maasin City SHS</option>
                        <option value="Ormoc City SHS">Ormoc City SHS</option>
                    </select>
                </div>
                <div class="field">
                    <label>Year Graduated</label>
                    <select name="year_graduated">
                        <option value="">Select Year</option>
                        <?php for($year=2010; $year<=date('Y'); $year++): ?>
                            <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Senior High GWA</label>
                    <select name="sh_gwa">
                        <option value="">Select GWA</option>
                        <?php for($i=60; $i<=100; $i++):
                            $gwa = $i/10; ?>
                            <option value="<?php echo $gwa; ?>"><?php echo $gwa; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="field"><label>Mother's Maiden Full Name</label><input type="text" name="mother_name"></div>
                <div class="field"><label>Father's Full Name</label><input type="text" name="father_name"></div>
                <div class="field"><label>Good Moral (JPG/PNG/PDF)</label><input type="file" name="good_moral" accept="image/*,application/pdf"></div>
                <div class="field"><label>Valid ID (JPG/PNG/PDF)</label><input type="file" name="valid_id" accept="image/*,application/pdf"></div>
            </div>
            <br>
            <button type="submit" class="btn-primary">Submit Admission</button>
        </form>
    </div>
    <?php else: ?>
    <div class="card">
        <h3>
            Admission ended for SY:
            <?php echo $last_sy->start_year . '-' . $last_sy->end_year . ' (' . $last_sy->semester . ')'; ?>
        </h3>
        <p class="muted">Please wait for the next active school year announcement.</p>
    </div>
    <?php endif; ?>
</section>