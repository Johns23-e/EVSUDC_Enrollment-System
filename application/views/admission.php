
<a href="<?php echo base_url('welcome/admission_status'); ?>">Check status </a>
<?php if(isset($open_sy) && $open_sy): ?>

<h3>
Admission Open for SY:
<?php echo $open_sy->start_year . '-' . $open_sy->end_year . ' (' . $open_sy->semester . ' semester)'; ?>
</h3>
<br><br>
<form method="post" action="<?php echo base_url('welcome/admission'); ?>" enctype="multipart/form-data">
    Full Name: <input type="text" name="fullname" placeholder="Full Name" required><br>
    Birthdate: <input type="date" name="birthdate" required><br>
    Contact Number: <input type="text" name="contact_number" required><br>
    
    Gender:  
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
    </select><br>

    Email: <input type="email" name="email" required><br>
    Address: <input type="text" name="address" required><br>
    Religion: <input type="text" name="religion"><br>

    Indigenous Identity:
    <select name="indigenous_identity">
        <option value="">Select Identity</option>
        <option value="Lumad">Lumad</option>
        <option value="Igorot">Igorot</option>
        <option value="Aeta">Aeta</option>
        <option value="Mangyan">Mangyan</option>
        <option value="Other">Other</option>
    </select><br>

    LRN: <input type="text" name="lrn" required><br>

    School Graduated:
    <select name="school_graduated">
        <option value="">Select School</option>
        <option value="Leyte National High School">Leyte National High School</option>
        <option value="Maasin City SHS">Maasin City SHS</option>
        <option value="Ormoc City SHS">Ormoc City SHS</option>
        <!-- Add all SHS in Leyte here -->
    </select><br>

    Year Graduated:
    <select name="year_graduated">
        <option value="">Select Year</option>
        <?php for($year=2010; $year<=date('Y'); $year++): ?>
            <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
        <?php endfor; ?>
    </select><br>

    Good Moral: <input type="file" name="good_moral" accept="image/*,application/pdf"><br>
    Valid ID: <input type="file" name="valid_id" accept="image/*,application/pdf"><br>

    Senior High GWA:
    <select name="sh_gwa">
        <option value="">Select GWA</option>
        <?php for($i=60; $i<=100; $i++):
            $gwa = $i/10; ?>
            <option value="<?php echo $gwa; ?>"><?php echo $gwa; ?></option>
        <?php endfor; ?>
    </select><br>

    Mother's Maiden Fullname: <input type="text" name="mother_name"><br>
    Father's Fullname: <input type="text" name="father_name"><br>

    <input type="submit" value="Submit">
</form>
<?php else: ?>

<h3>
Admission ended for SY:
<?php echo $last_sy->start_year . '-' . $last_sy->end_year . ' (' . $last_sy->semester . ')'; ?>
</h3>

<?php endif; ?>