<!DOCTYPE html>
<html>
<head>
    <title>Profile Settings</title>
</head>
<body>

<?php if($this->session->flashdata('success')): ?>
    <p style="color:green;"><?php echo $this->session->flashdata('success'); ?></p>
<?php endif; ?>
<?php if($this->session->flashdata('error')): ?>
    <p style="color:red;"><?php echo $this->session->flashdata('error'); ?></p>
<?php endif; ?>

<h2>Profile Settings</h2>
<form method="post" action="<?php echo site_url('student/update_profile'); ?>" enctype="multipart/form-data">
    <label>Full Name</label><br>
    <input type="text" name="fullname" value="<?php echo $user->fullname; ?>"><br><br>
    <label>Year Level</label><br>
<select name="year">
    <option value="1" <?= ($user->year == 1) ? 'selected' : '' ?>>1</option>
    <option value="2" <?= ($user->year == 2) ? 'selected' : '' ?>>2</option>
    <option value="3" <?= ($user->year == 3) ? 'selected' : '' ?>>3</option>
    <option value="4" <?= ($user->year == 4) ? 'selected' : '' ?>>4</option>
</select>
        <br><br>
    <label>Email</label><br>
    <input type="email" name="email" value="<?php echo $user->email; ?>"><br><br>

    <label>Password (leave blank to keep current)</label><br>
    <input type="password" name="password"><br><br>

    <label>Profile Picture</label><br>
    <img src="<?php echo base_url('uploads/profile_pics/'.$user->profile_pic); ?>" width="100"><br>
    <input type="file" name="profile_pic"><br><br>

    <button type="submit">Update Profile</button>
</form>

</body>
</html>