<a href="<?php echo base_url('faculty/course')?>"> Return</a>
<h2>Edit Course</h2>

<form method="post" action="<?= base_url('faculty/update') ?>">

Code<br>
<input type="text" name="code" value="<?= isset($course) ? $course->code : '' ?>" readonly>

<br>Description<br>
<input type="text" name="description" value="<?= isset($course) ? $course->description : '' ?>">

<br>Unit<br>
<input type="number" name="unit" value="<?= isset($course) ? $course->unit : '' ?>">

<br>Prerequisite<br>
<select name="prerequisite">
    <option value="">None</option>
    <?php foreach($all_courses as $c): ?>
        <?php if($c->code != $course->code): ?>
            <option value="<?= $c->code ?>"
                <?= ($c->code == $course->prerequisite) ? 'selected' : '' ?>>
                <?= $c->code ?> - <?= $c->description ?>
            </option>
        <?php endif; ?>
    <?php endforeach; ?>
</select><br><br>

<br>Subject Type<br>
<select name="subject_type" required>
    <option value="MAJOR" <?= ($course->subject_type == 'MAJOR') ? 'selected' : '' ?>>Major</option>
    <option value="MINOR" <?= ($course->subject_type == 'MINOR') ? 'selected' : '' ?>>Minor</option>
</select><br><br>

<br>Year Level<br>
<select name="year_level" required>
    <?php for($i=1; $i<=4; $i++): ?>
        <option value="<?= $i ?>" <?= ($course->year_level == $i) ? 'selected' : '' ?>><?= $i ?></option>
    <?php endfor; ?>
</select><br><br>

<button type="submit">Update</button>

</form>