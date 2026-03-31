<h3>Create Instructor Assignment</h3>

<?php if($this->session->flashdata('error')): ?>
<p style="color:red;"><?= $this->session->flashdata('error') ?></p>
<?php endif; ?>

<form method="post" action="<?= site_url('faculty/assignment_create') ?>">
    <label>Instructor</label>
    <select name="user_id" required>
        <option value="">Select Instructor</option>
        <?php foreach($instructors as $i): ?>
            <option value="<?= $i->id ?>"><?= $i->fullname ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Course</label>
    <select name="course_code" required>
        <option value="">Select Course</option>
        <?php foreach($courses as $c): ?>
            <option value="<?= $c->code ?>"><?= $c->description ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Day</label>
    <select name="day" required>
        <option value="">Select Day</option>
        <option value="Monday">Monday</option>
        <option value="Tuesday">Tuesday</option>
        <option value="Wednesday">Wednesday</option>
        <option value="Thursday">Thursday</option>
        <option value="Friday">Friday</option>
        <option value="Saturday">Saturday</option>
    </select><br>

    <label>Start Time</label>
    <input type="time" name="time_start" required><br>

    <label>End Time</label>
    <input type="time" name="time_end" required><br>

    <h3>School Year: <?php echo $school_year_display; ?></h3>
    <br><br>

    <button type="submit">Save Assignment</button>
</form>